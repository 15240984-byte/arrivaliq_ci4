# ArrivalIQ

Sistem prediksi frekuensi keterlambatan mahasiswa dan rekomendasi waktu keberangkatan berbasis **Random Forest Ensemble** dan **RESTful API**. Dibangun dengan CodeIgniter 4, Python, dan MySQL/MariaDB untuk memenuhi tugas akhir mata kuliah Kecerdasan Buatan, Program Studi Informatika, Universitas Bina Sarana Informatika.

> Status: prototipe akademik yang berjalan secara **lokal** (XAMPP). URL publik belum tersedia.

> **Bahasa:** [Bahasa Indonesia](README.md) · [English](README.en.md)

## Fitur Utama

- **Prediksi frekuensi keterlambatan** (4 kelas: tidak pernah, 1-2 kali, 3-5 kali, lebih dari 5 kali) menggunakan Random Forest 100 pohon keputusan.
- **Time-Margin Engine** untuk menghitung estimasi waktu tiba, batas jam keberangkatan maksimal, dan jam berangkat aman dengan buffer 10 menit.
- **Auto-estimasi durasi** ketika field durasi dikosongkan.
- **Deteksi anomali/plausibilitas** input (mis. jarak jauh dengan durasi tidak masuk akal) untuk mencegah pencemaran dataset.
- **Zero-poisoning architecture**: dataset primer (`tb_dataset_primer`) terpisah dari data prediksi (`tb_predictions`).
- **RESTful API** untuk integrasi aplikasi lain (Postman, frontend eksternal, mobile).
- **Riwayat prediksi** dan penghapusan transaksi.
- **Antarmuka web** untuk input, hasil prediksi, rekomendasi preskriptif, dan visualisasi voting 100 pohon.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Bahasa | PHP 8.2.12 (backend), Python 3.12.10 (machine learning), SQL/MySQLi (basis data), JavaScript + HTML/CSS (frontend) |
| Framework | CodeIgniter 4.7.2 |
| Basis data | MariaDB 10.4.32 |
| Model ML | Random Forest (100 trees, entropy/Gain Ratio) |
| Runtime ML | Python 3.12.10 (`python_ml/predict.py`, stdlib) |
| Web server | Apache 2.4.58 (XAMPP) |
| Frontend | Bootstrap 5.3.3 + Bootstrap Icons 1.11.3 (jsDelivr), SweetAlert2 |
| Pengujian API | Postman / cURL |

## Kebutuhan Sistem

- XAMPP (Apache, PHP >= 8.1, MariaDB/MySQL)
- Composer 2
- Python 3.10+ (disarankan 3.12)
- Git
- Ekstensi PHP: `intl`, `mbstring`, `json`, `mysqli` (bawaan XAMPP)

## Struktur Proyek

```
arrivaliq_ci4/
├── app/
│   ├── Config/              # Konfigurasi CI4 (Routes, Database, App)
│   ├── Controllers/
│   │   ├── ArrivalIQ.php    # Controller web (form, hasil, riwayat)
│   │   └── Api/
│   │       └── ArrivalIQApi.php  # REST API v1
│   ├── Libraries/
│   │   ├── RandomForestEngine.php # Inference, anomali, auto-estimasi durasi
│   │   └── TimeMarginEngine.php   # Kalkulasi time-margin & rekomendasi
│   ├── Models/
│   │   └── PredictModel.php
│   └── Views/arrivaliq/     # index, hasil, layout
├── public/                  # Document root
├── python_ml/
│   ├── predict.py           # Inference ensemble (100 trees)
│   ├── train_model.py       # Pipeline pelatihan (scikit-learn)
│   └── rf_trees.json        # Artefak 100 decision trees
├── reference/               # Dataset dan bukti pengujian
├── db_arrivaliq.sql         # Skema + data primer (135 sampel)
├── install.bat              # Instalasi otomatis (satu perintah, jalankan semua)
└── writable/                # Log, cache, session (tidak di-commit)
```

## Instalasi

