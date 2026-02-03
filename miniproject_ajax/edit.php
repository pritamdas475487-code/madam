<?php
include("connection.php");

$editId = $_REQUEST['ed_id'];

try {
  $sql = "SELECT * FROM ajax WHERE user_id=:edit";
  $query = $conn->prepare($sql);

  $query->bindParam(':edit', $editId);

  $query->execute();
  $result = $query->fetch(PDO::FETCH_ASSOC);




  if ($result) {
    echo "success";
    echo $result['email'];
?>
      <!-- Bootstrap Modal -->
      <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
      <div class="modal-dialog " style="max-height: 100vh;">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title" id="userModalLabel">update the User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <div id="form1Modal">
              <input type="hidden" id="editid" value="<?php echo $result['user_id'];?>" class="form-control mb-2">
              name : <input type="text" id="ename" value="<?php echo $result['name'];?>" class="form-control mb-2">
              email : <input type="email" id="eemail" value="<?php echo $result['email'];?>" class="form-control mb-2">
              phone : <input type="number" id="ephone" value="<?php echo $result['phone'];?>" class="form-control mb-2">
              <button id="btneditModal" class="btn btn-primary">submit</button>

              <div id="submitDataModal" style="display: none;"></div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>

        </div>
      </div>
    </div>

      <!-- <script>
        $(document).ready(function() {
          // show modal automatically on page load
          $('#editModal').modal('show');
        });
      </script> -->

    <!-- </body> -->

    <!-- </html> -->

<?php

  } else {
    echo "user not found";
  }
} catch (PDOException $er) {
  echo "error" . $er->getMessage();
}

?>