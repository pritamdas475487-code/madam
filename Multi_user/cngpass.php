<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Change Password</h2>
    <form method="post" action="cngpassaction.php">
        Old Password: <input type="text" name="oldp"><br>
        New Password: <input type="text" name="newp"><br>
        Confirm Password: <input type="text" name="cnfp"><br>
        <button>Update Password</button>
    </form>
</body>
</html>

<!-- 1.Old password and database password must be same.
2.Old password and new password are not same.
3.New password and confirm password must be same. -->