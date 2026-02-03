<?php
class Father{
    function a()
    {
        echo"parent 1";
    }
}
class Mother
{
    function b()
    {
        echo"parent2";
    }
}
// class Son extends Father extends Mother



// can not extended multiple inheritence into a single classs

{
function c()
{
    echo"child1";
}

}
$obj=new son;
$obj->c();








?>