<?php
session_start();
include("connection.php");
$eml_ph = $_REQUEST['emlorph'];
$password = md5($_REQUEST['password']);
// echo $eml_ph, $password;
try
{
    $sql = "SELECT * FROM `admin` WHERE (`email`='$eml_ph' OR `phone`= '$eml_ph') AND `password` = '$password'";
    $data = $conn->query($sql);
    if($data->num_rows>0)
    {
        // echo "Login Success";
        $result=$data->fetch_assoc();//MY EXPRIMENT CODE
        // $result = mysqli_fetch_assoc($data);//ORIGANAL MADAM CODE
        if($result['user_type'] == 'ADMIN')


        {$_SESSION['id']=$result['user_id'];
            //header("location:admin_display.php");
            echo "<script>alert('Login success, Welcome admin...')</script>";
            echo "<script>window.location.href='admin_display.php'</script>";
        }
        else
        {
            if($result['auth']==0)
            {
                $_SESSION['id']= $result['user_id'];
                // header("location:client_display.php");
                echo "<script>alert('Login success, Welcome client...')</script>";
                echo "<script>window.location.href='client_display.php'</script>";
            }
            else
            {
                echo "<script>alert('You are blocked by admin...')</script>";
                echo "<script>window.location.href='login.php'</script>";
            }
        }
    }
    else
    {
        echo "Login Failure";
    }
}
catch(Exception $er)
{
    echo "Error: ".$er->getMessage();
}
?>