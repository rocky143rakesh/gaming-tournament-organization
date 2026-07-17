<?php
session_start();
include("database.php");

// Check Login
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

// Only admin can add score
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: users.php");
    exit();
}

if(isset($_POST['submit']))
{
    $user_id = $_POST['user_id'];
    $tournament_id = $_POST['tournament_id'];
    $score = $_POST['score'];

    mysqli_query($conn,
    "INSERT INTO leaderboard (user_id, tournament_id, score)
     VALUES ('$user_id','$tournament_id','$score')");

    echo "<script>alert('Score Added'); window.location='add-score.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Score</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    color:white;
    font-family:'Segoe UI',Arial,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
    overflow-x:hidden;
    background:
        radial-gradient(circle at 20% 20%, rgba(0,245,255,.22), transparent 32%),
        radial-gradient(circle at 80% 15%, rgba(255,0,168,.22), transparent 30%),
        radial-gradient(circle at 50% 90%, rgba(255,230,0,.12), transparent 35%),
        linear-gradient(135deg,#040711,#070b1d 45%,#14061e);
}

body::before{
    content:"";
    position:fixed;
    inset:0;
    background-image:
        linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px);
    background-size:46px 46px;
    animation:gridMove 18s linear infinite;
    opacity:.7;
    pointer-events:none;
}

@keyframes gridMove{
    from{ background-position:0 0; }
    to{ background-position:46px 46px; }
}

.top-buttons{
    position:fixed;
    top:22px;
    left:22px;
    display:flex;
    gap:14px;
    z-index:10;
}

.nav-btn{
    text-decoration:none;
    border:none;
    color:white;
    padding:11px 20px;
    border-radius:999px;
    font-weight:900;
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    box-shadow:0 0 18px rgba(255,0,120,.55);
    transition:.25s ease;
}

.nav-btn:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);
}

.home-btn{
    background:linear-gradient(135deg,#00d4ff,#005dff);
}

.score-card{
    position:relative;
    z-index:2;
    width:460px;
    max-width:94vw;
    padding:36px;
    border-radius:24px;
    border:2px solid transparent;
    background:
        linear-gradient(#11172a,#11172a) padding-box,
        linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;
    box-shadow:
        0 0 35px rgba(0,245,255,.22),
        0 24px 70px rgba(0,0,0,.65);
    overflow:hidden;
}

.score-card::before{
    content:"";
    position:absolute;
    inset:-2px;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.16),transparent);
    transform:translateX(-130%);
    animation:shine 3.5s ease-in-out infinite;
}

@keyframes shine{
    0%,45%{ transform:translateX(-130%); }
    75%,100%{ transform:translateX(130%); }
}

h3{
    position:relative;
    text-align:center;
    font-size:34px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:1.5px;
    margin-bottom:28px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.input-group-custom{
    position:relative;
    margin-bottom:18px;
}

.input-group-custom label{
    display:block;
    margin-bottom:7px;
    color:#dbe7ff;
    font-weight:800;
    letter-spacing:.3px;
}

.input-group-custom input{
    width:100%;
    padding:14px 15px;
    border-radius:14px;
    border:1px solid rgba(0,245,255,.35);
    background:#0b1020;
    color:white;
    font-size:16px;
    outline:none;
    transition:.25s ease;
}

.input-group-custom input:focus{
    border-color:#ff00a8;
    box-shadow:0 0 20px rgba(255,0,168,.35);
}

.input-group-custom input::placeholder{
    color:#7180a8;
}

button{
    position:relative;
    width:100%;
    border:none;
    border-radius:16px;
    padding:15px;
    margin-top:10px;
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    color:#031018;
    font-size:18px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:1px;
    box-shadow:0 0 24px rgba(0,255,136,.55);
    transition:.25s ease;
}

button:hover{
    transform:translateY(-3px);
    background:linear-gradient(135deg,#ffe600,#00ff88);
    box-shadow:0 0 34px rgba(255,230,0,.75);
}

@media(max-width:600px){
    body{
        align-items:flex-start;
        padding:110px 16px 30px;
    }

    .top-buttons{
        left:50%;
        transform:translateX(-50%);
        width:calc(100% - 24px);
        justify-content:center;
        flex-wrap:wrap;
    }

    .score-card{
        padding:30px 22px;
    }

    h3{
        font-size:27px;
    }
}
</style>

</head>

<body>

<div class="top-buttons">
    <button onclick="history.back()" class="nav-btn">
        Back
    </button>

    <a href="dashboard.php" class="nav-btn home-btn">
        Dashboard
    </a>
</div>

<form method="POST" class="score-card">

    <h3>Add Score</h3>

    <div class="input-group-custom">
        <label>User ID</label>
        <input type="number" name="user_id" placeholder="Enter player user ID" required>
    </div>

    <div class="input-group-custom">
        <label>Tournament ID</label>
        <input type="number" name="tournament_id" placeholder="Enter tournament ID" required>
    </div>

    <div class="input-group-custom">
        <label>Score</label>
        <input type="number" name="score" placeholder="Enter player score" required>
    </div>

    <button name="submit">
        Add Score
    </button>

</form>

</body>
</html>