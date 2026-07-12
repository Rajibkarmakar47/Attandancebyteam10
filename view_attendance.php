<?php
include 'db/connection.php';

$id=$_GET['id'];

$session=mysqli_query($conn,
"SELECT *
FROM attendance_session
WHERE session_id='$id'");

$session_data=mysqli_fetch_assoc($session);

$result=mysqli_query($conn,
"SELECT
s.roll_no,
s.name,
a.status

FROM attendance a

JOIN students s
ON a.student_id=s.student_id

WHERE a.session_id='$id'");
?>

<!DOCTYPE html>
<html>
<head>
        <a href="index.php">
<button>🏠 Dashboard</button>
</a>

    <title>Attendance Details</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">

<h2>Attendance Details</h2>

<p>
<b>Date:</b>
<?php echo $session_data['attendance_date']; ?>
</p>

<p>
<b>Class:</b>
<?php echo $session_data['class_name']; ?>
</p>

<p>
<b>Subject:</b>
<?php echo $session_data['subject_name']; ?>
</p>

<p>
<b>Teacher:</b>
<?php echo $session_data['teacher_name']; ?>
</p>

<table>

<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>Status</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row['roll_no']; ?>
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

</tr>

<?php } ?>

</table>

<br>

<a href="reports.php">
<button>Back to Reports</button>
</a>

</div>

</body>
</html>