<?php
include 'db/connection.php';

if(isset($_POST['save']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];

    mysqli_query($conn,
    "INSERT INTO teachers(name,email,phone)
    VALUES('$name','$email','$phone')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teachers</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="container">
    <a href="index.php">
<button>🏠 Dashboard</button>
</a>

<h2>Add Teacher</h2>

<form method="POST">

<input type="text" name="name" placeholder="Teacher Name">

<input type="email" name="email" placeholder="Email">

<input type="text" name="phone" placeholder="Phone">

<button type="submit" name="save">
Save Teacher
</button>

</form>

</div>

</body>
</html>