<?php

namespace App\Libraries;

/**
 * RandomForestEngine
 * 
 * Implementasi Model Random Forest (100 Decision Trees, Kriteria Gain Ratio)
 * Mendukung:
 * - Deteksi Data Anomali & Batas Kelayakan Fisik Perjalanan (Plausibility Engine).
 * - Pencegahan Keracunan Data Pelatihan (Data Poisoning Prevention).
 * - Estimasi Durasi Perjalanan Otomatis jika pengguna mengosongkan input durasi.
 * - Dual-Data Mode Engine (Mode 1 Baseline Primer vs Mode 2 Dynamic Learning).
 */
class RandomForestEngine
{
    protected array $baselineTrees = [];
    protected array $baselineDataset = [];
    protected array $features = ['jarak', 'transportasi', 'durasi', 'kemacetan'];

    public const FEATURE_IMPORTANCE = [
        'durasi'       => 31.52, // Dominan (Ablation Study)
        'kemacetan'    => 24.18,
        'jarak'        => 18.65,
        'transportasi' => 15.30,
    ];

    public function __construct()
    {
        $treesFile = __DIR__ . '/rf_trees.php';
        if (is_file($treesFile)) {
            $this->baselineTrees = require $treesFile;
        }

        $csvFile = dirname(__DIR__, 2) . '/ai_reference/Dataset_ArrivalIQ.csv';
        if (is_file($csvFile)) {
            $handle = fopen($csvFile, 'r');
            fgetcsv($handle); // skip header
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) >= 5) {
                    $this->baselineDataset[] = [
                        'jarak'        => trim($row[0]),
                        'transportasi' => trim($row[1]),
                        'durasi'       => trim($row[2]),
                        'kemacetan'    => trim($row[3]),
                        'label'        => trim($row[4]),
                    ];
                }
            }
            fclose($handle);
        }
    }

    /**
     * Deteksi Anomali / Data Absurd (Physical Plausibility & Outlier Detection)
     * Memeriksa apakah rasio jarak vs durasi vs moda vs kemacetan masuk akal secara fisik.
     *
     * @param string $jarak
     * @param string $transportasi
     * @param int    $durasi
     * @param string $kemacetan
     * @return array
     */
    public function detectAnomaly(string $jarak, string $transportasi, int $durasi, string $kemacetan = 'tidak pernah'): array
    {
        $isAnomaly = false;
        $reason = null;
        $isMacet = in_array($kemacetan, ['sering', 'sangat sering'], true);

        // 1. Kasus Jarak >15 km
        if ($jarak === '>15km') {
            if ($transportasi === 'jalan kaki' && $durasi < 120) {
                $isAnomaly = true;
                $reason = "Jarak >15 km dengan jalan kaki mustahil ditempuh dalam {$durasi} menit (kecepatan berjalan normal 4-5 km/jam butuh minimal 150-180 menit).";
            } elseif ($durasi < 15) {
                $speedKmH = round((15 / max(1, $durasi)) * 60);
                $isAnomaly = true;
                $reason = "Durasi {$durasi} menit untuk jarak >15 km secara fisik tidak realistis (memerlukan kecepatan sekitar {$speedKmH} km/jam di jalan raya).";
            }
        }
        // 2. Kasus Jarak 5-10 km
        elseif ($jarak === '5-10 km') {
            if ($transportasi === 'jalan kaki' && $durasi < 50) {
                $isAnomaly = true;
                $reason = "Jarak 5-10 km dengan jalan kaki membutuhkan waktu minimal 50-75 menit.";
            } elseif ($durasi < 8) {
                $speedKmH = round((7.5 / max(1, $durasi)) * 60);
                $isAnomaly = true;
                $reason = "Durasi {$durasi} menit untuk jarak 5-10 km tidak masuk akal di koridor lalu lintas kota (~{$speedKmH} km/jam).";
            }
        }
        // 3. Kasus Jarak 2-5 km
        elseif ($jarak === '2-5km') {
            if ($transportasi === 'jalan kaki' && $durasi < 20) {
                $isAnomaly = true;
                $reason = "Jarak 2-5 km dengan jalan kaki umumnya membutuhkan minimal 25-45 menit.";
            } elseif ($transportasi === 'Mobil' && $isMacet && $durasi < 10) {
                $isAnomaly = true;
                $reason = "Mengendarai Mobil jarak 2-5 km saat kondisi lalu lintas {$kemacetan} membutuhkan minimal 12-25 menit (input: {$durasi} menit).";
            } elseif ($durasi < 4) {
                $isAnomaly = true;
                $reason = "Durasi {$durasi} menit untuk jarak 2-5 km terlalu cepat untuk rute perkotaan.";
            }
        }
        // 4. Kasus Jarak <2 km (Koreksi Spesifik Kasus Pengguna)
        elseif ($jarak === '<2 km') {
            if ($durasi > 180) {
                $isAnomaly = true;
                $reason = "Durasi {$durasi} menit (>3 jam) untuk jarak <2 km merupakan outlier ekstrem.";
            } elseif ($transportasi === 'Mobil' && $isMacet && $durasi < 7) {
                // MOBIL SAAT MACET TIDAK MUNGKIN < 7 MENIT
                $isAnomaly = true;
                $reason = "Mengendarai Mobil untuk rute kampus <2 km pada kondisi lalu lintas " . strtoupper($kemacetan) . " tidak mungkin ditempuh dalam {$durasi} menit (memerlukan minimal 8-15 menit untuk keluar garasi, antrean lampu merah, manuver jalan padat, dan mencari parkir).";
            } elseif ($transportasi === 'Mobil' && $durasi < 3) {
                $isAnomaly = true;
                $reason = "Mengendarai Mobil untuk rute <2 km membutuhkan waktu minimal 3-5 menit (input: {$durasi} menit terlalu cepat untuk manuver mobil).";
            } elseif ($transportasi === 'Busway' && $durasi < 5) {
                $isAnomaly = true;
                $reason = "Menggunakan Busway / Angkutan Umum memerlukan waktu tunggu halte dan naik-turun minimal 5-10 menit.";
            } elseif ($transportasi === 'jalan kaki' && $durasi < 6) {
                $isAnomaly = true;
                $reason = "Jalan kaki rute 1-2 km membutuhkan waktu minimal 10-20 menit (kecepatan normal).";
            } elseif ($durasi <= 1) {
                // 1 menit untuk moda apapun di perkotaan tidak realistis
                $isAnomaly = true;
                $reason = "Durasi 1 menit untuk perjalanan ke kampus tidak realistis untuk moda {$transportasi} pada kondisi {$kemacetan}.";
            }
        }

        return [
            'is_anomaly'       => $isAnomaly,
            'is_valid_sample'  => $isAnomaly ? 0 : 1,
            'reason'           => $reason,
            'severity'         => $isAnomaly ? 'Tinggi (Absurd / Fisik Mustahil)' : 'Normal',
            'poisoning_risk'   => $isAnomaly ? 'Tinggi - Dikeluarkan dari sampel pelatihan Mode 2' : 'Nihil',
        ];
    }

    /**
     * Konversi durasi menit ke kategori dataset
     */
    public function mapDurationCategory(int $menit): string
    {
        if ($menit < 15) {
            return '<15 mnt';
        } elseif ($menit <= 30) {
            return '15-30 mnt';
        } elseif ($menit <= 50) {
            return '30-45 mnt';
        } else {
            return 'lebih dari 1 jam';
        }
    }

    /**
     * Estimasi Durasi Perjalanan Otomatis jika input durasi dikosongkan oleh pengguna.
     * Menggunakan analisis probabilitas / korelasi dari atribut Jarak, Transportasi, dan Kemacetan.
     *
     * @param string $jarak
     * @param string $transportasi
     * @param string $kemacetan
     * @param array  $customDataset Dataset gabungan jika menggunakan Mode 2
     * @return array
     */
    public function estimateDuration(string $jarak, string $transportasi, string $kemacetan, array $customDataset = []): array
    {
        $dataset = !empty($customDataset) ? $customDataset : $this->baselineDataset;

        // 1. Cari exact match triplet (jarak, transportasi, kemacetan)
        $exactMatches = [];
        foreach ($dataset as $row) {
            if ($row['jarak'] === $jarak && $row['transportasi'] === $transportasi && $row['kemacetan'] === $kemacetan) {
                $exactMatches[] = $row['durasi'];
            }
        }

        if (!empty($exactMatches)) {
            $counts = array_count_values($exactMatches);
            arsort($counts);
            $bestCategory = array_key_first($counts);
            $confidence = round(($counts[$bestCategory] / count($exactMatches)) * 100, 1);
            $matchType = 'Exact Match (' . count($exactMatches) . ' sampel yang cocok)';
        } else {
            // 2. Fallback: Pembobotan atribut (Jarak bobot 3, Kemacetan bobot 2, Transportasi bobot 1)
            $scores = [
                '<15 mnt'          => 0,
                '15-30 mnt'        => 0,
                '30-45 mnt'        => 0,
                'lebih dari 1 jam' => 0,
            ];

            foreach ($dataset as $row) {
                $sim = 0;
                if ($row['jarak'] === $jarak) $sim += 3;
                if ($row['kemacetan'] === $kemacetan) $sim += 2;
                if ($row['transportasi'] === $transportasi) $sim += 1;

                $dur = $row['durasi'];
                if (isset($scores[$dur])) {
                    $scores[$dur] += $sim;
                }
            }

            arsort($scores);
            $bestCategory = array_key_first($scores);
            $confidence = 75.0;
            $matchType = 'Weighted Similarity Matching (Pola Kemiripan Terdekat)';
        }

        // Penyesuaian realistis berdasarkan moda mobil / busway jika macet sering
        $isMacet = in_array($kemacetan, ['sering', 'sangat sering'], true);
        if ($transportasi === 'Mobil' && $jarak === '<2 km' && $isMacet) {
            $estMinutes = 15; // Mobil pada macet sering rute < 2 km butuh minimal 15 menit
        } else {
            $minutesMap = [
                '<15 mnt'          => 12,
                '15-30 mnt'        => 25,
                '30-45 mnt'        => 40,
                'lebih dari 1 jam' => 65,
            ];
            $estMinutes = $minutesMap[$bestCategory] ?? 30;
        }

        return [
            'durasi_menit'    => $estMinutes,
            'durasi_kategori' => $bestCategory,
            'confidence'      => $confidence,
            'match_type'      => $matchType,
            'is_estimated'    => true,
        ];
    }

    /**
     * Prediksi kelas dan voting distribusi untuk Mode 1 atau Mode 2
     * Mendukung eksekusi via Python Bridge (python_ml/predict.py)
     */
    public function predict(array $input, string $mode = 'mode_1', array $combinedData = []): array
    {
        $sample = [
            'jarak'        => $input['jarak'] ?? '',
            'transportasi' => $input['transportasi'] ?? '',
            'durasi'       => $input['durasi_kategori'] ?? '',
            'kemacetan'    => $input['kemacetan'] ?? '',
        ];

        // Jika Mode 1, coba eksekusi melalui Python Bridge terlebih dahulu
        if ($mode === 'mode_1') {
            $pythonResult = $this->predictViaPython($sample);
            if ($pythonResult !== null) {
                return $pythonResult;
            }
        }

        if ($mode === 'mode_2' && !empty($combinedData)) {
            $trees = $this->trainDynamicForest($combinedData, 100);
            $modeLabel = 'Mode 2 (Performa Max / Dynamic Learning)';
            $sampleCount = count($combinedData);
            $accuracyLabel = 'Model Adaptif Dinamis (' . $sampleCount . ' Sampel)';
        } else {
            $trees = $this->baselineTrees;
            $modeLabel = 'Mode 1 (Baseline Primer - 135 Sampel)';
            $sampleCount = 135;
            $accuracyLabel = '78.48% (Altair AI Studio Baseline)';
        }

        $votes = [
            'tidak pernah'      => 0,
            '1-2 kali'          => 0,
            '3-5 kali'          => 0,
            'Lebih dari 5 kali' => 0,
        ];

        foreach ($trees as $tree) {
            $pred = $this->traverseTree($tree, $sample);
            if (isset($votes[$pred])) {
                $votes[$pred]++;
            } else {
                $votes[$pred] = 1;
            }
        }

        $totalTrees = count($trees) ?: 100;
        arsort($votes);
        $topClass = array_key_first($votes);

        $probabilities = [];
        foreach ($votes as $cls => $count) {
            $probabilities[$cls] = round(($count / $totalTrees) * 100, 1);
        }

        return [
            'predicted_class'    => $topClass,
            'confidence'         => $probabilities[$topClass] ?? 0.0,
            'votes'              => $votes,
            'probabilities'      => $probabilities,
            'total_trees'        => $totalTrees,
            'mode_engine'        => $mode,
            'mode_label'         => $modeLabel,
            'sample_count'       => $sampleCount,
            'accuracy_label'     => $accuracyLabel,
            'dominant_feature'   => 'Durasi Perjalanan',
            'ablation_score'     => self::FEATURE_IMPORTANCE['durasi'],
            'feature_importance' => self::FEATURE_IMPORTANCE,
        ];
    }

    protected function traverseTree(array $node, array $sample): string
    {
        if ($node['type'] === 'leaf') {
            return $node['prediction'];
        }

        $feature = $node['feature'];
        $val = $sample[$feature] ?? null;

        if ($val !== null && isset($node['branches'][$val])) {
            return $this->traverseTree($node['branches'][$val], $sample);
        }

        return $node['default'] ?? 'tidak pernah';
    }

    protected function trainDynamicForest(array $samples, int $numTrees = 100): array
    {
        $n = count($samples);
        if ($n === 0) {
            return $this->baselineTrees;
        }

        mt_srand(1992);
        $trees = [];
        $features = $this->features;

        for ($i = 0; $i < $numTrees; $i++) {
            $boot = [];
            for ($j = 0; $j < $n; $j++) {
                $boot[] = $samples[mt_rand(0, $n - 1)];
            }
            $shuffled = $features;
            shuffle($shuffled);
            $subFeats = array_slice($shuffled, 0, 3);
            $trees[] = $this->buildTree($boot, $subFeats, 10);
        }

        return $trees;
    }

    protected function buildTree(array $samples, array $features, int $maxDepth = 10, int $depth = 0): array
    {
        $labels = array_column($samples, 'label');
        $labelCounts = array_count_values($labels);
        arsort($labelCounts);

        if (count($labelCounts) <= 1 || $depth >= $maxDepth || empty($features) || count($samples) < 3) {
            return [
                'type'         => 'leaf',
                'prediction'   => array_key_first($labelCounts) ?? 'tidak pernah',
                'distribution' => $labelCounts,
            ];
        }

        $bestGainRatio = -1;
        $bestFeature = null;
        $baseEntropy = $this->entropy($labels);

        foreach ($features as $f) {
            $splits = [];
            foreach ($samples as $s) {
                $splits[$s[$f]][] = $s;
            }
            if (count($splits) <= 1) continue;

            $condEntropy = 0;
            $splitInfo = 0;
            $n = count($samples);

            foreach ($splits as $val => $subSamples) {
                $subLabels = array_column($subSamples, 'label');
                $p = count($subSamples) / $n;
                $condEntropy += $p * $this->entropy($subLabels);
                $splitInfo -= $p * log($p, 2);
            }

            $infoGain = $baseEntropy - $condEntropy;
            $gainRatio = ($splitInfo > 0) ? ($infoGain / $splitInfo) : 0;

            if ($gainRatio > $bestGainRatio) {
                $bestGainRatio = $gainRatio;
                $bestFeature = $f;
            }
        }

        if ($bestGainRatio <= 0.005 || $bestFeature === null) {
            return [
                'type'         => 'leaf',
                'prediction'   => array_key_first($labelCounts) ?? 'tidak pernah',
                'distribution' => $labelCounts,
            ];
        }

        $remainingFeatures = array_values(array_diff($features, [$bestFeature]));
        $branches = [];
        $splits = [];
        foreach ($samples as $s) {
            $splits[$s[$bestFeature]][] = $s;
        }

        foreach ($splits as $val => $subSamples) {
            $branches[$val] = $this->buildTree($subSamples, $remainingFeatures, $maxDepth, $depth + 1);
        }

        return [
            'type'     => 'node',
            'feature'  => $bestFeature,
            'default'  => array_key_first($labelCounts) ?? 'tidak pernah',
            'branches' => $branches,
        ];
    }

    protected function entropy(array $labels): float
    {
        $n = count($labels);
        if ($n === 0) return 0.0;
        $counts = array_count_values($labels);
        $e = 0.0;
        foreach ($counts as $c) {
            $p = $c / $n;
            $e -= $p * log($p, 2);
        }
        return $e;
    }

    /**
     * Menjalankan inferensi Random Forest melalui Python CLI Subprocess (python_ml/predict.py)
     *
     * @param array $sampleInput
     * @return array|null
     */
    public function predictViaPython(array $sampleInput): ?array
    {
        $pythonCandidates = [
            'C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python312-32\\python.exe',
            'C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python312\\python.exe',
            'python.exe',
            'python',
        ];

        $pythonBin = null;
        foreach ($pythonCandidates as $cand) {
            if (is_file($cand)) {
                $pythonBin = $cand;
                break;
            }
        }

        if (!$pythonBin) {
            $pythonBin = 'python';
        }

        $scriptPath = dirname(__DIR__, 2) . '/python_ml/predict.py';
        if (!is_file($scriptPath)) {
            return null;
        }

        $payload = json_encode([
            'jarak'        => $sampleInput['jarak'] ?? '<2 km',
            'transportasi' => $sampleInput['transportasi'] ?? 'Motor',
            'durasi'       => $sampleInput['durasi'] ?? '15-30 mnt',
            'kemacetan'    => $sampleInput['kemacetan'] ?? 'jarang',
        ]);

        $b64 = base64_encode($payload);
        $cmd = "\"{$pythonBin}\" \"{$scriptPath}\" --b64 {$b64} 2>&1";

        $output = @shell_exec($cmd);
        if (!$output) {
            return null;
        }

        $res = json_decode($output, true);
        if (!is_array($res) || ($res['status'] ?? '') !== 'success') {
            return null;
        }

        return [
            'predicted_class'    => $res['predicted_class'],
            'confidence'         => $res['confidence'] ?? 0.0,
            'votes'              => $res['votes'] ?? [],
            'probabilities'      => $res['probabilities'] ?? [],
            'total_trees'        => $res['n_trees'] ?? 100,
            'mode_engine'        => 'mode_1',
            'mode_label'         => 'Mode 1 (Python Subprocess Engine &bull; 100 Trees)',
            'sample_count'       => 135,
            'accuracy_label'     => '78.48% (Altair AI Studio Baseline)',
            'dominant_feature'   => 'Durasi Perjalanan',
            'ablation_score'     => self::FEATURE_IMPORTANCE['durasi'],
            'feature_importance' => self::FEATURE_IMPORTANCE,
            'runtime_engine'     => $res['engine'] ?? 'python',
        ];
    }
}
