<?php
include 'db/connection.php';

$teacher=$_POST['teacher'];
$class=$_POST['class'];
$subject=$_POST['subject'];
$date=$_POST['date'];

mysqli_query($conn,
"INSERT INTO attendance_session
(teacher_name,class_name,
subject_name,attendance_date)

VALUES
('$teacher',
'$class',
'$subject',
'$date')");

$session_id=mysqli_insert_id($conn);

$result=mysqli_query($conn,
"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Take Attendance</title>
<link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">

<h2>Take Attendance</h2>

<p>
Teacher:
<?php echo $teacher; ?>
</p>

<p>
Class:
<?php echo $class; ?>
</p>

<p>
Subject:
<?php echo $subject; ?>
</p>

<p>
Date:
<?php echo $date; ?>
</p>

<form
action="save_attendance.php"
method="POST">

<input
type="hidden"
name="session_id"
value="<?php echo $session_id; ?>">

<table>

<tr>
<th>Roll No</th>
<th>Name</th>
<th>Present</th>
<th>Absent</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php
echo $row['roll_no'];
?>
</td>

<td>
<?php
echo $row['name'];
?>
</td>

<td>
<input
type="radio"
name="status[<?php
echo $row['student_id'];
?>]"
value="Present"
required>
</td>

<td>
<input
type="radio"
name="status[<?php
echo $row['student_id'];
?>]"
value="Absent">
</td>

</tr>

<?php } ?>

</table>

<br>

<button type="submit">
Save Attendance
</button>

</form>

</div>

</body>
</html>