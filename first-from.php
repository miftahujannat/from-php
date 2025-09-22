<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First from php</title>
</head>
<body>
    <?php
    // define value and set emply value
    $fullname= $email= $gender= $comment= $age = "";
    if($_SERVER["REQUEST_METHORD"]=="POST"){
        $fullname = test_input($_post["name"]);
        $email = test_input($_post["email"]);
        $gender = test_input($_post["gender"]);
        $comment = test_input($_post["comment"]);
        $age = test_input($_post["age"]);
    }
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>
<h2>Form Validation</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER ["PHP_SELF"]);?>">
Full Name:<input type = "text" name= "name">
<br><br>
E-mail: <input type="text" name= "email">
<br><br>
Age: <input type="text" name="age">
<br><br>
Comment:<textarea name="comment" row="10" cols="30"></textarea>
<br><br>
Gender:<input type="radio" name="gender" value="female">female
<input type="radio" name="gender" value="male">Male
<br><br>
<input type="submit" name="click here" value="click here">
</form>
<?php
    echo "<h2> Your Input:</h2>";
    echo $fullname;
    echo "<br>";
    echo $email;
    echo "<br>";
    echo $age;
    echo "<br>";
    echo $comment;
    echo "<br>";
    echo $gender;
?>

    

</body>
</html>