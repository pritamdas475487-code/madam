<?php
class Flower{
public function rose()
{

    echo"this is a public function";
}
function lotus(){
    return "hello";
}

}
$obj=new Flower();
$obj->rose();
echo"<br>";
echo $obj->lotus();



?>