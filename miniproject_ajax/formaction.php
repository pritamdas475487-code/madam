<?php
include("connection.php");
$name=$_REQUEST['nm'];
$email=$_REQUEST['em'];
$phone=$_REQUEST['ph'];
$password=md5($_REQUEST['ps']);


try{
$sql="INSERT INTO `ajax`( `name`, `email`, `phone`, `password`) VALUES (:name,:email,:phone,:password)";

$query=$conn->prepare($sql);

$query->bindParam(':name',$name);
$query->bindParam(':email',$email);
$query->bindParam(':phone',$phone);
$query->bindParam(':password',$password);

if($query->execute()){

// window.location.href = "display.php";
// echo"data inserted";

}else{
    echo"not inserted";
}
}
catch(PDOException $err)
{
    echo"error".$err->getMessage();
}



?>