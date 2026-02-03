
<?php
session_start();
include("connection.php"); 
 $email_ph = $_REQUEST['email_ph'];
$password = md5($_REQUEST['password']);
try {
    // Make sure columns match your DB
    $sql = "SELECT * FROM `pdo` WHERE (`email` = :email_ph OR `phone` = :email_ph) 
    AND `password` = :password";

    $stmt = $conn->prepare($sql);
    
    $stmt->bindParam(':email_ph', $email_ph,PDO::PARAM_STR);
    

//     PDO::PARAM_STR tells PDO that the parameter you’re binding is a string.
// It helps PDO correctly handle and quote the value when executing the SQL statement.

// For example:

// PDO::PARAM_INT  // for integers
// PDO::PARAM_STR  // for strings (default)
// PDO::PARAM_BOOL // for booleans
// PDO::PARAM_NULL // for NULL values

    $stmt->bindParam(':password', $password,PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
      // PDO::FETCH_ASSOC tells PDO to return the row as an associative array, meaning your result will look like this:

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['id'] = $result['user_id'];
        header("Location: display.php");
        exit;
    } else {
        echo "<script>alert('Login failed! Invalid email/phone or password');</script>";
    }

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>

