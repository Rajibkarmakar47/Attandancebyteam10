<?php
include 'db/connection.php';

mysqli_query($conn,
"DELETE FROM attendance");

mysqli_query($conn,
"DELETE FROM attendance_session");

echo "<script>
alert('All attendance records cleared successfully!');
window.location='index.php';
</script>";
?>