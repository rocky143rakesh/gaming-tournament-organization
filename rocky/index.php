<?php
include("database.php");
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Loot & Shoot</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial,sans-serif;

    background:
    linear-gradient(rgba(0,0,0,0.7),
    rgba(0,0,0,0.8)),
    url('https://images.unsplash.com/photo-1542751371-adc38448a05e');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    color:white;
}

/* Hero Section */
.hero{
    height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.hero h1{
    font-size:70px;
    font-weight:bold;
    text-shadow:0 0 20px cyan;
}

.hero p{
    font-size:22px;
    margin-top:15px;
}

/* Buttons */
.btn-custom{
    padding:12px 30px;
    margin:10px;
    font-size:18px;
    font-weight:bold;
    border:none;
    border-radius:10px;
    transition:0.3s;
}

.login-btn{
    background:#1e90ff;
    color:white;
}

.register-btn{
    background:#ff4757;
    color:white;
}

.btn-custom:hover{
    transform:scale(1.05);
}

/* Sections */
.section{
    padding:70px 20px;
}

.card{
    background:rgba(22,27,41,0.8);
    color:white;
    border:none;
    border-radius:15px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.footer{
    text-align:center;
    padding:20px;
    background:black;
    color:white;
}

</style>
</head>

<body>

<!-- HERO SECTION -->
<div class="hero">

<h1>🎮 LOOT & SHOOT</h1>

<p>
Compete • Win • Dominate
</p>

<p>
Join exciting gaming tournaments and become a champion.
</p>

<div>

<a href="login.php" class="btn btn-custom login-btn">
Login
</a>

<a href="register.php" class="btn btn-custom register-btn">
Register
</a>

</div>

</div>

<!-- ABOUT SECTION -->
<div class="container section">

<h2 class="text-center mb-4">
About Loot & Shoot
</h2>

<p class="text-center">
Loot & Shoot is an Online Gaming Tournament
Management System that allows gamers to
register, participate in tournaments,
make payments, and view rankings through
a secure web platform.
</p>

</div>

<!-- TOURNAMENTS -->
<div class="container section">

<h2 class="text-center mb-5">
🔥 Featured Tournaments
</h2>

<div class="row">

<div class="col-md-4">
<div class="card p-4 text-center">
<h4>BGMI Tournament</h4>
<p>Entry Fee: ₹100</p>
<p>Prize Pool: ₹5,000</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center">
<h4>Free Fire Tournament</h4>
<p>Entry Fee: ₹50</p>
<p>Prize Pool: ₹3,000</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center">
<h4>Valorant Tournament</h4>
<p>Entry Fee: ₹150</p>
<p>Prize Pool: ₹10,000</p>
</div>
</div>

</div>

</div>

<!-- FOOTER -->
<div class="footer">

© 2026 Loot & Shoot | Gaming Tournament Platform

</div>

</body>
</html>