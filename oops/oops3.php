<?php
// $name=$_REQUEST['name'];
// $roll=$_REQUEST['roll'];
// $phone=$_REQUEST['phno'];
class Student{
public $name ,$roll,$phone;
function __construct($nm,$rl)
{
    $this->name=$nm;
    $this->roll=$rl;
}
function details($ph)
{
    $this->phone=$ph;
}
function display(){
echo"<h3>student details</h3>";
echo"name=".$this->name."<br>";
echo"roll=".$this->roll."<br>";
echo"phone=".$this->phone."<br>";

}

}
// $obj=new Student($name,$roll);
// $obj->details($phone);
// $obj->display();
$obj=new Student("pritam",40);
$obj->details("345364758");
$obj->display()


?>