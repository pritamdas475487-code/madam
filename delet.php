<?php 
include("connect.php");
$deleteId = $_REQUEST['dl_id'];
$sql = "DELETE FROM `user` WHERE `us_id`='$deleteId'";
$data = mysqli_query($conn,$sql);
if($data)
{
    // echo "Data deleted";
    header("location:display.php");
}
else
{
    echo "not deleted";
}
?>
delete.php
Displaying delete.php.