<?php
include 'db/connection.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">

<h2>Create Attendance Session</h2>

<form action="take_attendance.php" method="POST">

<input
type="text"
name="teacher"
placeholder="Teacher Name"
required>

<input
type="text"
name="class"
placeholder="Class"
required>

<input
type="text"
name="subject"
placeholder="Subject"
required>

<input
type="date"
name="date"
required>

<button type="submit">
Next
</button>

</form>

</div>

</body>
</html>