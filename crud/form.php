
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Signup Form</h2>
    <form method="post" action="Extraformat2.php" enctype="multipart/form-data">
        Name : <input type="text" name="name"><br>
        Email : <input type="email" name="email"><br>
        Phone : <input type="number" name="phno"><br>
        Password : <input type="password" name="password"><br>
        Gender: <input type="radio" name="gender" value="Male">Male
                <input type="radio" name="gender" value="Female">Female<br>
        Degree: <select name="degree">
                    <option value="">Select</option>
                    <option value="B.SC">B.SC</option>
                    <option value="BCA">BCA</option>
                    <option value="B.TECH">B.TECH</option>
                </select><br>
        Language: <input type="checkbox" name="language[]"value="Bengali">Bengali
                <input type="checkbox" name="language[]" value="English">English
                <input type="checkbox" name="language[]" value="Hindi">Hindi<br>
        Image: <input type="file" name="image"><br>
        <button>Submit</button>
    </form>
</body>
</html>
form.php
Displaying form.php.