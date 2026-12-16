# Quick Start Checklist

## Docker Compose

1. Copy `.env.example` to `.env`.
2. Start the PHP app, MySQL database, and ML API:
   ```bash
   docker compose up --build -d
   ```
3. Open `http://localhost:8080`.
4. Confirm service health:
   ```bash
   curl http://localhost:8080/health.php
   curl http://localhost:5000/health
   ```

On the first run, Compose initializes the MySQL volume from `database.sql` and trains the SVM from the tracked intent datasets as part of the ML image build.

## XAMPP and local ML API

1. Import `database.sql` into MySQL.
2. Copy `.env.example` to `.env` and set your database credentials.
3. Run the website at `http://localhost/ecommerce-chatbot`.
4. To run the ML API, from `chatbot-ml`:
   ```bash
   python -m pip install -r requirements-runtime.txt
   python train_classifier.py
   python app.py
   ```

## Admin account

No administrator is seeded. Register an account, then promote it using MySQL:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

For Render deployment and external MySQL setup, see `DEPLOYMENT_GUIDE.md`.
