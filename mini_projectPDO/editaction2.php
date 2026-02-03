<?php 
include("connection.php");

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

try {
    // If no new file was uploaded, keep old image
    if (empty($_FILES['image']['name'])) {
        $sql = "UPDATE `pdo` SET 
                    `name`=:nm,
                    `email`=:em,
                    `phone`=:ph,
                    `password`=:ps,
                    `gender`=:ge,
                    `degree`=:de,
                    `language`=:ln,
                    `image`=:im 
                WHERE `user_id`=:id";

        $data = $conn->prepare($sql);
        $data->bindParam(':nm', $name);
        $data->bindParam(':em', $email);
        $data->bindParam(':ph', $phone);
        $data->bindParam(':ps', $password);
        $data->bindParam(':ge', $gender);
        $data->bindParam(':de', $degree);
        $data->bindParam(':ln', $language);
        $data->bindParam(':im', $oldImage);
        $data->bindParam(':id', $userID);

        $data->execute();
    header("location:display.php");
    } 
    else {
        // If a new file was uploaded, delete the old one if it exists
        if (file_exists($oldImage)) {
            unlink($oldImage);
        }

        $sql = "UPDATE `pdo` SET 
                    `name`=:nm,
                    `email`=:em,
                    `phone`=:ph,
                    `password`=:ps,
                    `gender`=:ge,
                    `degree`=:de,
                    `language`=:ln,
                    `image`=:im 
                WHERE `user_id`=:id";

        $data = $conn->prepare($sql);
        $data->bindParam(':nm', $name);
        $data->bindParam(':em', $email);
        $data->bindParam(':ph', $phone);
        $data->bindParam(':ps', $password);
        $data->bindParam(':ge', $gender);
        $data->bindParam(':de', $degree);
        $data->bindParam(':ln', $language);
        $data->bindParam(':im', $folder);
        $data->bindParam(':id', $userID);
    }

    $data->execute();
    header("location:display.php");
}
catch(PDOException $er)
{
    echo "Error : ".$er->getMessage();
}

?>