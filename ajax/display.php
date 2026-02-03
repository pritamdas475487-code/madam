<?php
include("connection.php");

try {
  $sql = "SELECT * FROM `ajax`";
  $query = $conn->prepare($sql);
  $query->execute();
  $result = $query->fetchAll(PDO::FETCH_ASSOC);

  if ($result) {
    ?>
    <table border="2" cellpadding="25">
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Image</th>
        <th>Action</th>
      </tr>

      <?php foreach ($result as $userInfo) { ?>
        <tr>
          <td><?php echo htmlspecialchars($userInfo['name']); ?></td>
          <td><?php echo htmlspecialchars($userInfo['email']); ?></td>
          <td><?php echo htmlspecialchars($userInfo['phone']); ?></td>
          <td>
            <?php if (!empty($userInfo['img'])) { ?>
              <img src="<?php echo $userInfo['img']; ?>" alt="User Image" width="100" height="100">
            <?php } else { ?>
              <span>No image</span>
            <?php } ?>
          </td>
          <td>
            <button class="editBtn" data-id="<?php echo $userInfo['user_id']; ?>">Edit</button>
            <button class="deleteBtn" data-id="<?php echo $userInfo['user_id']; ?>">Delete</button>
          </td>
        </tr>
      <?php } ?>
    </table>
    <?php
  } else {
    echo "User not found!";
  }
} catch (PDOException $error) {
  echo "Error: " . $error->getMessage();
}
?>
