<?php
include 'db/connection.php';

if(isset($_POST['save']))
{
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $semester = $_POST['semester'];
    $department = $_POST['department'];

    mysqli_query($conn,
    "INSERT INTO students
    (roll_no,name,email,phone,semester,department)
    VALUES
    ('$roll','$name','$email',
    '$phone','$semester','$department')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">
    
    <a href="index.php">
<button>🏠 Dashboard</button>
</a>

<h2>Add Student</h2>

<form method="POST">

<input
type="text"
name="roll"
placeholder="Roll Number"
required>

<input
type="text"
name="name"
placeholder="Student Name"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<input
type="number"
name="semester"
placeholder="Semester"
required>

<input
type="text"
name="department"
placeholder="Department"
required>

<button
type="submit"
name="save">
Save Student
</button>

</form>

</div>

</body>
</html>