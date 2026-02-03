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
$fileTmp = $_FILES['image']['tmp_name']; //temp name or file path
if(!file_exists('uploads')) mkdir('uploads');
$folder =  'uploads/'.$fileName."_".time();

//3. "_"
//This is a literal underscore character used to separate parts of the final string.
//It helps make the filename more readable and unique.


// 🧩 What 'uploads/' Means
// 'uploads' is the name of a folder (directory) in your project.
// The slash / at the end means:
// 👉 “Go inside that folder.”
// So 'uploads/' refers to the path to the folder, not the folder name alone.

move_uploaded_file($fileTmp,$folder);

try{
$sql = "INSERT INTO `pdo`(`name`, `email`, `phone`, `password`, `gender`, `degree`, `language`, `image`) 
        VALUES (:en, :em, :ph, :ps, :gn, :de, :ln, :im)";


$query=$conn->prepare($sql);

$query->bindParam(':en',$name);
$query->bindParam(':em',$email);
$query->bindParam(':ph',$phone);
$query->bindParam(':ps',$password);
$query->bindParam(':gn',$gender);
$query->bindParam(':de',$degree);
$query->bindParam(':ln',$language);
$query->bindParam(':im',$folder);

$data=$query->execute();

if($data){
echo"<script>alert('data inserted')</script>";
echo"<script>window.location.href='login.php'</script>";
}


}catch(PDOException $er){

    echo"error".$er->getMessage();
}







?>