<?php
session_start();
include("database.php");

// 🔐 Check login
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Tournaments</title>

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
        radial-gradient(circle at top left, rgba(255,0,120,0.22), transparent 35%),
        radial-gradient(circle at top right, rgba(0,255,255,0.18), transparent 35%),
        linear-gradient(135deg,#050814,#090d1f 45%,#12061f);

    color:white;
    font-family:'Segoe UI',Arial,sans-serif;
    overflow-x:hidden;
}

/* Animated grid background */
body::before{
    content:"";
    position:fixed;
    inset:0;

    background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);

    background-size:45px 45px;

    mask-image:linear-gradient(to bottom, rgba(0,0,0,0.9), transparent);

    pointer-events:none;

    animation:gridMove 18s linear infinite;
}

@keyframes gridMove{
    from{
        background-position:0 0;
    }

    to{
        background-position:45px 45px;
    }
}

.container{
    position:relative;
    z-index:2;
    padding-top:70px;
}

/* Top Buttons */
.top-buttons{
    position:fixed;
    top:22px;
    left:22px;
    display:flex;
    gap:14px;
    z-index:20;
}

.nav-btn{
    text-decoration:none;
    border:none;
    color:white;
    padding:11px 20px;
    border-radius:999px;
    font-weight:800;
    letter-spacing:.4px;

    background:linear-gradient(135deg,#ff005c,#7a00ff);

    box-shadow:0 0 18px rgba(255,0,120,.55);

    transition:.25s ease;
}

.nav-btn:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);

    box-shadow:0 0 28px rgba(255,0,120,.9);
}

