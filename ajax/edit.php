<?php 
include("connection.php");

$editId = $_REQUEST['ed_id'];

try {
    $sql = "SELECT * FROM `ajax` WHERE `user_id` = :editId";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':editId', $editId);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$result) {
        echo "No record found.";
        exit;
    }
?>
<script>
// Name: <input type="text" id="name" value="<?php echo $result['name']; ?>"> <br>
//         Email: <input type="email" id="email" value="<?php echo $result['email']; ?>" > <br>
//         Phone: <input type="number" id="phone" value="<?php echo $result['phone']; ?>" > <br>
       



 $("#exampleModal").modal('show');
 $("#name").val("<?php echo $result['name']; ?>");
 $("#email").val("<?php echo $result['email']; ?>");
 $("#phone").val("<?php echo $result['phone']; ?>");
 $("#password").val("<?php echo $result['password']; ?>");
 $("#btn").attr("onclick", "updateUser(<?php echo $editId; ?>)");

</script>

<?php
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
