<?php 
include("connection.php");

// Get the ID safely
$userid = $_REQUEST['ed_id'];

try {
    // ✅ Use a placeholder, not direct variable
    $sql = "SELECT * FROM pdo WHERE user_id = :id";
    $data = $conn->prepare($sql);

    // ✅ Bind the same name as in SQL
    $data->bindParam(':id', $userid, PDO::PARAM_INT);

// 🧩 What :id Means

// In PHP PDO (PHP Data Objects), :id is called a named placeholder —
// it’s a variable used inside an SQL query to represent a value that will be safely provided later.


// :id	---->A named placeholder inside the SQL query
// bindParam(':id', $userid)	---->Tells PDO what value to use for :id
// PDO::PARAM_INT	---> Ensures the value is treated as an integer
// Benefit	Prevents SQL injection and makes code cleaner




    $data->execute();
    $result = $data->fetch(PDO::FETCH_ASSOC);
    if (!$result) {
        echo "No record found.";
        exit;
    }

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record</title>
</head>
<body>
    <h2>Update Form</h2><!-- htmlspecialchars() = protects your web page from XSS attacks -->
    <form method="post" action="editaction2.php" enctype="multipart/form-data">
        <input type="hidden" name="uid" value="<?php echo htmlspecialchars($result['user_id']); ?>">

        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($result['name']); ?>"><br>
        Email: <input type="email" name="email" value="<?php echo htmlspecialchars($result['email']); ?>"><br>
        Phone: <input type="number" name="phone" value="<?php echo htmlspecialchars($result['phone']); ?>"><br>
        Password: <input type="text" name="password" value="<?php echo htmlspecialchars($result['password']); ?>"><br>

        Gender: 
        <input type="radio" name="gender" value="Male" <?php if ($result['gender']=='Male') echo 'checked'; ?>> Male
        <input type="radio" name="gender" value="Female" <?php if ($result['gender']=='Female') echo 'checked'; ?>> Female
        <br>

        Degree:
        <select name="degree">
            <option value="">Select</option>
            <option value="B.SC" <?php if ($result['degree']=='B.SC') echo 'selected'; ?>>B.SC</option>
            <option value="BCA" <?php if ($result['degree']=='BCA') echo 'selected'; ?>>BCA</option>
            <option value="B.TECH" <?php if ($result['degree']=='B.TECH') echo 'selected'; ?>>B.TECH</option>
        </select><br>

        <?php 
        $languages = explode(",", $result['language']);
        ?>

        Language: 
        <input type="checkbox" name="language[]" value="Bengali" <?php if(in_array("Bengali", $languages)) echo "checked"; ?>> Bengali
        <input type="checkbox" name="language[]" value="English" <?php if(in_array("English", $languages)) echo "checked"; ?>> English
        <input type="checkbox" name="language[]" value="Hindi" <?php if(in_array("Hindi", $languages)) echo "checked"; ?>> Hindi
        <br>

        Current Image:<input type="file" name="image">
        <img src="<?php echo htmlspecialchars($result['image']); ?>" width="100" height="100"><br>

         <!-- Image: <input type="file" name="image"> <img src="<?php echo $result['image'];?>" height="100" width="100"><br> -->


<input type="hidden" name='oldimg' value="<?php echo $result['image'];?>">

        <!-- Upload New Image: <input type="file" name="image"><br><br> -->

        <button type="submit">Update</button>
    </form>
</body>
</html>
