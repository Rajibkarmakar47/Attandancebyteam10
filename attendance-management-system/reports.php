<?php
include 'db/connection.php';

$result = mysqli_query($conn,
"SELECT *
FROM attendance_session
ORDER BY attendance_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
        <a href="index.php">
<button>🏠 Dashboard</button>
</a>

    <title>Attendance Reports</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">

<h2>Attendance Reports</h2>

<table>

<tr>
    <th>Date</th>
    <th>Class</th>
    <th>Subject</th>
    <th>Teacher</th>
    <th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row['attendance_date']; ?>
</td>

<td>
<?php echo $row['class_name']; ?>
</td>

<td>
<?php echo $row['subject_name']; ?>
</td>

<td>
<?php echo $row['teacher_name']; ?>
</td>

<td>
<a href="view_attendance.php?id=<?php
echo $row['session_id']; ?>">
<button>View</button>
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>