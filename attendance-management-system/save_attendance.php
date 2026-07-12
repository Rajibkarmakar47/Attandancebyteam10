<?php
include 'db/connection.php';

$session_id=$_POST['session_id'];

foreach($_POST['status']
as $id=>$status)
{
    mysqli_query($conn,
    "INSERT INTO attendance
    (session_id,
    student_id,
    status)

    VALUES
    ('$session_id',
    '$id',
    '$status')");
}

echo "<script>
alert('Attendance Saved Successfully!');
window.location='reports.php';
</script>";
?>