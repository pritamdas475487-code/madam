<?php 
include("connection.php");
session_start();

if(!isset($_SESSION['id'])){

    echo "<script>alert('please login first !');</script>";
    echo"<script>window.location.href='login.php';</script>";
    exit;
}


$sql = "SELECT * FROM `admin`  WHERE `user_type`='CLIENT'";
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
                <a href="edit.php?ed_id=<?php echo $result['user_id']?>&user_type=ADMIN " ><button>Edit</button></a>
                
                <a href="delete.php?dl_id=<?php echo $result['user_id']?>" 
                   onclick="return confirm('Are you sure?')" 
                   ><button>Delete</button></a>


                <?php 
                if($result['auth']==0)
                {
                  ?>
                  <a href="block.php?blk_id=<?php echo $result['user_id']?>"><button>Block</button></a>
                  <?php
                }
                else
                {
                  ?>
                  <a href="unblock.php?ublk_id=<?php echo $result['user_id']?>"><button>Unblock</button></a>
                  <?php
                }
                ?>
              </td>
            </tr>
          <?php 
        } ?>
        </tbody>
      </table>

    <div align="center">
      <a href="logout.php" onclick="return confirm('Are you sure?')" ><button>Logout</button></a>
    </div>
</body>
</html>