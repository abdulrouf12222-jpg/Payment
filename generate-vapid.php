<?php
require_once 'vendor/autoload.php';   // composer require web-push-php/web-push
use Minishlink\WebPush\VAPID;

$vapid = VAPID::createVapidKeys();

echo "Public key (use in JS):<br>";
echo $vapid['publicKey'] . "<br><br>";

echo "Private key (store safely):<br>";
echo $vapid['privateKey'] . "<br>";
?>