<?= $this->extend('arrivaliq/layout') ?>

<?= $this->section('content') ?>
<?php
    /**
     * Variabel berikut dikirim oleh ArrivalIQ::predict() saat merender view.
     * @var array      $timeCalc
     * @var array      $rfResult
     * @var array      $anomalyCheck
     * @var bool       $isDurasiEstimated
     * @var int|null   $inputDurasiAnomali
     * @var int|null   $recordId
     * @var string     $modeEngine
     * @var string     $durasiKategori
     * @var string     $durasi
     * @var string     $jarak
     * @var string     $transportasi
     * @var string     $kemacetan
     * @var bool       $batasTerlewat
     */
    $isLate = $timeCalc['is_late'];
    $isMode2 = (($modeEngine ?? 'mode_1') === 'mode_2');
    $isAnomaly = !empty($anomalyCheck['is_anomaly']);
    $isJadwalTerbalik = !empty($anomalyCheck['schedule_invalid']) || !empty($timeCalc['jadwal_terbalik']);
    $rawInputDurasi = $inputDurasiAnomali ?? $durasi;
?>

<!-- Action Navigation Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 anim-fade-in">
    <div>
        <a href="<?= base_url('arrivaliq') ?>" class="btn-academic-outline">
            <i class="bi bi-arrow-left"></i> Form Prediksi
        </a>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <?php if ($isMode2): ?>
            <span class="status-badge-clear" style="background:#0284C7; color:#FFFFFF; border:1px solid #0369A1;">
                <i class="bi bi-cpu-fill"></i> MODE 2: DYNAMIC (<?= esc($rfResult['sample_count'] ?? 135) ?> SAMPEL)
            </span>
        <?php else: ?>
            <span class="status-badge-clear badge-green-clear">
                <i class="bi bi-database"></i> MODE 1: BASELINE (135 SAMPEL &bull; 78.48%)
            </span>
        <?php endif; ?>

        <button onclick="window.print()" class="btn-academic-outline">
            <i class="bi bi-printer"></i> Cetak Ringkasan
        </button>

        <?php if (!empty($recordId) && $recordId > 0): ?>
            <a href="<?= base_url('arrivaliq/delete/' . $recordId) ?>" 
               class="btn-action-delete"
               onclick="return confirm('Apakah Anda yakin ingin menghapus data transaksi #<?= esc($recordId) ?> ini dari database?')"
               title="Hapus data transaksi ini">
                <i class="bi bi-trash-fill"></i> Hapus
            </a>
        <?php endif; ?>

        <a href="<?= base_url('arrivaliq') ?>" class="btn-academic-primary py-2 px-3" style="width: auto;">
            <i class="bi bi-plus-circle" style="color:var(--gold-primary)"></i> Prediksi Baru
        </a>
    </div>
</div>

