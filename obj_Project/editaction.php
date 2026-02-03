<?php 
include("connect.php");
$userID = $_REQUEST['uid'];
$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$phone = $_REQUEST['phone'];
$password = md5($_REQUEST['password']);
$gender = $_REQUEST['gender'];
$degree = $_REQUEST['degree'];
$language = implode(",",$_REQUEST['language']);
$fileName = $_FILES['image']['name'];  //original name
$fileTmp = $_FILES['image']['tmp_name']; //temp name or file path
if(!file_exists('uploads')) mkdir('uploads');
$folder =  'uploads/'.$fileName."_".time();
move_uploaded_file($fileTmp,$folder);
$oldImage = $_REQUEST['oldimg'];

try
{
    if($folder ==  'uploads/'.''."_".time())
    {
        $sql = "UPDATE `user_obj` SET `name`='$name',`email`='$email',`phone`='$phone',`password`='$password',`gender`='$gender',`degree`='$degree',`language`='$language',`image`='$oldImage' WHERE `user_id`= '$userID' ";
        $data = $conn->query($sql);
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
        $sql = "UPDATE `user_obj` SET `name`='$name',`email`='$email',`phone`='$phone',`password`='$password',`gender`='$gender',`degree`='$degree',`language`='$language',`image`='$folder' WHERE `user_id`= '$userID' ";
        $data = $conn->query($sql);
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
}
catch(Exception $er)
{
    echo "Error : ".$er->getMessage();
}
?>