<?php
session_start();
include("connect.php");
$eml_ph = $_REQUEST['emlorph'];
$password = $_REQUEST['password'];
// echo $eml_ph, $password;

try
{
    $sql = "SELECT * FROM `user_obj` WHERE (`email`='$eml_ph' OR `phone`= '$eml_ph') AND `password` = '$password'";
    $data = $conn->query($sql);
    if($data->num_rows>0)
    {
        // echo "Login Success";
        // $result=$data->fetch_assoc();
         $result = mysqli_fetch_assoc($data);
        $_SESSION['id']= $result['user_id'];

        // $_SESSION['name']= $result['name'];

        header("location:display.php");
    }
    else
    {
      echo "Login Failure: " . $conn->error;
    }
}
catch(Exception $er)
{
    echo "Error: ".$er->getMessage();
}
?>