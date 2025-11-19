<?php
$con=mysqli_connect("localhost","root","","ecomerc");

if(!$con){
    die("connection error");
}
$id = $_GET['id'];
if (isset($_POST['chg'])) {
    
        $sql1 = "SELECT sts FROM newsright WHERE id='$id'";
        $data1 = mysqli_query($connection, $sql1);
        $result1 = mysqli_fetch_array($data1);

         if ($result1['sts'] == "false") {
            $sql2 = "UPDATE newsright SET sts='true' WHERE id='$id'";
            $data2 = mysqli_query($connection, $sql2);
         }else {
            $sql3 = "UPDATE newsright SET sts='false' WHERE id='$id'";
            $data3 = mysqli_query($connection, $sql3);
         }
header("location:homeright.php");
}

?>