<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/track.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$path = (string)($_POST['path'] ?? $_GET['path'] ?? '/');
xw_track($path);
echo json_encode([
    'ok' => true,
    'ip' => xw_client_ip(),
    'server' => xw_server_ip(),
    'stats' => xw_stats(),
], JSON_UNESCAPED_UNICODE);
