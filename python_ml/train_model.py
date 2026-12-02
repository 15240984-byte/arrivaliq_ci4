#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
=============================================================================
ArrivalIQ - Production Machine Learning Pipeline (Random Forest Classifier)
=============================================================================
Arsitektur    : Supervised Ensemble Learning
Dataset       : Dataset_ArrivalIQ.csv (135 sampel mobilitas perjalanan mahasiswa)
Estimator     : RandomForestClassifier (100 Decision Trees, Entropy/Gain Ratio)
Tujuan        : Klasifikasi Multiclass Frekuensi Keterlambatan Kampus
Author        : ArrivalIQ Senior ML Engineering Team
=============================================================================
"""

import os
import sys
import json
import logging
from typing import Dict, Any, Tuple, List

import numpy as np
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import StratifiedKFold, cross_val_score
from sklearn.preprocessing import OneHotEncoder
from sklearn.metrics import classification_report, confusion_matrix, accuracy_score
import joblib

# Konfigurasi Logging Standar Industri
logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s [%(levelname)s] (%(filename)s:%(lineno)d) - %(message)s"
)
logger = logging.getLogger("ArrivalIQ_ML")

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATASET_PATH = os.path.join(BASE_DIR, "..", "ai_reference", "Dataset_ArrivalIQ.csv")
MODEL_EXPORT_PATH = os.path.join(BASE_DIR, "model_rf.joblib")
META_EXPORT_PATH = os.path.join(BASE_DIR, "model_meta.json")

# Kategori Fitur Baku sesuai Domain Mobilitas ArrivalIQ
FEATURE_COLS = ["jarak", "transportasi", "durasi", "kemacetan"]
TARGET_COL = "frekuensi_terlambat"


class ArrivalIQModelTrainer:
    """
    Pipeline Pelatihan Model Random Forest Multiclass ArrivalIQ.
    Menggunakan One-Hot Encoding dan Stratified 3-Fold Cross Validation.
    """

    def __init__(self, n_estimators: int = 100, random_state: int = 2001):
        self.n_estimators = n_estimators
        self.random_state = random_state
        self.encoder = OneHotEncoder(sparse_output=False, handle_unknown="ignore")
        self.classifier = RandomForestClassifier(
            n_estimators=self.n_estimators,
            criterion="entropy",  # Ekuivalen matematis information gain / gain ratio
            max_depth=10,
            random_state=self.random_state,
            class_weight="balanced"
        )
        self.is_trained = False
        self.feature_names: List[str] = []
        self.classes_: List[str] = []

    def load_and_preprocess(self, csv_path: str) -> Tuple[pd.DataFrame, pd.Series]:
        """Memuat dataset CSV dan memisahkan matriks fitur (X) dan target (y)."""
        if not os.path.isfile(csv_path):
            raise FileNotFoundError(f"Dataset tidak ditemukan di path: {csv_path}")

        logger.info(f"Memuat dataset primer dari: {csv_path}")
        df = pd.read_csv(csv_path)

        # Standardisasi nama kolom (lowercase & trim)
        df.columns = [c.strip().lower() for c in df.columns]

        # Validasi kelengkapan atribut
        for col in FEATURE_COLS:
            if col not in df.columns:
                raise ValueError(f"Kolom atribut wajib '{col}' tidak ditemukan di dataset.")

        # Deteksi kolom target
        possible_targets = [c for c in df.columns if "terlambat" in c or "label" in c]
        if not possible_targets:
            raise ValueError("Kolom target keterlambatan tidak ditemukan.")
        target_name = possible_targets[0]

        X = df[FEATURE_COLS].copy()
        y = df[target_name].astype(str).str.strip()

        logger.info(f"Dataset berhasil dimuat: {len(df)} sampel data primer.")
        logger.info(f"Distribusi kelas target:\n{y.value_counts()}")
        return X, y

    def train_and_evaluate(self, X: pd.DataFrame, y: pd.Series) -> Dict[str, Any]:
        """Melatih model Random Forest dan menghitung metrik evaluasi komprehensif."""
        logger.info("Melakukan One-Hot Encoding pada variabel kategorikal...")
        X_encoded = self.encoder.fit_transform(X)
        self.feature_names = self.encoder.get_feature_names_out(FEATURE_COLS).tolist()

        # Stratified 3-Fold Cross Validation (Sesuai Konfigurasi Altair AI Studio)
        logger.info("Mengevaluasi model menggunakan 3-Fold Stratified Cross Validation...")
        skf = StratifiedKFold(n_splits=3, shuffle=True, random_state=self.random_state)
        cv_scores = cross_val_score(self.classifier, X_encoded, y, cv=skf, scoring="accuracy")

        logger.info(f"3-Fold CV Accuracy: {cv_scores.mean() * 100:.2f}% (Std: {cv_scores.std() * 100:.2f}%)")

        # Fit pada seluruh data primer
        self.classifier.fit(X_encoded, y)
        self.is_trained = True
        self.classes_ = self.classifier.classes_.tolist()

        # In-sample prediction untuk verifikasi
        y_pred = self.classifier.predict(X_encoded)
        acc_train = accuracy_score(y, y_pred)
        report = classification_report(y, y_pred, output_dict=True)
        cm = confusion_matrix(y, y_pred, labels=self.classes_).tolist()

        # Hitung Feature Importance (Gini / Entropy Importance)
        importances = self.classifier.feature_importances_
        feature_importance_map = {}
        for feat_name, imp in zip(self.feature_names, importances):
            # Agregasi ke fitur asal
            orig_col = feat_name.split("_")[0]
            feature_importance_map[orig_col] = feature_importance_map.get(orig_col, 0.0) + float(imp)

        # Normalisasi ke 100%
        total_imp = sum(feature_importance_map.values())
        feature_importance_pct = {k: round((v / total_imp) * 100, 2) for k, v in feature_importance_map.items()}

        metrics = {
            "cv_accuracy_mean": round(float(cv_scores.mean() * 100), 2),
            "cv_accuracy_std": round(float(cv_scores.std() * 100), 2),
            "train_accuracy": round(float(acc_train * 100), 2),
            "classes": self.classes_,
            "feature_importance": feature_importance_pct,
            "confusion_matrix": cm,
            "classification_report": report
        }

        logger.info(f"Pelatihan selesai. Akurasi Pelatihan: {metrics['train_accuracy']}%")
        logger.info(f"Feature Importance (Agregat): {feature_importance_pct}")
        return metrics

    def export_artifacts(self, model_path: str, meta_path: str, metrics: Dict[str, Any]) -> None:
        """Mengekspor model terlatih ke format joblib dan metadata JSON."""
        logger.info(f"Menyimpan serialized model ke: {model_path}")
        joblib.dump({
            "classifier": self.classifier,
            "encoder": self.encoder,
            "feature_cols": FEATURE_COLS,
            "classes": self.classes_
        }, model_path)

        meta = {
            "model_type": "RandomForestClassifier",
            "n_estimators": self.n_estimators,
            "criterion": "entropy",
            "features": FEATURE_COLS,
            "classes": self.classes_,
            "metrics": metrics,
            "ablation_reference": {
                "durasi": 31.52,
                "transportasi": 36.97,
                "jarak": 46.97,
                "kemacetan": 81.52
            }
        }

        logger.info(f"Menyimpan metadata model ke: {meta_path}")
        with open(meta_path, "w", encoding="utf-8") as f:
            json.dump(meta, f, indent=4)

        logger.info("Artefak Machine Learning berhasil diekspor sepenuhnya.")


def main():
    print("=" * 70)
    print("  ArrivalIQ - Pipeline Pelatihan Machine Learning (Python Scikit-Learn)")
    print("=" * 70)

    trainer = ArrivalIQModelTrainer(n_estimators=100, random_state=2001)
    X, y = trainer.load_and_preprocess(DATASET_PATH)
    metrics = trainer.train_and_evaluate(X, y)
    trainer.export_artifacts(MODEL_EXPORT_PATH, META_EXPORT_PATH, metrics)

    print("\n[OK] Pipeline selesai secara sukses.")
    print(f"File Model    : {MODEL_EXPORT_PATH}")
    print(f"File Metadata : {META_EXPORT_PATH}")


if __name__ == "__main__":
    main()
