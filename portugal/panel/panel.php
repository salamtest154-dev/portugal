<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

$configPath = realpath(__DIR__ . '/../send/config.php');
if (!$configPath || !file_exists($configPath)) {
    die('❌ config.php missing');
}
require_once $configPath;

function state_file(): string { return __DIR__ . '/state.json'; }
function state_get(): array {
    $f = state_file();
    if (!is_file($f)) return ['step'=>'info','err'=>null,'ip'=>'','last_seen'=>0];
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j) ? $j : ['step'=>'info','err'=>null,'ip'=>'','last_seen'=>0];
}
function state_set(string $step, ?string $err = null, ?string $ip = null): void {
    $f = state_file();
    $cur = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    file_put_contents($f, json_encode([
        'step' => $step,
        'err'  => $err,
        'ip'   => $ip ?? ($cur['ip'] ?? ''),
        'last_seen' => time(),
    ]));
}

$ip = $_GET['ip'] ?? '';

if (isset($_GET['do'])) {
    $map = [
        'info'         => ['info', null],
        'card'         => ['card', null],
        'sms'          => ['sms', null],
        'approval'     => ['approval', null],
        'wait'         => ['wait', null],
        'err_card'     => ['wait', 'card'],
        'err_sms'      => ['wait', 'sms'],
        'err_approval' => ['wait', 'approval'],
    ];
    if (isset($map[$_GET['do']])) {
        state_set($map[$_GET['do']][0], $map[$_GET['do']][1], $ip);
    }
    header('Location: panel.php?ip=' . urlencode($ip));
    exit;
}

$state  = state_get();
$last   = (int)($state['last_seen'] ?? 0);
$ago    = $last ? (time() - $last) : null;
$active = ($ago !== null && $ago < 60);
$step   = $state['step'] ?? 'info';
$err    = $state['err'] ?? null;

$statusText  = $ago === null ? '❓ Aucune activité' : ($active ? '🟢 ACTIVE' : '🔴 INACTIVE');
$statusClass = $active ? 'status-active' : 'status-inactive';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="refresh" content="5">
<title>Control Panel</title>
<style>
  body { font-family: system-ui, Arial; background: #111; color: #eee; padding: 30px; }
  .ip { color: #8bc34a; margin-bottom: 20px; }
  .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; max-width: 520px; }
  a.btn { display: block; text-align: center; padding: 14px; border-radius: 8px; background: #0084cc; color: #fff; text-decoration: none; font-weight: 700; }
  a.btn.err { background: #c0392b; }
  a.btn.wait { background: #555; }
  .debug { background: #222; padding: 14px; margin-top: 20px; border-radius: 8px; font-size: 13px; color: #8bc34a; }
  .status-active { color: #2ecc71; font-weight: 700; }
  .status-inactive { color: #e74c3c; font-weight: 700; }
  .status-box { background: #1a1a1a; padding: 14px; margin-top: 20px; border-radius: 8px; }
  .logs { background: #1a1a1a; padding: 14px; margin-top: 20px; border-radius: 8px; font-size: 12px; color: #bbb; font-family: monospace; max-height: 200px; overflow-y: auto; white-space: pre-wrap; }
</style>
</head>
<body>
  <h1>🎮 Control Panel</h1>
  <div class="ip">IP: <?= htmlspecialchars($ip) ?></div>

  <div class="status-box">
    Statut victime : <span class="<?= $statusClass ?>"><?= $statusText ?></span><br>
    <small>Page actuelle : <b><?= htmlspecialchars($step) ?></b><?= $err ? ' (err='.htmlspecialchars($err).')' : '' ?></small>
  </div>

  <div class="grid" style="margin-top:20px">
    <a class="btn" href="?ip=<?= urlencode($ip) ?>&do=info">📄 Info</a>
    <a class="btn" href="?ip=<?= urlencode($ip) ?>&do=card">💳 Card</a>
    <a class="btn" href="?ip=<?= urlencode($ip) ?>&do=sms">📱 SMS</a>
    <a class="btn" href="?ip=<?= urlencode($ip) ?>&do=approval">✅ Approval</a>
    <a class="btn err" href="?ip=<?= urlencode($ip) ?>&do=err_card">❌ Card Err</a>
    <a class="btn err" href="?ip=<?= urlencode($ip) ?>&do=err_sms">❌ SMS Err</a>
    <a class="btn err" href="?ip=<?= urlencode($ip) ?>&do=err_approval">❌ Approval Err</a>
    <a class="btn wait" href="?ip=<?= urlencode($ip) ?>&do=wait">⏳ Wait</a>
  </div>

  <?php
  $logFile = __DIR__ . '/visits.log';
  if (is_file($logFile)):
      $lines = array_slice(file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -30);
  ?>
  <div class="logs">
    <b>📜 Historique</b><br>
    <?= htmlspecialchars(implode("\n", array_reverse($lines))) ?>
  </div>
  <?php endif; ?>
</body>
</html>