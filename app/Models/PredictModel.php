<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PredictModel
 * 
 * Model untuk interaksi database MySQL XAMPP (db_arrivaliq).
 * Mendukung arsitektur Dual-Data Mode:
 * - tb_dataset_primer : 135 sampel data kuesioner asli Altair AI Studio (Statis).
 * - tb_predictions    : Seluruh data baru hasil input pengguna di web (Dinamis).
 */
class PredictModel extends Model
{
    protected $table            = 'tb_predictions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'jam_berangkat',
        'jam_masuk',
        'durasi',
        'jarak',
        'transportasi',
        'kemacetan',
        'status_keterlambatan',
        'menit_terlambat',
        'mode_engine',
        'is_valid_sample',
        'anomaly_reason',
        'created_at',
    ];

    // Timestamp configuration
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';

    // Validation Rules
    protected $validationRules = [
        'jam_berangkat'        => 'required',
        'jam_masuk'            => 'required',
        'durasi'               => 'permit_empty|is_natural_no_zero',
        'jarak'                => 'required',
        'transportasi'         => 'required',
        'kemacetan'            => 'required',
        'status_keterlambatan' => 'required',
    ];

    protected $validationMessages = [
        'jam_berangkat' => ['required' => 'Jam keberangkatan wajib diisi.'],
        'jam_masuk'     => ['required' => 'Jam masuk kuliah wajib diisi.'],
        'durasi'        => ['is_natural_no_zero' => 'Durasi perjalanan harus berupa angka bulat positif.'],
        'jarak'         => ['required' => 'Kategori jarak wajib dipilih.'],
        'transportasi'  => ['required' => 'Moda transportasi wajib dipilih.'],
        'kemacetan'     => ['required' => 'Tingkat kemacetan wajib dipilih.'],
    ];

    /**
     * Ambil histori prediksi terbaru
     *
     * @param int $limit
     * @return array
     */
    public function getRecentHistory(int $limit = 5): array
    {
        return $this->orderBy('id', 'DESC')
                    ->findAll($limit);
    }

    /**
     * Ambil data transaksi prediksi berdasarkan ID
     *
     * @param int $id
     * @return array|null
     */
    public function getPredictionById(int $id): ?array
    {
        return $this->find($id);
    }

    /**
     * Ambil total sampel dataset primer (tb_dataset_primer)
     *
     * @return int
     */
    public function getPrimerCount(): int
    {
        return $this->db->table('tb_dataset_primer')->countAllResults();
    }

    /**
     * Ambil total histori data prediksi pengguna (tb_predictions)
     *
     * @return int
     */
    public function getPredictionsCount(): int
    {
        return $this->countAllResults();
    }

    /**
     * Ambil seluruh sampel dari tb_dataset_primer
     *
     * @return array
     */
    public function getPrimerData(): array
    {
        return $this->db->table('tb_dataset_primer')->get()->getResultArray();
    }

    /**
     * Mengambil dataset gabungan untuk Mode 2 (Dynamic Learning):
     * 135 sampel asli (tb_dataset_primer) + seluruh masukan baru (tb_predictions).
     *
     * @return array
     */
    public function getCombinedDataForMode2(): array
    {
        $primerRows = $this->getPrimerData();
        $combined = [];

        foreach ($primerRows as $row) {
            $combined[] = [
                'jarak'        => $row['jarak'],
                'transportasi' => $row['transportasi'],
                'durasi'       => $row['durasi'],
                'kemacetan'    => $row['kemacetan'],
                'label'        => $row['frekuensi_terlambat'],
            ];
        }

        // Ambil data dari tb_predictions HANYA yang valid (Bukan anomali / Data poisoning prevention)
        $predictionRows = $this->where('is_valid_sample', 1)->findAll();
        foreach ($predictionRows as $p) {
            $durasiMenit = (int) $p['durasi'];
            if ($durasiMenit < 15) {
                $durCat = '<15 mnt';
            } elseif ($durasiMenit <= 30) {
                $durCat = '15-30 mnt';
            } elseif ($durasiMenit <= 50) {
                $durCat = '30-45 mnt';
            } else {
                $durCat = 'lebih dari 1 jam';
            }

            // Tentukan label target dari status keterlambatan
            if ($p['status_keterlambatan'] === 'POTENSI TEPAT WAKTU (AMAN)') {
                $label = 'tidak pernah';
            } else {
                $menit = (int) ($p['menit_terlambat'] ?? 1);
                $label = ($menit > 15) ? 'Lebih dari 5 kali' : '3-5 kali';
            }

            $combined[] = [
                'jarak'        => $p['jarak'],
                'transportasi' => $p['transportasi'],
                'durasi'       => $durCat,
                'kemacetan'    => $p['kemacetan'],
                'label'        => $label,
            ];
        }

        return $combined;
    }

    /**
     * Hapus satu data transaksi dari tb_predictions
     *
     * @param int $id
     * @return bool
     */
    public function deletePrediction(int $id): bool
    {
        return (bool) $this->delete($id);
    }

    /**
     * Hapus seluruh data transaksi dari tb_predictions dan reset AUTO_INCREMENT ke 1
     *
     * @return bool
     */
    public function clearAllPredictions(): bool
    {
        try {
            $this->db->query("TRUNCATE TABLE `{$this->table}`");
            return true;
        } catch (\Throwable $e) {
            $this->db->table($this->table)->emptyTable();
            $this->db->query("ALTER TABLE `{$this->table}` AUTO_INCREMENT = 1");
            return true;
        }
    }
}
