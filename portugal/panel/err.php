<?php
$type = $_GET['type'] ?? 'card';
$msgs = [
  'card'     => 'Os dados do cartão estão incorretos. Tente novamente.',
  'sms'      => 'O código SMS está incorreto. Tente novamente.',
  'approval' => 'A confirmação falhou. Tente novamente.',
];
$msg = $msgs[$type] ?? 'Erro desconhecido.';
?>
<html lang="pt"><head><meta charset="utf-8"><title>Erro</title>
<style>body{font-family:Arial;background:#f0f0f0;display:flex;align-items:center;justify-content:center;height:100vh}.box{background:#fff;padding:30px;border-radius:10px;text-align:center}h2{color:#c00}</style>
</head><body>
<div class="box">
  <h2>Erro</h2>
  <p><?php echo htmlspecialchars($msg); ?></p>
  <a href="../send/step.php?step=card">Voltar</a>
</div>
</body></html>