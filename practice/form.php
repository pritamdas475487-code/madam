<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="formataction.php" enctype="multipart/form-data">
       name:<input type="text" name="name"><br>
       email:<input type="email" name="email"><br>
       age:<input type="name" name="age"><br>
       gender:<input type="radio" name="gender" value="male">male
       <input type="radio" name="gender" value="female">female
                                                    <br>
       degree:<select name="degree">
        <option value="">select</option>
        <option value="b.a">b.a</option>
        <option value="m.a">m.a</option>
        <option value="b.tec">b.tec</option>
       </select>
<br>
       password:<input type="password" name="password"><br><br>
       image:<input type="file" name="image"><br>

<button>save</button>
    </form>
</body>
</html>