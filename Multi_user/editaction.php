    <?php 
    session_start();
    include("connection.php");
// $editID = $_REQUEST['ed_id'];
    $usertype=$_REQUEST['utype'];//new
  $oldImage = $_REQUEST['oldimg'];
$userID = $_REQUEST['uid'];


    $name = $_REQUEST['name'];
    $email = $_REQUEST['email'];
    $phone = $_REQUEST['phone'];
    $gender = $_REQUEST['gender'];
    $degree = $_REQUEST['degree'];
    $language = implode(",",$_REQUEST['language']);
    $fileName = $_FILES['image']['name'];  //original name
    $fileTmp = $_FILES['image']['tmp_name']; //temp name or file path
    if(!file_exists('uploads')) mkdir('uploads');
    $folder =  'uploads/'.$fileName."_".time();
    move_uploaded_file($fileTmp,$folder);
  


    try
    {
        if($folder ==  'uploads/'.''."_".time())
        {
            $sql = "UPDATE `admin` SET `name`='$name',`email`='$email',`phone`='$phone',`gender`='$gender',`degree`='$degree',`language`='$language',`image`='$oldImage' WHERE `user_id`= '$userID' ";
            $data = $conn->query($sql);
            if($data)
            {
            if(['user_type'=='ADMIN'] )
                //  echo "Data updated successfully";
                //header("location:display.php");
                echo"<script> alert('data update A')</script>";
                echo"<script> window.location.href='admin_display.php'</script>";


            }
            else
            {
                echo"<script> alert('data update C')</script>";
                echo"<script> window.location.href='clint_display.php'</script>";
            }
        }
        else
        {
            if($oldImage)
            {
                unlink($oldImage);
            }
            $sql = "UPDATE `admin` SET `name`='$name',`email`='$email',`phone`='$phone',`gender`='$gender',`degree`='$degree',`language`='$language',`image`='$folder' WHERE `user_id`= '$userID' ";
            $data = $conn->query($sql);
            if($data)
            {
                //  echo "Data updated successfully";
                
            // header("location:display.php");

                echo"<script> alert('data update')</script>";
                echo"<script> window.location.href='clint_display.php'</script>";

            }
            else
            {
                echo"<script> alert('data update')</script>";
                echo"<script> window.location.href='admin_display.php'</script>";
                // echo "Not updated";
            }
        }
    }
    catch(Exception $er)
    {
        echo "Error : ".$er->getMessage();
    }
    ?>