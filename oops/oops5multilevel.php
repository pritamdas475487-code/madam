<?php
class Grandfather
{
    function a()
    {
        echo"parent 1";
    }
}
class Father extends Grandfather
{
    function b()
    {
        echo"child1 and parent 1";
    }
}
class Son extends Father
{
    function c()
    {
        echo"child 2";
    }
}
$obj=new Son;
$obj->a();
echo"<br>";
$obj->b();
echo"<br>";
$obj->c();

?>