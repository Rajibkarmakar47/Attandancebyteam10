<?php
include 'db/connection.php';

$sql="
SELECT
s.student_id,
s.roll_no,
s.name,
s.email,
s.phone,
s.department,

IFNULL(
ROUND(
COUNT(
CASE
WHEN a.status='Present'
THEN 1
END
)*100/
NULLIF(COUNT(a.attendance_id),0)
,2)
,0
) AS percentage

FROM students s
LEFT JOIN attendance a
ON s.student_id=a.student_id

GROUP BY s.student_id";

$result=mysqli_query($conn,$sql);
?>


<!DOCTYPE html>
<html>
<head>
    <a href="index.php">
<button>🏠 Dashboard</button>
</a>
<a href="clear_attendance.php"
onclick="return confirm('Are you sure you want to delete all attendance records?');">
    <button>🗑️ Clear Attendance Records</button>
</a>
<a href="download_students.php">
    <button>📥 Download Student Details</button>
</a>

<br><br>
<title>Student Details</title>
<link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">

<h2>Student Details</h2>

<table>

<tr>
<th>Roll No</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Department</th>
<th>Attendance %</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['roll_no']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['percentage']; ?>%</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>