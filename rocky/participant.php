<?php
session_start();
include("database.php");

// 🔐 Only admin allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

// Fetch data
$query = mysqli_query($conn,
"SELECT users.username, users.email, tournaments.name AS tournament_name, participants.payment_status
 FROM participants
 JOIN users ON participants.user_id = users.id
 JOIN tournaments ON participants.tournament_id = tournaments.id");
?>

<!DOCTYPE html>
<html>
<head>

<title>Participants</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#0b0f1a;
color:white;
}

.table{
background:#161b29;
color:white;
}
</style>

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">👥 Tournament Participants</h2>

<table class="table table-bordered">

<tr>
<th>Username</th>
<th>Email</th>
<th>Tournament</th>
<th>Status</th>
</tr>

<?php

if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>

<td><?php echo $row['username']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['tournament_name']; ?></td>
<td><?php echo $row['payment_status']; ?></td>

</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='4'>No participants found</td></tr>";
}
?>

</table>

<br>

<a href="index.php" class="btn btn-danger">Back to Admin</a>

</div>

</body>
</html>