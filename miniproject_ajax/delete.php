<?php
include("connection.php"); // your existing PDO connection file


    $deleteId = $_REQUEST['dl_id'];

    try {
        // Prepare delete statement
        $sql = "DELETE FROM ajax WHERE user_id = :id";
        $query = $conn->prepare($sql);
        $query->bindParam(':id', $deleteId, PDO::PARAM_INT);

        // Execute delete
        $data = $query->execute();

        if ($data) {
            // Redirect after success
            header("Location: display.php");
            exit;
        } else {
            echo "Data not deleted.";
        }

    } catch(Exception $error){
        echo"error".$error->getMessage();
    }
?>
