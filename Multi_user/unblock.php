<?php 
include("connection.php");
$unblockID = $_REQUEST['ublk_id'];
try
{
    $sql = "UPDATE `admin` SET `auth`='0' WHERE `user_id`='$unblockID'";
    $data = $conn->query($sql);
    if($data)
    {
        // header('location:admin_display.php');
        echo "<script>alert('User unblocked by admin.')</script>";
        echo "<script>window.location.href='admin_display.php'</script>";
    }
    else
    {
        echo "User not unblocked";
    }
}
catch(Exception $er)
{
    echo "Error = ".$er->getMessage();
}
?>