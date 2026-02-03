<?php 
include("connect.php");
$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$phone = $_REQUEST['phone'];
$password = $_REQUEST['password'];
$gender = $_REQUEST['gender'];
$degree = $_REQUEST['degree'];


$language = implode(",",$_REQUEST['language']);
$fileName = $_FILES['image']['name'];  //original name
$fileTmp = $_FILES['image']['tmp_name']; //temp name or file path
if(!file_exists('uploads')) mkdir('uploads');
$folder =  'uploads/'.$fileName."_".time();
move_uploaded_file($fileTmp,$folder);

try
{
    $sql ="INSERT INTO `user_obj`(`user_id`, `name`, `email`, `phone`, `password`, `gender`, `degree`, `language`, `image`) VALUES ('','$name','$email','$phone','$password','$gender','$degree','$language','$folder')";
    $data = $conn->query($sql);
    if($data)
    {
        // echo "Data Inserted";
        header("location:login.php");
    }
    else
    {
        echo "Not Inserted";
    }
}
catch(Exception $error)
{
    echo "Failure : ".$error->getMessage();
}
?>