<?php

namespace App\Controllers;

use App\Models\PredictModel;
use App\Libraries\TimeMarginEngine;
use App\Libraries\RandomForestEngine;

/**
 * Controller ArrivalIQ
 * 
 * Mengatur alur logika antarmuka Form Prediksi dan Dashboard Hasil Preskriptif.
 * Mendukung:
 * - Deteksi Data Anomali & Batas Kelayakan Fisik Perjalanan (Plausibility Engine).
 * - Pencegahan Keracunan Data Pelatihan (Data Poisoning Prevention).
 * - Estimasi Durasi Perjalanan Otomatis jika dikosongkan.
 * - Dual-Data Mode Engine (Mode 1 Baseline Primer vs Mode 2 Dynamic Learning).
 * - Time-Margin Engine (Kalkulasi dinamis selisih waktu & preskripsi batas jam).
 */
class ArrivalIQ extends BaseController
{
    protected PredictModel $predictModel;
    protected TimeMarginEngine $timeEngine;
    protected RandomForestEngine $rfEngine;

    public function __construct()
    {
        $this->predictModel = new PredictModel();
        $this->timeEngine   = new TimeMarginEngine();
        $this->rfEngine     = new RandomForestEngine();
    }

    /**
     * Halaman Utama: Form Input Prediksi & Modal Riwayat Transaksi
     */
    public function index(): string
    {
        $recentPredictions = [];
        $primerCount       = 135;
        $predictionsCount  = 0;

        try {
            $recentPredictions = $this->predictModel->getRecentHistory(10);
            $primerCount       = $this->predictModel->getPrimerCount();
            $predictionsCount  = $this->predictModel->getPredictionsCount();
        } catch (\Throwable $e) {
            log_message('error', 'ArrivalIQ DB Error: ' . $e->getMessage());
        }

        $data = [
            'title'             => 'ArrivalIQ - Sistem Preskriptif Risiko Keterlambatan Kampus',
            'active_menu'       => 'form',
            'recentPredictions' => $recentPredictions,
            'primerCount'       => $primerCount,
            'predictionsCount'  => $predictionsCount,
            'jarakOptions'      => [
                '<2 km'   => '< 2 km (Sangat Dekat)',
                '2-5km'   => '2 - 5 km (Dekat)',
                '5-10 km' => '5 - 10 km (Sedang)',
                '>15km'   => '> 15 km (Jauh)',
            ],
            'transportasiOptions' => [
                'Motor'      => 'Sepeda Motor',
                'Busway'     => 'Busway / Angkutan Umum',
                'Mobil'      => 'Mobil Pribadi',
                'jalan kaki' => 'Jalan Kaki',
            ],
            'kemacetanOptions' => [
                'tidak pernah'  => 'Tidak Pernah Macet (Lancar)',
                'jarang'        => 'Jarang Macet (Kondusif)',
                'sering'        => 'Sering Macet (Padat Terkendali)',
                'sangat sering' => 'Sangat Sering Macet (Padat Merayap)',
            ],
        ];

        return view('arrivaliq/index', $data);
    }

