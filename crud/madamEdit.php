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
    <form method="post" action="madamEditaction.php" enctype="multipart/form-data">
        <input type="hidden" name="uid" value="<?php echo $result['us_id'];?>">
        Name : <input type="text" name="name" value="<?php echo $result['name'];?>"><br>
        Email : <input type="email" name="email" value="<?php echo $result['email'];?>"><br>
        Phone : <input type="number" name="phno" value="<?php echo $result['phno'];?>"><br>


        Gender: <input type="radio" name="gender" value="Male" <?php if($result['gender'] == 'Male'){echo 'checked';}?>>Male
                <input type="radio" name="gender" value="Female" <?php if($result['gender'] == 'Female'){echo 'checked';}?>>Female<br>
        Degree: <select name="degree">
                    <option value="" <?php if($result['degree']==''){echo 'selected';}?>>Select</option>
                    <option value="B.SC"  <?php if($result['degree']=='B.SC'){echo 'selected';}?>>B.SC</option>
                    <option value="BCA"  <?php if($result['degree']=='BCA'){echo 'selected';}?>>BCA</option>
                    <option value="B.TECH"  <?php if($result['degree']=='B.TECH'){echo 'selected';}?>>B.TECH</option>
                </select><br>

                
        <?php 
        $langArray = explode(",",$result['language']);
        // print_r($langArray);
        ?>
        Language: <input type="checkbox" name="language[]" value="Bengali" <?php if(in_array('Bengali',$langArray)){echo 'checked';}?>>Bengali
                <input type="checkbox" name="language[]" value="English" <?php if(in_array('English',$langArray)){echo 'checked';}?>>English
                <input type="checkbox" name="language[]" value="Hindi" <?php if(in_array('Hindi',$langArray)){echo 'checked';}?>>Hindi<br>
        Image: <input type="file" name="image"><img src="<?php echo $result['image'];?>" height="100" width="100"><br>
        <input type="hidden" name='oldimg' value="<?php echo $result['image'];?>">
        <button>Update</button>
    </form>
</body>
</html>
edit.php
Displaying edit.php.