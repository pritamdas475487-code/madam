<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</head>
<body>
  <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  Add User
</button>

<button type="button" class="btn btn-primary" onclick="loadUser()">
  Load User
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Name: <input type="text" id="name"> <br>
        Email: <input type="email" id="email"> <br>
        Phone: <input type="number" id="phone"> <br>
        Password: <input type="password" id="password"> <br>
        image: <input type="file" id="image"> <br>
        <!-- <button id="btn">Submit</button> -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="btn">Save changes</button>
      </div>
    </div>
  </div>
</div>

  <div id="submitData"></div>
  <div id="displayData"></div>
  
  <script>







    function loadUser() {
      $.ajax({
          url: 'display.php',
          type: 'get',
          success: function(response){
            $("#displayData").html(response)
          },
          error:function(error){
            $("#displayData").html(error)
          }
        })
    }

    $(document).ready(function(){
      $("#btn").click(function(){
        var nme = $("#name").val()
        var eml = $("#email").val()
        var phn = $("#phone").val()
        var psw = $("#password").val()
        var img=$("#image")[0].files[0];
        console.log(nme,eml,phn,psw)

       var formObj=new FormData()
       formObj.append('nm',name)
 formObj.append('em',eml)
 formObj.append('ph',phn)
 formObj.append('ps',psw)
 formObj.append('im',img)


        $.ajax({
          url: 'formaction.php',
          type: 'post',
          // data: {nm:nme,em:eml,ph:phn,ps:psw},

          data:formObj,
          contentType: false,
          processData:false,




          success: function(response){
            $("#submitData").html(response)
          },
          error: function(error){
            $("#submitData").html(error)
          }
        })
        loadUser();
        $('#exampleModal').modal('hide')
        $('#exampleModal').find('input').val('');
      })
    })

    //for delete
      $("#displayData").on("click", ".deleteBtn",function(){
        var id = $(this).data("id");
        if(confirm("Are you sure you want to delete this user?")) {
            $.ajax({
            url: 'delete.php',
            type: 'get',
            data: { dl_id: id },
            success: function(response){
                $("#submitData").html(response);
                loadUser(); // ✅ Reload table after delete
            },
            error: function(error){
                $("#submitData").html(error);
            }
            });
        }
      })
         $("#displayData").on("click", ".editBtn",function(){
        var id = $(this).data("id");
        if(confirm("Are you sure you want to edit this user?")) {
            $.ajax({
            url: 'edit.php',
            type: 'get',
            data: { ed_id: id },
            success: function(response){
                $("#submitData").html(response);
                loadUser(); // ✅ Reload table after delete
            },
            error: function(error){
                $("#submitData").html(error);
            }
            });
        }
      })
  </script>
</body>
</html>