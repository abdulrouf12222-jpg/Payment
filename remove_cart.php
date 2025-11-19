<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");
if (!$con) die("Connection failed: " . mysqli_connect_error());

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $session_id = $_SESSION['session_id'];
    $query = "DELETE FROM cart WHERE id='$id' AND session_id='$session_id'";
    mysqli_query($con, $query);
    echo "Item removed";
}
?>
