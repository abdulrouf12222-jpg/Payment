<?php
require_once('ww.php');

$status = $_GET['status'];
$id = $_GET['id']; // Assuming 'id' is also passed as a query parameter

$updateQuery = "UPDATE newsright SET status = $status WHERE id = $id";

if (mysqli_query($con, $updateQuery)) {
    header("Location: homeright.php");
    exit(); // Always exit after a redirect to stop further script execution
} else {
    echo "Error updating record: " . mysqli_error($con);
}

mysqli_close($con); // Close the database connection
?>
