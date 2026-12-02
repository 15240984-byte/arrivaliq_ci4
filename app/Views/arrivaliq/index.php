<?= $this->extend('arrivaliq/layout') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <!-- ======================================================== -->
    <!-- KOLOM UTAMA (KIRI): LINIMASA RISET & FORM INPUT          -->
    <!-- ======================================================== -->
    <div class="col-lg-7">
        
        <!-- Live Transit Timeline HUD (Modern 3D Card - Clean, Anti-Slop) -->
        <div class="card-3d-modern mb-4 anim-fade-in p-4" style="border-top: 3px solid var(--navy-deep);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: #0B192C; display: flex; align-items: center; justify-content: center; color: var(--gold-primary);">
                        <i class="bi bi-geo-alt-fill" style="font-size: 0.85rem;"></i>
                    </div>
                    <span class="mono fw-bold" style="font-size: 0.82rem; letter-spacing: 0.5px; color: var(--navy-surface);">
                        LINIMASA ESTIMASI PERJALANAN
                    </span>
                </div>
                <span id="previewBadge" class="status-badge-clear" style="background: #F1F5F9; color: var(--text-muted); border: 1px solid #CBD5E1;">
                    Menunggu Input
                </span>
            </div>

            <!-- Visual Route Timeline Track (Node A -> Node B) -->
            <div class="position-relative my-4 px-2">
                <!-- Background Track Line -->
                <div id="timelineTrack" style="position: absolute; top: 22px; left: 34px; right: 34px; height: 6px; background: #E2E8F0; border-radius: 4px; z-index: 1;">
                    <div id="timelineProgress" style="width: 100%; height: 100%; background: linear-gradient(90deg, #1E3E62, #15803D); border-radius: 4px; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center position-relative" style="z-index: 2;">
                    <!-- Node A: Keberangkatan -->
                    <div class="text-start">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle" 
                             style="width: 44px; height: 44px; background: #FFFFFF; border: 3px solid var(--navy-deep); color: var(--navy-deep); box-shadow: 0 4px 10px rgba(11, 25, 44, 0.12);">
                            <i class="bi bi-house-door-fill fs-5"></i>
                        </div>
                        <div class="mt-2">
                            <div class="small fw-bold text-uppercase" style="font-size: 0.72rem; color: var(--text-muted);">Keberangkatan</div>
                            <div class="mono fw-bold fs-5" id="timelineBerangkat" style="color:var(--text-heading);">--:--</div>
                        </div>
                    </div>

                    <!-- Mid Node: Durasi Perjalanan -->
                    <div class="text-center px-2">
                        <div class="px-3 py-1 rounded-pill mono small fw-bold" id="timelineDurasiChip" 
                             style="background: #FFFFFF; border: 1.5px solid var(--border-card); color: var(--text-heading); font-size: 0.78rem; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);">
                            -- mnt
                        </div>
                        <div class="mt-1 fw-semibold" style="font-size: 0.74rem; color: var(--text-muted);" id="timelineModeTransport">
                            Pilih Moda &bull; Kondisi Rute
                        </div>
                    </div>

                    <!-- Node B: Target Jam Masuk Kuliah -->
                    <div class="text-end">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle" id="nodeArrivalCircle"
                             style="width: 44px; height: 44px; background: #FFFFFF; border: 3px solid #64748B; color: #64748B; box-shadow: 0 4px 10px rgba(100, 116, 139, 0.12); transition: all 0.3s ease;">
                            <i class="bi bi-mortarboard-fill fs-5"></i>
                        </div>
                        <div class="mt-2">
                            <div class="small fw-bold text-uppercase" style="font-size: 0.72rem; color: var(--text-muted);">Jadwal Kuliah</div>
                            <div class="mono fw-bold fs-5" id="timelineMasuk" style="color:var(--text-heading);">--:--</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern 3D Margin Status Deck -->
            <div class="p-3 rounded-3 d-flex justify-content-between align-items-center flex-wrap gap-2" id="marginSummaryBox"
                 style="background: #F8FAFC; border: 1.5px solid #E2E8F0; transition: all 0.3s ease;">
                <div>
                    <div class="small fw-bold text-uppercase" style="color:var(--text-muted); font-size: 0.75rem;">Estimasi Waktu Tiba:</div>
                    <div class="mono fw-bold fs-4" id="previewTiba" style="color:var(--text-heading);">--:--</div>
                </div>
                <div class="text-end">
                    <div class="small fw-bold text-uppercase" style="color:var(--text-muted); font-size: 0.75rem;">Status Cadangan Waktu:</div>
                    <div class="mono fw-bold fs-5" id="previewMargin" style="color:var(--text-muted); font-size: 0.95rem;">
                        Belum Diatur
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Input Parameter Card -->
        <div class="research-card anim-fade-in anim-delay-1">
            <div class="research-card-header">
                <h3 class="title">
                    <i class="bi bi-sliders2" style="color:var(--navy-surface) !important;"></i>
                    Parameter Perjalanan
                </h3>
                <span class="status-badge-clear badge-green-clear" style="font-size:0.7rem;">
                    INPUT FORM
                </span>
            </div>
            <div class="research-card-body p-4">

                <!-- Client-Side Animated Error Banner -->
                <div id="clientErrorAlert" class="alert alert-danger py-3 px-3 small d-none mb-4 anim-fade-in" 
                     style="background:#FEE2E2; border:1.5px solid #F87171; color:#991B1B; border-radius:12px; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.15);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                        <strong class="fs-6" style="color:#991B1B;">Parameter Belum Lengkap!</strong>
                    </div>
                    <div id="clientErrorMessage" class="fw-semibold ps-4">
                        Mohon isi semua parameter yang masih kosong sebelum menghitung prediksi.
                    </div>
                </div>

                <!-- Server-Side Flash Errors -->
                <?php $errors = session()->getFlashdata('errors'); ?>
                <?php if (!empty($errors)): ?>
                    <div class="p-3 mb-4 rounded-3 anim-fade-in" style="background:#FEE2E2; border:1.5px solid #FCA5A5; color:#991B1B;">
                        <div class="fw-bold small mb-1"><i class="bi bi-x-circle-fill me-1"></i> Mohon periksa kembali input:</div>
                        <ul class="mb-0 ps-3 small fw-medium">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('arrivaliq/predict') ?>" method="POST" id="formPrediction" novalidate>
                    <?= csrf_field() ?>

                    <!-- Pilihan Mode Engine AI (Default Mode 1, Animasi Biru Muda & Garis Putih Menyebrang) -->
                    <div class="mb-4">
                        <div class="form-label-bold mb-2">
                            <span>Pilihan Mode Engine AI</span>
                            <span class="mono fw-bold" style="font-size:0.75rem; color:var(--navy-surface);">DUAL-MODE PLATFORM</span>
                        </div>
                        <div class="row g-3 align-items-stretch">
                            <!-- Mode 1 (Baseline Primer) - DEFAULT -->
                            <div class="col-sm-6 d-flex flex-column">
                                <div class="mode-selection-box h-100 <?= (old('mode_engine', 'mode_1') === 'mode_1') ? 'selected' : '' ?>" 
                                     id="box_mode1" onclick="selectEngineMode('mode_1')">
                                    <div class="mode-sweep-bar"></div>
                                    <input type="radio" name="mode_engine" id="mode1" value="mode_1" 
                                           <?= (old('mode_engine', 'mode_1') === 'mode_1') ? 'checked' : '' ?> style="position: absolute; opacity: 0; pointer-events: none;">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <span class="fw-bold" style="color:var(--text-heading); font-size: 0.92rem; line-height: 1.35;">Mode 1: Baseline Primer</span>
                                        <span class="status-badge-clear badge-green-clear flex-shrink-0" style="font-size:0.65rem;">DEFAULT</span>
                                    </div>
                                    <div class="small fw-medium mt-auto" style="font-size: 0.8rem; color:var(--text-muted); line-height: 1.45;">
                                        135 Sampel Asli &bull; Akurasi 78.48% &bull; Zero Poisoning
                                    </div>
                                </div>
                            </div>

                            <!-- Mode 2 (Dynamic Learning) -->
                            <div class="col-sm-6 d-flex flex-column">
                                <div class="mode-selection-box h-100 <?= (old('mode_engine') === 'mode_2') ? 'selected' : '' ?>" 
                                     id="box_mode2" onclick="selectEngineMode('mode_2')">
                                    <div class="mode-sweep-bar"></div>
                                    <input type="radio" name="mode_engine" id="mode2" value="mode_2" 
                                           <?= (old('mode_engine') === 'mode_2') ? 'checked' : '' ?> style="position: absolute; opacity: 0; pointer-events: none;">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <span class="fw-bold" style="color:var(--text-heading); font-size: 0.92rem; line-height: 1.35;">Mode 2: Dynamic Learning</span>
                                        <span class="status-badge-clear flex-shrink-0" style="background:#0284C7; color:#FFFFFF; border:1px solid #0369A1; font-size:0.65rem;">ADAPTIF</span>
                                    </div>
                                    <div class="small fw-medium mt-auto" style="font-size: 0.8rem; color:var(--text-muted); line-height: 1.45;">
                                        135 Primer + <?= esc($predictionsCount) ?> Riwayat Valid &bull; Deteksi Anomali
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Styled Modern Time Selectors (Default Kosong) -->
                    <?php 
                        $valBerangkat = old('jam_berangkat', '');
                        $partsB = !empty($valBerangkat) ? explode(':', $valBerangkat) : ['', ''];
                        $bHH = $partsB[0] ?? '';
                        $bMM = $partsB[1] ?? '';

                        $valMasuk = old('jam_masuk', '');
                        $partsM = !empty($valMasuk) ? explode(':', $valMasuk) : ['', ''];
                        $mHH = $partsM[0] ?? '';
                        $mMM = $partsM[1] ?? '';
                    ?>

                    <div class="row g-3 mb-3">
                        <!-- Jam Keberangkatan -->
                        <div class="col-sm-6">
                            <label class="form-label-bold">
                                <span><i class="bi bi-clock me-1 text-primary"></i> Jam Keberangkatan</span>
                            </label>
                            
                            <div class="time-box-group" id="jamBerangkatWrapper">
                                <i class="bi bi-clock-history me-2 text-primary fs-5"></i>
                                <select class="time-select-unit" id="jam_berangkat_hh" aria-label="Jam Berangkat">
                                    <option value="" <?= ($bHH === '') ? 'selected' : '' ?>>--</option>
                                    <?php for ($h = 0; $h < 24; $h++): $hh = sprintf('%02d', $h); ?>
                                        <option value="<?= $hh ?>" <?= ($bHH === $hh) ? 'selected' : '' ?>><?= $hh ?></option>
                                    <?php endfor; ?>
                                </select>
                                <span class="time-separator">:</span>
                                <select class="time-select-unit" id="jam_berangkat_mm" aria-label="Menit Berangkat">
                                    <option value="" <?= ($bMM === '') ? 'selected' : '' ?>>--</option>
                                    <?php for ($m = 0; $m < 60; $m += 5): $mm = sprintf('%02d', $m); ?>
                                        <option value="<?= $mm ?>" <?= ($bMM === $mm) ? 'selected' : '' ?>><?= $mm ?></option>
                                    <?php endfor; ?>
                                </select>
                                <span class="small fw-bold text-muted ms-auto pe-1">WIB</span>
                            </div>

                            <!-- Real Input (Synced by JS) -->
                            <input type="hidden" name="jam_berangkat" id="jam_berangkat" value="<?= esc($valBerangkat) ?>">
                            <div class="form-hint-dark">Waktu keluar dari tempat tinggal/kos.</div>
                        </div>

                        <!-- Jam Masuk Kuliah -->
                        <div class="col-sm-6">
                            <label class="form-label-bold">
                                <span><i class="bi bi-bell-fill me-1" style="color:var(--status-red);"></i> Jam Masuk Kuliah</span>
                            </label>

                            <div class="time-box-group" id="jamMasukWrapper">
                                <i class="bi bi-alarm-fill me-2 fs-5" style="color:var(--status-red);"></i>
                                <select class="time-select-unit" id="jam_masuk_hh" aria-label="Jam Masuk">
                                    <option value="" <?= ($mHH === '') ? 'selected' : '' ?>>--</option>
                                    <?php for ($h = 0; $h < 24; $h++): $hh = sprintf('%02d', $h); ?>
                                        <option value="<?= $hh ?>" <?= ($mHH === $hh) ? 'selected' : '' ?>><?= $hh ?></option>
                                    <?php endfor; ?>
                                </select>
                                <span class="time-separator">:</span>
                                <select class="time-select-unit" id="jam_masuk_mm" aria-label="Menit Masuk">
                                    <option value="" <?= ($mMM === '') ? 'selected' : '' ?>>--</option>
                                    <?php for ($m = 0; $m < 60; $m += 5): $mm = sprintf('%02d', $m); ?>
                                        <option value="<?= $mm ?>" <?= ($mMM === $mm) ? 'selected' : '' ?>><?= $mm ?></option>
                                    <?php endfor; ?>
                                </select>
                                <span class="small fw-bold text-muted ms-auto pe-1">WIB</span>
                            </div>

                            <!-- Real Input (Synced by JS) -->
                            <input type="hidden" name="jam_masuk" id="jam_masuk" value="<?= esc($valMasuk) ?>">
                            <div class="form-hint-dark">Waktu jadwal perkuliahan dimulai.</div>
                        </div>
                    </div>

                    <!-- Durasi Perjalanan (Default Kosong) -->
                    <div class="mb-3">
                        <label for="durasi" class="form-label-bold">
                            <span><i class="bi bi-stopwatch-fill me-1" style="color:var(--status-green);"></i> Durasi Tempuh (Menit)</span>
                            <span id="durasiCategoryBadge" class="status-badge-clear" style="background:#F1F5F9; color:var(--text-muted); font-size:0.7rem; border:1px solid #CBD5E1;">
                                Kategori: Otomatis
                            </span>
                        </label>
                        <input type="number" class="form-control-academic mono" id="durasi" name="durasi" min="1" max="300" 
                               value="<?= esc(old('durasi', '')) ?>" placeholder="Kosongkan jika ragu (Model AI menaksir otomatis)">
                        <div class="form-hint-dark">
                            <i class="bi bi-info-circle-fill me-1 text-primary"></i>
                            <strong>Smart AI Guess:</strong> Boleh dikosongkan. Jika kosong, sistem otomatis menghitung estimasi durasi fisik.
                        </div>
                    </div>

                    <!-- Jarak & Transportasi (Default Kosong) -->
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="jarak" class="form-label-bold">
                                <span><i class="bi bi-geo-alt me-1 text-secondary"></i> Jarak ke Tempat Tujuan</span>
                            </label>
                            <select class="form-select-academic" id="jarak" name="jarak">
                                <option value="" <?= (old('jarak', '') === '') ? 'selected' : '' ?>>-- Pilih Jarak Tempuh --</option>
                                <?php foreach ($jarakOptions as $val => $lbl): ?>
                                    <option value="<?= esc($val) ?>" <?= (old('jarak') === $val) ? 'selected' : '' ?>>
                                        <?= esc($lbl) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-sm-6">
                            <label for="transportasi" class="form-label-bold">
                                <span><i class="bi bi-scooter me-1 text-secondary"></i> Moda Transportasi</span>
                            </label>
                            <select class="form-select-academic" id="transportasi" name="transportasi">
                                <option value="" <?= (old('transportasi', '') === '') ? 'selected' : '' ?>>-- Pilih Moda Transportasi --</option>
                                <?php foreach ($transportasiOptions as $val => $lbl): ?>
                                    <option value="<?= esc($val) ?>" <?= (old('transportasi') === $val) ? 'selected' : '' ?>>
                                        <?= esc($lbl) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Kemacetan (Default Kosong) -->
                    <div class="mb-4">
                        <label for="kemacetan" class="form-label-bold">
                            <span><i class="bi bi-signpost-split-fill me-1" style="color:var(--gold-primary);"></i> Frekuensi Kemacetan Rute</span>
                        </label>
                        <select class="form-select-academic" id="kemacetan" name="kemacetan">
                            <option value="" <?= (old('kemacetan', '') === '') ? 'selected' : '' ?>>-- Pilih Frekuensi Kemacetan --</option>
                            <?php foreach ($kemacetanOptions as $val => $lbl): ?>
                                <option value="<?= esc($val) ?>" <?= (old('kemacetan') === $val) ? 'selected' : '' ?>>
                                    <?= esc($lbl) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-hint-dark">Intensitas kepadatan lalu lintas pada rute harian menuju lokasi.</div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-academic-primary py-3" id="btnSubmit">
                        <i class="bi bi-lightning-charge-fill" style="color:var(--gold-primary);"></i>
                        <span>Hitung Prediksi &amp; Rekomendasi Jam Berangkat</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- KOLOM PENDUKUNG (KANAN): SPESIFIKASI MODEL & RIWAYAT     -->
    <!-- ======================================================== -->
    <div class="col-lg-5">
        
        <!-- Spesifikasi Model AI -->
        <div class="research-card mb-4 anim-fade-in anim-delay-2" style="border-top: 3px solid var(--gold-primary);">
            <div class="research-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3 class="title mb-0 d-flex align-items-center gap-2" style="font-size: 1rem;">
                    <i class="bi bi-cpu-fill" style="color:var(--navy-surface);"></i>
                    <span>Spesifikasi Model Random Forest</span>
                </h3>
                <span class="status-badge-clear badge-green-clear flex-shrink-0">100 TREES</span>
            </div>
            <div class="research-card-body p-4">
                <p class="small mb-3 fw-medium" style="color:var(--text-body);">
                    Model klasifikasi multiclass dilatih pada data mobilitas mahasiswa dengan kriteria pembagian <strong>Gain Ratio / Entropy</strong>.
                </p>

                <!-- Feature Importance Bar -->
                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1.5px solid var(--border-card);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold" style="color:var(--text-heading);">
                            <i class="bi bi-star-fill me-1" style="color:var(--gold-primary);"></i> Durasi Perjalanan (Fitur Dominan)
                        </span>
                        <span class="mono small fw-bold" style="color:var(--status-red);">31.52%</span>
                    </div>
                    <div style="height: 8px; background: #E2E8F0; border-radius: 4px; overflow: hidden;">
                        <div style="width: 31.52%; height: 100%; background: linear-gradient(90deg, #EA580C, var(--status-red)); border-radius: 4px;"></div>
                    </div>
                    <div class="form-hint-dark mt-1">Ablation Study: Variabel penentu risiko keterlambatan terbesar.</div>
                </div>

                <!-- Spec Grid (Animasi Air Mengalir Saat Hover, Hilang Saat Unhover) -->
                <div class="d-flex flex-column gap-2 mb-3">
                    <div class="card-water-hover d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold" style="color:var(--text-body);">Akurasi Baseline Model</span>
                        <span class="mono small fw-bold" style="color:var(--navy-surface);">78.48%</span>
                    </div>
                    <div class="card-water-hover d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold" style="color:var(--text-body);">Dataset Primer (Terkunci)</span>
                        <span class="mono small fw-bold" style="color:var(--text-heading);"><?= esc($primerCount) ?> Sampel</span>
                    </div>
                    <div class="card-water-hover d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold" style="color:var(--text-body);">Histori Transaksi Dinamis</span>
                        <span class="mono small fw-bold" style="color:var(--text-heading);"><?= esc($predictionsCount) ?> Record</span>
                    </div>
                    <div class="card-water-hover d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold" style="color:var(--text-body);">Proteksi Data Pelatihan</span>
                        <span class="status-badge-clear badge-green-clear" style="font-size:0.65rem;">ZERO POISONING</span>
                    </div>
                </div>

                <!-- Time-Margin Logic Rule Box -->
                <div class="p-3 rounded-3" style="background: #F8FAFC; border: 1.5px solid var(--border-card);">
                    <div class="small fw-bold mb-1 mono" style="font-size: 0.78rem; color:var(--text-heading);">
                        <i class="bi bi-terminal-fill me-1 text-primary"></i> TIME-MARGIN ENGINE RULE:
                    </div>
                    <div class="mono small" style="font-size: 0.74rem; line-height: 1.6; color:var(--text-body);">
                        <div>&bull; Margin = Jam Masuk Kuliah - (Jam Berangkat + Durasi)</div>
                        <div>&bull; Jika Margin &lt; 0 &rarr; <span style="color:var(--status-red); font-weight:700;">Risiko Terlambat</span></div>
                        <div>&bull; Jika Margin &ge; 0 &rarr; <span style="color:var(--status-green); font-weight:700;">Potensi Tepat Waktu (Aman)</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Modal Trigger Button -->
        <div class="research-card p-3 anim-fade-in anim-delay-3">
            <button type="button" class="btn-academic-outline w-100 py-3 d-flex justify-content-between align-items-center" 
                    data-bs-toggle="modal" data-bs-target="#modalRiwayatTransaksi">
                <span class="d-flex align-items-center gap-2 fw-bold" style="color:var(--navy-deep);">
                    <i class="bi bi-clock-history fs-5" style="color:var(--gold-primary);"></i>
                    <span>Buka Riwayat Transaksi Audit</span>
                </span>
                <span class="status-badge-clear" style="background:#F1F5F9; color:var(--text-heading); border:1px solid #CBD5E1;">
                    <?= esc($predictionsCount) ?> Data
                </span>
            </button>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL RIWAYAT TRANSAKSI PREDIKSI (tb_predictions)        -->
