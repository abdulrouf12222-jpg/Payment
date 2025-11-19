<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "ecomerc";
$connection = mysqli_connect($host, $username, $password, $database);



$id=$_GET['id'];

$image_query = "SELECT image FROM product1 WHERE id = '$id'";
    $image_result = mysqli_query($connection, $image_query);

    while ($row = mysqli_fetch_assoc($image_result)) {
        $image = '../images/'.$row['image'];

        if (file_exists($image)) {
            unlink($image);
        }
    }

$query="DELETE FROM product1 WHERE id='$id'";
$data=mysqli_query($connection,$query);
if($data){
    header("location:wproduct.php");
}
else{
    ?>
    <script type="text/javascript">
        alert("Please try again");
    </script>
    <?php
}
?>