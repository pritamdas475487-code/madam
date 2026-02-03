    <?php
//single inhertence

    class Teacher
    {
    function name()
    {
        echo"this is a prent class";
    }
    }
    class Student extends Teacher
    {
    function stu_name()
    {
        echo "this is a child class";
    }
    }
    //$obj2=new Teacher;
    //$obj1->name();
    //

    $obj2=new Student;
    $obj2->stu_name();

    echo"<br>";
    $obj2->name();



    ?>