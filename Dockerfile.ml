# Python ML API Stage
FROM python:3.11-slim

WORKDIR /app

# Install health-check dependency
RUN apt-get update && apt-get install -y curl \
    && rm -rf /var/lib/apt/lists/*

# Install only the dependencies needed by the runtime API.
COPY requirements-runtime.txt .

RUN pip install --no-cache-dir -r requirements-runtime.txt

# Copy application files
COPY . .

# The classifier artifacts are generated from the tracked intent datasets.
RUN python train_classifier.py

# Expose port
EXPOSE 5000

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=30s --retries=3 \
    CMD python -c "import os, urllib.request; urllib.request.urlopen('http://localhost:' + os.getenv('PORT', '5000') + '/health', timeout=5)"

# Run the application
CMD ["python", "app.py"]