    /**
     * Memproses form input, mendeteksi anomali/absurditas, mengestimasi durasi (bila kosong),
     * mengeksekusi Random Forest & Time-Margin Engine, serta menyimpan data ke tabel `tb_predictions`.
     */
    public function predict()
    {
        $rules = [
            'jam_berangkat' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Jam Keberangkatan wajib diisi.'],
            ],
            'jam_masuk' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Jam Masuk Kuliah wajib diisi.'],
            ],
            'durasi' => [
                'rules'  => 'permit_empty|is_natural_no_zero',
                'errors' => [
                    'is_natural_no_zero' => 'Durasi perjalanan harus berupa angka bulat lebih dari 0.',
                ],
            ],
            'jarak' => [
                'rules'  => 'required|in_list[<2 km,2-5km,5-10 km,>15km]',
                'errors' => ['required' => 'Silakan pilih kategori jarak tempat tinggal.'],
            ],
            'transportasi' => [
                'rules'  => 'required|in_list[Motor,Busway,Mobil,jalan kaki]',
                'errors' => ['required' => 'Silakan pilih moda transportasi.'],
            ],
            'kemacetan' => [
                'rules'  => 'required|in_list[tidak pernah,jarang,sering,sangat sering]',
                'errors' => ['required' => 'Silakan pilih tingkat kemacetan lalu lintas.'],
            ],
            'mode_engine' => [
                'rules'  => 'permit_empty|in_list[mode_1,mode_2]',
                'errors' => ['in_list' => 'Mode engine tidak valid.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $jamBerangkat = (string) $this->request->getPost('jam_berangkat');
        $jamMasuk     = (string) $this->request->getPost('jam_masuk');
        $durasiRaw    = $this->request->getPost('durasi');
        $jarak        = (string) $this->request->getPost('jarak');
        $transportasi = (string) $this->request->getPost('transportasi');
        $kemacetan    = (string) $this->request->getPost('kemacetan');
        $modeEngine   = (string) ($this->request->getPost('mode_engine') ?? 'mode_1');

        $combinedData = [];
        if ($modeEngine === 'mode_2') {
            $combinedData = $this->predictModel->getCombinedDataForMode2();
        }

        // 1. Logika Durasi: Apakah diisi atau diestimasi otomatis oleh model AI?
        $isDurasiEstimated = false;
        $estInfo = null;

        if ($durasiRaw === null || trim((string)$durasiRaw) === '' || (int)$durasiRaw <= 0) {
            $estInfo = $this->rfEngine->estimateDuration($jarak, $transportasi, $kemacetan, $combinedData);
            $durasi = (int) $estInfo['durasi_menit'];
            $durasiKategori = $estInfo['durasi_kategori'];
            $isDurasiEstimated = true;
        } else {
            $durasi = (int) $durasiRaw;
            $durasiKategori = $this->rfEngine->mapDurationCategory($durasi);
            $isDurasiEstimated = false;
        }

        // 2. Deteksi Anomali / Batas Kelayakan Fisik Perjalanan (Physical Plausibility Check)
        $anomalyCheck = $this->rfEngine->detectAnomaly($jarak, $transportasi, $durasi, $kemacetan);
        $isValidSample = $anomalyCheck['is_valid_sample'];
        $anomalyReason = $anomalyCheck['reason'];

        // 3. Eksekusi Time-Margin Engine
        $realisticDuration = null;
        $inputDurasiAnomali = null;

        if ($anomalyCheck['is_anomaly']) {
            // JIKA ANOMALI:
            // Alihkan kalkulasi Time-Margin aktif ke WAKTU REALISTIS AI agar TIDAK MUNCUL ILUSI AMAN!
            $inputDurasiAnomali = $durasi;
            $realisticEst = $this->rfEngine->estimateDuration($jarak, $transportasi, $kemacetan, $combinedData);
            $timeCalcReal = $this->timeEngine->calculate($jamBerangkat, $jamMasuk, $realisticEst['durasi_menit']);
            $realisticDuration = [
                'durasi'       => $realisticEst['durasi_menit'],
                'kategori'     => $realisticEst['durasi_kategori'],
                'timeCalcReal' => $timeCalcReal,
            ];

            $timeCalc = $timeCalcReal;
            $durasiKategori = $realisticEst['durasi_kategori'];
            $statusKeterlambatan = 'ANOMALI (TIDAK MASUK AKAL)';
        } else {
            $timeCalc = $this->timeEngine->calculate($jamBerangkat, $jamMasuk, $durasi);
            $statusKeterlambatan = $timeCalc['status_keterlambatan'];
        }

        // 3b. Validasi konsistensi jadwal: berangkat setelah/sama dengan jam kuliah
        $jadwalTerbalik = !empty($timeCalc['jadwal_terbalik']);
        if ($jadwalTerbalik) {
            $scheduleReason = "Jadwal tidak konsisten: jam berangkat {$jamBerangkat} setelah/sama dengan jam kuliah {$jamMasuk}.";
            $isValidSample = 0;
            $anomalyReason = !empty($anomalyCheck['is_anomaly'])
                ? $anomalyReason . ' | ' . $scheduleReason
                : $scheduleReason;
            $anomalyCheck['schedule_invalid'] = true;
            $anomalyCheck['schedule_reason'] = $scheduleReason;
            $anomalyCheck['is_valid_sample'] = 0;
            $anomalyCheck['reason'] = $anomalyReason;
        }

        // 4. Eksekusi Random Forest Engine
        $sampleInput = [
            'jarak'           => $jarak,
            'transportasi'    => $transportasi,
            'durasi_kategori' => $durasiKategori,
            'kemacetan'       => $kemacetan,
        ];

        if ($modeEngine === 'mode_2') {
            $rfResult = $this->rfEngine->predict($sampleInput, 'mode_2', $combinedData);
        } else {
            $rfResult = $this->rfEngine->predict($sampleInput, 'mode_1');
        }

        // 5. Simpan transaksi ke `tb_predictions`
        // Catat durasi input asli pengguna agar riwayat transaksi akurat, dengan status is_valid_sample = 0 jika anomali
        $insertData = [
            'jam_berangkat'        => substr($jamBerangkat, 0, 5) . ':00',
            'jam_masuk'            => substr($jamMasuk, 0, 5) . ':00',
            'durasi'               => $durasi,
            'jarak'                => $jarak,
            'transportasi'         => $transportasi,
            'kemacetan'            => $kemacetan,
            'status_keterlambatan' => $statusKeterlambatan,
            'menit_terlambat'      => $timeCalc['menit_terlambat'],
            'mode_engine'          => $modeEngine,
            'is_valid_sample'      => $isValidSample,
            'anomaly_reason'       => $anomalyReason,
            'created_at'           => date('Y-m-d H:i:s'),
        ];

        try {
            $insertedId = $this->predictModel->insert($insertData, true);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menyimpan transaksi prediksi: ' . $e->getMessage());
            $insertedId = 0;
        }

        session()->setFlashdata('last_calculation', [
            'timeCalc'           => $timeCalc,
            'rfResult'           => $rfResult,
            'durasiKategori'     => $durasiKategori,
            'isDurasiEstimated'  => $isDurasiEstimated,
            'estInfo'            => $estInfo,
            'anomalyCheck'       => $anomalyCheck,
            'realisticDuration'  => $realisticDuration,
            'inputDurasiAnomali' => $inputDurasiAnomali,
            'modeEngine'         => $modeEngine,
            'input'              => $insertData,
        ]);

        if ($insertedId > 0) {
            return redirect()->to(base_url('arrivaliq/hasil/' . $insertedId));
        }

        return redirect()->to(base_url('arrivaliq/hasil/0'));
    }

    /**
     * Dashboard Hasil Prediksi & Rekomendasi Preskriptif
     */
    public function hasil(int $id = 0): string
    {
        $prediction = null;
        if ($id > 0) {
            $prediction = $this->predictModel->getPredictionById($id);
        }

        $flashData = session()->getFlashdata('last_calculation');

        if (! $prediction && ! $flashData) {
            return redirect()->to(base_url('arrivaliq'))
                             ->with('error', 'Data prediksi tidak ditemukan atau sesi telah berakhir.');
        }

        if ($prediction) {
            $jamBerangkat  = substr($prediction['jam_berangkat'], 0, 5);
            $jamMasuk      = substr($prediction['jam_masuk'], 0, 5);
            $durasi        = (int) $prediction['durasi'];
            $jarak         = $prediction['jarak'];
            $transportasi  = $prediction['transportasi'];
            $kemacetan     = $prediction['kemacetan'];
            $modeEngine    = $prediction['mode_engine'] ?? 'mode_1';
            $isValidSample = (int) ($prediction['is_valid_sample'] ?? 1);

            // Hitung dasar terlebih dahulu agar jadwal terbalik tidak dianggap anomali fisik
            $timeCalcRaw = $this->timeEngine->calculate($jamBerangkat, $jamMasuk, $durasi);
            $isJadwalTerbalik = !empty($timeCalcRaw['jadwal_terbalik']);

            // Anomali fisik terpisah dari jadwal terbalik
            $isPhysicalAnomaly = ($prediction['status_keterlambatan'] === 'ANOMALI (TIDAK MASUK AKAL)')
                || ($isValidSample === 0 && ! $isJadwalTerbalik);
            $anomalyCheck = $flashData['anomalyCheck'] ?? [
                'is_anomaly'      => $isPhysicalAnomaly,
                'is_valid_sample' => $isValidSample,
                'reason'          => $prediction['anomaly_reason'] ?? "Durasi input ({$durasi} menit) terdeteksi sebagai anomali fisik.",
            ];

            if ($isJadwalTerbalik) {
                $isValidSample = 0;
                $anomalyCheck['is_valid_sample'] = 0;
                $anomalyCheck['schedule_invalid'] = true;
                $anomalyCheck['schedule_reason'] = "Jadwal tidak konsisten: jam berangkat {$jamBerangkat} setelah/sama dengan jam kuliah {$jamMasuk}.";
            }

            if ($isPhysicalAnomaly) {
                $inputDurasiAnomali = $durasi;
                $realisticEst = $this->rfEngine->estimateDuration($jarak, $transportasi, $kemacetan);
                $timeCalc = $this->timeEngine->calculate($jamBerangkat, $jamMasuk, $realisticEst['durasi_menit']);
                $durasiKategori = $realisticEst['durasi_kategori'];
                $realisticDuration = [
                    'durasi'       => $realisticEst['durasi_menit'],
                    'kategori'     => $realisticEst['durasi_kategori'],
                    'timeCalcReal' => $timeCalc,
                ];
            } else {
                $timeCalc = $timeCalcRaw;
                $durasiKategori = $this->rfEngine->mapDurationCategory($durasi);
                $realisticDuration = null;
                $inputDurasiAnomali = null;
            }

            $sampleInput = [
                'jarak'           => $jarak,
                'transportasi'    => $transportasi,
                'durasi_kategori' => $durasiKategori,
                'kemacetan'       => $kemacetan,
            ];

            if ($modeEngine === 'mode_2') {
                $combinedData = $this->predictModel->getCombinedDataForMode2();
                $rfResult = $this->rfEngine->predict($sampleInput, 'mode_2', $combinedData);
            } else {
                $rfResult = $this->rfEngine->predict($sampleInput, 'mode_1');
            }

            $recordId          = (int) $prediction['id'];
            $createdAt         = $prediction['created_at'];
            $isDurasiEstimated = $flashData['isDurasiEstimated'] ?? false;
            $estInfo           = $flashData['estInfo'] ?? null;
        } else {
            $timeCalc           = $flashData['timeCalc'];
            $rfResult           = $flashData['rfResult'];
            $durasiKategori     = $flashData['durasiKategori'];
            $isDurasiEstimated  = $flashData['isDurasiEstimated'] ?? false;
            $estInfo            = $flashData['estInfo'] ?? null;
            $anomalyCheck       = $flashData['anomalyCheck'] ?? ['is_anomaly' => false, 'is_valid_sample' => 1];
            $realisticDuration  = $flashData['realisticDuration'] ?? null;
            $inputDurasiAnomali = $flashData['inputDurasiAnomali'] ?? null;
            $modeEngine         = $flashData['modeEngine'] ?? 'mode_1';
            $jarak              = $flashData['input']['jarak'];
            $transportasi       = $flashData['input']['transportasi'];
            $kemacetan          = $flashData['input']['kemacetan'];
            $durasi             = $flashData['input']['durasi'];
            $recordId           = 0;
            $createdAt          = date('Y-m-d H:i:s');
        }

        $batasTerlewat = !empty($timeCalc['jadwal_terbalik']);

        $data = [
            'title'              => 'ArrivalIQ - Dashboard Hasil Prediksi & Rekomendasi Preskriptif',
            'active_menu'        => 'hasil',
            'recordId'           => $recordId,
            'createdAt'          => $createdAt,
            'timeCalc'           => $timeCalc,
            'batasTerlewat'      => $batasTerlewat,
            'rfResult'           => $rfResult,
            'durasiKategori'     => $durasiKategori,
            'isDurasiEstimated'  => $isDurasiEstimated,
            'estInfo'            => $estInfo,
            'anomalyCheck'       => $anomalyCheck,
            'realisticDuration'  => $realisticDuration,
            'inputDurasiAnomali' => $inputDurasiAnomali,
            'modeEngine'         => $modeEngine,
            'jarak'              => $jarak,
            'transportasi'       => $transportasi,
            'kemacetan'          => $kemacetan,
            'durasi'             => $durasi,
        ];

        return view('arrivaliq/hasil', $data);
    }

    /**
     * Menghapus satu data transaksi prediksi berdasarkan ID
     */
    public function delete(int $id)
    {
        if ($id <= 0) {
            return redirect()->to(base_url('arrivaliq'))
                             ->with('error', 'ID transaksi tidak valid.');
        }

        try {
            $prediction = $this->predictModel->getPredictionById($id);
            if (!$prediction) {
                return redirect()->to(base_url('arrivaliq'))
                                 ->with('error', "Data transaksi #{$id} tidak ditemukan.");
            }

            $this->predictModel->deletePrediction($id);
            return redirect()->to(base_url('arrivaliq'))
                             ->with('success', "Data transaksi #{$id} berhasil dihapus dari database.");
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
            return redirect()->to(base_url('arrivaliq'))
                             ->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus seluruh data transaksi dari tabel tb_predictions
     */
    public function clear()
    {
        try {
            $this->predictModel->clearAllPredictions();
            return redirect()->to(base_url('arrivaliq'))
                             ->with('success', 'Seluruh riwayat transaksi di tb_predictions berhasil dibersihkan.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengosongkan riwayat transaksi: ' . $e->getMessage());
            return redirect()->to(base_url('arrivaliq'))
                             ->with('error', 'Gagal membersihkan riwayat: ' . $e->getMessage());
        }
    }
}
