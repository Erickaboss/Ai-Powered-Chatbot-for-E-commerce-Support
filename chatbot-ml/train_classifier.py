"""Train the lightweight SVM classifier used by the runtime API."""

from __future__ import annotations

import json
import pickle
from pathlib import Path

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.preprocessing import LabelEncoder
from sklearn.svm import LinearSVC

from dataset_utils import build_training_samples, load_merged_intents


BASE_DIR = Path(__file__).resolve().parent
MODEL_DIR = BASE_DIR / "models"


def train() -> None:
    dataset_paths = (
        BASE_DIR / "dataset" / "intents.json",
        BASE_DIR / "dataset" / "intents_part2.json",
    )
    intent_data = load_merged_intents(dataset_paths)
    samples, labels = build_training_samples(intent_data)
    if not samples or len(set(labels)) < 2:
        raise RuntimeError("The intent datasets need examples for at least two intent classes.")

    label_encoder = LabelEncoder()
    encoded_labels = label_encoder.fit_transform(labels)
    vectorizer = TfidfVectorizer(ngram_range=(1, 2), max_features=20000, sublinear_tf=True)
    vectors = vectorizer.fit_transform(samples)
    classifier = LinearSVC()
    classifier.fit(vectors, encoded_labels)

    MODEL_DIR.mkdir(parents=True, exist_ok=True)
    artifacts = {
        "label_encoder.pkl": label_encoder,
        "tfidf_vectorizer.pkl": vectorizer,
        "svm_linear.pkl": classifier,
    }
    for filename, artifact in artifacts.items():
        with (MODEL_DIR / filename).open("wb") as output:
            pickle.dump(artifact, output, protocol=pickle.HIGHEST_PROTOCOL)

    results = {
        "model_name": "SVM (Linear)",
        "model_version": "runtime-trained",
        "accuracy": None,
        "test_accuracy": None,
        "num_classes": len(label_encoder.classes_),
        "vectorizer": {"vocabulary_size": len(vectorizer.vocabulary_)},
    }
    (MODEL_DIR / "model_results.json").write_text(
        json.dumps(results, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"Trained SVM on {len(samples)} examples across {len(label_encoder.classes_)} intents.")


if __name__ == "__main__":
    train()
