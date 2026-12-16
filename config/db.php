<?php
// Load environment variables from .env
require_once __DIR__ . '/env.php';

// Load local secrets (not committed to git)
if (file_exists(__DIR__ . '/secrets.php')) {
    require_once __DIR__ . '/secrets.php';
}

// Database configuration
defined('DB_HOST') || define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
defined('DB_PORT') || define('DB_PORT', (int)(getenv('DB_PORT') ?: 3306));
defined('DB_USER') || define('DB_USER', getenv('DB_USER') ?: 'root');
defined('DB_PASS') || define('DB_PASS', getenv('DB_PASS') ?: '');
defined('DB_NAME') || define('DB_NAME', getenv('DB_NAME') ?: 'ecommerce_chatbot');
defined('DB_SSL_CA') || define('DB_SSL_CA', getenv('DB_SSL_CA') ?: '');

// OpenAI API Key (optional)
defined('OPENAI_API_KEY') || define('OPENAI_API_KEY', getenv('OPENAI_API_KEY') ?: '');

// Site config (from .env with fallbacks)
defined('SITE_NAME') || define('SITE_NAME', getenv('SITE_NAME') ?: 'AI-Powered Chatbot For E-commerce Support');
defined('SITE_URL')  || define('SITE_URL', getenv('SITE_URL') ?: (getenv('RENDER_EXTERNAL_URL') ?: 'http://localhost/ecommerce-chatbot'));
defined('CURRENCY')  || define('CURRENCY', getenv('CURRENCY') ?: 'RWF');
defined('CURRENCY_SYMBOL') || define('CURRENCY_SYMBOL', CURRENCY . ' ');

// Admin contact (from .env with fallbacks)
defined('ADMIN_EMAIL') || define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'ericniringiyimana123@gmail.com');
defined('ADMIN_NAME')  || define('ADMIN_NAME', getenv('ADMIN_NAME') ?: 'Admin');
defined('ADMIN_PHONE') || define('ADMIN_PHONE', getenv('ADMIN_PHONE') ?: '+250782877559');

// ── Google Custom Search API (for auto product images) ──
defined('GOOGLE_CSE_KEY') || define('GOOGLE_CSE_KEY', getenv('GOOGLE_CSE_KEY') ?: (defined('_GOOGLE_CSE_KEY') ? _GOOGLE_CSE_KEY : ''));
defined('GOOGLE_CSE_CX') || define('GOOGLE_CSE_CX', getenv('GOOGLE_CSE_CX') ?: (defined('_GOOGLE_CSE_CX') ? _GOOGLE_CSE_CX : ''));
// Set your Gemini API key in config/secrets.php (not committed to git)
defined('GEMINI_API_KEY') || define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: (defined('_GEMINI_KEY') ? _GEMINI_KEY : ''));

// ── Email config (Gmail SMTP) ─────────────────────────────────
// Set your SMTP credentials in config/secrets.php (not committed to git)
defined('BREVO_API_KEY') || define('BREVO_API_KEY', getenv('BREVO_API_KEY') ?: '');
defined('SMTP_HOST') || define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
defined('SMTP_PORT') || define('SMTP_PORT', (int)(getenv('SMTP_PORT') ?: 587));
defined('SMTP_USER') || define('SMTP_USER', getenv('SMTP_USER') ?: (defined('_SMTP_USER') ? _SMTP_USER : ''));
defined('SMTP_PASS') || define('SMTP_PASS', getenv('SMTP_PASS') ?: (defined('_SMTP_PASS') ? _SMTP_PASS : ''));
defined('SMTP_FROM_NAME') || define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: SITE_NAME);

function connectDB(): mysqli {
    $connection = mysqli_init();
    $connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $flags = 0;

    if (DB_SSL_CA !== '') {
        if (!is_readable(DB_SSL_CA)) {
            throw new RuntimeException('Configured DB_SSL_CA file is not readable.');
        }
        $connection->ssl_set(null, null, DB_SSL_CA, null, null);
        $connection->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
        $flags = MYSQLI_CLIENT_SSL;
    }

    $connection->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT, null, $flags);
    $connection->set_charset('utf8mb4');
    return $connection;
}

function getDB(): mysqli {
    static $conn = null;
    if ($conn === null) {
        try {
            $conn = connectDB();
        } catch (Throwable $e) {
            http_response_code(503);
            error_log('Database connection failed: ' . $e->getMessage());
            die(json_encode(['error' => 'Database connection failed. Check the database settings.']));
        }
    }
    return $conn;
}
$conn = getDB();
