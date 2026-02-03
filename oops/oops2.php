<?php
class subject{
   function __destruct()
{
    echo"this is destruction";
}
function php(){

    echo"subject=php";
}
function __construct(){
    echo"this is constructor";
}
}
$obj=new subject;
echo"<br>";
// $obj->php();
echo"<br>";
?>