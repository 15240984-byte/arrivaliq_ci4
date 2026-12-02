<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ArrivalIQ — Prediksi Keterlambatan') ?></title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            /* Palette: Biru Dongker & Emas */
            --navy-deep: #0B192C;
            --navy-surface: #1E3E62;
            --navy-border: #1B3252;
            
            --gold-primary: #FFB200;
            --gold-hover: #F29200;
            --gold-subtle: #FFF8E7;

            --bg-canvas: #F4F6F9;
            --surface-card: #FFFFFF;
            --border-card: #CBD5E1;

            /* Teks Kontras Tinggi */
            --text-heading: #0F172A;
            --text-body: #1E293B;
            --text-muted: #475569;

            /* Status Semantik Tegas */
            --status-green: #15803D;
            --status-green-bg: #DCFCE7;
            --status-red: #DC2626;
            --status-red-bg: #FEE2E2;
            --status-warning: #D97706;
            --status-warning-bg: #FEF3C7;

            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'JetBrains Mono', Menlo, monospace;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-canvas);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
            font-size: 0.9375rem;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        .mono {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
        }

        /* ======================================================== */
        /* ANIMASI & KEYFRAMES KHUSUS                               */
        /* ======================================================== */
        @keyframes fadeInSlideUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shakeInput {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-7px); }
            40%, 80% { transform: translateX(7px); }
        }

        @keyframes sweepLine {
            0% { left: -100%; opacity: 0; }
            30% { opacity: 0.8; }
            100% { left: 200%; opacity: 0; }
        }

        @keyframes fillBarGrow {
            from { width: 0% !important; }
        }

        .anim-fade-in {
            animation: fadeInSlideUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .shake-error {
            animation: shakeInput 0.4s ease-in-out;
            border-color: #DC2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2) !important;
        }

        /* 3D Depth Card */
        .card-3d-modern {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid #CBD5E1;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.05),
                        0 10px 24px -3px rgba(15, 23, 42, 0.08),
                        inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-3d-modern:hover {
            box-shadow: 0 8px 16px -2px rgba(15, 23, 42, 0.07),
                        0 16px 32px -4px rgba(15, 23, 42, 0.12);
        }

        /* Research Card & Header */
        .research-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-card);
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.05),
                        0 10px 24px -3px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .research-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #FFFFFF;
        }

        .research-card-header .title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Water Flow Ripple Animation on Hover (Hilang saat unhover) */
        .card-water-hover {
            position: relative;
            overflow: hidden;
            background: #F8FAFC;
            border: 1.5px solid var(--border-card);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
            cursor: pointer;
            z-index: 1;
        }

        .card-water-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 240%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(56, 189, 248, 0.1) 20%,
                rgba(14, 165, 233, 0.28) 45%,
                rgba(56, 189, 248, 0.4) 52%,
                rgba(14, 165, 233, 0.22) 65%,
                transparent 100%
            );
            opacity: 0;
            pointer-events: none;
            z-index: 0;
            transition: opacity 0.35s ease;
        }

        @keyframes waterFlowWave {
            0% {
                transform: translateX(-55%) skewX(-15deg);
            }
            50% {
                transform: translateX(10%) skewX(-5deg);
            }
            100% {
                transform: translateX(85%) skewX(-15deg);
            }
        }

        .card-water-hover:hover {
            border-color: #0284C7;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.15);
            transform: translateY(-1px);
        }

        .card-water-hover:hover::before {
            opacity: 1;
            animation: waterFlowWave 1.4s cubic-bezier(0.2, 0.8, 0.2, 1) infinite;
        }

        .card-water-hover > * {
            position: relative;
            z-index: 2;
        }

        /* Mode Selection Card with Light Blue & Sweeping White Line */
        .mode-selection-box {
            background: #FFFFFF;
            border: 2px solid #CBD5E1;
            border-radius: 12px;
            padding: 1.15rem;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 104px;
        }

        .mode-selection-box:hover {
            border-color: #94A3B8;
        }

        .mode-selection-box.selected {
            background: #E0F2FE !important;
            border-color: #0284C7 !important;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.18);
        }

        .mode-selection-box.selected::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 70%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.85), transparent);
            transform: skewX(-20deg);
            animation: sweepLine 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            pointer-events: none;
        }

        .mode-sweep-bar {
            position: absolute;
            top: 0;
            left: -100%;
            width: 80%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.95), transparent);
            transform: skewX(-25deg);
            pointer-events: none;
            z-index: 5;
        }

        /* Result Hero Verdict Card (Hijau / Kuning Warning / Merah) */
        .result-hero-card {
            border-radius: 16px;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 24px -2px rgba(0, 0, 0, 0.1);
            transition: all 0.25s ease;
        }

        .result-hero-green {
            background: linear-gradient(135deg, #15803D 0%, #166534 100%);
            border: 2px solid #14532D;
            color: #FFFFFF;
        }

        .result-hero-yellow {
            background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
            border: 2px solid #92400E;
            color: #FFFFFF;
        }

        .result-hero-red {
            background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
            border: 2px solid #7F1D1D;
            color: #FFFFFF;
        }

        /* ======================================================== */
        /* HEADER BIRU DONGKER MINIMALIS (SEPI & TENANG)             */
        /* ======================================================== */
        .academic-navbar {
            background: linear-gradient(135deg, #071324 0%, var(--navy-deep) 60%, #11253E 100%);
            border-bottom: 3px solid var(--gold-primary);
            padding: 0.9rem 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 4px 16px rgba(11, 25, 44, 0.2);
        }

        .brand-container {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-box-gold {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #FFB200 0%, #EA580C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #071324;
            font-size: 1.3rem;
            box-shadow: 0 2px 10px rgba(255, 178, 0, 0.4);
            border: 2px solid #FFF3D4;
        }

        .brand-text-title {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #FFFFFF;
            line-height: 1;
            margin: 0;
        }

        .brand-text-title span.iq-gold {
            color: var(--gold-primary);
            text-shadow: 0 0 10px rgba(255, 178, 0, 0.35);
        }

        /* Form Controls */
        .form-label-bold {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 0.45rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-control-academic, .form-select-academic {
            width: 100%;
            background: #FFFFFF;
            border: 1.5px solid var(--border-card);
            border-radius: 10px;
            color: var(--text-heading);
            font-size: 0.95rem;
            font-weight: 500;
            padding: 0.65rem 0.95rem;
            transition: all 0.15s ease;
            outline: none;
        }

        .form-control-academic:focus, .form-select-academic:focus {
            border-color: #0284C7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
            background: #FFFFFF;
            color: var(--text-heading);
        }

        .form-hint-dark {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 0.35rem;
        }

        /* Modern Time Picker Components */
        .time-box-group {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid var(--border-card);
            border-radius: 10px;
            padding: 0.35rem 0.6rem;
            transition: all 0.15s ease;
        }

        .time-box-group:focus-within {
            border-color: #0284C7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .time-select-unit {
            border: none;
            background: transparent;
            font-family: var(--font-mono);
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-heading);
            padding: 0.3rem 0.4rem;
            outline: none;
            cursor: pointer;
            text-align: center;
        }

        .time-separator {
            font-family: var(--font-mono);
            font-size: 1.25rem;
            font-weight: 700;
            color: #94A3B8;
            margin: 0 0.15rem;
            user-select: none;
        }

        /* Tombol Utama */
        .btn-academic-primary {
            background: linear-gradient(135deg, #0B192C 0%, #1E3E62 100%);
            color: #FFFFFF;
            border: 1.5px solid #284F7C;
            border-radius: 11px;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.85rem 1.4rem;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            box-shadow: 0 4px 14px rgba(11, 25, 44, 0.25);
        }

        .btn-academic-primary:hover {
            background: linear-gradient(135deg, #102644 0%, #254F7D 100%);
            color: var(--gold-primary);
            box-shadow: 0 6px 18px rgba(11, 25, 44, 0.35);
            transform: translateY(-1px);
        }

        .btn-academic-primary:active {
            transform: translateY(1px);
        }

        /* Tombol Hapus Merah Tegas */
        .btn-action-delete {
            background: #DC2626 !important;
            color: #FFFFFF !important;
            border: 1px solid #B91C1C !important;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 0.45rem 0.85rem;
            transition: all 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-action-delete:hover {
            background: #B91C1C !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
        }

        .btn-academic-outline {
            background: #FFFFFF;
            color: var(--text-heading);
            border: 1.5px solid var(--border-card);
            border-radius: 8px;
            padding: 0.5rem 0.95rem;
            font-size: 0.84rem;
            font-weight: 600;
            transition: all 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-academic-outline:hover {
            background: #F1F5F9;
            color: var(--navy-deep);
            border-color: #94A3B8;
        }

        /* Status Pills */
        .status-badge-clear {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.35em 0.8em;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            letter-spacing: 0.3px;
        }

        .badge-green-clear {
            background: #15803D !important;
            color: #FFFFFF !important;
            border: 1px solid #166534;
        }

        .badge-red-clear {
            background: #DC2626 !important;
            color: #FFFFFF !important;
            border: 1px solid #991B1B;
        }

        .badge-warning-clear {
            background: #D97706 !important;
            color: #FFFFFF !important;
            border: 1px solid #B45309;
        }

        /* Animasi Progress Bar */
        .animated-progress-bar {
            animation: fillBarGrow 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: width 0.8s ease-out;
        }

        /* Footer */
        .academic-footer {
            border-top: 1px solid var(--border-card);
            padding: 1.35rem 0;
            font-size: 0.84rem;
            color: var(--text-muted);
            background: #FFFFFF;
            margin-top: auto;
        }
    </style>
</head>
<body>

    <!-- Header Biru Dongker Bersih & Tenang -->
    <header class="academic-navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= base_url('arrivaliq') ?>" class="brand-container">
                <div class="logo-box-gold">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h1 class="brand-text-title">Arrival<span class="iq-gold">IQ</span></h1>
                </div>
            </a>
            
            <!-- Link Bersih Tanpa Bising -->
            <div>
                <a href="<?= base_url('api/v1/status') ?>" target="_blank" class="small text-white text-decoration-none opacity-75 fw-semibold" style="font-size: 0.8rem;">
                    <i class="bi bi-braces me-1" style="color:var(--gold-primary)"></i>REST API
                </a>
            </div>
        </div>
    </header>

    <!-- Global Alerts -->
    <div class="container mt-3">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 px-3 small d-flex align-items-center justify-content-between anim-fade-in" style="background:#FEE2E2; border:1.5px solid #FCA5A5; color:#991B1B; border-radius:10px;">
                <span class="fw-semibold"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="font-size:0.7rem;"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 px-3 small d-flex align-items-center justify-content-between anim-fade-in" style="background:#DCFCE7; border:1.5px solid #86EFAC; color:#166534; border-radius:10px;">
                <span class="fw-semibold"><i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="font-size:0.7rem;"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Workspace -->
    <main class="container my-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer Murni Prediksi (Tanpa Kampus) -->
    <footer class="academic-footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <strong style="color:var(--text-heading)">ArrivalIQ &copy; <?= date('Y') ?></strong> &mdash; 
                <span>Sistem Prediksi Ketepatan Waktu &amp; Rekomendasi Jam Keberangkatan.</span>
            </div>
            <div class="mono small" style="color:var(--text-muted);">
                <span>Random Forest Engine (100 Trees)</span> &bull; <span>Zero Poisoning</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
