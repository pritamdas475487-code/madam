<?php
  include("connection.php");
  $name = $_REQUEST['nm'];
  $email = $_REQUEST['em'];
  $phone = $_REQUEST['ph'];
  $password = md5($_REQUEST['ps']);
 
$filename=$_FILES['im']['name'];
$fileTmp=$_FILES['im']['tmp_name'];
if(!file_exists('uploads'))mkdir('uploads');
$folder="uploads/".$filename."_".time();
move_uploaded_file($fileTmp,$folder);




  try{
    $sql = "INSERT INTO `ajax`(`name`, `email`, `phone`, `password`,`img`) VALUES (:name, :email, :phone, :password,:image)";
    $query = $conn->prepare($sql);
    $query->bindParam(':name',$name);
    $query->bindParam(':email',$email);
    $query->bindParam(':phone',$phone);
    $query->bindParam(':password',$password);
     $query->bindParam(':image',$folder);

    if($query->execute()) {
      echo "Data Inserted";
    } else {
      echo "Not Inserted";
    }
  }
  catch(PDOException $er){
    echo "Error: ".$er->getMessage();
  }
?>