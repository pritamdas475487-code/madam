        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <head>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script></head>
</head>
<body>
            name:<input type="text" id="name"><br>
            email:<input type="email" id="email"><br>
            phone:<input type="number" id="phone"><br>
            password:<input type="password" id="password"><br>
            <button id="btn" >submit </button>
            <div id="submitdata"></div>
            <div id="displaydata"></div>

        <script>
        $(document).ready(function() {
        $("#btn").click(function(){

        var name= $("#name").val()
        var email= $("#email").val()
        var phone= $("#phone").val()
        var password= $("#password").val()
        console.log(name,email,phone,password)
$.ajax({
        url:'formaction.php',
        type:'post',
        data:{nm:name,em:email,ph:phone,ps:password},
        success:function(response){
        $("#submitdata").html(response)
        },
        error:function(error){
            $("#submitdata").html(error)
        }


    })
    $.ajax({
        url:'display.php',
        type:'get',
        success:function(response){
        $("#displaydata").html(response)

        },
        error:function(error){
            $("displaydata").html(error)
            }

        })
//edit page here
       $("#displaydata").on("click", ".editbtn",function(){
        var id = $(this).data("id");
        if(confirm("Are you sure you want to edit this user?")) {
            $.ajax({
            url: 'edit.php',
            type: 'get',
            data: { eid:id},
            success: function(response){
                // $("#editd").html(response).show();
                $('body').append(response);
                $("#editModal").modal("show");
                loadUser(); // ✅ Reload table after delete
            },
            error: function(error){
                $("#editd").html(error);
            }
            });
        }
      })



            })
            
        })
        </script>
        </body>
        </html>