<?php
class Book
{
    function details()
    {
        echo"Book Details: <br>";
    }
}
class Book_name extends Book
{
    function details()
    {
        parent::details();
        echo"Name:PHP<br>";
    }
}
class Book_price extends Book
{
    function details()
    {
        echo"Price:100<br>";
    }
}
class Book_author extends Book
{
    function details()
    {
        echo"Author:ABC<br>";
    }
}
$obj1=new Book_name;
$obj2=new Book_price;
$obj3=new Book_author;

$obj1->details();
$obj2->details();
$obj3->details();

?>