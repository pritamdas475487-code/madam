<?php
session_start();
include("connect.php");
$email_ph=$_POST['email_ph'];
$password=$_POST['password'];
$sql="SELECT * FROM `user` WHERE (`email`='$email_ph' OR `phno`='$email_ph') AND `password`='$password'";

$data=mysqli_query($conn,$sql);
$check =  mysqli_num_rows($data);
if($check>0){
$result=mysqli_fetch_assoc($data);
$_SESSION['id']=$result['us_id'];
header("location:display2.php");

}else{
    echo"login fail";
}

?>
 <?php
// session_start();//THIS ARE REAL CODE
// include("connect.php");
// $eml_ph = $_REQUEST['eml_ph'];
// $password = md5($_REQUEST['password']);
// // echo $eml_ph, $password; 
// $sql = "SELECT * FROM `user` WHERE (`email`='$eml_ph' OR `phno`= '$eml_ph') AND `password` = '$password'";
// $data = mysqli_query($conn,$sql);
// $check_row = mysqli_num_rows($data);
// if($check_row>0)
// {
//     // echo "Login Success";
//     $result = mysqli_fetch_assoc($data);
//     $_SESSION['id']= $result['us_id'];
//     header("location:display.php");
// }
// else
// {
//     echo "Login Failure";

// }

?> 