<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Payment Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    background:
        radial-gradient(circle at 20% 20%, rgba(0,255,180,.25), transparent 32%),
        radial-gradient(circle at 80% 15%, rgba(0,170,255,.22), transparent 30%),
        linear-gradient(135deg,#040711,#07131f 50%,#061b15);
    color:white;
    font-family:'Segoe UI',Arial,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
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
}

@keyframes gridMove{
    from{ background-position:0 0; }
    to{ background-position:46px 46px; }
}

.success-card{
    position:relative;
    z-index:2;
    width:460px;
    max-width:92vw;
    padding:38px;
    text-align:center;
    border-radius:24px;
    border:2px solid transparent;
    background:
        linear-gradient(#101827,#101827) padding-box,
        linear-gradient(135deg,#00ff88,#00d4ff,#ffe600) border-box;
    box-shadow:
        0 0 35px rgba(0,255,136,.28),
        0 24px 70px rgba(0,0,0,.65);
}

.success-icon{
    width:95px;
    height:95px;
    margin:0 auto 24px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:48px;
    color:#031018;
    background:linear-gradient(135deg,#00ff88,#ffe600);
    box-shadow:0 0 35px rgba(0,255,136,.8);
    animation:pulse 1.6s infinite;
}

@keyframes pulse{
    0%{ transform:scale(1); box-shadow:0 0 25px rgba(0,255,136,.6); }
    50%{ transform:scale(1.08); box-shadow:0 0 45px rgba(0,255,136,1); }
    100%{ transform:scale(1); box-shadow:0 0 25px rgba(0,255,136,.6); }
}

h1{
    font-size:34px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:1px;
    background:linear-gradient(90deg,#00ff88,#00d4ff,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

p{
    color:#d9e6ff;
    font-size:17px;
    margin:18px 0 30px;
}

.btn-area{
    display:flex;
    gap:14px;
    justify-content:center;
    flex-wrap:wrap;
}

.btn-game{
    text-decoration:none;
    padding:13px 22px;
    border-radius:999px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.7px;
    color:white;
    background:linear-gradient(135deg,#00d4ff,#005dff);
    box-shadow:0 0 22px rgba(0,212,255,.55);
    transition:.25s ease;
}

.btn-game:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);
    box-shadow:0 0 32px rgba(0,212,255,.9);
}

.btn-dark-game{
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    box-shadow:0 0 22px rgba(255,0,120,.55);
}

.btn-dark-game:hover{
    box-shadow:0 0 32px rgba(255,0,120,.9);
}
</style>

</head>

<body>

<div class="success-card">

    <div class="success-icon">✓</div>

    <h1>Payment Success</h1>

    <p>
        Your entry has been confirmed. You have successfully joined the tournament.
    </p>

    <div class="btn-area">
        <a href="users.php" class="btn-game">
            Dashboard
        </a>

        <a href="tournaments.php" class="btn-game btn-dark-game">
            More Tournaments
        </a>
    </div>

</div>

</body>
</html>