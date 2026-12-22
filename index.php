<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/track.php';
xw_track('/-/');
$ip = xw_client_ip();
$server = xw_server_ip();
$stats = xw_stats();
$where = xw_is_local($ip) ? '局域网' : '公网';
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
    <title>小吴网站</title>
    <link rel="icon" href="./favicon.ico">
    <link rel="stylesheet" href="./styels.css">
</head>
<font face="方正有猫在简体">
    <center>
        <body background="https://t.mwm.moe/lai" style="background-repeat:no-repeat;
                background-size:100% 100%;
                background-attachment:fixed;">
            <video controls>
                    <source src="./video/跳舞视频.mp4">
                </video>
            <div class="toggle-button" id="toggle-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.05 2.53L5.82 21H12v-3.73zM12 5.9c1.19 0 2.2.98 2.2 2.2s-.98 2.2-2.2 2.2-2.2-.98-2.2-2.2.98-2.2 2.2-2.2zm0 9.9c-1.19 0-2.2-.98-2.2-2.2s.98-2.2 2.2-2.2 2.2.98 2.2 2.2-.98 2.2-2.2 2.2z"/></svg>
            </div>
            <div id="content">
                <p>版权所有 2020~<span id="copyright-year">年份</span>，All Rights Reserved.<a href="https://icp.gov.moe/?keyword=20240997" target="_blank">萌ICP备20240997号</a></p>
                <h3>点击星星图标切换深绿模式。</h3>
            </div>
            <div class="ip-box">
                <p>你的 IP：<b><?php echo htmlspecialchars($ip, ENT_QUOTES, 'UTF-8'); ?></b>（<?php echo $where; ?>）</p>
                <p>网站本机 IP：<b><?php echo htmlspecialchars($server, ENT_QUOTES, 'UTF-8'); ?></b></p>
                <p>今日访问 <b><?php echo (int)$stats['today']; ?></b> 次 / 今日独立 IP <b><?php echo (int)$stats['today_ips']; ?></b></p>
                <p>累计访问 <b><?php echo (int)$stats['total']; ?></b> 次 / 累计独立 IP <b><?php echo (int)$stats['ips']; ?></b>
                    · <a href="./log/">查看日志与统计</a></p>
            </div>
        <hr/>
        <a id="reload"><button>刷新</button></a>
        <h5><a id="reload" href="#">刷新</a></h5>
        <a href="./demo/demo.html"><button>图标制作（萌icp专用）</button></a>
        <a href="./demo/demo.html">图标制作（萌icp专用）</a>
        <a href="./http/"><button>HTTP状态码查询</button></a>
        <a href="./http/">HTTP状态码查询</a>
        <p><a href="./color.html">检测显示器</a></p>
        <button id="qp">全屏</button>
        <button id="toggle-wallpaper">切换壁纸</button>
        <h5><a id="toggle-wallpaper">切换壁纸（不可用）</a></h5>
        <a id="music"><button>启动音乐</button></a>
        <a href="./image/index.html">电脑壁纸</a>
        <h5><a id="music">音乐播放器</a></h5>
        <h5>测试</h5>
        <a href="./dubaji"><button>毒霸姬</button></a>
        <h5><a href="./dubaji">毒霸姬</a></h5>
        <a href="./craft"><button>AlsakaCraft</button></a>
        <h5><a href="./craft">AlsakaCraft</a></h5>
        <a href="./Hips"><button>勒索病毒查杀工具（小吴自制易语言版本）</button></a>
        <h5><a href="./Hips">勒索病毒查杀工具（小吴自制易语言版本）</a></h5>
        <a href="./log/"><button>网站日志</button></a>
        <h5><a href="./log/">网站日志</a></h5>
        <music src="./music/荡起双桨DJ版.mp3"></music>
    </center>
</font>
<script>window.__xwTracked = true;</script>
<script src="all.js"></script>
</html>
