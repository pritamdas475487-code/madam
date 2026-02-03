<?php
include("connect.php");
$deleteId=$_REQUEST['dl_id'];

$sql="DELETE FROM `user_obj` WHERE `user_id`=$deleteId ";
$data=$conn->query($sql);
if($data){
    header("location:display.php");
}
else{
    echo"data not deleted";
}


?>