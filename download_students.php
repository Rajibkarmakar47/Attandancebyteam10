<?php
include 'db/connection.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="student_details.csv"');

$output = fopen('php://output', 'w');

fputcsv($output,
array(
'Roll No',
'Name',
'Email',
'Phone',
'Department',
'Attendance Percentage'
));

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

while($row=mysqli_fetch_assoc($result))
{
    fputcsv($output,
    array(
        $row['roll_no'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['department'],
        $row['percentage'].'%'
    ));
}

fclose($output);
exit();
?>