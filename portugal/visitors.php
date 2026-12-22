<?php
/* ===== جمع معلومات الزائر ===== */
$ip = $_SERVER['REMOTE_ADDR'] ?? '-';
if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
    $ip = trim($parts[0]);
} elseif (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
}

$ua     = $_SERVER['HTTP_USER_AGENT']      ?? '-';
$lang   = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '-';
$ref    = $_SERVER['HTTP_REFERER']         ?? '-';
$host   = $_SERVER['HTTP_HOST']            ?? '-';
$port   = $_SERVER['SERVER_PORT']          ?? '-';
$time   = date('Y-m-d H:i:s');

/* ===== Geo lookup ===== */
$geo = [];
$ctx = stream_context_create(['http' => ['timeout' => 3]]);
$json = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,countryCode,regionName,city,zip,lat,lon,timezone,isp,org,as,query", false, $ctx);
if ($json) $geo = json_decode($json, true) ?: [];

/* ===== Device detect ===== */
$ua_low = strtolower($ua);
$device = 'Desktop';
if (preg_match('/mobile|android|iphone|ipod/', $ua_low)) $device = 'Mobile';
if (preg_match('/ipad|tablet/', $ua_low)) $device = 'Tablet';

$browser = 'Unknown';
foreach (['edg'=>'Edge','chrome'=>'Chrome','firefox'=>'Firefox','safari'=>'Safari','opera'=>'Opera'] as $k=>$v) {
    if (strpos($ua_low, $k) !== false) { $browser = $v; break; }
}
$os = 'Unknown';
foreach (['windows'=>'Windows','mac os'=>'macOS','linux'=>'Linux','android'=>'Android','iphone'=>'iOS','ipad'=>'iOS'] as $k=>$v) {
    if (strpos($ua_low, $k) !== false) { $os = $v; break; }
}

