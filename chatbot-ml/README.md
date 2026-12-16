# Chatbot ML API

The runtime API uses a lightweight SVM intent classifier trained from the tracked intent datasets. Classifier files are generated during the Docker image build, so model binaries do not need to be committed.

## Run locally

```bash
cd chatbot-ml
python -m pip install -r requirements-runtime.txt
python train_classifier.py
python app.py
```

The API listens on port `5000` by default. Set `PORT` when running on a platform such as Render. Set `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, and `DB_NAME` to enable database-backed recommendations and session memory. Without a database connection, intent prediction and health checks still work.

Optional BERT and semantic-search features require the additional packages and model files described in `requirements.txt`; they are not included in the lightweight runtime image.

## Endpoints

- `GET /health` — API and classifier status
- `POST /predict` — classify a message
- `POST /predict/all` — compatibility response with classifier output
- `POST /chat` — intent, product recommendations, and response pipeline
- `GET /models/performance` — available model metadata
- `GET /intents` — intent tags
