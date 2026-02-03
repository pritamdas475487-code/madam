<?php 
include("connection.php");
$userId = $_REQUEST['uid'];
$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$phone = $_REQUEST['phone'];
$gender = $_REQUEST['gender'];
$degree = $_REQUEST['degree'];
$language = implode(",",$_REQUEST['language']);


$fileName = $_FILES['image']['name'];  //original name
$fileTmp = $_FILES['image']['tmp_name']; //temp name or file path
$folder =  'uploads/'.$fileName."_".time();
move_uploaded_file($fileTmp,$folder);
$oldImage = $_REQUEST['oldimg'];


// echo $name, $email, $phone;
if($folder ==  'uploads/'.''."_".time())
{
    $sql = "UPDATE `user` SET `name`='$name',`email`='$email',`phone`='$phone',`gender`='$gender',`degree`='$degree',`language`='$language',`image`='$oldImage' WHERE `user_id`= '$userId' ";
    $data = mysqli_query($conn,$sql);
    if($data)
    {
        // echo "Data updated successfully";
        header("location:display.php");
    }
    else
    {
        echo "Not updated";
    }
}
else
{
    if($oldImage)
    {
        unlink($oldImage);
    }
    $sql = "UPDATE `user` SET `name`='$name',`email`='$email',`phone`='$phone',`gender`='$gender',`degree`='$degree',`language`='$language',`image`='$folder' WHERE `user_id`= '$userId' ";
    $data = mysqli_query($conn,$sql);
    if($data)
    {
        // echo "Data updated successfully";
        header("location:display.php");
    }
    else
    {
        echo "Not updated";
    }
}
?>