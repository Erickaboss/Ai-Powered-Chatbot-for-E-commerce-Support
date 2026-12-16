# Quick Reference - E-Commerce Chatbot

## Start with Docker Compose

```bash
cp .env.example .env
docker compose up --build -d
```

Open `http://localhost:8080`. Compose starts MySQL, PHP/Apache, and the Flask ML API. On a fresh database, `database.sql` is loaded automatically.

## Start with XAMPP

1. Import `database.sql` into MySQL:
   ```bash
   mysql -u root -p < database.sql
   ```
2. Copy `.env.example` to `.env` and set your database credentials.
3. Visit `http://localhost/ecommerce-chatbot`.
4. To run the ML API, install `chatbot-ml/requirements-runtime.txt`, run `python train_classifier.py`, then `python app.py` from `chatbot-ml`.

## Admin access

There is no seeded administrator account. Register with your own email, then promote that account in MySQL:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

The sample customer accounts use `password123`; change or remove them before a public launch.

## Configuration

Use `.env` or platform environment variables for `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`, `SITE_URL`, `ML_API_URL`, and optional API keys. Do not commit `.env` or `config/secrets.php`.

## Useful checks

```bash
php -l api/chatbot.php
cd chatbot-ml
python train_classifier.py
python app.py
```

## Docker Compose commands

```bash
docker compose logs -f app
docker compose logs -f ml-api
docker compose logs -f db
docker compose down
```

The application is available on port `8080`, MySQL on `3306`, and the ML API on `5000`.
