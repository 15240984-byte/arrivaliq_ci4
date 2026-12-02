# ArrivalIQ

A student lateness-frequency prediction system and departure-time recommendation engine built on **Random Forest Ensemble** and a **RESTful API**. Developed with CodeIgniter 4, Python, and MySQL/MariaDB for the final project of the Artificial Intelligence course, Informatics Study Program, Universitas Bina Sarana Informatika.

> Status: an academic prototype running **locally** (XAMPP). No public URL yet.

> **Language:** [Bahasa Indonesia](README.md) · [English](README.en.md)

## Key Features

- **Lateness frequency prediction** (4 classes: never, 1-2 times, 3-5 times, more than 5 times) using a 100-tree Random Forest.
- **Time-Margin Engine** computing arrival time estimates, the latest possible departure time, and a safe departure time with a 10-minute buffer.
- **Automatic duration estimation** when the duration field is left empty.
- **Anomaly / plausibility detection** on input (e.g. a long distance paired with an implausible duration) to keep the dataset clean.
- **Zero-poisoning architecture**: the primary dataset (`tb_dataset_primer`) is kept separate from prediction data (`tb_predictions`).
- **RESTful API** for integration with other applications (Postman, external frontends, mobile).
- **Prediction history** with transaction deletion.
- **Web interface** for input, prediction results, prescriptive recommendations, and a visualised vote distribution across the 100 trees.

## Technology

| Component | Technology |
|---|---|
| Language | PHP 8.2.12 (backend), Python 3.12.10 (machine learning), SQL/MySQLi (database), JavaScript + HTML/CSS (frontend) |
| Framework | CodeIgniter 4.7.2 |
| Database | MariaDB 10.4.32 |
| ML model | Random Forest (100 trees, entropy/Gain Ratio) |
| ML runtime | Python 3.12.10 (`python_ml/predict.py`, stdlib) |
| Web server | Apache 2.4.58 (XAMPP) |
| Frontend | Bootstrap 5.3.3 + Bootstrap Icons 1.11.3 (jsDelivr), SweetAlert2 |
| API testing | Postman / cURL |

## System Requirements

- XAMPP (Apache, PHP >= 8.1, MariaDB/MySQL)
- Composer 2
- Python 3.10+ (3.12 recommended)
- Git
- PHP extensions: `intl`, `mbstring`, `json`, `mysqli` (bundled with XAMPP)

## Project Structure

```
arrivaliq_ci4/
├── app/
│   ├── Config/              # CI4 configuration (Routes, Database, App)
│   ├── Controllers/
│   │   ├── ArrivalIQ.php    # Web controller (form, result, history)
│   │   └── Api/
│   │       └── ArrivalIQApi.php  # REST API v1
│   ├── Libraries/
│   │   ├── RandomForestEngine.php # Inference, anomaly detection, duration auto-estimation
│   │   └── TimeMarginEngine.php   # Time-margin calculation & recommendations
│   ├── Models/
│   │   └── PredictModel.php
│   └── Views/arrivaliq/     # index, result, layout
├── public/                  # Document root
├── python_ml/
│   ├── predict.py           # Ensemble inference (100 trees)
│   ├── train_model.py       # Training pipeline (scikit-learn)
│   └── rf_trees.json        # 100 decision tree artefacts
├── reference/               # Dataset and testing evidence
├── db_arrivaliq.sql         # Schema + primary data (135 samples)
├── install.bat              # Automatic installation (one command, runs everything)
└── writable/                # Logs, cache, session (not committed)
```

## Installation

1. **Clone the repository** into the XAMPP `htdocs` folder:

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/15240984-byte/arrivaliq_ci4.git arrivaliq_ci4
   cd arrivaliq_ci4
   ```

2. **Install PHP dependencies**:

   ```bash
   composer install
   ```

   This command downloads the contents of the `vendor/` folder (CodeIgniter 4.7.2 + dependencies) according to the versions pinned in `composer.lock`. The `vendor/` folder is not committed to GitHub, so it is **mandatory** to run this every time the repository is freshly cloned.

   - If `composer` is not installed: download it from <https://getcomposer.org/Composer-Setup.exe>, then verify with `composer --version`.
   - The download takes ±1–2 minutes (±20 MB).
   - It succeeded if the `vendor/codeigniter4/framework/` folder appears and the message `Generating autoload files` is displayed.
   - For a production server (without dev packages): `composer install --no-dev`.

3. **Copy the environment file**:

   ```bash
   copy env .env
   ```

   On Linux/macOS: `cp env .env`.

4. **Create the database and import the data**:

   - Open phpMyAdmin (`http://localhost/phpmyadmin`).
   - Create the `db_arrivaliq` database.
   - Import `db_arrivaliq.sql`.

5. **Adjust `.env`**:

   ```ini
   app.baseURL = 'http://localhost/arrivaliq_ci4/public/'
   database.default.hostname = localhost
   database.default.database = db_arrivaliq
   database.default.username = root
   database.default.password =
   ```

6. **Check the Python path** in `app/Libraries/RandomForestEngine.php` (`pythonCandidates`). Adjust it to the Python installation on your machine (Windows example: `C:\Users\<user>\AppData\Local\Programs\Python\Python312\python.exe`).

7. **Start Apache and MySQL** from the XAMPP Control Panel.

8. **Open the application**: `http://localhost/arrivaliq_ci4/public/`.

9. **Verify the API**:

   ```bash
   curl http://localhost/arrivaliq_ci4/public/api/v1/status
   ```

## Installation via AI Agent

