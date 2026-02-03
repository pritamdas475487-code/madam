<?php
trait Father{
    public function father(){
echo"parent 1<br>";

    }

}
trait Mother{
    public function mother(){
echo"parent 2<br>";

    }

}
class Son {
use Father;
use Mother;

}
$obj=new Son;
$obj->father();
$obj->mother();



?>