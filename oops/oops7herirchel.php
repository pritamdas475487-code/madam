<?php
class Mother{

    function mother()
    {
        echo"parent class";
    }
}
class Son1 extends Mother
{
    function son1()
    {
        echo"child 1";
    }
}
class Son2 extends Mother
{
    function son2()
    {
        echo"child 2";
    }
}
class Son3 extends Mother
{
    function son3()
    {
        echo"child 3";
    }
}
$obj1=new Son1();
$obj1->Son1();
echo"<br>";
$obj1->mother();
echo"<br>";

$obj2=new Son2();
$obj2->Son2();
echo"<br>";
$obj2->mother();
echo"<br>";

$obj3=new Son3();
$obj3->Son3();
echo"<br>";
$obj3->mother();
echo"<br>";


?>