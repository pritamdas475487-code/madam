<?php 
interface Father{
public function parent1();

}
interface Mother{
public function parent2();

}
class Daughter implements Father,Mother{

    public function d(){
echo "child class<br>";
    }
        public function parent1(){
echo "interface father<br>";
    }
        public function parent2(){
echo "interface Mother <br>";
    }
}
$obj=new Daughter;
$obj->d();
$obj->parent1();
$obj->parent2();




?>