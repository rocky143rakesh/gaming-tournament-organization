<?php
session_start();
include("database.php");

// 🔐 Check Login
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

// 🔐 Allow Only Admin
if($_SESSION['role'] != 'admin')
{
    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="dashboard.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    margin:0;
    min-height:100vh;
    font-family:'Segoe UI',Arial,sans-serif;
    color:white;
    background:
        radial-gradient(circle at 18% 18%, rgba(0,245,255,.20), transparent 32%),
        radial-gradient(circle at 85% 10%, rgba(255,0,168,.22), transparent 30%),
        radial-gradient(circle at 70% 90%, rgba(255,230,0,.10), transparent 35%),
        linear-gradient(135deg,#040711,#070b1d 45%,#14061e);
    overflow-x:hidden;
}

body::before{
    content:"";
    position:fixed;
    inset:0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size:46px 46px;
    animation:gridMove 18s linear infinite;
    pointer-events:none;
    opacity:.65;
}

@keyframes gridMove{
    from{ background-position:0 0; }
    to{ background-position:46px 46px; }
}

.admin-container{
    display:flex;
    position:relative;
    z-index:2;
}

/* Sidebar */
.sidebar{
    width:270px;
    height:100vh;
    background:rgba(10,15,31,.92);
    border-right:1px solid rgba(0,245,255,.22);
    padding:24px 18px;
    position:fixed;
    box-shadow:
        0 0 35px rgba(0,245,255,.12),
        12px 0 40px rgba(0,0,0,.45);
    backdrop-filter:blur(14px);
}

.sidebar h2{
    text-align:center;
    margin-bottom:34px;
    font-size:30px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:1.5px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    text-shadow:0 0 25px rgba(255,0,168,.35);
}

.sidebar a{
    position:relative;
    display:block;
    color:#dbe7ff;
    text-decoration:none;
    padding:13px 15px;
    margin-bottom:12px;
    border-radius:14px;
    font-weight:800;
    letter-spacing:.3px;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.08);
    transition:.25s ease;
    overflow:hidden;
}

.sidebar a::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(90deg,rgba(0,245,255,.22),rgba(255,0,168,.18));
    opacity:0;
    transition:.25s ease;
}

.sidebar a:hover::before{
    opacity:1;
}

.sidebar a:hover{
    color:white;
    transform:translateX(6px);
    border-color:rgba(0,245,255,.55);
    box-shadow:0 0 20px rgba(0,245,255,.18);
}

.sidebar a[href="logout.php"]{
    margin-top:28px;
    background:linear-gradient(135deg,#ff0033,#8b0000);
    color:white;
    box-shadow:0 0 18px rgba(255,0,51,.35);
}

.sidebar a[href="add-tournament.php"]{
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    color:#031018;
    box-shadow:0 0 20px rgba(0,255,136,.35);
}

/* Main Content */
.main-content{
    margin-left:270px;
    padding:38px;
    width:100%;
    min-height:100vh;
}

.main-content h1{
    font-size:46px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:2px;
    margin-bottom:10px;
    background:linear-gradient(90deg,#ffffff,#00f5ff,#ff00a8);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.main-content h1::after{
    content:"Control Center";
    display:block;
    margin-top:10px;
    font-size:15px;
    letter-spacing:5px;
    color:#9fb4ff;
    -webkit-text-fill-color:#9fb4ff;
    text-transform:uppercase;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:24px;
    margin-top:40px;
}

.card{
    position:relative;
    min-height:220px;
    padding:24px;
    border-radius:22px;
    border:2px solid transparent;
    background:
        linear-gradient(#11172a,#11172a) padding-box,
        linear-gradient(135deg,rgba(0,245,255,.75),rgba(255,0,168,.75),rgba(255,230,0,.7)) border-box;
    box-shadow:
        0 18px 42px rgba(0,0,0,.45),
        0 0 28px rgba(0,245,255,.13);
    transition:.32s ease;
    overflow:hidden;
}

.card::before{
    content:"";
    position:absolute;
    inset:-2px;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.16),transparent);
    transform:translateX(-130%);
    transition:.65s ease;
}

.card:hover::before{
    transform:translateX(130%);
}

.card:hover{
    transform:translateY(-10px) scale(1.025);
    box-shadow:
        0 0 28px rgba(0,245,255,.32),
        0 0 55px rgba(255,0,168,.18),
        0 24px 60px rgba(0,0,0,.55);
}

.card h3{
    position:relative;
    font-size:24px;
    font-weight:1000;
    margin-bottom:14px;
    text-transform:uppercase;
    letter-spacing:.8px;
    color:#ffffff;
    text-shadow:0 0 16px rgba(0,245,255,.55);
}

.card p{
    position:relative;
    margin-bottom:28px;
    color:#cbd6f7;
    font-size:15px;
    line-height:1.5;
}

.card a{
    position:absolute;
    left:24px;
    bottom:24px;
    display:inline-block;
    padding:11px 24px;
    background:linear-gradient(135deg,#ff005c,#ff7a00);
    color:white;
    text-decoration:none;
    border-radius:999px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:.8px;
    transition:.25s ease;
    box-shadow:0 0 20px rgba(255,0,92,.45);
}

.card a:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);
    background:linear-gradient(135deg,#ff7a00,#ff005c);
    box-shadow:0 0 30px rgba(255,122,0,.75);
}

/* Mobile */
@media(max-width:850px){
    .admin-container{
        display:block;
    }

    .sidebar{
        position:relative;
        width:100%;
        height:auto;
        border-right:none;
        border-bottom:1px solid rgba(0,245,255,.22);
    }

    .sidebar h2{
        margin-bottom:20px;
    }

    .main-content{
        margin-left:0;
        padding:26px 18px;
    }

    .main-content h1{
        font-size:32px;
    }

    .cards{
        grid-template-columns:1fr;
    }
}
</style>

</head>

<body>

<div class="admin-container">

<!-- Sidebar -->
<div class="sidebar">

<h2>🎮 Admin</h2>

<a href="dashboard.php">Dashboard</a>

<a href="tournaments.php">
Manage Tournaments
</a>

<a href="registered-users.php">
Manage Users
</a>

<a href="payments.php">
View Payments
</a>

<a href="participants.php">
Participants
</a>

<a href="add-score.php">
Add Score
</a>
<a href="add-tournament.php" class="btn btn-primary">
    Add Tournament
</a>

<a href="logout.php">
Logout
</a>

</div>

<!-- Main Content -->
<div class="main-content">

<h1>Admin Dashboard</h1>

<div class="cards">

<!-- Tournament Card -->
<div class="card">

<h3>🎮 Tournaments</h3>

<p>Create and manage tournaments</p>

<a href="tournaments.php">
Open
</a>

</div>

<!-- Users Card -->
<div class="card">

<h3>👥 Users</h3>

<p>View registered players</p>

<a href="registered-users.php">
Open
</a>

</div>

<!-- Payments Card -->
<div class="card">

<h3>💳 Payments</h3>

<p>Check all transactions</p>

<a href="payments.php">
Open
</a>

</div>

<!-- Participants Card -->
<div class="card">

<h3>🏆 Participants</h3>

<p>Manage tournament participants</p>

<a href="participants.php">
Open
</a>

</div>

<!-- Scores Card -->
<div class="card">

<h3>⭐ Scores</h3>

<p>Add and manage player scores</p>

<a href="add-score.php">
Open
</a>

</div>

</div>

</div>

</div>

</body>
</html>