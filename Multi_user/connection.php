<?php 
$servername = "localhost";
$username = "root";
$password = "";
$db = "madam";

try
{
    $conn = new mysqli($servername,$username,$password,$db);
}
catch(Exception $error)
{
    echo "Connection Failure : ".$error->getMessage();
}
?>