<?php
include("database.php");
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Gaming Tournament</title>

<link rel="stylesheet" href="style1.css">

</head>

<body>

<div class="container">

<h1>🎮 Gaming Tournament Platform</h1>

<?php if(isset($_SESSION['user_id'])) { ?>

<a href="dashboard.php" class="dashboard">Dashboard</a>
<a href="tournaments.php" class="tournament">View Tournaments</a>
<a href="profile.php" class="profile">Profile</a>
<a href="logout.php" class="logout">Logout</a>

<?php } else { ?>

<a href="login.php" class="login">Login</a>
<a href="register.php" class="register">Register</a>

<?php } ?>

</div>

</body>
</html>