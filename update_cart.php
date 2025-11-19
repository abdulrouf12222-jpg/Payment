<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");
if (!$con) die("DB connection failed");

if (isset($_POST['id']) && isset($_POST['quantity'])) {
    $id = intval($_POST['id']);
    $qty = intval($_POST['quantity']);
    if ($qty > 0) {
        mysqli_query($con, "UPDATE cart SET quantity='$qty' WHERE id='$id'");
    }
}
?>