A single command runs the **entire** installation: check prerequisites → `composer install` → create `.env` → start Apache + MySQL → import the database → verify the API → open the application in the browser.

```bash
install.bat --ci
```

| Flag | Purpose |
|---|---|
| `--ci` | No 10-second pause at the end, safe for a non-interactive agent |
| `--no-open` | Do not open the browser at the end |
| `--force` | Re-import the database (clears the prediction history in `tb_predictions`) |

Safe to run repeatedly: an existing `vendor/` and `.env` are skipped, and the database import is automatically **skipped** when `tb_dataset_primer` already holds data — so the prediction history is never lost. Use `--force` only when you really do want to re-import.

If the XAMPP MySQL root account has a password, set it before running:

```bash
set MYSQL_PWD=yourpassword
install.bat --ci
```

Ready-to-paste prompt for an agent:

> Install ArrivalIQ on Windows (XAMPP in `C:\xampp`). Clone `https://github.com/15240984-byte/arrivaliq_ci4.git` into `C:/xampp/htdocs/arrivaliq_ci4`, then run `install.bat --ci --no-open` in that folder. Report the output of every step, and stop as soon as a step fails — do not modify any other file.

### Quick Start (Windows)

- Double-click **`Buka ArrivalIQ.bat`** to start Apache/MySQL and open the application in your browser.
- Double-click **`Matikan ArrivalIQ.bat`** to shut the server down.
- NOTE: the launcher assumes XAMPP is installed in `C:\xampp`. If yours is elsewhere, change the path inside the `.bat` file.

## Dataset and Model

- Primary dataset: **135 samples** (`tb_dataset_primer` / `reference/Dataset_ArrivalIQ.csv`).
  - Dataset link: [reference/Dataset_ArrivalIQ.csv](reference/Dataset_ArrivalIQ.csv) · [direct download (raw)](https://github.com/15240984-byte/arrivaliq_ci4/raw/main/reference/Dataset_ArrivalIQ.csv)
  - SQL version (schema + 135 rows of primary data): [db_arrivaliq.sql](db_arrivaliq.sql) · [direct download (raw)](https://github.com/15240984-byte/arrivaliq_ci4/raw/main/db_arrivaliq.sql)
- Features: `jarak`, `transportasi`, `durasi`, `kemacetan`.
- Target: lateness frequency within the last month.
- Model: `RandomForestClassifier(n_estimators=100, criterion="entropy", max_depth=10, class_weight="balanced")`.
- Evaluation:
  - 3-fold cross-validation accuracy (Altair AI Studio): **78.48%**.
  - Native in-sample ensemble accuracy after the leaf-reading bug fix: **81.48%** (110/135).
- Evaluation details: `reference/bukti/eval/model_eval_insample.json`.

## API

Base URL: `http://localhost/arrivaliq_ci4/public/api/v1`

| Method | Endpoint            | Function                                  |
|--------|---------------------|-------------------------------------------|
| GET    | `/status`           | Health check and model metadata           |
| POST   | `/predict`          | Prediction + recommendation + save record |
| GET    | `/history?limit=20` | Prediction history                        |
| GET    | `/history/{id}`     | Transaction detail                        |
| DELETE | `/history/{id}`     | Delete transaction                        |

### Request Example

```bash
curl -X POST http://localhost/arrivaliq_ci4/public/api/v1/predict \
  -H "Content-Type: application/json" \
  -d '{"jam_berangkat":"10:00","jam_masuk":"11:00","durasi":30,"jarak":"5-10 km","transportasi":"Motor","kemacetan":"sering"}'
```

### Response Example (abridged)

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

> Note: values such as `predicted_class` and `status_keterlambatan` are returned in Indonesian because they are the literal values produced by the model and the time-margin engine.

### Status Codes

| Code | Meaning                                                  |
|------|----------------------------------------------------------|
| 200 | Success                                                  |
| 400 | Empty request body                                       |
| 404 | Transaction ID not found                                 |
| 422 | Input validation failed                                  |
| 500 | Malformed JSON / invalid time format (not handled yet)   |

## Testing

- Unit/integration & E2E: see the project report file [`reference/Paper/LAPORAN_ARRIVAL_IQ_v6.docx`](reference/Paper/LAPORAN_ARRIVAL_IQ_v6.docx).
- Latency & stress test: `reference/bukti/stress/latency_stress_results.json`
  - Sequential predictions: p50 230.53 ms, p95 279.66 ms, p99 302.83 ms, 0% errors.
  - Status 200 requests / 20 concurrent: throughput 42.93 req/s, 0% errors.
- Model evaluation: `reference/bukti/eval/model_eval_insample.json`.
- Application logs: `writable/logs/`.

## Known Limitations

- Not deployed to the cloud; runs locally only.
- The API has no authentication and no rate limiting; CSRF is still disabled.
- Malformed JSON and invalid time values still produce HTTP 500.
- Timestamps are stored in UTC (`Asia/Jakarta` not yet applied).
- The dataset is limited to 135 respondents from a single campus, so the results are not yet generalisable.
- History deletion uses a GET link with a full page reload.

## Team

| Name                              | Role                              |
|-----------------------------------|-----------------------------------|
| Mohammad Haikal Aldirafy Rachman | Backend & API                     |
| Aril Abdul Fattah                | Machine Learning & Dataset        |
| Muhammad Abizar Yahya            | Frontend, Testing & Documentation |

## Disclaimer

Prediction results are statistical estimates based on historical data patterns and are not a guarantee of punctuality. This application was developed for academic purposes and is not intended for binding decisions.
