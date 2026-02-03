<?php
session_start();
include("connect.php");
$eml_ph = $_REQUEST['emlorph'];
$password = md5($_REQUEST['password']);
// echo $eml_ph, $password;

try
{
    $sql = "SELECT * FROM `admin` WHERE (`email`='$eml_ph' OR `phone`= '$eml_ph') AND `password` = '$password'";
    $data = $conn->query($sql);
    if($data->num_rows>0)
    {
        // echo "Login Success";
        $result = mysqli_fetch_assoc($data);
        if($result['user_type']=='admin')
        {
 header("location:display.php");

        }
else{
$_SESSION['id']=$result['user_id'];
header("location:clint_display.php");


}
        // $_SESSION['name']= $result['name'];

       
    }
    else
    {
        echo "Login Failure";
    }
}
catch(Exception $er)
{
    echo "Error: ".$er->getMessage();
}
?>