<?php
include 'db/connection.php';

$result=mysqli_query($conn,
"SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html>
<head>
    <a href="index.php">
<button>🏠 Dashboard</button>
</a>
<title>Teacher Details</title>
<link rel="stylesheet" href="./css/style.css">
</head>

<body>

<div class="container">

<h2>Teacher Details</h2>

<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>