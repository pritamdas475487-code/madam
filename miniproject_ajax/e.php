<?php
include("connection.php");

$editId = $_REQUEST['eid'];
$name=$_REQUEST['nm'];
$email=$_REQUEST['em'];
$phone=$_REQUEST['ph'];

try {
  $sql = "UPDATE user_ajax SET name=:nm,email=:em,phone=:ph WHERE user_id=:ui";

  $query = $conn->prepare($sql);

    $query->bindParam(':ui',$editId);
    $query->bindParam(':nm',$name);
    $query->bindParam(':em',$email);
    $query->bindParam(':ph',$phone);

    if($query->execute()){
        echo "data updated";
    }
    else{
        echo "not updated";
    }

}
catch (PDOException $er) {
  echo "error" . $er->getMessage();
}