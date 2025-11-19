<?php
require_once 'vendor/autoload.php'; // Install via Composer: composer require web-push/php

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

$publicKey = 'YOUR_PUBLIC_KEY';
$privateKey = 'YOUR_PRIVATE_KEY';

$auth = [
    'VAPID' => [
        'subject' => 'mailto:yourmail@gmail.com',
        'publicKey' => $publicKey,
        'privateKey' => $privateKey,
    ],
];

$webPush = new WebPush($auth);

// Load subscriptions
$subscriptions = [];
if (file_exists('subscriptions.json')) {
    $lines = file('subscriptions.json', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $subscriptions[] = Subscription::create(json_decode($line, true));
    }
}

$payload = json_encode([
    'title' => '20% Off Everything!',
    'body' => 'Hurry! Sale ends soon.',
    'url' => 'https://yoursite.com/product.php'
]);

foreach ($subscriptions as $subscription) {
    $webPush->queueNotification($subscription, $payload);
}

$results = $webPush->flush();

foreach ($results as $result) {
    if (!$result->isSuccess()) {
        error_log('Push failed: ' . $result->getReason());
    }
}

echo "Push sent to " . count($results) . " devices.";
?>