<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function xw_db(): mysqli {
    static $db = null;
    if ($db instanceof mysqli) {
        return $db;
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli(XW_DB_HOST, XW_DB_USER, XW_DB_PASS, XW_DB_NAME);
    $db->set_charset('utf8mb4');
    return $db;
}
