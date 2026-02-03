<?php
include("connection.php");
try{

    $sql="SELECT * FROM `ajax`";
    $query=$conn->prepare($sql);
    $query->execute();
    $result=$query->fetchAll(PDO:: FETCH_ASSOC);
    if($result){

?>
<table border="2px" cellpdding="20">


<tr>
    <th>name</th>
    <th>email</th>
    <th>phone</th>
    <td>function</td>
</tr>
<?php

foreach($result as $userinfo)
{
?>
<tr>
<td><?php  echo $userinfo['name'] ?></td>
<td><?php  echo $userinfo['email'] ?></td>
<td><?php  echo $userinfo['phone'] ?></td>
<td>
<a href="edit.php?ed_id=<?php echo $userinfo['user_id'];  ?>">edit</a>
<a href="delete.php?dl_id=<?php echo $userinfo['user_id'];  ?>" onclick="return alert('are you sure?')">delete</a>

</td>

</tr>
<?php
}
?>

</table>

<?php
    }
    else{
        echo"not display";
    }

}catch(PDOException $re){

    echo"error".$re->getMessage();
}






?>