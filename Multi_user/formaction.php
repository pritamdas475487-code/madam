<?php 
include("connection.php");
$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$phone = $_REQUEST['phone'];
$password = md5($_REQUEST['password']);
$gender = $_REQUEST['gender'];
$degree = $_REQUEST['degree'];
$language = implode(",",$_REQUEST['language']);
$fileName = $_FILES['image']['name'];  //original name
$fileTmp = $_FILES['image']['tmp_name']; //temporary file location  name or file path
if(!file_exists('uploads')) mkdir('uploads');
$folder =  'uploads/'.$fileName."_".time();
move_uploaded_file($fileTmp,$folder);
try
{
    $sql ="INSERT INTO `admin`(`user_id`, `name`, `email`, `phone`, `password`, `gender`, `degree`, `language`, `image`, `user_type`, `auth`) VALUES ('','$name','$email','$phone','$password','$gender','$degree','$language','$folder','CLIENT','0')";
    $data = $conn->query($sql);
    if($data)
    {
        // echo "Data Inserted";
        // header("location:login.php");
        echo "<script>alert('Data Inserted')</script>";
        echo "<script>window.location.href='login.php'</script>";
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