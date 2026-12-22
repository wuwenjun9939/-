<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

function xw_client_ip(): string {
    $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (empty($_SERVER[$key])) {
            continue;
        }
        $raw = explode(',', (string)$_SERVER[$key])[0];
        $ip = trim($raw);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    return '0.0.0.0';
}

function xw_server_ip(): string {
    $candidates = [];
    if (!empty($_SERVER['SERVER_ADDR']) && $_SERVER['SERVER_ADDR'] !== '127.0.0.1') {
        $candidates[] = $_SERVER['SERVER_ADDR'];
    }
    $out = trim((string)@shell_exec("hostname -I 2>/dev/null"));
    foreach (preg_split('/\s+/', $out) as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            continue;
        }
        if ($ip === '127.0.0.1' || str_starts_with($ip, '198.18.') || str_starts_with($ip, '172.31.')) {
            continue;
        }
        $candidates[] = $ip;
    }
    foreach ($candidates as $ip) {
        if (str_starts_with($ip, '192.168.')) {
            return $ip;
        }
    }
    foreach ($candidates as $ip) {
        if (xw_is_local($ip) && $ip !== '127.0.0.1') {
            return $ip;
        }
    }
    return $candidates[0] ?? (string)($_SERVER['SERVER_ADDR'] ?? '127.0.0.1');
}

function xw_is_local(string $ip): bool {
    if ($ip === '127.0.0.1' || $ip === '::1') {
        return true;
    }
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return false;
    }
    $public = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    return $public === false;
}

function xw_track(?string $path = null): bool {
    $ip = xw_client_ip();
    $path = $path ?? (string)($_SERVER['REQUEST_URI'] ?? '/');
    $path = strtok($path, '?') ?: '/';
    if (strlen($path) > 500) {
        $path = substr($path, 0, 500);
    }
    $skip = ['/track.php', '/favicon.ico'];
    foreach ($skip as $s) {
        if (str_ends_with($path, $s)) {
            return false;
        }
    }
    $ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500);
    $ref = substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 500);
    $method = substr((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'), 0, 8);
    $db = xw_db();
    $chk = $db->prepare('SELECT id FROM visits WHERE ip = ? AND path = ? AND created_at >= (NOW() - INTERVAL 2 SECOND) LIMIT 1');
    $chk->bind_param('ss', $ip, $path);
    $chk->execute();
    if ($chk->get_result()->fetch_row()) {
        return false;
    }
    $local = xw_is_local($ip) ? 1 : 0;
    $ins = $db->prepare('INSERT INTO visits (ip, path, method, ua, referer, is_local, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
    $ins->bind_param('sssssi', $ip, $path, $method, $ua, $ref, $local);
    $ins->execute();
    return true;
}

function xw_stats(): array {
    $db = xw_db();
    $total = (int)$db->query('SELECT COUNT(*) FROM visits')->fetch_row()[0];
    $today = (int)$db->query("SELECT COUNT(*) FROM visits WHERE created_at >= CURDATE()")->fetch_row()[0];
    $ips = (int)$db->query('SELECT COUNT(DISTINCT ip) FROM visits')->fetch_row()[0];
    $today_ips = (int)$db->query("SELECT COUNT(DISTINCT ip) FROM visits WHERE created_at >= CURDATE()")->fetch_row()[0];
    return compact('total', 'today', 'ips', 'today_ips');
}
