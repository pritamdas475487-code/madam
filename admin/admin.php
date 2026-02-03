<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head><?php 
include("connect.php");
session_start();
$userId = $_SESSION['id'];
$sql = "SELECT * FROM `admin` WHERE `user_type`='admin'";
$data = $conn->query($sql);
// $result = $data->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css"/>
  <script type="text/javascript" src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
  <script>
    $(document).ready(function(){
        $("#userInfo").DataTable();
    })
  </script>
</head>
<body>
      <table border="2px" cellpadding ="10px" cellspacing="0" id="userInfo">
        <thead>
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
        </thead>
        <tbody>
          <?php
          $i=1; 
          while($result = $data->fetch_assoc()) {
          ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><?php echo $result['name']; ?></td>
              <td><?php echo $result['email']; ?></td>
              <td><?php echo $result['phone']; ?></td>
              <td><?php echo $result['gender']; ?></td>
              <td><?php echo $result['degree']; ?></td>
              <td><?php echo $result['language']; ?></td>
              <td>
                <img src="<?php echo $result['image']; ?>" 
                     alt="User Image"  height="70" width="70">
              </td>
              <td>
                <a href="edit.php?ed_id=<?php echo $result['user_id']?>" >Edit</a>
                <a href="delete.php?dl_id=<?php echo $result['user_id']?>" 
                   onclick="return confirm('Are you sure?')" 
                   >Delete</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>

    <div align="center">
      <a href="logout.php"><button>Logout</button></a>
    </div>
</body>
</html>
<body>
    <form method="post" action="formataction.php" enctype="multipart/form-data">
        Name: <input type="text" name="name"><br>
        Email: <input type="email" name="email"><br>
        Phone: <input type="number" name="phone"><br>
        Password: <input type="password" name="password"><br>
        Gender: <input type="radio" name="gender" value="Male">Male
                <input type="radio" name="gender" value="Female">Female<br>
        Degree: <select name="degree">
                    <option value="">Select</option>
                    <option value="B.SC">B.SC</option>
                    <option value="BCA">BCA</option>
                    <option value="B.TECH">B.TECH</option>
                </select><br>
        Language: <input type="checkbox" name="language[]"value="Bengali">Bengali
                <input type="checkbox" name="language[]" value="English">English
                <input type="checkbox" name="language[]" value="Hindi">Hindi<br>
        Image: <input type="file" name="image"><br>
        <button>Submit</button>
    </form>
</body>
</html>