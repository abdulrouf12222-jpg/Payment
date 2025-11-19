<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$endpoint = $input['endpoint'] ?? '';
$p256dh   = $input['keys']['p256dh'] ?? '';
$auth     = $input['keys']['auth'] ?? '';

if (!$endpoint || !$p256dh || !$auth) {
    echo json_encode(['success'=>false, 'msg'=>'Invalid payload']);
    exit;
}

// ----> CONFIGURE YOUR DB <----
$db = new PDO('mysql:host=localhost;dbname=YOUR_DB;charset=utf8mb4', 'USER', 'PASS');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $db->prepare(
    "INSERT INTO push_subscriptions (endpoint, p256dh, auth, created_at)
     VALUES (:endpoint, :p256dh, :auth, NOW())
     ON DUPLICATE KEY UPDATE p256dh=:p256dh, auth=:auth, created_at=NOW()"
);
$stmt->execute([
    ':endpoint'=> $endpoint,
    ':p256dh'  => $p256dh,
    ':auth'    => $auth
]);

echo json_encode(['success'=>true]);
?>