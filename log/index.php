<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/inc/track.php';
xw_track('/-/log/');
$stats = xw_stats();
$db = xw_db();

$recent = $db->query('SELECT ip, path, ua, referer, is_local, created_at FROM visits ORDER BY id DESC LIMIT 200');
$daily = $db->query("SELECT DATE(created_at) AS d, COUNT(*) AS c, COUNT(DISTINCT ip) AS u FROM visits GROUP BY DATE(created_at) ORDER BY d DESC LIMIT 30");
$top_ip = $db->query('SELECT ip, COUNT(*) AS c, MAX(created_at) AS last_seen FROM visits GROUP BY ip ORDER BY c DESC LIMIT 30');
$top_path = $db->query('SELECT path, COUNT(*) AS c FROM visits GROUP BY path ORDER BY c DESC LIMIT 20');

$old = [];
$dir = __DIR__ . '/W3SVC1';
if (is_dir($dir)) {
    foreach (glob($dir . '/u_ex*.log') ?: [] as $f) {
        $old[] = basename($f);
    }
    rsort($old);
}

header('Content-Type: text/html; charset=utf-8');
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
    <title>日志查看器</title>
    <link rel="stylesheet" href="../styels.css">
    <style>
        body { font-family: "Microsoft YaHei", Arial, sans-serif; margin: 16px; }
        .cards { display: flex; flex-wrap: wrap; gap: 12px; margin: 12px 0; }
        .card { border: 1px solid #ccc; padding: 10px 16px; min-width: 140px; background: #fff9; }
        table { border-collapse: collapse; width: 100%; background: #fffc; margin: 12px 0; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; font-size: 13px; text-align: left; }
        th { background: #eee; }
        .muted { color: #666; font-size: 12px; }
        .local { color: #0a7; }
        .wan { color: #c60; }
        a { color: #06c; }
    </style>
</head>
<body>
    <h1>日志查看器</h1>
    <p>
        <a href="../">主页</a>
        · <a href="./ftp.html">ftp日志</a>
        · <a href="./">刷新</a>
    </p>
    <div class="cards">
        <div class="card">今日访问<br><b><?php echo (int)$stats['today']; ?></b></div>
        <div class="card">今日独立 IP<br><b><?php echo (int)$stats['today_ips']; ?></b></div>
        <div class="card">累计访问<br><b><?php echo (int)$stats['total']; ?></b></div>
        <div class="card">累计独立 IP<br><b><?php echo (int)$stats['ips']; ?></b></div>
    </div>

    <h2>最近访问</h2>
    <table>
        <tr><th>时间</th><th>IP</th><th>来源</th><th>路径</th><th>User-Agent</th></tr>
        <?php while ($row = $recent->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($row['created_at']); ?></td>
            <td><?php echo h($row['ip']); ?></td>
            <td class="<?php echo $row['is_local'] ? 'local' : 'wan'; ?>"><?php echo $row['is_local'] ? '局域网' : '公网'; ?></td>
            <td><?php echo h($row['path']); ?></td>
            <td class="muted"><?php echo h($row['ua']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>按 IP 统计</h2>
    <table>
        <tr><th>IP</th><th>次数</th><th>最近访问</th></tr>
        <?php while ($row = $top_ip->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($row['ip']); ?></td>
            <td><?php echo (int)$row['c']; ?></td>
            <td><?php echo h($row['last_seen']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>按页面统计</h2>
    <table>
        <tr><th>路径</th><th>次数</th></tr>
        <?php while ($row = $top_path->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($row['path']); ?></td>
            <td><?php echo (int)$row['c']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>每日统计</h2>
    <table>
        <tr><th>日期</th><th>访问</th><th>独立 IP</th></tr>
        <?php while ($row = $daily->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($row['d']); ?></td>
            <td><?php echo (int)$row['c']; ?></td>
            <td><?php echo (int)$row['u']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>旧 IIS 日志（W3SVC1 归档）</h2>
    <p class="muted">以前 Windows/IIS 留下的 u_exYYMMDD.log，点开可看原文。新访问已经记进 MySQL，不用再点「当日网站日志」去猜文件名。</p>
    <ul>
        <?php foreach ($old as $name): ?>
            <li><a href="./W3SVC1/<?php echo h($name); ?>"><?php echo h($name); ?></a></li>
        <?php endforeach; ?>
        <?php if (!$old): ?>
            <li>没有找到旧日志文件</li>
        <?php endif; ?>
    </ul>
</body>
</html>
