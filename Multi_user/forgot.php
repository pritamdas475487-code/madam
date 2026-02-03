    <?php
    include("connection.php");
    session_start();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>forgot password</title>
    </head>
    <body>
        <h2>Forgot password</h2>
        <form method="POST">
    Enter Email/ Phone: <input type="text" name="emlorph" required><br><br>
    <button type="submit" name="send_otp">send otp</button>
        </form>
        <?php
        if(isset($_REQUEST['send_otp'])){
    $emlorph=$_POST['emlorph'];

    $sql="SELECT * FROM `admin` WHERE `email`='$emlorph' OR     `phone`='$emlorph'";
    $result=$conn->query($sql);

    if($result->num_rows>0){
    $_SESSION['emlorph']=$emlorph;
    $otp=rand(100000,999999);
    $_SESSION['otp']=$otp;
    echo"<script>alert('your otp is:{$otp}')</script>";
    echo"<form method='POST'>
    Enter otp:<input type='text' name='user_otp' required><br><br>
    <button type='submit' name='verify_otp'>verify otp</button>

    </form>";

    }else{
    echo"<p style='color:red'>no user found with this email or phone.</p>";

    }
    $conn->close();
    }

    
    if(isset($_POST['verify_otp'])){
    $user_otp=$_POST['user_otp'];
    if($user_otp == $_SESSION['otp']){
    echo"<form method='POST'>
    new password:<input type='password' name='new_password' required><br><br>
    <button type='submit' name='reset_password'>Reset Password</button>
    </form>";

    }else{
        echo"<p style='color:red'>Invalid OTP</p>";
    }
    }
    if(isset($_POST['reset_pass'])){
    $new_password=md5($_POST['new_password']);
    $emlorph=$_SESSION['emlorph'];

    $sql="UPDATE `admit` SET `passwored`='$new_password' WHERE `email`='$emlorph' OR `phone`='$emlorph'";
    $data=$conn->query($sql);
    if($data){
    echo" <p style='color:green'>Passwored reset successfully</p>";
    session_destroy();
    echo"<a href='login.php'>go to login</a>";

    }else{
        echo"<p style='color:red'>Error updating passwored</p>";
    }
    $conn->close();
    }
        
        
        ?>
    </body>
    </html>