<?php if ($isJadwalTerbalik): ?>
<div class="p-3 mb-4 rounded-3 anim-fade-in" style="background: #FEF3C7; border: 1.5px solid #F59E0B;">
    <div class="d-flex align-items-start gap-3">
        <i class="bi bi-shield-exclamation fs-4" style="color: #B45309;"></i>
        <div>
            <div class="fw-bold" style="color: #92400E;">Data Tidak Layak Latih: Jadwal Tidak Konsisten</div>
            <div class="small fw-medium" style="color: #78350F;">
                <?= esc($anomalyCheck['schedule_reason'] ?? "Jadwal tidak konsisten: jam berangkat {$timeCalc['jam_berangkat']} setelah/sama dengan jam kuliah {$timeCalc['jam_masuk']}.") ?>
            </div>
            <div class="small mt-1" style="color: #78350F;">
                <span class="mono">is_valid_sample = 0</span> &middot; transaksi tetap disimpan untuk audit &middot;
                dikecualikan dari Mode 2 / Dynamic Learning.
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 1. HERO VERDICT CARD (HIJAU: AMAN / KUNING: TERLAMBAT / MERAH: ANOMALI) -->
<!-- ========================================================================= -->
<?php if ($isAnomaly): ?>
    <!-- KONDISI: ANOMALI DATA TERDETEKSI (KOTAK MERAH TEGAS) -->
    <div class="result-hero-card result-hero-red mb-4 anim-fade-in">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="status-badge-clear" style="background:#7F1D1D; color:#FFFFFF; border:1px solid #991B1B;">
                        <i class="bi bi-shield-slash-fill me-1"></i> ANOMALI FISIK TERDETEKSI
                    </span>
                    <span class="mono small fw-semibold text-white-50">&bull; Sampel Ditolak dari Dynamic Learning</span>
                </div>
                <h3 class="fw-bold mb-2 text-white">
                    Input Durasi (<?= esc($rawInputDurasi) ?> Menit) Tidak Realistis
                </h3>
                <p class="small mb-3 text-white-50 fw-medium">
                    <?= esc($anomalyCheck['reason']) ?>
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="status-badge-clear" style="background:rgba(255,255,255,0.2); color:#FFFFFF; border:1px solid rgba(255,255,255,0.3);">
                        Status: Outlier Ditolak
                    </span>
                    <span class="status-badge-clear" style="background:rgba(255,255,255,0.2); color:#FFFFFF; border:1px solid rgba(255,255,255,0.3);">
                        Zero Poisoning: Data Pelatihan Aman
                    </span>
                    <span class="status-badge-clear" style="background:rgba(255,255,255,0.2); color:#FFFFFF; border:1px solid rgba(255,255,255,0.3);">
                        Koreksi AI: ~<?= esc($timeCalc['durasi_menit']) ?> Menit
                    </span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end border-start-lg ps-lg-4" style="border-color: rgba(255,255,255,0.2) !important;">
                <div class="small mono text-uppercase fw-bold text-white-50">Estimasi Tiba Riil AI</div>
                <div class="display-5 fw-bold mono text-white">
                    <?= esc($timeCalc['waktu_tiba']) ?>
                </div>
                <div class="small mt-1 text-white-50">
                    Durasi Koreksi: <strong class="text-white">~<?= esc($timeCalc['durasi_menit']) ?> Menit</strong>
                </div>
                <div class="small text-white-50">
                    Target Masuk: <strong class="text-white"><?= esc($timeCalc['jam_masuk']) ?></strong>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- KONDISI: DATA NORMAL -->
    <?php if (!empty($isDurasiEstimated)): ?>
        <div class="p-3 mb-3 rounded-3 d-flex align-items-center gap-3 anim-fade-in" style="background: var(--gold-subtle); border: 1.5px solid var(--gold-border);">
            <i class="bi bi-magic fs-3" style="color: var(--gold-primary);"></i>
            <div>
                <div class="fw-bold small" style="color: #92400E;">
                    Durasi Perjalanan Diestimasi Otomatis oleh Model AI
                </div>
                <div class="small fw-medium" style="font-size: 0.82rem; color: #78350F;">
                    Karena input durasi dikosongkan, AI menaksir waktu tempuh sebesar 
                    <strong><?= esc($timeCalc['durasi_menit']) ?> Menit</strong> (Kategori: <strong><?= esc($durasiKategori) ?></strong>) 
                    berdasarkan jarak (<strong><?= esc($jarak) ?></strong>), kendaraan (<strong><?= esc($transportasi) ?></strong>), dan kemacetan (<strong><?= esc($kemacetan) ?></strong>).
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- TEPAT WAKTU (HIJAU) vs TERLAMBAT (KUNING WARNING) -->
    <div class="result-hero-card <?= $isLate ? 'result-hero-yellow' : 'result-hero-green' ?> mb-4 anim-fade-in">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="status-badge-clear" style="background: rgba(0,0,0,0.25); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.3);">
                        <i class="bi <?= $isLate ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill' ?> me-1"></i>
                        <?= esc($timeCalc['badge_text']) ?>
                    </span>
                    <span class="mono small fw-semibold text-white-50">&bull; Verifikasi Linimasa Perjalanan</span>
                </div>
                <h3 class="fw-bold mb-2 text-white">
                    <?php if ($isLate): ?>
                        Terlambat <?= esc($timeCalc['menit_terlambat']) ?> Menit dari Jadwal Perkuliahan
                    <?php else: ?>
                        Tepat Waktu &bull; Memiliki Cadangan Waktu +<?= esc($timeCalc['selisih_menit']) ?> Menit
                    <?php endif; ?>
                </h3>
                <p class="small mb-0 text-white-50 fw-medium">
                    <?= esc($timeCalc['rekomendasi']['ringkasan']) ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end border-start-lg ps-lg-4" style="border-color: rgba(255,255,255,0.2) !important;">
                <div class="small mono text-uppercase fw-bold text-white-50">Estimasi Tiba di Lokasi</div>
                <div class="display-5 fw-bold mono text-white">
                    <?= esc($timeCalc['waktu_tiba']) ?>
                </div>
                <div class="small mt-1 text-white-50">
                    Jadwal Kuliah: <strong class="text-white"><?= esc($timeCalc['jam_masuk']) ?></strong>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- ======================================================== -->
    <!-- KOLOM KIRI: PRESKRIPSI JAM BERANGKAT & MATRIKS KALKULASI -->
    <!-- ======================================================== -->
    <div class="col-lg-7">
        
        <!-- Card 1: Rekomendasi Jam Keberangkatan Preskriptif -->
        <div class="research-card mb-4 anim-fade-in anim-delay-1" style="border-top: 3px solid var(--navy-deep);">
            <div class="research-card-header">
                <h3 class="title">
                    <i class="bi bi-sign-turn-right-fill" style="color:var(--navy-surface);"></i>
                    Rekomendasi Waktu Keberangkatan Preskriptif
                </h3>
                <span class="status-badge-clear" style="background:var(--gold-primary); color:#0B192C; font-weight:800;">
                    AKSI NYATA
                </span>
            </div>
            <div class="research-card-body p-4">
                <!-- Two Big Clocks Box -->
                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1.5px solid var(--border-card);">
                    <div class="row g-3 text-center">
                        <div class="col-sm-6 border-end" style="border-color: var(--border-card) !important;">
                            <div class="small mono text-uppercase fw-bold" style="font-size: 0.74rem; color: var(--text-muted);">Batas Berangkat Maksimal</div>
                            <div class="h2 fw-bold mono mb-0 mt-1" style="color: var(--status-red) !important;">
                                <?= esc($timeCalc['batas_berangkat']) ?>
                            </div>
                            <div class="form-hint-dark">
                                <?= $isAnomaly ? 'Dihitung dari durasi realistis AI.' : 'Waktu paling akhir agar tidak terlambat.' ?>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small mono text-uppercase fw-bold" style="font-size: 0.74rem; color: var(--text-muted);">Rekomendasi Berangkat Aman</div>
                            <div class="h2 fw-bold mono mb-0 mt-1" style="color: var(--status-green) !important;">
                                <?= esc($timeCalc['batas_aman']) ?>
                            </div>
                            <div class="form-hint-dark">Menyertakan buffer mitigasi kemacetan 10 menit.</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="small fw-bold text-uppercase mono mb-1" style="color: var(--text-heading);">Instruksi Tindakan Mahasiswa:</div>
                    <p class="small mb-0 fw-medium" style="color: var(--text-body);">
                        <?php if ($isAnomaly): ?>
                            <strong style="color:var(--status-red);">Peringatan:</strong> Jangan mengandalkan durasi <?= esc($rawInputDurasi) ?> menit. 
                            Untuk tiba sebelum pukul <strong><?= esc($timeCalc['jam_masuk']) ?></strong>, 
                            batas maksimal berangkat adalah pukul <strong><?= esc($timeCalc['batas_berangkat']) ?></strong> 
                            (disarankan berangkat pukul <strong><?= esc($timeCalc['batas_aman']) ?></strong>).
                        <?php else: ?>
                            <?= esc($timeCalc['rekomendasi']['tindakan']) ?>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="p-3 rounded-3" style="background: #F8FAFC; border: 1px solid var(--border-card);">
                    <div class="small fw-bold mb-1" style="color: var(--text-heading);">
                        <i class="bi bi-shield-check me-1 text-primary"></i> Catatan Rute &amp; Transportasi:
                    </div>
                    <ul class="small mb-0 ps-3 fw-medium" style="color: var(--text-body);">
                        <li>
                            Moda <strong><?= esc($transportasi) ?></strong> pada kondisi lalu lintas <strong><?= esc($kemacetan) ?></strong> 
                            memiliki risiko lonjakan waktu tempuh pada jam sibuk.
                        </li>
                        <li>
                            Jarak tempuh <strong><?= esc($jarak) ?></strong> dengan durasi <?= $isAnomaly ? 'koreksi riil' : (!empty($isDurasiEstimated) ? 'estimasi cerdas AI' : 'yang diinput') ?> <strong><?= esc($timeCalc['durasi_menit']) ?> menit</strong>.
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Card 2: Matriks Kalkulasi Time-Margin -->
        <div class="research-card anim-fade-in anim-delay-2">
            <div class="research-card-header">
                <h3 class="title">
                    <i class="bi bi-calculator-fill" style="color:var(--navy-surface);"></i>
                    Matriks Kalkulasi Time-Margin Engine
                </h3>
                <span class="status-badge-clear" style="background:#F1F5F9; color:var(--text-heading); border:1px solid #CBD5E1;">
                    LOGIKA MATEMATIKA
                </span>
            </div>
            <div class="research-card-body p-0">
                <div class="table-responsive">
                    <table class="table research-table mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 45%;">Jam Keberangkatan (Input)</th>
                                <td class="mono fw-bold"><?= esc($timeCalc['jam_berangkat']) ?></td>
                            </tr>
                            <tr>
                                <th>Durasi Perjalanan</th>
                                <td class="mono fw-bold">
                                    <?php if ($isAnomaly): ?>
                                        <span class="text-decoration-line-through text-muted"><?= esc($rawInputDurasi) ?> Menit</span>
                                        <span class="status-badge-clear badge-red-clear ms-1" style="font-size:0.65rem;">Anomali</span>
                                        <div class="small fw-bold mt-1 text-primary">
                                            &rarr; Dikoreksi AI: <?= esc($timeCalc['durasi_menit']) ?> Menit
                                        </div>
                                    <?php elseif (!empty($isDurasiEstimated)): ?>
                                        <?= esc($timeCalc['durasi_menit']) ?> Menit
                                        <span class="status-badge-clear badge-warning-clear ms-1" style="font-size:0.65rem;">Estimasi AI</span>
                                    <?php else: ?>
                                        <?= esc($timeCalc['durasi_menit']) ?> Menit
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Estimasi Tiba (Berangkat + Durasi)</th>
                                <td class="mono fw-bold" style="font-size: 1.05rem; color: <?= $timeCalc['is_late'] ? 'var(--status-red)' : 'var(--status-green)' ?>;">
                                    <?= esc($timeCalc['waktu_tiba']) ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Jadwal Masuk Kuliah (Target)</th>
                                <td class="mono fw-bold"><?= esc($timeCalc['jam_masuk']) ?></td>
                            </tr>
                            <tr>
                                <th>Selisih Waktu Riil (Status Margin)</th>
                                <td class="mono">
                                    <?php if ($timeCalc['is_late']): ?>
                                        <span class="status-badge-clear badge-red-clear">
                                            -<?= esc($timeCalc['menit_terlambat']) ?> Menit (Terlambat)
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge-clear badge-green-clear">
                                            +<?= esc($timeCalc['selisih_menit']) ?> Menit (Buffer Aman)
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Status Sampel Pelatihan (Mode 2)</th>
                                <td>
                                    <?php if ($isAnomaly): ?>
                                        <span class="status-badge-clear badge-red-clear">
                                            TIDAK LAYAK (Outlier Dikeluarkan dari Pelatihan)
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge-clear badge-green-clear">
                                            LAYAK (Sampel Sah untuk Dynamic Learning)
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- KOLOM KANAN: MACHINE LEARNING RANDOM FOREST & ABLATION   -->
    <!-- ======================================================== -->
    <div class="col-lg-5">
        
        <!-- Card 3: Klasifikasi Random Forest (Voting 100 Trees Animasi) -->
        <div class="research-card mb-4 anim-fade-in anim-delay-1" style="border-top: 3px solid var(--gold-primary);">
            <div class="research-card-header">
                <h3 class="title">
                    <i class="bi bi-cpu-fill" style="color:var(--navy-surface);"></i>
                    Klasifikasi Random Forest
                </h3>
                <span class="status-badge-clear badge-green-clear">100 TREES</span>
            </div>
            <div class="research-card-body p-4">
                <div class="text-center py-3 mb-3 rounded-3" style="background: #F8FAFC; border: 1.5px solid var(--border-card);">
                    <div class="small mono text-uppercase fw-bold" style="font-size: 0.74rem; color: var(--text-muted);">Prediksi Frekuensi Keterlambatan</div>
                    <div class="h2 fw-bold mb-1 mt-1 mono" style="color: var(--navy-deep);">
                        <?= esc($rfResult['predicted_class']) ?>
                    </div>
                    <div class="small mb-2 fw-semibold" style="color: var(--text-body);">
                        Tingkat Keyakinan (Confidence): <strong style="color: #0284C7;"><?= esc($rfResult['confidence']) ?>%</strong>
                    </div>
                    <span class="status-badge-clear" style="background:#F1F5F9; color:var(--text-heading); border:1px solid #CBD5E1;">
                        <?= esc($rfResult['mode_label']) ?>
                    </span>
                </div>

                <div class="small fw-bold text-uppercase mono mb-3" style="color: var(--text-heading);">
                    Distribusi Voting 100 Decision Trees:
                </div>

                <?php 
                    $colorMap = [
                        'tidak pernah'      => '#15803D',
                        '1-2 kali'          => '#0284C7',
                        '3-5 kali'          => '#FFB200',
                        'Lebih dari 5 kali' => '#DC2626',
                    ];
                ?>

                <?php foreach ($rfResult['probabilities'] as $label => $prob): ?>
                    <?php 
                        $cColor = $colorMap[$label] ?? '#64748B';
                        $votesCount = $rfResult['votes'][$label] ?? 0;
                        $isWinner = ($label === $rfResult['predicted_class']);
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span class="<?= $isWinner ? 'fw-bold' : 'fw-medium' ?>" style="color: <?= $isWinner ? 'var(--text-heading)' : 'var(--text-body)' ?>;">
                                <?= esc($label) ?>
                                <?php if ($isWinner): ?>
                                    <span class="status-badge-clear badge-green-clear ms-1" style="font-size: 0.62rem; padding: 2px 6px;">Terpilih</span>
                                <?php endif; ?>
                            </span>
                            <span class="mono fw-bold" style="color: var(--text-heading);"><?= esc($votesCount) ?> Trees (<?= esc($prob) ?>%)</span>
                        </div>
                        <div style="height: 10px; background: #E2E8F0; border-radius: 5px; overflow: hidden;">
                            <div class="animated-progress-bar" data-width="<?= esc($prob) ?>" 
                                 style="width: 0%; height: 100%; background: <?= $cColor ?>; border-radius: 5px;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Card 4: Ablation Study & Feature Importance (Bar Animasi) -->
        <div class="research-card anim-fade-in anim-delay-2">
            <div class="research-card-header">
                <h3 class="title">
                    <i class="bi bi-bar-chart-steps" style="color:var(--navy-surface);"></i>
                    Ablation Study: Dominansi Fitur
                </h3>
            </div>
            <div class="research-card-body p-4">
                <p class="small mb-3 fw-medium" style="color: var(--text-body);">
                    Studi ablasi membuktikan bahwa variabel <strong>'Durasi Perjalanan'</strong> adalah faktor penentu paling dominan terhadap hasil prediksi.
                </p>

                <!-- Durasi Perjalanan: 31.52% -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-bold" style="color: var(--text-heading);">
                            <i class="bi bi-star-fill me-1" style="color:var(--gold-primary)"></i> Durasi Perjalanan (Dominan)
                        </span>
                        <span class="mono fw-bold" style="color:var(--status-red);">31.52%</span>
                    </div>
                    <div style="height: 10px; background: #E2E8F0; border-radius: 5px; overflow: hidden;">
                        <div class="animated-progress-bar" data-width="31.52" 
                             style="width: 0%; height: 100%; background: linear-gradient(90deg, #EA580C, var(--status-red)); border-radius: 5px;"></div>
                    </div>
                </div>

                <!-- Frekuensi Kemacetan: 24.18% -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold" style="color: var(--text-body);">Frekuensi Kemacetan Rute</span>
                        <span class="mono fw-bold" style="color: var(--text-heading);">24.18%</span>
                    </div>
                    <div style="height: 8px; background: #E2E8F0; border-radius: 4px; overflow: hidden;">
                        <div class="animated-progress-bar" data-width="24.18" 
                             style="width: 0%; height: 100%; background: #D97706; border-radius: 4px;"></div>
                    </div>
                </div>

                <!-- Jarak: 18.65% -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold" style="color: var(--text-body);">Jarak ke Tempat Tujuan</span>
                        <span class="mono fw-bold" style="color: var(--text-heading);">18.65%</span>
                    </div>
                    <div style="height: 8px; background: #E2E8F0; border-radius: 4px; overflow: hidden;">
                        <div class="animated-progress-bar" data-width="18.65" 
                             style="width: 0%; height: 100%; background: #0284C7; border-radius: 4px;"></div>
                    </div>
                </div>

                <!-- Moda Transportasi: 15.30% -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold" style="color: var(--text-body);">Moda Transportasi Digunakan</span>
                        <span class="mono fw-bold" style="color: var(--text-heading);">15.30%</span>
                    </div>
                    <div style="height: 8px; background: #E2E8F0; border-radius: 4px; overflow: hidden;">
                        <div class="animated-progress-bar" data-width="15.30" 
                             style="width: 0%; height: 100%; background: #64748B; border-radius: 4px;"></div>
                    </div>
                </div>

                <div class="mt-3 pt-2 border-top small" style="border-color: var(--border-card) !important; color: var(--text-muted);">
                    <i class="bi bi-info-circle-fill me-1 text-primary"></i> Durasi dianalisis: <strong style="color: var(--text-heading);"><?= esc($timeCalc['durasi_menit']) ?> menit</strong> 
                    (Kategori: <span class="mono fw-bold" style="color: var(--text-heading);"><?= esc($durasiKategori) ?></span>)
                    <?php if ($isAnomaly): ?>
                        <span class="text-danger fw-bold">&bull; Koreksi Anomali</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php if (!empty($batasTerlewat)): ?>
