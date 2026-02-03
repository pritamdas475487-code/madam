<?php 
include("connection.php");

$deleteId = $_REQUEST['dl_id'];

try {
    
    $sql = "DELETE FROM `ajax` WHERE `user_id` = :deleteId";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':deleteId', $deleteId);

    
    if ($stmt->execute()) {
        
        
        echo "Data deleted";
        exit;
    } else {
        echo "Not deleted";
    }

} catch (PDOException $e) {
    echo "Delete failed: " . $e->getMessage();
}
?>