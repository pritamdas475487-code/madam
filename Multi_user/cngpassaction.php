<?php 
include("connection.php");
session_start();
$userID= $_SESSION['id'];
$oldp = md5($_REQUEST['oldp']);
$newp = md5($_REQUEST['newp']);
$cnfp = md5($_REQUEST['cnfp']);

// echo $oldp,$newp,$cnfp;
$sql = "SELECT `password` FROM `admin` WHERE `user_id`='$userID'";
$data = $conn->query($sql);
$result = $data->fetch_assoc();
$dbPassword = $result['password'];

if($oldp == $dbPassword)
{
    if($oldp != $newp)
    {
        if($newp == $cnfp)
        {
            $cngPassSql = "UPDATE `admin` SET `password`='$cnfp' WHERE `user_id`= '$userID'";
            $data1 = $conn->query($cngPassSql);
            if($data1)
            {
                echo "<script>alert('Password updated...')</script>";
                echo "<script>window.location.href='client_display.php'</script>";
            }
            else
            {
                echo "Password not updated";
            }
        }
        else
        {
            echo "New password and confirm password are not same";
        }
    }
    else
    {
        echo "Old password and New password are same";
    }
}
else
{
    echo "Old password and Database password are not same";
}
?>