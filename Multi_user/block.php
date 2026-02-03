<?php 
include("connection.php");
$blockID = $_REQUEST['blk_id'];
try
{
    $sql = "UPDATE `admin` SET `auth`='1' WHERE `user_id`='$blockID'";
    $data = $conn->query($sql);
    if($data)
    {
        // header('location:admin_display.php');
        echo "<script>alert('User blocked by admin.')</script>";
        echo "<script>window.location.href='admin_display.php'</script>";
    }
    else
    {
        echo "User not blocked";
    }
}
catch(Exception $er)
{
    echo "Error = ".$er->getMessage();
}
?>