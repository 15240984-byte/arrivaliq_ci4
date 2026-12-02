# ArrivalIQ

Sistem prediksi frekuensi keterlambatan mahasiswa dan rekomendasi waktu keberangkatan berbasis **Random Forest Ensemble** dan **RESTful API**. Dibangun dengan CodeIgniter 4, Python, dan MySQL/MariaDB untuk memenuhi tugas akhir mata kuliah Kecerdasan Buatan, Program Studi Informatika, Universitas Bina Sarana Informatika.

> Status: prototipe akademik yang berjalan secara **lokal** (XAMPP). URL publik belum tersedia.

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Kebutuhan Sistem](#kebutuhan-sistem)
- [Instalasi](#instalasi)
- [Struktur Proyek](#struktur-proyek)
- [Dataset dan Model](#dataset-dan-model)
- [API](#api)
- [Pengujian](#pengujian)
- [Batasan yang Diketahui](#batasan-yang-diketahui)
- [Tim](#tim)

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

Semua versi di bawah ini adalah versi yang **benar-benar dipakai** pada mesin pengembangan dan sudah diverifikasi (bukan estimasi).

### Backend & Basis Data

| Komponen | Teknologi | Versi / Catatan |
|---|---|---|
| Bahasa backend | PHP | 8.2.12 (ZTS, x64) |
| Framework | CodeIgniter | 4.7.2 (`codeigniter4/framework ^4.7`) |
| ORM / Query Builder | CodeIgniter Model + Query Builder | native CI4 (`mysqli` driver) |
| Basis data | MariaDB | 10.4.32 (protokol MySQLi, `utf8mb4`) |
| Web server | Apache | 2.4.58 via XAMPP |
| RESTful API | Native CI4 Controller | `app/Controllers/Api/ArrivalIQApi.php` |
| Dependency manager | Composer | `composer.json` + `composer.lock` (lock file ikut di-commit) |

### Machine Learning

| Komponen | Teknologi | Versi / Catatan |
|---|---|---|
| Algoritma | Random Forest Classifier | 100 pohon, `criterion="entropy"`, `max_depth=10`, `class_weight="balanced"` |
| Library pelatihan | scikit-learn (`RandomForestClassifier`, `StratifiedKFold`, `cross_val_score`) | `python_ml/train_model.py` |
| Library pelatihan | NumPy, pandas, scikit-learn | `OneHotEncoder`, `classification_report`, `confusion_matrix` |
| Format model | JSON ter-serialize | `python_ml/rf_trees.json` (100 decision tree, ~1,1 MB) |
| Runtime inferensi | Python **stdlib saja** (tanpa dependency pihak ketiga) | `python_ml/predict.py` — traversal rules atas `rf_trees.json` |
| Fallback inferensi | PHP native | `app/Libraries/rf_trees.php` — dipakai otomatis bila Python tidak ditemukan |
| Bahasa | Python | 3.12.10 |
| Explainability | Feature ablation & dominance | persistensi di `reference/bukti/eval/model_eval_insample.json` |

> **Penting:** proses *training* butuh scikit-learn/NumPy/pandas, sedangkan **runtime inferensi** (`predict.py`) memakai **hanya pustaka standar Python**. Jadi instalasi aplikasi tidak butuh `pip install` apa pun.

### Frontend, Pengujian & Tooling

| Komponen | Teknologi | Versi / Catatan |
|---|---|---|
| UI framework | Bootstrap | 5.3.3 (jsDelivr CDN) |
| Ikon | Bootstrap Icons | 1.11.3 (jsDelivr CDN) |
| Notifikasi | SweetAlert2 | untuk pesan validasi/sukses |
| Visualisasi voting | CSS progress bar + animasi JS | 100 batang voting pohon, tanpa library chart |
| Pengujian API | Postman + cURL | 5 endpoint, kontrak status 200/400/404/422 |
| Uji beban | Python script buatan sendiri | `scratch/stress_test_arrivaliq.py` (p50/p95/p99 + throughput) |
| Version control | Git | branch `main`, remote `origin` |
| Editor | Visual Studio Code | plus ikon/logo UBSI di `public/assets/` |

## Kebutuhan Sistem

| Kebutuhan | Versi Minimum | Keterangan |
|---|---|---|
| XAMPP | 8.x | Apache, PHP >= 8.1, MariaDB/MySQL. Default diasumsikan di `C:\xampp` |
| Composer | 2.x | **wajib** untuk mengunduh dependency PHP (lihat [Instalasi](#instalasi)) |
| Python | 3.10+ | disarankan 3.12. Wajib untuk inferensi model (ada fallback PHP native bila Python tidak ada) |
| Git | terbaru | untuk clone repositori |
| Ekstensi PHP | `intl`, `mbstring`, `json`, `mysqli` | bawaan XAMPP, aktif secara default |
| Browser | Chrome/Edge/Firefox modern | untuk antarmuka web |

> Tidak perlu Node.js, npm, atau build step frontend. Frontend murni PHP view + Bootstrap via CDN.

## Instalasi

Ada **dua cara**. Pilih salah satu — jangan menggabungkan keduanya.

### Opsi A: Cara Cepat (Windows, sekali klik) — *disarankan*

1. Install **XAMPP** (pastikan terpasang di `C:\xampp`).
2. Install **Composer** dan **Python 3.12**.
3. Clone repo ini ke `C:\xampp\htdocs\arrivaliq_ci4`:

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/15240984-byte/arrivaliq_ci4.git
   ```

4. Buka terminal di folder `arrivaliq_ci4`, lalu jalankan **2 perintah ini** (satu kali seumur hidup repo):

   ```bash
   composer install
   copy env .env
   ```

5. Import database: buka `http://localhost/phpmyadmin` → buat database **`db_arrivaliq`** → import file **`db_arrivaliq.sql`**.
6. Klik dua kali **`Buka ArrivalIQ.bat`** → Apache + MySQL menyala dan aplikasi terbuka otomatis di `http://localhost/arrivaliq_ci4/public/`.
7. Selesai. Untuk mematikan server, klik dua kali **`Matikan ArrivalIQ.bat`**.

> ⚠️ `Buka ArrivalIQ.bat` **tidak** menjalankan `composer install` dan **tidak** mengimpor database — dua hal itu hanya perlu dilakukan sekali pada langkah 4–5. Untuk memastikan apa pun sudah siap, jalankan `Buka ArrivalIQ.bat` lalu buka `http://localhost/arrivaliq_ci4/public/api/v1/status`; jawaban JSON `{"status":"success",...}` menandakan sistem siap pakai.

### Opsi B: Instalasi Manual (langkah demi langkah)

#### 1️⃣ Clone repositori

```bash
cd C:/xampp/htdocs
git clone https://github.com/15240984-byte/arrivaliq_ci4.git
cd arrivaliq_ci4
```

#### 2️⃣ Install dependency PHP — `composer install`

> **Apa ini dan kenapa wajib?**
> Folder `vendor/` **tidak ikut ter-commit** ke GitHub (ada di `.gitignore`), karena isinya ±20 MB dan selalu mengikuti versi yang dikunci di `composer.lock`. Composer membaca `composer.lock` lalu mengunduh **persis versi** CodeIgniter 4.7.2 + dependency wajib ke folder `vendor/`.
>
> **Tanpa langkah ini aplikasi tidak akan jalan sama sekali** — halaman akan error `Class not found` atau bootstrap CI4 gagal.

```bash
composer install
```

- Butuh **±1–2 menit** (unduh ~20 MB).
- Cek Composer sudah ada: `composer --version`. Belum? Unduh dari <https://getcomposer.org/Composer-Setup.exe>.
- Jika Composer gagal dengan error `Allow-Plugins` / `ext-zip`, jalankan:

  ```bash
  composer config --no-plugins allow-plugins true
  composer install
  ```

- Untuk server produksi (tanpa PHPUnit & Faker): `composer install --no-dev`.

**Verifikasi berhasil:** folder `vendor/codeigniter4/framework/` harus ada, dan `composer install` menampilkan `Generating autoload files`.

#### 3️⃣ Salin file konfigurasi environment

```bash
copy env .env
```

Di Linux/macOS: `cp env .env`

> File `env` adalah **template** yang sudah diisi default untuk ArrivalIQ (`database.default.database = db_arrivaliq`, `app.baseURL = http://localhost/arrivaliq_ci4/public/`). File `.env` hasil salinan **tidak** ikut ter-commit ke GitHub agar kredensial database aman.

#### 4️⃣ Buat database dan impor data

- Buka phpMyAdmin: <http://localhost/phpmyadmin>
- Klik tab **New** → nama database: **`db_arrivaliq`** → charset `utf8mb4` → **Create**.
- Pilih database `db_arrivaliq` → tab **Import** → pilih file **`db_arrivaliq.sql`** (ada di root repo) → **Go**.

File ini berisi skema 3 tabel sekaligus **135 baris dataset primer**, jadi tidak perlu impor file lain.

**Verifikasi berhasil:** di phpMyAdmin, tabel `tb_dataset_primer` berisi **135** baris.

#### 5️⃣ Sesuaikan `.env` (biasanya sudah benar)

```ini
app.baseURL = 'http://localhost/arrivaliq_ci4/public/'
database.default.hostname = localhost
database.default.database = db_arrivaliq
database.default.username = root
database.default.password =
```

Ubah `database.default.password` hanya jika kredensial MariaDB XAMPP Anda berbeda dari default `root` / *(kosong)*.

#### 6️⃣ Cek path Python

Aplikasi memanggil Python lewat `subprocess` untuk menjalankan `python_ml/predict.py`. Path interpreter dicek otomatis di `app/Libraries/RandomForestEngine.php` (variabel `pythonCandidates`):

1. `C:\Users\user\AppData\Local\Programs\Python\Python312-32\python.exe`
2. `C:\Users\user\AppData\Local\Programs\Python\Python312\python.exe`
3. `python.exe` (dicek lewat PATH)
4. `python`

Kalau Python Anda di lokasi lain, **tambahkan** path Anda ke awal array `pythonCandidates`. Kalau Python sudah terdaftar di PATH, tidak perlu ubah apa pun.

**Cek Python aktif:** `python --version` → harus `Python 3.12.x` atau lebih baru.

#### 7️⃣ Jalankan Apache & MySQL

Buka **XAMPP Control Panel** → klik **Start** pada **Apache** dan **MySQL**.

#### 8️⃣ Buka aplikasinya

<http://localhost/arrivaliq_ci4/public/>

#### 9️⃣ Verifikasi API (health check)

```bash
curl http://localhost/arrivaliq_ci4/public/api/v1/status
```

Jawaban yang benar:

```json
{"status":"success","code":200,"data":{"model":"Random Forest Ensemble","total_trees":100,"dataset_primer":135}}
```

Kalau muncul `"python not found"`, ulangi langkah 6. Kalau muncul error database, ulangi langkah 4–5.

### Troubleshooting cepat

| Gejala | Penyebab | Solusi |
|---|---|---|
| `Class "CodeIgniter\..." not found` | `composer install` belum dijalankan | Jalankan `composer install` di root repo |
| Halaman 500 "Unable to locate a route" | `app.baseURL` salah | Set `app.baseURL = 'http://localhost/arrivaliq_ci4/public/'` |
| `Class CI4 not found` saat buka `public/index.php` | Document root salah | Arahkan document root Apache ke folder `public/`, **bukan** root repo |
| `SQLSTATE[HY000] [1045] Access denied` | Kredensial DB salah | Cocokkan `.env` dengan login MariaDB Anda |
| `python not found` / prediksi gagal | Path Python tidak terdaftar | Tambahkan ke `pythonCandidates` (langkah 6) |
| `Table 'db_arrivaliq.tb_dataset_primer' doesn't exist` | SQL belum di-import | Import `db_arrivaliq.sql` via phpMyAdmin |
| CSS tidak muncul | Jaringan memblokir akses ke jsDelivr (CDN) | Unduh Bootstrap 5.3.3 + Bootstrap Icons 1.11.3 ke `public/assets/`, lalu ubah link di `app/Views/arrivaliq/layout.php` |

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
├── public/                  # Document root + assets (Bootstrap, SweetAlert2)
├── python_ml/
│   ├── predict.py           # Inference ensemble (100 trees, stdlib only)
│   ├── train_model.py       # Pipeline pelatihan (scikit-learn)
│   └── rf_trees.json        # Artefak 100 decision trees
├── docs/                    # Diagram arsitektur & system flow (PNG + SVG)
├── reference/
│   ├── Dataset_ArrivalIQ.csv   # Dataset primer 135 sampel
│   ├── bukti/                 # Screenshot & bukti pengujian
│   │   ├── eval/              # Evaluasi model & XAI
│   │   ├── logs/              # Log aplikasi
│   │   └── stress/            # Hasil latency & stress test
│   └── Paper/                 # Laporan akhir (BAB V = pengujian)
├── db_arrivaliq.sql         # Skema + 135 baris data primer
├── env                      # Template konfigurasi (disalin jadi .env)
├── Buka ArrivalIQ.bat       # Launcher: start server + buka aplikasi
├── Matikan ArrivalIQ.bat    # Launcher: stop server
└── writable/                # Log, cache, session (tidak di-commit)
```

## Dataset dan Model

### Link dataset

| Berkas | Isi | Link |
|---|---|---|
| `reference/Dataset_ArrivalIQ.csv` | **Dataset primer 135 sampel** (file utama) | [Buka di repo](reference/Dataset_ArrivalIQ.csv) · [Unduh langsung (raw)](https://github.com/15240984-byte/arrivaliq_ci4/raw/main/reference/Dataset_ArrivalIQ.csv) |
| `db_arrivaliq.sql` | Skema DB + 135 baris dataset primer (versi SQL) | [Buka di repo](db_arrivaliq.sql) · [Unduh langsung (raw)](https://github.com/15240984-byte/arrivaliq_ci4/raw/main/db_arrivaliq.sql) |
| `reference/DATASET RANDOM FOREST OG.csv` | Versi asli dari enum (RStudio/Orange) | [Buka di repo](reference/DATASET%20RANDOM%20FOREST%20OG.csv) |

> Dataset ini adalah **data primer hasil survei** mahasiswa Universitas Bina Sarana Informatika (135 responden), bukan dataset publik yang diunduh. File CSV memuat 5 kolom: 4 fitur input + 1 kolom target (label).

### Struktur dataset

| Kolom | Tipe | Nilai yang dipakai |
|---|---|---|
| Jarak tempat tinggal → kampus | kategorikal | `<2 km`, `2-5km`, `5-10 km`, `>15km` |
| Transportasi | kategorikal | `jalan kaki`, `Motor`, `Mobil`, `Busway` |
| Durasi perjalanan | kategorikal | `<15 mnt`, `15-30 mnt`, `30-45 mnt`, `lebih dari 1 jam` |
| Kemacetan | kategorikal | `tidak pernah`, `jarang`, `sering`, `sangat sering` |
| **Frekuensi terlambat (target)** | kategorikal (4 kelas) | `tidak pernah`, `1-2 kali`, `3-5 kali`, `Lebih dari 5 kali` |

Distribusi kelas target (135 sampel):

| Kelas | Jumlah | Proporsi |
|---|---|---|
| Lebih dari 5 kali | 38 | 28,1% |
| 3-5 kali | 38 | 28,1% |
| tidak pernah | 33 | 24,4% |
| 1-2 kali | 26 | 19,3% |

### Model

- Model: `RandomForestClassifier(n_estimators=100, criterion="entropy", max_depth=10, class_weight="balanced")`.
- Bobot kelas diimbangi (`class_weight="balanced"`) karena distribusi target tidak simetris.
- Artefak model: `python_ml/rf_trees.json` — 100 decision tree ter-serialize, dibaca `python_ml/predict.py` saat inferensi.
- Melatih ulang model (opsional, butuh `pip install scikit-learn pandas numpy`):

  ```bash
  python python_ml/train_model.py
  ```

- **Zero-poisoning architecture**: dataset primer disimpan di tabel `tb_dataset_primer` (read-only untuk model), sedangkan hasil prediksi pengguna disimpan di tabel `tb_predictions`. Data transaksi pengguna tidak pernah dipakai untuk melatih ulang model.

### Evaluasi

| Metrik | Nilai |
|---|---|
| Akurasi 3-fold cross-validation (stratified) | **78,48%** |
| Akurasi in-sample ensemble native | **81,48%** (110 dari 135) |
| Total pohon | 100 |
| Kedalaman maksimum | 10 |

Detail lengkap: [`reference/bukti/eval/model_eval_insample.json`](reference/bukti/eval/model_eval_insample.json) (accuracy per kelas, confusion matrix, dan feature ablation / XAI).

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

> **Dokumentasi pengujian lengkap ada di BAB V — PENGUJIAN DAN EVALUASI pada file laporan proyek.**
> File: [`reference/Paper/LAPORAN_ARRIVAL_IQ_v6.docx`](reference/Paper/LAPORAN_ARRIVAL_IQ_v6.docx) → bagian **BAB V**.

### Peta isi pengujian

| Sub-bagian di BAB V | Isi | Bukti pendukung di repo |
|---|---|---|
| **5.1** Strategi dan Lingkungan Pengujian | Strategi dual: *Black-Box Testing* (fungsional dari sisi pengguna) + *White-Box/Metric Testing* (kualitas model). Tabel spesifikasi lingkungan & skenario uji T-01 s.d. T-04 | [`reference/bukti/`](reference/bukti) |
| **5.2** Hasil Unit dan Integration Testing | Pengujian tiap endpoint & validasi: payload valid, body kosong (400), field tidak valid (422), deteksi anomali durasi, auto-estimasi durasi, Mode 1 vs Mode 2 | [`09_api_predict_response.json`](reference/bukti/09_api_predict_response.json), [`10_api_invalid_422.json`](reference/bukti/10_api_invalid_422.json), [`11_api_empty_400.json`](reference/bukti/11_api_empty_400.json), [`12_api_status.json`](reference/bukti/12_api_status.json) |
| **5.3** Hasil End-to-End User Test | Alur nyata pengguna: isi form → proses prediksi → baca rekomendasi → buka riwayat → hapus transaksi. Pengujian kontrak API via Postman | Screenshot [`01`–`08`](reference/bukti) (form, hasil, RF, verdict, time-margin, riwayat) |
| **5.4** Hasil Latency dan Stress Test | Latency prediksi berurutan + throughput 20 concurrent | [`reference/bukti/stress/latency_stress_results.json`](reference/bukti/stress/latency_stress_results.json) |
| **Evaluasi Model dan XAI** | Akurasi per kelas, confusion matrix, feature ablation (dominance tiap fitur) | [`reference/bukti/eval/model_eval_insample.json`](reference/bukti/eval/model_eval_insample.json) |
| **Analisis Kegagalan dan Perbaikan** | Defect nyata pada pembacaan leaf model → perbaikan → verifikasi ulang | [`reference/bukti/logs/log-2026-12-02.log`](reference/bukti/logs/log-2026-12-02.log) |

### Ringkasan angka pengujian

| Metrik | Hasil |
|---|---|
| Latency prediksi berurutan | p50 **230,53 ms** · p95 **279,66 ms** · p99 **302,83 ms** · error rate **0%** |
| Throughput `/status` (20 concurrent) | **42,93 req/s** · error rate **0%** |
| Status HTTP teruji | 200, 400, 404, 422 |
| Akurasi model | 78,48% (3-fold CV) · 81,48% (in-sample) |
| Log aplikasi | `writable/logs/` + snapshot di [`reference/bukti/logs/`](reference/bukti/logs) |

### Cara menjalankan ulang uji beban

```bash
python scratch/stress_test_arrivaliq.py
```

> **Catatan:** skrip uji beban ada di `scratch/` yang **tidak** ikut ter-commit ke GitHub (folder scratch internal). Salin manual dari mesin pengembangan bila perlu menjalankan ulang.

## Batasan yang Diketahui

- Belum dideploy ke cloud; hanya berjalan lokal.
- API belum memiliki autentikasi dan rate limit; CSRF masih nonaktif.
- JSON rusak dan jam tidak valid masih menghasilkan HTTP 500.
- Timestamp tersimpan dalam UTC (belum `Asia/Jakarta`).
- Dataset terbatas 135 responden dari satu kampus; hasil belum dapat digeneralisasi.
- Hapus riwayat menggunakan tautan GET dan reload penuh.
- Uji beban hanya 20 concurrency pada satu mesin, tanpa k6/JMeter — belum mewakili performa produksi.

## Tim

| Nama                             | Peran                             |
|----------------------------------|-----------------------------------|
| Mohammad Haikal Aldirafy Rachman | Backend & API                     |
| Aril Abdul Fattah                | Machine Learning & Dataset        |
| Muhammad Abizar Yahya            | Frontend, Pengujian & Dokumentasi |

## Lisensi

MIT — lihat `composer.json`.

## Disclaimer

Hasil prediksi bersifat estimasi statistik berdasarkan pola data historis dan bukan jaminan ketepatan waktu. Aplikasi ini dikembangkan untuk keperluan akademik dan tidak untuk keputusan yang bersifat mengikat.
