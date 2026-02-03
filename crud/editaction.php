<?php 
include("connect.php");

$userId = $_REQUEST['uid'];
$name   = $_REQUEST['name'] ?? '';
$email  = $_REQUEST['email'] ?? '';
$phone  = $_REQUEST['phno'] ?? '';

// Handle gender safely (radio button)
$gender = $_POST['gender'] ?? null;

// Handle degree
$degree = $_REQUEST['degree'] ?? '';

// Handle language (checkboxes)
$language = $_POST['language'] ?? []; // if not selected → empty array
$lang = is_array($language) ? implode(",", $language) : $language;

// Handle file upload safely
$fileName = $_FILES['image']['name'] ?? '';
$fileTmp  = $_FILES['image']['tmp_name'] ?? '';
$folder   = '';

if (!empty($fileName) && !empty($fileTmp)) {
    $folder = 'uploads/' . time() . "_" . basename($fileName);
    move_uploaded_file($fileTmp, $folder);
}

// Build SQL query
$sql = "UPDATE `user`SET `name`='$name',`email`='$email',`phno`='$phno',`gender`='$gender',
        `degree`='$degree',`language`='$lang',`image`='$folder'WHERE `us_id`= '$userId' ";

$data = mysqli_query($conn, $sql);

if($data) {
    header("Location: display.php");
    exit;
} else {
    echo "Not updated: " . mysqli_error($conn);
}
?>