1. **Clone repositori** ke folder `htdocs` XAMPP:

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/15240984-byte/arrivaliq_ci4.git arrivaliq_ci4
   cd arrivaliq_ci4
   ```

2. **Install dependency PHP**:

   ```bash
   composer install
   ```

   Perintah ini mengunduh isi folder `vendor/` (CodeIgniter 4.7.2 + dependency) sesuai versi yang dikunci di `composer.lock`. Folder `vendor/` tidak ikut ter-commit ke GitHub, jadi **wajib** dijalankan setiap kali repo di-clone baru.

   - Jika `composer` belum terpasang: unduh dari <https://getcomposer.org/Composer-Setup.exe>, cek dengan `composer --version`.
   - Proses unduhan ±1–2 menit (±20 MB).
   - Berhasil jika folder `vendor/codeigniter4/framework/` muncul dan muncul pesan `Generating autoload files`.
   - Untuk server produksi (tanpa paket dev): `composer install --no-dev`.

3. **Salin file environment**:

   ```bash
   copy env .env
   ```

   Di Linux/macOS: `cp env .env`.

4. **Buat database dan impor data**:

   - Buka phpMyAdmin (`http://localhost/phpmyadmin`).
   - Buat database `db_arrivaliq`.
   - Impor `db_arrivaliq.sql`.

5. **Sesuaikan `.env`**:

   ```ini
   app.baseURL = 'http://localhost/arrivaliq_ci4/public/'
   database.default.hostname = localhost
   database.default.database = db_arrivaliq
   database.default.username = root
   database.default.password =
   ```

6. **Cek path Python** pada `app/Libraries/RandomForestEngine.php` (`pythonCandidates`). Sesuaikan dengan lokasi instalasi Python di komputer Anda (Windows contoh: `C:\Users\<user>\AppData\Local\Programs\Python\Python312\python.exe`).

7. **Jalankan Apache dan MySQL** dari XAMPP Control Panel.

8. **Buka aplikasi**: `http://localhost/arrivaliq_ci4/public/`.

9. **Verifikasi API**:

   ```bash
   curl http://localhost/arrivaliq_ci4/public/api/v1/status
   ```

## Instalasi via AI Agent

AI agent (MiniMax Code, Claude Code, Cursor, Antigravity, Codex, Copilot, atau agent lain) bisa
mengerjakan bagian teknis instalasi sendiri lewat script `install.bat` yang sudah disiapkan:

Satu perintah menjalankan **seluruh** instalasi: cek prasyarat → `composer install` → buat `.env` → nyalakan Apache + MySQL → import database → verifikasi API → buka aplikasi di browser.



Paste teks berikut ini ke AI Agentmu (Windows Only):
```bash
Instalasi ArrivalIQ Clone `https://github.com/15240984-byte/arrivaliq_ci4.git` ke `C:/xampp/htdocs/arrivaliq_ci4`, sebelum menjalankan `install.bat --ci --no-open` bila password root MySQL XAMPP tidak kosong, set dulu sebelum menjalankan: lalu jalankan di folder itu. Laporkan output tiap langkah, dan berhenti saja kalau ada langkah yang gagal — jangan mengubah file lain.
```



| Flag | Fungsi |
|---|---|
| `--ci` | Tanpa jeda 10 detik di akhir, aman untuk agent non-interaktif |
| `--no-open` | Tidak membuka browser di akhir |
| `--force` | Import ulang database (mengosongkan riwayat prediksi `tb_predictions`) |

Aman dijalankan berulang: `vendor/` dan `.env` yang sudah ada dilewati, dan import database otomatis **dilewati** kalau `tb_dataset_primer` sudah terisi — riwayat prediksi tidak hilang. Pakai `--force` hanya bila memang ingin mengimpor ulang.



### Menjalankan Cepat (Windows)

- Klik dua kali **`Buka ArrivalIQ.bat`** untuk menyalakan Apache/MySQL dan membuka aplikasi di browser.
- Klik dua kali **`Matikan ArrivalIQ.bat`** untuk mematikan server.
- CATATAN: Launcher mengasumsikan XAMPP terpasang di `C:\xampp`. Jika berbeda, ubah path di dalam file `.bat`.

## Dataset dan Model

- Dataset primer: **135 sampel** (`tb_dataset_primer` / `reference/Dataset_ArrivalIQ.csv`).
  - Link dataset: [reference/Dataset_ArrivalIQ.csv](reference/Dataset_ArrivalIQ.csv) · [unduh langsung (raw)](https://github.com/15240984-byte/arrivaliq_ci4/raw/main/reference/Dataset_ArrivalIQ.csv)
  - Versi SQL (skema + 135 baris data primer): [db_arrivaliq.sql](db_arrivaliq.sql) · [unduh langsung (raw)](https://github.com/15240984-byte/arrivaliq_ci4/raw/main/db_arrivaliq.sql)
- Fitur: `jarak`, `transportasi`, `durasi`, `kemacetan`.
- Target: frekuensi keterlambatan dalam satu bulan terakhir.
- Model: `RandomForestClassifier(n_estimators=100, criterion="entropy", max_depth=10, class_weight="balanced")`.
- Evaluasi:
  - Akurasi 3-fold cross-validation (Altair AI Studio): **78,48%**.
  - Akurasi in-sample ensemble native setelah perbaikan bug leaf: **81,48%** (110/135).
- Detail evaluasi: `reference/bukti/eval/model_eval_insample.json`.

## API

Base URL: `http://localhost/arrivaliq_ci4/public/api/v1`