<div class="modal fade" id="modalBatasTerlewat" tabindex="-1" aria-labelledby="modalBatasTerlewatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="background: #FEF3C7; border-bottom: 1px solid #FDE68A;">
                <h5 class="modal-title" id="modalBatasTerlewatLabel" style="color: #92400E;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Batas Keberangkatan Terlewat
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Batas keberangkatan sudah terlewat; pertimbangkan moda lebih cepat atau hubungi dosen.</p>
                <div class="small" style="color: var(--text-muted);">
                    Jam berangkat: <strong><?= esc($timeCalc['jam_berangkat']) ?></strong> &middot;
                    Jam kuliah: <strong><?= esc($timeCalc['jam_masuk']) ?></strong><br>
                    Estimasi tiba: <strong><?= esc($timeCalc['waktu_tiba']) ?></strong> &middot;
                    Batas maksimal berangkat: <strong><?= esc($timeCalc['batas_berangkat']) ?></strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="<?= base_url('arrivaliq') ?>" class="btn btn-primary">Prediksi Ulang</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Buttery-smooth animation: bars grow from left to right on page load
        setTimeout(function () {
            const bars = document.querySelectorAll('.animated-progress-bar');
            bars.forEach(function (bar) {
                const targetWidth = bar.getAttribute('data-width');
                if (targetWidth) {
                    bar.style.transition = 'width 1.1s cubic-bezier(0.16, 1, 0.3, 1)';
                    bar.style.width = targetWidth + '%';
                }
            });
        }, 120);

        <?php if (!empty($batasTerlewat)): ?>
        const modalBatasEl = document.getElementById('modalBatasTerlewat');
        if (modalBatasEl && window.bootstrap) {
            new bootstrap.Modal(modalBatasEl).show();
        }
        <?php endif; ?>
    });
</script>
<?= $this->endSection() ?>