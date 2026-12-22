<?php

$REAL_PAGE     = 'page/info.php';              
$DECOY_PAGE    = __DIR__ . '/fake-bot.php';      
$LOG_FILE      = __DIR__ . '/logs.txt';
$VISITORS_HTML = __DIR__ . '/visitors.html';   

function log_hit($type) {
    global $LOG_FILE;
    @file_put_contents($LOG_FILE,
        date('Y-m-d H:i:s') . " | " . $type . " | " . $_SERVER['REMOTE_ADDR'] . " | " .
        (isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '-') . " | " .
        (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '-') . "\n",
        FILE_APPEND
    );
}

/* 🌍 Geo lookup */
function get_geo($ip) {
    $ctx = stream_context_create(['http' => ['timeout' => 3]]);
    $json = @file_get_contents(
        "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,regionName,city,isp,org,as,query",
        false, $ctx
    );
    if (!$json) return [];
    $d = json_decode($json, true);
    return (isset($d['status']) && $d['status'] === 'success') ? $d : [];
}

/* 🚩 Flag emoji */
function flag($cc) {
    if (!$cc || strlen($cc) !== 2) return '🏴';
    $cc = strtoupper($cc);
    return mb_chr(0x1F1E6 + ord($cc[0]) - 65, 'UTF-8')
         . mb_chr(0x1F1E6 + ord($cc[1]) - 65, 'UTF-8');
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/* 📝 تسجيل الزائر فـ visitors.html (HTML كامل) */
function log_visitor() {
    global $VISITORS_HTML;

    $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($parts[0]);
    } elseif (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    $ua   = $_SERVER['HTTP_USER_AGENT'] ?? '-';
    $time = date('Y-m-d H:i:s');

    /* Geo */
    $geo  = get_geo($ip);
    $city    = $geo['city']        ?? 'Unknown';
    $country = $geo['country']     ?? 'Unknown';
    $cc      = $geo['countryCode'] ?? '';
    $region  = $geo['regionName']  ?? '-';
    $isp     = $geo['isp']         ?? '-';
    $org     = $geo['org']         ?? '-';
    $asn     = $geo['as']          ?? '-';
    $fl      = flag($cc);

    /* Device */
    $ua_low = strtolower($ua);
    $device = 'Desktop';
    if (preg_match('/mobile|android|iphone|ipod/', $ua_low)) $device = 'Mobile';
    if (preg_match('/ipad|tablet/', $ua_low)) $device = 'Tablet';

    /* Srow HTML */
    $row  = "<tr>";
    $row .= "<td>" . e($time) . "</td>";
    $row .= "<td><strong>" . e($ip) . "</strong></td>";
    $row .= "<td>" . e($city) . "</td>";
    $row .= "<td>" . e($country) . " <span class='flag'>" . $fl . "</span></td>";
    $row .= "<td>" . e($region) . "</td>";
    $row .= "<td>" . e($isp) . "</td>";
    $row .= "<td>" . e($org) . "</td>";
    $row .= "<td>" . e($asn) . "</td>";
    $row .= "<td>" . e($device) . "</td>";
    $row .= "<td style='font-size:11px;opacity:.8'>" . e($ua) . "</td>";
    $row .= "</tr>\n";

    /* إلا الملف ما كانش، صايبو بالهيكل */
    if (!file_exists($VISITORS_HTML)) {
        $head = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Visitors Log</title>
<style>
  body{font-family:system-ui,Arial,sans-serif;background:#0f172a;color:#e2e8f0;margin:0;padding:20px}
  .wrap{max-width:1400px;margin:auto}
  h1{color:#38bdf8;text-align:center;margin-bottom:6px}
  .sub{text-align:center;color:#94a3b8;font-size:13px;margin-bottom:20px}
  .tg{display:block;width:220px;margin:0 auto 25px;padding:12px;background:#0088cc;color:#fff;
      text-align:center;font-weight:bold;border-radius:50px;text-decoration:none;
      box-shadow:0 4px 15px rgba(0,136,204,.4);transition:.3s}
  .tg:hover{background:#006699;transform:translateY(-3px)}
  table{width:100%;border-collapse:collapse;background:#1e293b;border-radius:10px;overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,.4);font-size:13px}
  th{background:#334155;color:#38bdf8;padding:12px 8px;text-align:left;font-size:12px;letter-spacing:1px}
  td{padding:10px 8px;border-bottom:1px solid #334155}
  tr:hover{background:#273449}
  .flag{font-size:1.3em;margin-left:4px}
  .none{text-align:center;color:#94a3b8;padding:40px}
</style>
</head>
<body>
<div class="wrap">
  <h1>🌍 Visitors Log</h1>
  <div class="sub">All real visitors — IP, geo, date, device</div>
  <a class="tg" href="https://t.me/java980" target="_blank">📱 @java980 on Telegram</a>
  <table>
    <thead>
      <tr>
        <th>Date & Time</th>
        <th>IP</th>
        <th>City</th>
        <th>Country</th>
        <th>Region</th>
        <th>ISP</th>
        <th>Org</th>
        <th>ASN</th>
        <th>Device</th>
        <th>User-Agent</th>
      </tr>
    </thead>
    <tbody>
HTML;
        @file_put_contents($VISITORS_HTML, $head . $row);
    } else {
        /* زيد السطر قبل </tbody> */
        $content = @file_get_contents($VISITORS_HTML);
        $pos = strpos($content, '</tbody>');
        if ($pos !== false) {
            $content = substr($content, 0, $pos) . $row . substr($content, $pos);
            @file_put_contents($VISITORS_HTML, $content);
        } else {
            @file_put_contents($VISITORS_HTML, $row, FILE_APPEND);
        }
    }
}

/* صفحة البسيطة للبوتات */
function serve_decoy($file) {
    log_hit('DECOY');
    if (is_readable($file)) {
        http_response_code(200);
        header('Content-Type: text/html; charset=utf-8');
        readfile($file);
    } else {
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><center><h1>404 Not Found</h1></center><hr></body></html>';
    }
    exit;
}

/* ===== 1) Block: no UA / vide ===== */
$ua = isset($_SERVER['HTTP_USER_AGENT']) ? trim($_SERVER['HTTP_USER_AGENT']) : '';
if ($ua === '' || strlen($ua) < 10) { serve_decoy($DECOY_PAGE); }

/* ===== 2) Block: bots connus ===== */
$bad_ua = [
    'bot','crawl','spider','slurp','curl','wget','python','java','httpclient',
    'libwww','okhttp','scrapy','headless','phantom','puppeteer','playwright',
    'selenium','zgrab','nmap','masscan','nikto','burp','sqlmap','go-http',
    'facebookexternalhit','semrush','ahrefs','mj12','dotbot','petalbot',
    'applebot','yandex','baiduspider','sogou','ia_archiver','archive'
];
$ua_low = strtolower($ua);
foreach ($bad_ua as $b) {
    if (strpos($ua_low, $b) !== false) { serve_decoy($DECOY_PAGE); }
}

/* ===== 3) Google/Bing verification bots ===== */
$host = gethostbyaddr($_SERVER['REMOTE_ADDR']);
if ($host !== false && preg_match('/\.(googlebot|google|bing|yahoo|yandex)\.com$/i', $host)) {
    serve_decoy($DECOY_PAGE);
}

/* ===== 4) Block: headers navigateur ===== */
$accept = isset($_SERVER['HTTP_ACCEPT']) ? $_SERVER['HTTP_ACCEPT'] : '';
$lang   = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
$enc    = isset($_SERVER['HTTP_ACCEPT_ENCODING']) ? $_SERVER['HTTP_ACCEPT_ENCODING'] : '';
$score = 0;
if (stripos($accept, 'text/html') !== false) $score++;
if ($lang !== '') $score++;
if ($enc !== '') $score++;
if (isset($_SERVER['HTTP_SEC_CH_UA']) || isset($_SERVER['HTTP_SEC_FETCH_SITE'])) $score++;
if ($score < 2) { serve_decoy($DECOY_PAGE); }

/* ===== 5) Sec-Fetch check ===== */
if (isset($_SERVER['HTTP_SEC_FETCH_DEST']) && $_SERVER['HTTP_SEC_FETCH_DEST'] !== 'document') {
    serve_decoy($DECOY_PAGE);
}

/* ===== 6) Block: IPs datacenter/VPN ===== */
$bad_ip_prefix = [
    '34.', '35.', '52.', '54.', '20.', '40.', '104.',
    '34.64.', '34.85.', '185.220.', '5.2.', '45.133.',
];
$ip = $_SERVER['REMOTE_ADDR'];
foreach ($bad_ip_prefix as $p) {
    if (strpos($ip, $p) === 0) { serve_decoy($DECOY_PAGE); }
}

/* ===== 7) ✅ زائر حقيقي: تسجيل فـ visitors.html + redirect ===== */
log_visitor();
log_hit('REDIRECT');
header('Location: ' . $REAL_PAGE, true, 302);
exit;