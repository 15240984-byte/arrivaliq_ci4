<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\PredictModel;
use App\Libraries\TimeMarginEngine;
use App\Libraries\RandomForestEngine;

/**
 * Controller ArrivalIQApi
 * 
 * RESTful API Endpoint untuk sistem preskriptif ArrivalIQ.
 * Menyediakan layanan komputasi preskriptif dan inferensi Random Forest
 * untuk konsumsi pihak ketiga, aplikasi mobile, frontend eksternal, atau Postman.
 */
class ArrivalIQApi extends BaseController
{
    use ResponseTrait;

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
     * GET /api/v1/status
     * Informasi status kesehatan sistem & metadata model AI.
     */
    public function status()
    {
        $primerCount = 135;
        $predictionsCount = 0;

        try {
            $primerCount      = $this->predictModel->getPrimerCount();
            $predictionsCount = $this->predictModel->getPredictionsCount();
        } catch (\Throwable $e) {
            // Fallback jika DB terkendala
        }

        return $this->respond([
            'status'  => 'success',
            'code'    => 200,
            'message' => 'ArrivalIQ RESTful API Service is operational.',
            'meta'    => [
                'system_name'         => 'ArrivalIQ Prescriptive Engine API',
                'api_version'         => '1.0.0',
                'framework'           => 'CodeIgniter ' . \CodeIgniter\CodeIgniter::CI_VERSION,
                'ml_algorithm'        => 'Random Forest Classifier (100 Decision Trees, Gain Ratio)',
                'ml_runtime_bridge'   => 'Python Subprocess IPC (python_ml/predict.py)',
                'baseline_accuracy'   => '78.48% (Altair AI Studio Baseline)',
                'dominant_feature'    => 'Durasi Perjalanan (Ablation Score: 31.52%)',
                'primer_dataset_size' => $primerCount,
                'total_predictions'   => $predictionsCount,
                'endpoints'           => [
                    'POST /api/v1/predict'       => 'Hitung estimasi risiko keterlambatan & rekomendasi preskriptif',
                    'GET  /api/v1/history'       => 'Ambil riwayat transaksi prediksi (tb_predictions)',
                    'GET  /api/v1/history/{id}'  => 'Ambil detail transaksi spesifik berdasarkan ID',
                    'DELETE /api/v1/history/{id}'=> 'Hapus satu record transaksi',
                    'GET  /api/v1/status'        => 'Status dan metadata sistem API',
                ]
            ]
        ], 200);
    }

