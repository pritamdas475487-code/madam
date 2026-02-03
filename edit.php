

<?php 
include("connect.php");
$editId = $_REQUEST['ed_id'];
$sql = "SELECT * FROM `user` WHERE `us_id`='$editId'";
$data = mysqli_query($conn, $sql);
$result = mysqli_fetch_assoc($data);
// print_r($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Update Form</h2>
    <form method="post" action="editaction.php" enctype="multipart/form-data">
        <input type="hidden" name="uid" value="<?php echo $result['us_id'];?>">
        Name : <input type="text" name="name" value="<?php echo $result['name'];?>"><br>
        Email : <input type="email" name="email" value="<?php echo $result['email'];?>"><br>
        Phone : <input type="number" name="phno" value="<?php echo $result['phno'];?>"><br>
        
        
        Gender: <input type="radio" name="gender" value="Male">Male
                <input type="radio" name="gender" value="Female">Female<br>
        Degree: <select name="degree">
                    <option value="">Select</option>
                    <option value="B.SC">B.SC</option>
                    <option value="BCA">BCA</option>
                    <option value="B.TECH">B.TECH</option>
                </select><br>
        Language: <input type="checkbox" name="language[]"        value="Bengali">Bengali
                <input type="checkbox" name="language[]" value="English">English
                <input type="checkbox" name="language[]" value="Hindi">Hindi<br>
        Image: <input type="file" name="image"><br>
        
        <button>Update</button>
    </form>
</body>
</html>
edit.php
Displaying display.php.Previous