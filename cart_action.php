<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");

if (!$con) die("Connection failed: " . mysqli_connect_error());

if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];

if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Check if item already in cart
    $check = mysqli_query($con, "SELECT * FROM cart WHERE session_id='$session_id' AND product_id='$product_id'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($con, "UPDATE cart SET quantity = quantity + 1 WHERE session_id='$session_id' AND product_id='$product_id'");
    } else {
        mysqli_query($con, "INSERT INTO cart (session_id, product_id, quantity) VALUES ('$session_id', '$product_id', 1)");
    }

    // Redirect based on action
    if (isset($_POST['buy_now'])) {
        header("Location: cart.php");
    } else {
        header("Location: product.php?added=1");
    }
}
?>
