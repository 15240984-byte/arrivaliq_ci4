#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import os
import sys
import json
import argparse
from typing import Dict, Any, Optional

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model_rf.joblib")
TREES_JSON_PATH = os.path.join(BASE_DIR, "rf_trees.json")


def traverse_tree(node: Dict[str, Any], sample: Dict[str, str]) -> str:
    """Traverse decision tree node recursively."""
    if node.get("type") == "leaf":
        return node.get("prediction", node.get("class", "1-2 kali"))

    feature = node.get("feature")
    value = sample.get(feature, "")
    branches = node.get("branches", {})

    if value in branches:
        return traverse_tree(branches[value], sample)

    return node.get("default", "1-2 kali")


def predict_native(sample: Dict[str, str]) -> Dict[str, Any]:
    """
    Inference menggunakan 100 Decision Trees (Altair AI Studio Ensemble)
    tanpa dependensi eksternal (Pure Python Standard Library).
    """
    if not os.path.isfile(TREES_JSON_PATH):
        raise FileNotFoundError(f"Ensemble trees tidak ditemukan di: {TREES_JSON_PATH}")

    with open(TREES_JSON_PATH, "r", encoding="utf-8") as f:
        trees = json.load(f)

    votes = {}
    classes = ["tidak pernah", "1-2 kali", "3-5 kali", "Lebih dari 5 kali"]
    for c in classes:
        votes[c] = 0

    for tree in trees:
        pred_label = traverse_tree(tree, sample)
        votes[pred_label] = votes.get(pred_label, 0) + 1

    total_trees = len(trees)
    probabilities = {}
    for c in classes:
        probabilities[c] = round((votes[c] / total_trees) * 100, 2)

    winner = max(votes, key=votes.get)
    confidence = probabilities[winner]

    return {
        "status": "success",
        "engine": "python_native_rf_100_trees",
        "predicted_class": winner,
        "confidence": confidence,
        "n_trees": total_trees,
        "probabilities": probabilities,
        "votes": votes,
        "input": sample
    }


def predict_sklearn(sample: Dict[str, str]) -> Optional[Dict[str, Any]]:
    """Inference menggunakan Scikit-Learn Model jika joblib tersedia."""
    try:
        import joblib
        import pandas as pd
        if not os.path.isfile(MODEL_PATH):
            return None

        bundle = joblib.load(MODEL_PATH)
        clf = bundle["classifier"]
        encoder = bundle["encoder"]
        classes = bundle["classes"]

        sample_df = pd.DataFrame([sample])
        X_encoded = encoder.transform(sample_df)

        predicted_class = clf.predict(X_encoded)[0]
        proba_matrix = clf.predict_proba(X_encoded)[0]

        probabilities = {}
        votes = {}
        for cls_name, prob in zip(classes, proba_matrix):
            pct = round(float(prob) * 100, 2)
            probabilities[cls_name] = pct
            votes[cls_name] = int(round(float(prob) * clf.n_estimators))

        return {
            "status": "success",
            "engine": "python_scikit_learn",
            "predicted_class": predicted_class,
            "confidence": probabilities.get(predicted_class, 0.0),
            "n_trees": clf.n_estimators,
            "probabilities": probabilities,
            "votes": votes,
            "input": sample
        }
    except Exception:
        return None


def run_prediction(jarak: str, transportasi: str, durasi: str, kemacetan: str) -> Dict[str, Any]:
    sample = {
        "jarak": str(jarak).strip(),
        "transportasi": str(transportasi).strip(),
        "durasi": str(durasi).strip(),
        "kemacetan": str(kemacetan).strip(),
    }

    res = predict_sklearn(sample)
    if res is not None:
        return res

    return predict_native(sample)


def main():
    parser = argparse.ArgumentParser(description="ArrivalIQ Random Forest Predictor (Python)")
    parser.add_argument("--jarak", type=str, default="<2 km")
    parser.add_argument("--transportasi", type=str, default="Motor")
    parser.add_argument("--durasi", type=str, default="15-30 mnt")
    parser.add_argument("--kemacetan", type=str, default="jarang")
    parser.add_argument("--json", type=str, help="Input parameter dalam bentuk string JSON")
    parser.add_argument("--b64", type=str, help="Input parameter dalam bentuk Base64 encoded JSON")

    args = parser.parse_args()

    if args.b64:
        import base64
        decoded = base64.b64decode(args.b64).decode("utf-8")
        data = json.loads(decoded)
        jarak = data.get("jarak", "<2 km")
        transportasi = data.get("transportasi", "Motor")
        durasi = data.get("durasi", "15-30 mnt")
        kemacetan = data.get("kemacetan", "jarang")
    elif args.json:
        data = json.loads(args.json)
        jarak = data.get("jarak", "<2 km")
        transportasi = data.get("transportasi", "Motor")
        durasi = data.get("durasi", "15-30 mnt")
        kemacetan = data.get("kemacetan", "jarang")
    else:
        jarak = args.jarak
        transportasi = args.transportasi
        durasi = args.durasi
        kemacetan = args.kemacetan

    try:
        result = run_prediction(jarak, transportasi, durasi, kemacetan)
        print(json.dumps(result, indent=2))
    except Exception as e:
        error_output = {
            "status": "error",
            "message": str(e)
        }
        print(json.dumps(error_output))
        sys.exit(1)


if __name__ == "__main__":
    main()