.home-btn{
    background:linear-gradient(135deg,#00d4ff,#005dff);

    box-shadow:0 0 18px rgba(0,212,255,.55);
}

.home-btn:hover{
    box-shadow:0 0 28px rgba(0,212,255,.9);
}

/* Page Title */
h2{
    font-size:42px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:2px;

    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;

    text-shadow:0 0 30px rgba(255,0,168,.35);

    position:relative;
}

h2::after{
    content:"";
    display:block;

    width:160px;
    height:4px;

    margin:18px auto 0;

    border-radius:999px;

    background:linear-gradient(90deg,#00f5ff,#ff00a8);

    box-shadow:0 0 18px rgba(0,245,255,.8);
}

/* Tournament Cards */
.card{
    position:relative;

    min-height:480px;

    background:
        linear-gradient(#12172a,#12172a) padding-box,
        linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;

    color:white;

    border:2px solid transparent;
    border-radius:20px;

    overflow:hidden;

    transition:.35s ease;

    box-shadow:0 18px 40px rgba(0,0,0,.45);
}

.card::before{
    content:"";
    position:absolute;
    inset:-2px;

    background:
    linear-gradient(
    120deg,
    transparent,
    rgba(255,255,255,.14),
    transparent);

    transform:translateX(-120%);
    transition:.6s ease;
}

.card:hover::before{
    transform:translateX(120%);
}

.card:hover{
    transform:translateY(-10px) scale(1.025);

    box-shadow:
        0 0 28px rgba(0,245,255,.35),
        0 0 55px rgba(255,0,168,.25);
}

.card h4{
    font-size:24px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:1px;

    color:#ffffff;

    text-shadow:0 0 14px rgba(0,245,255,.65);
}

.card hr{
    border:none;
    height:2px;
    opacity:1;

    background:
    linear-gradient(
    90deg,
    #00f5ff,
    transparent,
    #ff00a8);
}

.card p{
    margin-bottom:13px;
    font-size:15px;
    color:#d8def7;
}

.card strong{
    color:#ffffff;
    font-weight:800;
}

.badge{
    padding:8px 13px;
    border-radius:999px;
    font-size:12px;
    letter-spacing:.5px;
    text-transform:uppercase;

    box-shadow:0 0 14px rgba(25,255,130,.55);
}

/* Main Button */
.btn-custom{
    margin-top:10px;

    background:
    linear-gradient(135deg,#ff005c,#ff7a00);

    color:white;
    border:none;
    border-radius:14px;

    padding:13px 18px;

    font-weight:900;
    letter-spacing:.8px;
    text-transform:uppercase;

    box-shadow:0 0 22px rgba(255,0,92,.6);

    transition:.28s ease;
}

.btn-custom:hover{
    background:
    linear-gradient(135deg,#ff7a00,#ff005c);

    color:white;

    transform:translateY(-3px);

    box-shadow:0 0 34px rgba(255,122,0,.8);
}

.btn-secondary,
.btn-warning,
.btn-danger{
    border:none;
    border-radius:14px;

    padding:13px 18px;

    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.7px;
}

.btn-secondary{
    background:#343b55;
}

.btn-warning{
    background:
    linear-gradient(135deg,#ffe600,#ff9f00);

    color:#171000;
}

.btn-danger{
    background:
    linear-gradient(135deg,#ff0033,#8b0000);
}

.btn-danger:hover{
    background:
    linear-gradient(135deg,#ff1f4d,#b30000);

    transform:translateY(-3px);

    box-shadow:0 0 25px rgba(255,0,0,.7);
}

/* Responsive */
@media(max-width:768px){

    .top-buttons{
        position:static;
        justify-content:center;
        margin-top:18px;
        flex-wrap:wrap;
    }

    .container{
        padding-top:25px;
    }

    h2{
        font-size:30px;
    }

    .card{
        min-height:auto;
    }
}

</style>

</head>

<body>

<!-- TOP BUTTONS -->
<div class="top-buttons">

<button onclick="history.back()" class="nav-btn">
← Back
</button>

<a href="index.php" class="nav-btn home-btn">
🏠 Home
</a>

</div>

<div class="container mt-5">

<h2 class="text-center mb-5">
🎮 Available Tournaments
</h2>

<div class="row">

<?php

$result = mysqli_query($conn,
"SELECT * FROM tournaments WHERE status='open'");

while($row = mysqli_fetch_assoc($result))
{
    $tournament_id = $row['id'];

    // Joined Check
    $check = mysqli_query($conn,
    "SELECT * FROM participants
     WHERE user_id='$user_id'
     AND tournament_id='$tournament_id'");

    $joined = mysqli_num_rows($check) > 0;

    // Player Count
    $count_query = mysqli_query($conn,
    "SELECT COUNT(*) as total
     FROM participants
     WHERE tournament_id='$tournament_id'");

    $count = mysqli_fetch_assoc($count_query)['total'];

    $is_full = $count >= $row['max_players'];
?>

<div class="col-md-4">

<div class="card p-4 mb-4">

<h4>
<?php echo $row['name']; ?>
</h4>

<hr>

<p>
<strong>Game:</strong>
<?php echo $row['game']; ?>
</p>

<p>
<strong>Entry Fee:</strong>
₹<?php echo $row['entry_fee']; ?>
</p>

<p>
<strong>Prize Pool:</strong>
₹<?php echo $row['prize_pool']; ?>
</p>

<p>
<strong>Players:</strong>
<?php echo $count; ?> /
<?php echo $row['max_players']; ?>
</p>

<p>
<strong>Date:</strong>
<?php echo $row['start_date']; ?>
</p>

<p>
Status:
<span class="badge bg-success">
<?php echo $row['status']; ?>
</span>
</p>

<!-- BUTTONS -->

<?php if($joined) { ?>

<button class="btn btn-secondary w-100 mb-2">
Already Joined
</button>

<?php } elseif($is_full) { ?>

<button class="btn btn-warning w-100 mb-2">
Tournament Full
</button>

<?php } else { ?>

<!-- USER BUTTON -->
<a href="payment.php?id=<?php echo $row['id']; ?>"
class="btn btn-custom w-100 mb-2">

🎮 Enter Battle

</a>

<?php } ?>

<!-- ADMIN DELETE BUTTON -->
<?php if(isset($_SESSION['role']) &&
$_SESSION['role'] == 'admin') { ?>

<a href="delete_tournament.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger w-100"
onclick="return confirm('Delete this tournament?')">

🗑 Delete Tournament

</a>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>