    /**
     * POST /api/v1/predict
     * Menerima payload JSON / Form-Data dan mengeksekusi pipeline:
     * Validasi -> Auto-Estimasi Durasi -> Anomaly Check -> Time-Margin Engine -> Random Forest -> DB Save.
     */
    public function predict()
    {
        // Mendukung input JSON body atau POST Form-data
        $inputData = $this->request->getJSON(true) ?? $this->request->getPost();

        if (empty($inputData)) {
            return $this->fail([
                'status'  => 'error',
                'code'    => 400,
                'message' => 'Request body kosong. Harap kirimkan payload JSON atau x-www-form-urlencoded.',
            ], 400);
        }

        $rules = [
            'jam_berangkat' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Field jam_berangkat wajib diisi (format HH:mm, contoh 10:00).'],
            ],
            'jam_masuk' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Field jam_masuk wajib diisi (format HH:mm, contoh 11:00).'],
            ],
            'durasi' => [
                'rules'  => 'permit_empty|is_natural_no_zero',
                'errors' => ['is_natural_no_zero' => 'Field durasi harus berupa angka bulat positif (menit).'],
            ],
            'jarak' => [
                'rules'  => 'required|in_list[<2 km,2-5km,5-10 km,>15km]',
                'errors' => ['required' => 'Field jarak wajib diisi. Pilihan: <2 km, 2-5km, 5-10 km, >15km'],
            ],
            'transportasi' => [
                'rules'  => 'required|in_list[Motor,Busway,Mobil,jalan kaki]',
                'errors' => ['required' => 'Field transportasi wajib diisi. Pilihan: Motor, Busway, Mobil, jalan kaki'],
            ],
            'kemacetan' => [
                'rules'  => 'required|in_list[tidak pernah,jarang,sering,sangat sering]',
                'errors' => ['required' => 'Field kemacetan wajib diisi. Pilihan: tidak pernah, jarang, sering, sangat sering'],
            ],
            'mode_engine' => [
                'rules'  => 'permit_empty|in_list[mode_1,mode_2]',
                'errors' => ['in_list' => 'mode_engine harus mode_1 atau mode_2.'],
            ],
        ];

        // Jalankan validasi
        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (! $validation->run($inputData)) {
            return $this->fail([
                'status'  => 'error',
                'code'    => 422,
                'message' => 'Validasi input gagal.',
                'errors'  => $validation->getErrors(),
            ], 422);
        }

        $jamBerangkat = (string) ($inputData['jam_berangkat'] ?? '');
        $jamMasuk     = (string) ($inputData['jam_masuk'] ?? '');
        $durasiRaw    = $inputData['durasi'] ?? null;
        $jarak        = (string) ($inputData['jarak'] ?? '');
        $transportasi = (string) ($inputData['transportasi'] ?? '');
        $kemacetan    = (string) ($inputData['kemacetan'] ?? '');
        $modeEngine   = (string) ($inputData['mode_engine'] ?? 'mode_1');

        $combinedData = [];
        if ($modeEngine === 'mode_2') {
            $combinedData = $this->predictModel->getCombinedDataForMode2();
        }

        // 1. Auto-Estimasi Durasi jika field kosong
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

        // 2. Deteksi Anomali / Batas Kelayakan Fisik Perjalanan
        $anomalyCheck = $this->rfEngine->detectAnomaly($jarak, $transportasi, $durasi, $kemacetan);
        $isValidSample = $anomalyCheck['is_valid_sample'];
        $anomalyReason = $anomalyCheck['reason'];

        // 3. Eksekusi Time-Margin Engine
        $inputDurasiAnomali = null;
        if ($anomalyCheck['is_anomaly']) {
            $inputDurasiAnomali = $durasi;
            $realisticEst = $this->rfEngine->estimateDuration($jarak, $transportasi, $kemacetan, $combinedData);
            $timeCalc = $this->timeEngine->calculate($jamBerangkat, $jamMasuk, $realisticEst['durasi_menit']);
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

        $statusKelayakan = $isValidSample === 1
            ? 'LAYAK'
            : (!empty($anomalyCheck['is_anomaly']) && $jadwalTerbalik
                ? 'TIDAK LAYAK (ANOMALI FISIK + JADWAL TERBALIK)'
                : ($jadwalTerbalik ? 'TIDAK LAYAK (JADWAL TERBALIK)' : 'TIDAK LAYAK (ANOMALI FISIK)'));

        // 4. Eksekusi Model Random Forest (via Python Bridge / Native Ensemble)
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

        // 5. Simpan transaksi ke tb_predictions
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

        $insertedId = 0;
        try {
            $insertedId = (int) $this->predictModel->insert($insertData, true);
        } catch (\Throwable $e) {
            log_message('error', 'API Save Error: ' . $e->getMessage());
        }

        // Susun payload respons JSON profesional
        $responsePayload = [
            'status'  => 'success',
            'code'    => 200,
            'message' => 'Perhitungan prediksi dan analisis preskriptif berhasil dieksekusi.',
            'data'    => [
                'transaction_id'    => $insertedId,
                'created_at'        => $insertData['created_at'],
                'mode_engine'       => $modeEngine,
                'mode_label'        => $rfResult['mode_label'] ?? $modeEngine,
                'input_parameters'  => [
                    'jam_berangkat'         => $jamBerangkat,
                    'jam_masuk'             => $jamMasuk,
                    'durasi_input'          => $durasiRaw,
                    'durasi_digunakan_menit'=> $timeCalc['durasi_menit'],
                    'durasi_kategori'       => $durasiKategori,
                    'is_durasi_estimated'   => $isDurasiEstimated,
                    'jarak'                 => $jarak,
                    'transportasi'          => $transportasi,
                    'kemacetan'             => $kemacetan,
                ],
                'time_margin_engine' => [
                    'waktu_tiba'                => $timeCalc['waktu_tiba'],
                    'jam_masuk_kuliah'          => $timeCalc['jam_masuk'],
                    'selisih_menit'             => $timeCalc['selisih_menit'],
                    'menit_terlambat'           => $timeCalc['menit_terlambat'],
                    'status_keterlambatan'      => $statusKeterlambatan,
                    'is_late'                   => $timeCalc['is_late'],
                    'batas_berangkat_maksimal'  => $timeCalc['batas_berangkat'],
                    'rekomendasi_berangkat_aman'=> $timeCalc['batas_aman'],
                    'preskripsi_tindakan'       => $timeCalc['rekomendasi']['tindakan'] ?? '',
                    'ringkasan_jadwal'          => $timeCalc['rekomendasi']['ringkasan'] ?? '',
                ],
                'random_forest_classification' => [
                    'predicted_class'     => $rfResult['predicted_class'] ?? 'N/A',
                    'confidence_percent'  => $rfResult['confidence'] ?? 0.0,
                    'total_trees'         => $rfResult['total_trees'] ?? 100,
                    'probabilities'       => $rfResult['probabilities'] ?? [],
                    'tree_votes'          => $rfResult['votes'] ?? [],
                    'dominant_feature'    => 'Durasi Perjalanan (31.52% Ablation Contribution)',
                    'runtime_engine'      => $rfResult['runtime_engine'] ?? 'native_php',
                ],
                'plausibility_validation' => [
                    'is_anomaly'          => $anomalyCheck['is_anomaly'],
                    'is_valid_sample'     => $isValidSample,
                    'jadwal_terbalik'     => $jadwalTerbalik,
                    'status_kelayakan'    => $statusKelayakan,
                    'severity'            => $anomalyCheck['severity'] ?? 'Normal',
                    'anomaly_reason'      => $anomalyReason,
                    'poisoning_risk'      => $anomalyCheck['poisoning_risk'] ?? 'Nihil',
                    'input_durasi_anomali'=> $inputDurasiAnomali,
                ],
            ]
        ];

        return $this->respond($responsePayload, 200);
    }

    /**
     * GET /api/v1/history
     * Mengambil daftar riwayat transaksi prediksi dari tb_predictions.
     */
    public function history()
    {
        $limit = (int) ($this->request->getGet('limit') ?? 20);
        $limit = max(1, min(100, $limit));

        try {
            $rows = $this->predictModel->getRecentHistory($limit);
            return $this->respond([
                'status'  => 'success',
                'code'    => 200,
                'count'   => count($rows),
                'limit'   => $limit,
                'data'    => $rows,
            ], 200);
        } catch (\Throwable $e) {
            return $this->failServerError('Gagal mengambil data histori: ' . $e->getMessage());
        }
    }

    /**
     * GET /api/v1/history/{id}
     * Mengambil detail satu data transaksi berdasarkan ID.
     */
    public function show($id = null)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return $this->failNotFound('ID transaksi tidak valid.');
        }

        $row = $this->predictModel->getPredictionById($id);
        if (! $row) {
            return $this->failNotFound("Transaksi dengan ID #{$id} tidak ditemukan.");
        }

        return $this->respond([
            'status' => 'success',
            'code'   => 200,
            'data'   => $row,
        ], 200);
    }

    /**
     * DELETE /api/v1/history/{id}
     * Menghapus record transaksi dari tb_predictions.
     */
    public function delete($id = null)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return $this->failNotFound('ID transaksi tidak valid.');
        }

        $row = $this->predictModel->getPredictionById($id);
        if (! $row) {
            return $this->failNotFound("Transaksi dengan ID #{$id} tidak ditemukan.");
        }

        try {
            $this->predictModel->deletePrediction($id);
            return $this->respondDeleted([
                'status'  => 'success',
                'code'    => 200,
                'message' => "Transaksi #{$id} berhasil dihapus dari database.",
            ]);
        } catch (\Throwable $e) {
            return $this->failServerError('Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}