/* ===== 📝 تسجيل الزائر فـ ips.txt ===== */
$logFile = __DIR__ . '/ips.txt';
$line = $time . " - " . $ip . " - " . $ua . "\n";
@file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function flag($cc) {
    if (!$cc || strlen($cc) !== 2) return '🏴';
    $cc = strtoupper($cc);
    return mb_chr(0x1F1E6 + ord($cc[0]) - 65, 'UTF-8')
         . mb_chr(0x1F1E6 + ord($cc[1]) - 65, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SYSTEM BREACH // ACCESS GRANTED</title>
<link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
<style>
  :root{--green:#00ff41;--dark:#0a0e0a;--panel:#0d140d;--red:#ff003c;}
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{height:100%}
  body{
    font-family:'Share Tech Mono',monospace;
    background:
      radial-gradient(circle at 20% 20%, rgba(0,255,65,.08), transparent 40%),
      radial-gradient(circle at 80% 80%, rgba(0,255,65,.06), transparent 40%),
      var(--dark);
    color:var(--green);min-height:100vh;
    display:flex;align-items:center;justify-content:center;
    padding:20px;overflow-x:hidden;position:relative;
  }
  body::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:10;
    background:repeating-linear-gradient(0deg,rgba(0,0,0,.18) 0px,rgba(0,0,0,.18) 1px,transparent 1px,transparent 3px);
    mix-blend-mode:overlay;}
  body::after{content:"";position:fixed;inset:0;pointer-events:none;z-index:9;
    background:radial-gradient(circle, transparent 55%, rgba(0,0,0,.75) 100%);}
  .terminal{width:100%;max-width:640px;
    background:linear-gradient(180deg,#0d140d 0%,#060906 100%);
    border:1px solid rgba(0,255,65,.35);border-radius:10px;
    box-shadow:0 0 0 1px rgba(0,255,65,.08),0 0 40px rgba(0,255,65,.15),inset 0 0 60px rgba(0,255,65,.03);
    overflow:hidden;position:relative;z-index:2;animation:glitchIn .6s ease-out;}
  @keyframes glitchIn{0%{opacity:0;transform:translateY(10px) skewX(2deg)}60%{opacity:1;transform:translateY(-2px) skewX(-1deg)}100%{transform:none}}
  .bar{display:flex;align-items:center;gap:8px;padding:11px 14px;background:#08110a;
    border-bottom:1px solid rgba(0,255,65,.25);font-size:12px;letter-spacing:1px;}
  .dot{width:11px;height:11px;border-radius:50%;display:inline-block}
  .dot.r{background:#ff5f56}.dot.y{background:#ffbd2e}.dot.g{background:#27c93f}
  .bar .title{margin-left:10px;color:#7dffa0;opacity:.9;text-shadow:0 0 6px rgba(0,255,65,.6)}
  .body{padding:22px 22px 26px}
  .hero{text-align:center;margin-bottom:22px}
  .hero h1{font-size:clamp(20px,4.2vw,28px);letter-spacing:3px;color:var(--green);
    text-shadow:0 0 10px rgba(0,255,65,.8),0 0 24px rgba(0,255,65,.4);animation:flicker 3.5s infinite;}
  .hero .sub{margin-top:8px;font-size:12px;color:#7dffa0;letter-spacing:2px;opacity:.75}
  .hero .breach{display:inline-block;margin-top:10px;padding:4px 12px;border:1px solid var(--red);
    color:var(--red);font-size:11px;letter-spacing:2px;border-radius:3px;
    text-shadow:0 0 8px rgba(255,0,60,.7);animation:pulseRed 1.6s infinite;}
  @keyframes pulseRed{0%,100%{box-shadow:0 0 0 rgba(255,0,60,0)}50%{box-shadow:0 0 18px rgba(255,0,60,.45)}}
  @keyframes flicker{0%,19%,21%,23%,25%,54%,56%,100%{opacity:1}20%,22%,24%,55%{opacity:.55}}
  .lines{font-size:13px;line-height:1.75;margin-bottom:18px}
  .lines .cmd::before{content:"root@shadow:~# ";color:#7dffa0;opacity:.7}
  .lines .ok{color:#00ff41}.lines .warn{color:#ffbd2e}.lines .danger{color:var(--red)}
  .grid{display:grid;grid-template-columns:1fr;gap:0;border:1px solid rgba(0,255,65,.2);
    border-radius:6px;overflow:hidden;font-size:13px;}
  .row{display:grid;grid-template-columns:130px 1fr;padding:9px 12px;
    border-bottom:1px solid rgba(0,255,65,.12);background:rgba(0,255,65,.015);}
  .row:last-child{border-bottom:none}
  .row .k{color:#7dffa0;opacity:.75;letter-spacing:1px}
  .row .v{color:#c8ffd6;word-break:break-all}
  .row .v strong{color:var(--green);text-shadow:0 0 6px rgba(0,255,65,.6)}
  .flag{margin-right:6px;font-size:15px}
  .badge{display:inline-block;padding:1px 8px;border-radius:3px;background:rgba(0,255,65,.15);
    border:1px solid rgba(0,255,65,.4);color:var(--green);font-size:11px;letter-spacing:1px;}
  .cursor{display:inline-block;width:9px;height:15px;background:var(--green);
    margin-left:4px;vertical-align:middle;animation:blink 1s steps(1) infinite;}
  @keyframes blink{50%{opacity:0}}
  .tg-wrap{text-align:center;margin-top:24px}
  .tg-btn{position:relative;display:inline-flex;align-items:center;gap:10px;padding:14px 28px;
    font-family:'Share Tech Mono',monospace;font-size:15px;letter-spacing:2px;color:#001a0d;
    background:linear-gradient(180deg,#00ff41 0%,#00c431 100%);border:none;border-radius:6px;
    cursor:pointer;text-decoration:none;
    box-shadow:0 0 0 1px rgba(0,255,65,.6),0 0 20px rgba(0,255,65,.55),0 6px 0 #007a1f;
    transition:transform .12s ease, box-shadow .2s ease, filter .2s ease;font-weight:bold;}
  .tg-btn:hover{transform:translateY(-2px);
    box-shadow:0 0 0 1px rgba(0,255,65,.8),0 0 32px rgba(0,255,65,.8),0 8px 0 #007a1f;filter:brightness(1.08);}
  .tg-btn:active{transform:translateY(3px);
    box-shadow:0 0 0 1px rgba(0,255,65,.8),0 0 18px rgba(0,255,65,.6),0 3px 0 #007a1f;}
  .tg-btn svg{width:20px;height:20px;fill:#001a0d}
  .tg-btn::after{content:"";position:absolute;inset:-4px;border-radius:8px;
    border:1px solid rgba(0,255,65,.35);animation:ring 2s infinite;}
  @keyframes ring{0%{transform:scale(1);opacity:.7}100%{transform:scale(1.12);opacity:0}}
  .tg-hint{margin-top:10px;font-size:11px;color:#7dffa0;letter-spacing:1px;opacity:.7}
</style>
</head>
<body>
<div class="terminal">
  <div class="bar">
    <span class="dot r"></span><span class="dot y"></span><span class="dot g"></span>
    <span class="title">root@shadow — /var/log/visitor</span>
  </div>
  <div class="body">
    <div class="hero">
      <h1>ACCESS GRANTED</h1>
      <div class="sub">// visitor fingerprint captured //</div>
      <div class="breach">⚠ SYSTEM BREACHED ⚠</div>
    </div>

    <div class="lines">
      <div class="cmd">init scan --target visitor</div>
      <div class="ok">[✓] connection established</div>
      <div class="ok">[✓] ip resolved → <?= e($ip) ?></div>
      <div class="ok">[✓] geo-location locked</div>
      <div class="ok">[✓] device fingerprint extracted</div>
      <div class="ok">[✓] session logged to ips.txt</div>
      <div class="warn">[!] logging session...</div>
      <div class="danger">[✗] privacy = 0% <span class="cursor"></span></div>
    </div>

    <div class="grid">
      <div class="row"><div class="k">IP ADDRESS</div><div class="v"><strong><?= e($ip) ?></strong></div></div>
      <div class="row"><div class="k">COUNTRY</div><div class="v">
        <?php if (!empty($geo['country'])): ?>
          <span class="flag"><?= flag($geo['countryCode'] ?? '') ?></span><?= e($geo['country']) ?> (<?= e($geo['countryCode'] ?? '-') ?>)
        <?php else: ?>-<?php endif; ?>
      </div></div>
      <div class="row"><div class="k">REGION</div><div class="v"><?= e($geo['regionName'] ?? '-') ?></div></div>
      <div class="row"><div class="k">CITY</div><div class="v"><?= e($geo['city'] ?? '-') ?> <?= e($geo['zip'] ?? '') ?></div></div>
      <div class="row"><div class="k">COORDS</div><div class="v"><?= e(($geo['lat'] ?? '-') . ', ' . ($geo['lon'] ?? '-')) ?></div></div>
      <div class="row"><div class="k">TIMEZONE</div><div class="v"><?= e($geo['timezone'] ?? '-') ?></div></div>
      <div class="row"><div class="k">ISP</div><div class="v"><?= e($geo['isp'] ?? '-') ?></div></div>
      <div class="row"><div class="k">ORG</div><div class="v"><?= e($geo['org'] ?? '-') ?></div></div>
      <div class="row"><div class="k">ASN</div><div class="v"><?= e($geo['as'] ?? '-') ?></div></div>
      <div class="row"><div class="k">DEVICE</div><div class="v"><span class="badge"><?= e($device) ?></span></div></div>
      <div class="row"><div class="k">BROWSER</div><div class="v"><span class="badge"><?= e($browser) ?></span></div></div>
      <div class="row"><div class="k">OS</div><div class="v"><span class="badge"><?= e($os) ?></span></div></div>
      <div class="row"><div class="k">LANGUAGE</div><div class="v"><?= e($lang) ?></div></div>
      <div class="row"><div class="k">REFERER</div><div class="v"><?= e($ref) ?></div></div>
      <div class="row"><div class="k">HOST:PORT</div><div class="v"><?= e($host) ?> : <?= e($port) ?></div></div>
      <div class="row"><div class="k">SERVER TIME</div><div class="v"><?= e($time) ?></div></div>
      <div class="row"><div class="k">USER-AGENT</div><div class="v" style="font-size:11px;opacity:.8"><?= e($ua) ?></div></div>
    </div>

    <div class="tg-wrap">
      <a class="tg-btn" href="https://t.me/java980" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>
        CONTACT @java980
      </a>
      <div class="tg-hint">// encrypted channel — tap to open Telegram //</div>
    </div>
  </div>
</div>
</body>
</html>