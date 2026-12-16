<?php
require_once __DIR__ . '/config/env.php';

mysqli_report(MYSQLI_REPORT_OFF);
$connection = mysqli_init();
$connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
$connected = @$connection->real_connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'ecommerce_chatbot',
    (int)(getenv('DB_PORT') ?: 3306)
);

header('Content-Type: application/json');
if (!$connected || !$connection->query('SELECT 1')) {
    http_response_code(503);
    echo json_encode(['status' => 'unavailable', 'service' => 'database']);
    exit;
}

$connection->close();
echo json_encode(['status' => 'ok']);
