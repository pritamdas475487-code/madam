<?php
session_start();
include("connection.php"); // Use your existing PDO connection

if (!isset($_SESSION['id'])) {
    // Redirect to login if session not set
    header("Location: login.php");
    exit;
}
 
 $userID = $_SESSION['id'];
try {
    // Fetch all records
    $sql = "SELECT * FROM `pdo` WHERE `user_id`=:user_id";
    $data = $conn->prepare($sql);
    $data->bindParam(':user_id',$userID);

    //prepare($sql) → prepares the SQL query for execution in a safe way//prepare() is safer because it allows you to bind parameters later (prevents SQL injection).
    //$data is now a PDOStatement object.
//It hasn’t run yet — it’s just ready to execute.
    $data->execute();
 



//     3️⃣ $data->execute();

// This actually runs the SQL query on your database.

// After this, $data now contains the result set (all rows from the pdo table).
//     prepare() → “get ready”

// execute() → “run it and get results”

    
} catch (PDOException $e) {
    echo "Error fetching data: " . $e->getMessage();
}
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
             while($result = $data->fetch(PDO::FETCH_ASSOC))
            {
                ?>
                <tr>
                    <td><?php echo $i;$i++;?></td>
                    <td><?php echo $result['name']; ?></td>
                    <td><?php echo $result['email']; ?></td>
                    <td><?php echo $result['phone']; ?></td>

                    <td><?php echo $result['gender']; ?></td>
                    <td><?php echo $result['degree']; ?></td>
                    <td><?php echo $result['language']; ?></td>
                    <td><img src="<?php echo $result['image']; ?>" alt="" height="100" width="100"></td>
                     
                    <td>
                        <a href="edit.php?ed_id=<?php echo $result['user_id']?>"><button>Edit</button></a>

                        <a href="delet.php?dl_id=<?php echo $result['user_id']?>" onclick="return confirm('Are you sure?')"><button>Delete</button></a>

                    </td>
                </tr>
                <?php
            }
        ?>
    </table>
<div>
<a href="logout.php">

<button>logout</button>
</a>

</div>
</body>
</html>