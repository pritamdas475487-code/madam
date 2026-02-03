<?php


$conn=mysqli_connect("localhost","root","","madam");

if($conn){
    echo"connect succfully";}
    else
        {

        echo"connect failed";
    }


?>