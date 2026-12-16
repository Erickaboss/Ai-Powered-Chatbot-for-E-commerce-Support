<?php
require_once __DIR__ . '/config/env.php';

mysqli_report(MYSQLI_REPORT_OFF);
$connection = mysqli_init();
$connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
$sslCa = getenv('DB_SSL_CA') ?: '';
$flags = 0;
if ($sslCa !== '' && is_readable($sslCa)) {
    $connection->ssl_set(null, null, $sslCa, null, null);
    $connection->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    $flags = MYSQLI_CLIENT_SSL;
} elseif ($sslCa !== '') {
    http_response_code(503);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'unavailable', 'service' => 'database_tls']);
    exit;
}
$connected = @$connection->real_connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'ecommerce_chatbot',
    (int)(getenv('DB_PORT') ?: 3306),
    null,
    $flags
);

header('Content-Type: application/json');
if (!$connected || !$connection->query('SELECT 1')) {
    http_response_code(503);
    echo json_encode(['status' => 'unavailable', 'service' => 'database']);
    exit;
}

$connection->close();
echo json_encode(['status' => 'ok']);
