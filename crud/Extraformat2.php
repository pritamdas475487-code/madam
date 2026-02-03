
<?php 
include("connect.php");
$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$phno = $_REQUEST['phno'];
$password = $_REQUEST['password'];

// $password = md5($_REQUEST['password']);
$gender = $_REQUEST['gender'];
$degree = $_REQUEST['degree'];
$language = implode(",",$_REQUEST['language']);

$fileName = $_FILES['image']['name'];  //original name
$fileTmp = $_FILES['image']['tmp_name']; //temp name or file path
$folder =  'uploads/'.$fileName."_".time();
move_uploaded_file($fileTmp,$folder);


// echo $name, $email, $phone, $password;
$sql = "INSERT INTO `user`(`us_id`, `name`, `email`, `phno`,
 `password`,`gender`, `degree`, `language`, `image`) VALUES
  ('','$name','$email','$phno','$password','$gender','$degree',
  '$language','$image')";
$data = mysqli_query($conn, $sql);
if($data)
{
    // echo "Data inserted";
    header("location:login.php");
}
else
{
    echo "Not inserted";
}
?>
