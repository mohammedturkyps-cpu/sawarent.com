<?php
require_once __DIR__ . '/../includes/helpers.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method']);
    exit;
}
$name = trim((string)($_POST['name'] ?? ''));
$contact = trim((string)($_POST['contact'] ?? ''));
$plan = trim((string)($_POST['plan'] ?? ''));
if ($name === '' || $contact === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'missing']);
    exit;
}
$days = max(1, (int)setting('vip_valid_days', '7'));
$expires = date('Y-m-d H:i:s', time() + $days * 86400);
$code = '';
for ($i = 0; $i < 6; $i++) {
    $candidate = 'SAWA-VIP-' . (100 + random_int(0, 899));
    $check = db()->prepare('SELECT COUNT(*) FROM vip_subscriptions WHERE code = :c');
    $check->execute([':c' => $candidate]);
    if ((int)$check->fetchColumn() === 0) { $code = $candidate; break; }
}
if ($code === '') { $code = 'SAWA-VIP-' . random_int(100000, 999999); }
try {
    $stmt = db()->prepare("INSERT INTO vip_subscriptions (code, name, contact, plan, status, created_at, updated_at, expires_at) VALUES (:c,:n,:ct,:p,'new',NOW(),NOW(),:e)");
    $stmt->execute([':c'=>$code, ':n'=>$name, ':ct'=>$contact, ':p'=>$plan, ':e'=>$expires]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'db']);
    exit;
}
echo json_encode(['ok' => true, 'code' => $code, 'expires_at' => $expires]);
