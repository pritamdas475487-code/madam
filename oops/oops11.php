<?php
abstract class Shape{

abstract function area($height,$width);


}
class Area extends Shape{
public function area($height,$width){
    echo"Area :".($height*$width);
}
}
$obj = new Area;
$obj->area(4,5);



?>