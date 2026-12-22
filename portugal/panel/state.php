<?php
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate');

$f = __DIR__ . '/state.json';
if (!is_file($f)) {
    echo json_encode(['step'=>'wait','err'=>null,'ip'=>'']);
    exit;
}
$j = json_decode((string)file_get_contents($f), true);
echo json_encode(is_array($j) ? $j : ['step'=>'wait','err'=>null,'ip'=>'']);
exit;