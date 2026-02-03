<?php
  $servername = "localhost";
  $username = "root";
  $password = "";
  $db = "madam";

  try 
  {
    $conn = new PDO("mysql:host={$servername};dbname={$db}",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  }
  catch(PDOException $er) {
    echo "Connection Error:".$er->getMessage();
  }
?>