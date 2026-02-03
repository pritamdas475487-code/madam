<?php
class Math
{
    function sum($x,$y)
    {
        echo"Sum=".($x+$y);
    }
   function sum($a,$b,$C)
    {
        echo"Sum=".($c+$b+$c);
    }


}
$obj=new Math;
$obj->sum(100,200,300);

//php doesnot support overloding because is a compile language but php is a interpreter language;
//
//

?>