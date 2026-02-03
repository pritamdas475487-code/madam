<?php
include("connect.php");
$name=$_REQUEST['name'];
$email=$_REQUEST['email'];
$phno=$_REQUEST['phno'];
$password=md5($_REQUEST['password']);

$sql="INSERT INTO `user`(`us_id`, `name`, `email`, `phno`, `password`) VALUES ('','$name','$email','$phno','$password')";

$data =mysqli_query($conn,$sql);

if($data){
    header("location:display.php");
}
?>