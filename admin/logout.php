<?php
session_start();
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

if (isset($_SESSION["user"])) {
    $redis->del("session:{$_SESSION['user']}");
}

session_destroy();
header("Location: login.php?success=Logged out successfully.");
exit();
?>