| Method | Endpoint            | Fungsi                                    |
|--------|---------------------|-------------------------------------------|
| GET    | `/status`           | Health check dan metadata model           |
| POST   | `/predict`          | Prediksi + rekomendasi + simpan transaksi |
| GET    | `/history?limit=20` | Riwayat prediksi                          |
| GET    | `/history/{id}`     | Detail transaksi                          |
| DELETE | `/history/{id}`     | Hapus transaksi                           |

### Contoh Request

```bash
curl -X POST http://localhost/arrivaliq_ci4/public/api/v1/predict \
  -H "Content-Type: application/json" \
  -d '{"jam_berangkat":"10:00","jam_masuk":"11:00","durasi":30,"jarak":"5-10 km","transportasi":"Motor","kemacetan":"sering"}'
```

### Contoh Response (ringkas)

```json
{
  "status": "success",
  "code": 200,
  "data": {
    "transaction_id": 1,
    "time_margin_engine": {
      "waktu_tiba": "10:30",
      "status_keterlambatan": "POTENSI TEPAT WAKTU (AMAN)",
      "batas_berangkat_maksimal": "10:30",
      "rekomendasi_berangkat_aman": "10:20"
    },
    "random_forest_classification": {
      "predicted_class": "3-5 kali",
      "confidence_percent": 74,
      "total_trees": 100
    }
  }
}
```

### Status Code

| Code | Arti                                                 |
|------|------------------------------------------------------|
| 200 | Berhasil                                              |
| 400 | Request body kosong                                   |
| 404 | ID transaksi tidak ditemukan                          |
| 422 | Validasi input gagal                                  |
| 500 | JSON rusak / format jam tidak valid (belum ditangani) |

## Pengujian

- Unit/integration & E2E: lihat file laporan proyek [`reference/Paper/LAPORAN_ARRIVAL_IQ_v6.docx`](reference/Paper/LAPORAN_ARRIVAL_IQ_v6.docx).
- Latency & stress test: `reference/bukti/stress/latency_stress_results.json`
  - Prediksi berurutan: p50 230,53 ms, p95 279,66 ms, p99 302,83 ms, 0% error.
  - Status 200 request / 20 concurrent: throughput 42,93 req/s, 0% error.
- Evaluasi model: `reference/bukti/eval/model_eval_insample.json`.
- Log aplikasi: `writable/logs/`.

## Batasan yang Diketahui

- Belum dideploy ke cloud; hanya berjalan lokal.
- API belum memiliki autentikasi dan rate limit; CSRF masih nonaktif.
- JSON rusak dan jam tidak valid masih menghasilkan HTTP 500.
- Timestamp tersimpan dalam UTC (belum `Asia/Jakarta`).
- Dataset terbatas 135 responden dari satu kampus; hasil belum dapat digeneralisasi.
- Hapus riwayat menggunakan tautan GET dan reload penuh.

## Tim

| Nama                             | Peran                             |
|----------------------------------|-----------------------------------|
| Mohammad Haikal Aldirafy Rachman | Backend & API                     |
| Aril Abdul Fattah                | Machine Learning & Dataset        |
| Muhammad Abizar Yahya            | Frontend, Pengujian & Dokumentasi |

## Disclaimer

Hasil prediksi bersifat estimasi statistik berdasarkan pola data historis dan bukan jaminan ketepatan waktu. Aplikasi ini dikembangkan untuk keperluan akademik dan tidak untuk keputusan yang bersifat mengikat.
