<?php
require_once 'vendor/autoload.php';
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

// ----> YOUR VAPID KEYS <----
$vapid = [
    'publicKey'  => 'BEy...YOUR_PUBLIC_KEY...',
    'privateKey' => 'YOUR_PRIVATE_KEY...'
];

$webPush = new WebPush(['VAPID' => $vapid]);

// Load all subscriptions
$pdo = new PDO('mysql:host=localhost;dbname=YOUR_DB;charset=utf8mb4', 'USER', 'PASS');
$stmt = $pdo->query("SELECT endpoint, p256dh, auth FROM push_subscriptions");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $subscription = Subscription::create([
        'endpoint' => $row['endpoint'],
        'keys' => [
            'p256dh' => $row['p256dh'],
            'auth'   => $row['auth']
        ]
    ]);

    $webPush->queueNotification(
        $subscription,
        json_encode([
            'title' => '20% Off Everything!',
            'body'  => 'Hurry, limited time offer.',
            'url'   => 'https://yourshop.com/sale'
        ])
    );
}

// Send all queued notifications
$reports = $webPush->flush();
foreach ($reports as $report) {
    if (!$report->isSuccess()) {
        error_log('Push failed: ' . $report->getReason());
    }
}
echo "Push messages sent.";
?>