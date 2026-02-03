<?php 
session_start();
session_unset();
session_destroy();
// header("location:login.php");
echo "<script>alert('Logged out')</script>";
echo "<script>window.location.href='login.php'</script>";
?>