<!-- ======================================================== -->
<div class="modal fade" id="modalRiwayatTransaksi" tabindex="-1" aria-labelledby="modalRiwayatLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modal-academic" style="border-radius: 16px; overflow: hidden; border: 1px solid var(--border-card);">
            <div class="modal-header d-flex justify-content-between align-items-center" style="background: var(--navy-deep); color: #FFFFFF;">
                <h5 class="modal-title fw-bold small text-uppercase mono mb-0 d-flex align-items-center gap-2" id="modalRiwayatLabel" style="color:#FFFFFF;">
                    <i class="bi bi-database-check" style="color:var(--gold-primary);"></i>
                    Riwayat Transaksi Prediksi (tb_predictions)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table research-table mb-0">
                        <thead>
                            <tr>
                                <th class="mono px-3">ID</th>
                                <th>Waktu Input</th>
                                <th>Mode</th>
                                <th>Kelayakan</th>
                                <th>Berangkat &rarr; Masuk</th>
                                <th>Durasi</th>
                                <th>Jarak &amp; Transportasi</th>
                                <th>Status Margin</th>
                                <th class="text-center" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentPredictions)): ?>
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2" style="opacity: 0.4;"></i>
                                        Belum ada data transaksi yang tercatat di database MySQL.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentPredictions as $row): ?>
                                    <?php 
                                        $isLate = ($row['status_keterlambatan'] === 'RISIKO TERLAMBAT!');
                                        $isMode2 = (($row['mode_engine'] ?? 'mode_1') === 'mode_2');
                                    ?>
                                    <tr>
                                        <td class="mono fw-bold px-3" style="color:var(--navy-surface);">#<?= esc($row['id']) ?></td>
                                        <td class="mono small text-muted">
                                            <?= esc(date('d/m H:i', strtotime($row['created_at'] ?? 'now'))) ?>
                                        </td>
                                        <td>
                                            <span class="status-badge-clear" style="background:#F1F5F9; color:var(--text-heading); border:1px solid #CBD5E1; font-size: 0.65rem;">
                                                <?= $isMode2 ? 'Mode 2' : 'Mode 1' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (($row['is_valid_sample'] ?? 1) == 0): ?>
                                                <span class="status-badge-clear badge-red-clear" title="<?= esc($row['anomaly_reason'] ?? 'Anomali') ?>" style="font-size: 0.65rem;">
                                                    Anomali
                                                </span>
                                            <?php else: ?>
                                                <span class="status-badge-clear badge-green-clear" style="font-size: 0.65rem;">
                                                    Sah
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="mono">
                                            <strong style="color:var(--text-heading);"><?= esc(substr($row['jam_berangkat'], 0, 5)) ?></strong> 
                                            <span class="text-muted">&rarr;</span> 
                                            <strong style="color:var(--status-red);"><?= esc(substr($row['jam_masuk'], 0, 5)) ?></strong>
                                        </td>
                                        <td class="mono fw-bold"><?= esc($row['durasi']) ?>m</td>
                                        <td>
                                            <span class="fw-semibold"><?= esc($row['transportasi']) ?></span>
                                            <span class="text-muted small">(<?= esc($row['jarak']) ?>)</span>
                                        </td>
                                        <td>
                                            <?php if ($isLate): ?>
                                                <span class="status-badge-clear badge-red-clear">
                                                    TERLAMBAT (+<?= esc($row['menit_terlambat']) ?>m)
                                                </span>
                                            <?php else: ?>
                                                <span class="status-badge-clear badge-green-clear">
                                                    AMAN
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <a href="<?= base_url('arrivaliq/hasil/' . $row['id']) ?>" 
                                               class="btn-academic-outline py-1 px-2" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('arrivaliq/delete/' . $row['id']) ?>" 
                                               class="btn-action-delete ms-1 py-1 px-2" 
                                               title="Hapus"
                                               onclick="return confirm('Hapus permanen transaksi #<?= esc($row['id']) ?>?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div>
                    <?php if (!empty($recentPredictions)): ?>
                        <a href="<?= base_url('arrivaliq/clear') ?>" 
                           class="btn-action-delete"
                           onclick="return confirm('Apakah Anda yakin ingin MENGHAPUS SEMUA riwayat transaksi dinamis?')">
                            <i class="bi bi-trash-fill me-1"></i> Kosongkan Riwayat
                        </a>
                    <?php endif; ?>
                </div>
                <div>
                    <button type="button" class="btn-academic-outline" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Global Engine Mode Selection Function
    function selectEngineMode(mode) {
        const mode1Radio = document.getElementById('mode1');
        const mode2Radio = document.getElementById('mode2');
        const box1 = document.getElementById('box_mode1');
        const box2 = document.getElementById('box_mode2');

        if (mode === 'mode_1') {
            mode1Radio.checked = true;
            box1.classList.add('selected');
            box2.classList.remove('selected');
            triggerLightSweep(box1);
        } else {
            mode2Radio.checked = true;
            box2.classList.add('selected');
            box1.classList.remove('selected');
            triggerLightSweep(box2);
        }
    }

    function triggerLightSweep(box) {
        const sweepBar = box.querySelector('.mode-sweep-bar');
        if (sweepBar) {
            sweepBar.style.animation = 'none';
            sweepBar.offsetHeight; // force reflow
            sweepBar.style.animation = 'sweepLine 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Form & Validation Elements
        const formPrediction = document.getElementById('formPrediction');
        const clientErrorAlert = document.getElementById('clientErrorAlert');
        const clientErrorMessage = document.getElementById('clientErrorMessage');

        // Real Hidden & Visible Inputs
        const jamBerangkatHidden = document.getElementById('jam_berangkat');
        const jamMasukHidden = document.getElementById('jam_masuk');
        const jamBerangkatWrapper = document.getElementById('jamBerangkatWrapper');
        const jamMasukWrapper = document.getElementById('jamMasukWrapper');

        const bHH = document.getElementById('jam_berangkat_hh');
        const bMM = document.getElementById('jam_berangkat_mm');
        const mHH = document.getElementById('jam_masuk_hh');
        const mMM = document.getElementById('jam_masuk_mm');

        const durasiInput = document.getElementById('durasi');
        const jarakSelect = document.getElementById('jarak');
        const transportasiSelect = document.getElementById('transportasi');
        const kemacetanSelect = document.getElementById('kemacetan');
        
        // Timeline HUD Elements
        const timelineBerangkat = document.getElementById('timelineBerangkat');
        const timelineMasuk = document.getElementById('timelineMasuk');
        const timelineDurasiChip = document.getElementById('timelineDurasiChip');
        const timelineModeTransport = document.getElementById('timelineModeTransport');
        const timelineProgress = document.getElementById('timelineProgress');
        const nodeArrivalCircle = document.getElementById('nodeArrivalCircle');
        const marginSummaryBox = document.getElementById('marginSummaryBox');
        
        // Summary Preview Elements
        const durasiBadge = document.getElementById('durasiCategoryBadge');
        const previewBadge = document.getElementById('previewBadge');
        const previewTiba = document.getElementById('previewTiba');
        const previewMargin = document.getElementById('previewMargin');

        // Sync Time Dropdowns to Hidden Inputs
        function syncDepartureTime() {
            if (bHH.value !== '' && bMM.value !== '') {
                jamBerangkatHidden.value = bHH.value + ':' + bMM.value;
                jamBerangkatWrapper.classList.remove('shake-error');
            } else {
                jamBerangkatHidden.value = '';
            }
            updateTimelineAndPreview();
        }

        function syncArrivalTime() {
            if (mHH.value !== '' && mMM.value !== '') {
                jamMasukHidden.value = mHH.value + ':' + mMM.value;
                jamMasukWrapper.classList.remove('shake-error');
            } else {
                jamMasukHidden.value = '';
            }
            updateTimelineAndPreview();
        }

        bHH.addEventListener('change', syncDepartureTime);
        bMM.addEventListener('change', syncDepartureTime);
        mHH.addEventListener('change', syncArrivalTime);
        mMM.addEventListener('change', syncArrivalTime);

        // Heuristics: Estimasi durasi client-side jika field dikosongkan
        function guessClientDuration() {
            const j = jarakSelect.value;
            const t = transportasiSelect.value;
            const k = kemacetanSelect.value;

            if (j === '>15km') {
                return (k === 'sangat sering' || k === 'sering') ? 65 : 45;
            } else if (j === '5-10 km') {
                return (k === 'sangat sering') ? 50 : ((k === 'sering') ? 40 : 30);
            } else if (j === '2-5km') {
                return (k === 'sangat sering') ? 35 : ((k === 'sering') ? 25 : 18);
            } else if (j === '<2 km') {
                return (t === 'jalan kaki') ? 15 : 10;
            }
            return 30; // default baseline rata-rata
        }

        function updateTimelineAndPreview() {
            const berangkat = jamBerangkatHidden.value;
            const masuk = jamMasukHidden.value;
            let durasi = parseInt(durasiInput.value, 10);
            let isEstimated = false;

            // Update label jam pada timeline
            timelineBerangkat.textContent = berangkat || '--:--';
            timelineMasuk.textContent = masuk || '--:--';

            // Update info mode transportasi pada timeline
            const selectedTrans = transportasiSelect.options[transportasiSelect.selectedIndex]?.text || '';
            const selectedMacet = kemacetanSelect.options[kemacetanSelect.selectedIndex]?.text || '';
            
            if (transportasiSelect.value && kemacetanSelect.value) {
                timelineModeTransport.textContent = transportasiSelect.options[transportasiSelect.selectedIndex].text.split('(')[0].trim() + ' · ' + kemacetanSelect.value;
            } else {
                timelineModeTransport.textContent = 'Pilih Moda · Kondisi Rute';
            }

            if (isNaN(durasi) || durasi <= 0) {
                if (jarakSelect.value && transportasiSelect.value && kemacetanSelect.value) {
                    durasi = guessClientDuration();
                    isEstimated = true;
                    durasiBadge.className = 'status-badge-clear';
                    durasiBadge.style.background = 'var(--gold-subtle)';
                    durasiBadge.style.color = '#B45309';
                    durasiBadge.style.borderColor = 'var(--gold-primary)';
                    durasiBadge.textContent = 'Estimasi AI: ~' + durasi + ' mnt';
                    timelineDurasiChip.textContent = '~' + durasi + ' mnt (AI)';
                    timelineDurasiChip.style.borderColor = 'var(--gold-primary)';
                } else {
                    durasiBadge.className = 'status-badge-clear';
                    durasiBadge.style.background = '#F1F5F9';
                    durasiBadge.style.color = 'var(--text-muted)';
                    durasiBadge.style.borderColor = '#CBD5E1';
                    durasiBadge.textContent = 'Kategori: Otomatis';
                    timelineDurasiChip.textContent = '-- mnt';
                    timelineDurasiChip.style.borderColor = 'var(--border-card)';
                }
            } else {
                durasiBadge.className = 'status-badge-clear';
                durasiBadge.style.background = '#F1F5F9';
                durasiBadge.style.color = 'var(--text-heading)';
                durasiBadge.style.borderColor = '#CBD5E1';
                if (durasi < 15) {
                    durasiBadge.textContent = 'Kategori: < 15 mnt';
                } else if (durasi <= 30) {
                    durasiBadge.textContent = 'Kategori: 15-30 mnt';
                } else if (durasi <= 50) {
                    durasiBadge.textContent = 'Kategori: 30-45 mnt';
                } else {
                    durasiBadge.textContent = 'Kategori: > 1 Jam';
                }
                timelineDurasiChip.textContent = durasi + ' menit';
                timelineDurasiChip.style.borderColor = 'var(--border-card)';
            }

            // Jika jam berangkat atau jam masuk belum diisi
            if (!berangkat || !masuk) {
                previewBadge.className = 'status-badge-clear';
                previewBadge.style.background = '#F1F5F9';
                previewBadge.style.color = 'var(--text-muted)';
                previewBadge.style.borderColor = '#CBD5E1';
                previewBadge.textContent = 'Menunggu Input';
                previewTiba.textContent = '--:--';
                previewMargin.innerHTML = '<span style="color:var(--text-muted); font-size:0.85rem;">Isi jam berangkat &amp; jam masuk</span>';
                
                timelineProgress.style.background = '#CBD5E1';
                nodeArrivalCircle.style.borderColor = '#94A3B8';
                nodeArrivalCircle.style.color = '#94A3B8';
                marginSummaryBox.style.background = '#F8FAFC';
                marginSummaryBox.style.borderColor = '#E2E8F0';
                return;
            }

            const [bHours, bMinutes] = berangkat.split(':').map(Number);
            const [mHours, mMinutes] = masuk.split(':').map(Number);

            const bTotal = (bHours * 60) + bMinutes;
            const mTotal = (mHours * 60) + mMinutes;

            const calcDurasi = (durasi > 0) ? durasi : guessClientDuration();
            const tibaTotal = bTotal + calcDurasi;
            const tHours = Math.floor(tibaTotal / 60) % 24;
            const tMinutes = tibaTotal % 60;
            const tFormatted = String(tHours).padStart(2, '0') + ':' + String(tMinutes).padStart(2, '0');

            const selisih = mTotal - tibaTotal;

            previewTiba.innerHTML = tFormatted + (isEstimated ? ' <span class="badge-warning-clear ms-1 px-1 py-0 rounded" style="font-size:0.65rem;">ESTIMASI AI</span>' : '');

            if (selisih < 0) {
                const terlambat = Math.abs(selisih);
                previewBadge.className = 'status-badge-clear badge-red-clear';
                previewBadge.textContent = 'RISIKO TERLAMBAT (' + terlambat + ' MNT)';
                previewMargin.innerHTML = '<span style="color:var(--status-red); font-weight:800;">Terlambat ' + terlambat + ' Menit</span>';
                
                // Timeline alert color
                timelineProgress.style.background = 'linear-gradient(90deg, #1E3E62, var(--status-red))';
                nodeArrivalCircle.style.borderColor = 'var(--status-red)';
                nodeArrivalCircle.style.color = 'var(--status-red)';
                marginSummaryBox.style.background = '#FEE2E2';
                marginSummaryBox.style.borderColor = '#FCA5A5';
            } else {
                previewBadge.className = 'status-badge-clear badge-green-clear';
                previewBadge.textContent = 'POTENSI AMAN (+' + selisih + ' MNT)';
                previewMargin.innerHTML = '<span style="color:var(--status-green); font-weight:800;">Margin +' + selisih + ' Menit (Aman)</span>';
                
                // Timeline safe color
                timelineProgress.style.background = 'linear-gradient(90deg, #1E3E62, var(--status-green))';
                nodeArrivalCircle.style.borderColor = 'var(--status-green)';
                nodeArrivalCircle.style.color = 'var(--status-green)';
                marginSummaryBox.style.background = '#DCFCE7';
                marginSummaryBox.style.borderColor = '#86EFAC';
            }
        }

        durasiInput.addEventListener('input', updateTimelineAndPreview);
        jarakSelect.addEventListener('change', function() {
            this.classList.remove('shake-error');
            updateTimelineAndPreview();
        });
        transportasiSelect.addEventListener('change', function() {
            this.classList.remove('shake-error');
            updateTimelineAndPreview();
        });
        kemacetanSelect.addEventListener('change', function() {
            this.classList.remove('shake-error');
            updateTimelineAndPreview();
        });

        // ========================================================
        // FORM SUBMISSION & SHAKE VALIDATION
        // ========================================================
        formPrediction.addEventListener('submit', function (e) {
            const missing = [];

            // Validasi Jam Berangkat
            if (!jamBerangkatHidden.value || jamBerangkatHidden.value.trim() === '') {
                missing.push({ el: jamBerangkatWrapper, name: 'Jam Keberangkatan' });
            }

            // Validasi Jam Masuk
            if (!jamMasukHidden.value || jamMasukHidden.value.trim() === '') {
                missing.push({ el: jamMasukWrapper, name: 'Jam Masuk Kuliah' });
            }

            // Validasi Jarak
            if (!jarakSelect.value || jarakSelect.value.trim() === '') {
                missing.push({ el: jarakSelect, name: 'Jarak ke Tempat Tujuan' });
            }

            // Validasi Transportasi
            if (!transportasiSelect.value || transportasiSelect.value.trim() === '') {
                missing.push({ el: transportasiSelect, name: 'Moda Transportasi' });
            }

            // Validasi Kemacetan
            if (!kemacetanSelect.value || kemacetanSelect.value.trim() === '') {
                missing.push({ el: kemacetanSelect, name: 'Frekuensi Kemacetan Rute' });
            }

            if (missing.length > 0) {
                e.preventDefault();

                // Tampilkan banner pesan error animasi
                clientErrorAlert.classList.remove('d-none');
                clientErrorMessage.innerHTML = 'Field berikut wajib diisi: <strong>' + missing.map(m => m.name).join(', ') + '</strong>.';

                // Jalankan animasi getar (shakeInput) pada input yang kosong
                missing.forEach(item => {
                    item.el.classList.add('shake-error');
                    setTimeout(() => {
                        item.el.classList.remove('shake-error');
                    }, 500);
                });

                // Scroll halus ke banner error
                clientErrorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }

            // Jika valid, sembunyikan banner error
            clientErrorAlert.classList.add('d-none');
        });

        // Initialize state on load
        if (bHH.value && bMM.value) {
            syncDepartureTime();
        }
        if (mHH.value && mMM.value) {
            syncArrivalTime();
        }
        updateTimelineAndPreview();
    });
</script>
<?= $this->endSection() ?>