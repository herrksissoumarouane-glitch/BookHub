<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$file = 'bibliotheque.txt';

if (!isset($data['index']) || !file_exists($file)) {
    echo json_encode(['ok' => false]);
    exit;
}

$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$index = (int)$data['index'];

if (isset($lines[$index])) {
    unset($lines[$index]);
    file_put_contents($file, implode("\n", $lines) . "\n");
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false]);
}
