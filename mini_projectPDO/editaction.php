<?php
include("connection.php");
try {
    // Get data from form
    $userid   = $_POST['uid'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $password = $_POST['password'];
    $gender   = $_POST['gender'];
    $degree   = $_POST['degree'];
    $language = isset($_POST['language']) ? implode(", ", $_POST['language']) : "";
    $imagePath = "";

    //Fetch old image (to keep existing one if user doesn’t upload new)
    $sqlOld = "SELECT image FROM pdo WHERE user_id = :id";
    $stmtOld = $conn->prepare($sqlOld);
    $stmtOld->bindParam(':id', $userid, PDO::PARAM_INT);
    $stmtOld->execute();
    $oldData = $stmtOld->fetch(PDO::FETCH_ASSOC);

    if ($oldData) {
        $imagePath = $oldData['image'];
    }

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            // Delete old image (optional)
            if (!empty($imagePath) && file_exists($imagePath)) {
                unlink($imagePath);
            }

            $imagePath = $targetFilePath;
        }
    }

    // Prepare UPDATE query with placeholders
    $sql = "UPDATE pdo SET name = :name, email = :email, phone = :phone, password = :password, gender = :gender, degree = :degree, language = :language, image = :image WHERE user_id = :id";

    $stmt = $conn->prepare($sql);

    // Bind all parameters
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':degree', $degree);
    $stmt->bindParam(':language', $language);
    $stmt->bindParam(':image', $imagePath);
    $stmt->bindParam(':id', $userid, PDO::PARAM_INT);

    //  Execute update safely inside try/catch
    if ($stmt->execute()) {
        echo "<script>alert(' Record updated successfully!'); window.location.href='display.php';</script>";
    } else {
        echo "<script>alert('Failed to update record.'); window.history.back();</script>";
    }

} catch (PDOException $e) {
    echo "<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
}
?>
