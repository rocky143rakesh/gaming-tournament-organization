<?php
session_start();
include("database.php");

// 🔐 Protect Page
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch User Details
$user_query = mysqli_query($conn,
"SELECT * FROM users WHERE id='$user_id'");

$user = mysqli_fetch_assoc($user_query);

// ✅ PROFILE IMAGE FIX
$profile_image =
"https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

if(isset($user['profile_photo']) &&
!empty($user['profile_photo']))
{
    $image_path =
    "uploads/" . trim($user['profile_photo']);

    if(file_exists($image_path))
    {
        $profile_image = $image_path;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Poppins:wght@300;400;600;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    color:white;
    font-family:'Poppins',sans-serif;
    overflow-x:hidden;
    background:
        linear-gradient(rgba(3,7,18,.78),rgba(3,7,18,.92)),
        radial-gradient(circle at 18% 18%, rgba(0,245,255,.25), transparent 32%),
        radial-gradient(circle at 84% 12%, rgba(255,0,168,.25), transparent 30%),
        url('https://t3.ftcdn.net/jpg/08/03/64/94/360_F_803649484_fRiJFD0vf3aEfAIN4FbS2Nzoi3y3sPIq.jpg');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

body::before{
    content:"";
    position:fixed;
    inset:0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size:48px 48px;
    animation:gridMove 18s linear infinite;
    pointer-events:none;
    opacity:.55;
}

body::after{
    content:"";
    position:fixed;
    inset:0;
    background:linear-gradient(120deg, transparent 0%, rgba(0,245,255,.08) 45%, transparent 60%);
    animation:scan 5s ease-in-out infinite;
    pointer-events:none;
}

@keyframes gridMove{
    from{ background-position:0 0; }
    to{ background-position:48px 48px; }
}

@keyframes scan{
    0%,100%{ transform:translateX(-100%); }
    50%{ transform:translateX(100%); }
}

/* Navbar */
.navbar{
    position:relative;
    z-index:5;
    background:rgba(5,10,25,.82);
    backdrop-filter:blur(16px);
    padding:17px 32px;
    border-bottom:1px solid rgba(0,245,255,.28);
    box-shadow:
        0 0 30px rgba(0,245,255,.18),
        0 14px 40px rgba(0,0,0,.45);
}

/* Home Button */
.home-btn{
    text-decoration:none;
    background:linear-gradient(135deg,#00d4ff,#005dff);
    color:white;
    padding:11px 22px;
    border-radius:999px;
    font-weight:900;
    transition:.25s ease;
    box-shadow:0 0 18px rgba(0,212,255,.55);
}

.home-btn:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    box-shadow:0 0 30px rgba(255,0,120,.8);
}

/* Logo */
.logo{
    font-family:'Orbitron',sans-serif;
    font-size:34px;
    font-weight:900;
    letter-spacing:2px;
    text-transform:uppercase;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    text-shadow:0 0 26px rgba(0,245,255,.35);
}

/* Welcome */
.welcome{
    color:#dbe7ff;
    font-weight:800;
    font-size:16px;
}

.btn-danger{
    border:none;
    border-radius:999px;
    padding:8px 15px;
    font-weight:900;
    background:linear-gradient(135deg,#ff0033,#8b0000);
    box-shadow:0 0 18px rgba(255,0,51,.38);
}

.btn-danger:hover{
    transform:translateY(-2px) scale(1.04);
    box-shadow:0 0 28px rgba(255,0,51,.75);
}

/* Container */
.container{
    position:relative;
    z-index:2;
    margin-top:55px;
}

/* Cards */
.card{
    position:relative;
    min-height:100%;
    background:
        linear-gradient(rgba(17,23,42,.90),rgba(17,23,42,.90)) padding-box,
        linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;
    backdrop-filter:blur(16px);
    border:2px solid transparent;
    border-radius:24px;
    padding:32px;
    transition:.32s ease;
    box-shadow:
        0 0 35px rgba(0,245,255,.18),
        0 24px 70px rgba(0,0,0,.58);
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
    transform:translateY(-10px) scale(1.018);
    box-shadow:
        0 0 32px rgba(0,245,255,.32),
        0 0 55px rgba(255,0,168,.22),
        0 24px 70px rgba(0,0,0,.65);
}

/* Profile Image */
.profile-img{
    position:relative;
    width:155px;
    height:155px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:24px auto;
    border:4px solid #00f5ff;
    box-shadow:
        0 0 0 8px rgba(0,245,255,.08),
        0 0 35px rgba(0,245,255,.8),
        0 0 60px rgba(255,0,168,.35);
}

/* Headings */
h5{
    position:relative;
    font-family:'Orbitron',sans-serif;
    font-size:27px;
    font-weight:900;
    text-align:center;
    margin-bottom:22px;
    text-transform:uppercase;
    letter-spacing:1.4px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* Profile Text */
.profile-info{
    position:relative;
    font-size:16px;
    margin-bottom:13px;
    padding:13px 15px;
    border-radius:14px;
    color:#dbe7ff;
    background:rgba(255,255,255,.055);
    border:1px solid rgba(255,255,255,.08);
}

.profile-info strong{
    color:white;
}

/* Buttons */
.btn-custom{
    position:relative;
    background:linear-gradient(135deg,#ff005c,#ff7a00);
    border:none;
    color:white;
    font-weight:1000;
    border-radius:15px;
    padding:13px;
    text-transform:uppercase;
    letter-spacing:.8px;
    transition:.25s ease;
    box-shadow:0 0 22px rgba(255,0,92,.5);
}

.btn-custom:hover{
    color:white;
    transform:translateY(-3px) scale(1.02);
    background:linear-gradient(135deg,#ff7a00,#ff005c);
    box-shadow:0 0 34px rgba(255,122,0,.75);
}

/* Action Buttons */
.action-btn{
    position:relative;
    padding:17px;
    font-size:18px;
    font-weight:1000;
    border:none;
    border-radius:16px;
    margin-top:16px;
    text-transform:uppercase;
    letter-spacing:.8px;
    transition:.25s ease;
}

.btn-primary{
    background:linear-gradient(135deg,#00d4ff,#005dff);
    box-shadow:0 0 22px rgba(0,212,255,.48);
}

.btn-success{
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    color:#031018;
    box-shadow:0 0 22px rgba(0,255,136,.48);
}

.action-btn:hover{
    transform:translateY(-4px) scale(1.02);
    box-shadow:0 0 34px rgba(255,255,255,.28);
}

/* Mobile */
@media(max-width:768px){
    .navbar{
        gap:14px;
        flex-direction:column;
        text-align:center;
        padding:18px;
    }

    .logo{
        font-size:26px;
    }

    .container{
        margin-top:30px;
    }

    .card{
        margin-bottom:22px;
        padding:26px 20px;
    }

    h5{
        font-size:22px;
    }
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar d-flex justify-content-between align-items-center">

<a href="index.php" class="home-btn">
🏠 Home
</a>

<div class="logo">
🎮 Loot & Shoot
</div>

<div>
<span class="welcome">
Welcome, <?php echo $user['username']; ?>
</span>

<a href="logout.php"
class="btn btn-danger btn-sm ms-3">
Logout
</a>
</div>

</div>

<!-- MAIN -->
<div class="container">

<div class="row">

<!-- PROFILE CARD -->
<div class="col-md-4">

<div class="card">

<h5>👤 Gamer Profile</h5>

<!-- PROFILE IMAGE -->
<img src="<?php echo $profile_image . '?v=' . time(); ?>"
class="profile-img">

<div class="profile-info">
<strong>Username:</strong>
<?php echo $user['username']; ?>
</div>

<div class="profile-info">
<strong>Email:</strong>
<?php echo $user['email']; ?>
</div>

<?php if(!empty($user['gamer_name'])) { ?>

<div class="profile-info">
<strong>Gamer Name:</strong>
<?php echo $user['gamer_name']; ?>
</div>

<?php } ?>

<a href="profile.php"
class="btn btn-custom w-100 mt-3">

🎯 Edit Profile

</a>

</div>

</div>

<!-- QUICK ACTIONS -->
<div class="col-md-8">

<div class="card">

<h5>⚡ Quick Actions</h5>

<a href="tournaments.php"
class="btn btn-primary action-btn w-100">

🎮 View Tournaments

</a>

<a href="leaderboard.php"
class="btn btn-success action-btn w-100">

🏆 Leaderboard

</a>

</div>

</div>

</div>

</div>

</body>
</html>