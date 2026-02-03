
<?php 
include("connect.php");
session_start();
$userID = $_SESSION['id'];
$name = $_SESSION['name'];
$sql = "SELECT * FROM `user` WHERE `us_id`='$userID'";
$data = mysqli_query($conn, $sql);
// $result = mysqli_fetch_assoc($data);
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
    <table border="1px" cellspacing="0" cellpadding="10px">
        <tr>
            <th>Sl No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Degree</th>
            <th>Language</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        <?php
            $i=1; 
            while($result = mysqli_fetch_assoc($data))
            {
                ?>
                <tr>
                    <td><?php echo $i;$i++;?></td>
                    <td><?php echo $result['name']; ?></td>
                    <td><?php echo $result['email']; ?></td>
                    <td><?php echo $result['phno']; ?></td>

                    <td><?php echo $result['gender']; ?></td>
                    <td><?php echo $result['degree']; ?></td>
                    <td><?php echo $result['language']; ?></td>
                    <td><img src="<?php echo $result['image']; ?>" alt="" height="100" width="100"></td>
                     
            <td>
                        <a href="edit.php?ed_id=<?php echo $result['us_id']?>"><button>Edit</button></a>
                        <a href="delet.php?dl_id=<?php echo $result['us_id']?>" onclick="return confirm('Are you sure?')"><button>Delete</button></a>
                    </td>
                </tr>
                <?php
            }
        ?>
    </table>
</body>
</html>
display.php
Displaying display.php.Previous