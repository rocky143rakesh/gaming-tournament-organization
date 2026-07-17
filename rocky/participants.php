<?php
session_start();
include("database.php");

// Admin only
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("Access Denied!");
}

$query = mysqli_query($conn,
"SELECT participants.*,
 users.username,
 tournaments.name AS tournament_name
 FROM participants
 JOIN users ON participants.user_id = users.id
 JOIN tournaments ON participants.tournament_id = tournaments.id
 ORDER BY participants.id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Participants</title>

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
    overflow-x:hidden;
    background:
        radial-gradient(circle at 18% 18%, rgba(0,245,255,.22), transparent 32%),
        radial-gradient(circle at 84% 12%, rgba(255,0,168,.22), transparent 30%),
        radial-gradient(circle at 70% 90%, rgba(255,230,0,.10), transparent 34%),
        linear-gradient(135deg,#040711,#070b1d 45%,#14061e);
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

/* Top Buttons */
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
    letter-spacing:.4px;
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    box-shadow:0 0 18px rgba(255,0,120,.55);
    transition:.25s ease;
    cursor:pointer;
}

.nav-btn:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);
    box-shadow:0 0 30px rgba(255,0,120,.9);
}

.home-btn{
    background:linear-gradient(135deg,#00d4ff,#005dff);
    box-shadow:0 0 18px rgba(0,212,255,.6);
}

.home-btn:hover{
    box-shadow:0 0 30px rgba(0,212,255,.95);
}

.container{
    position:relative;
    z-index:2;
    padding-top:95px;
}

h2{
    text-align:center;
    font-size:42px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:2px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    text-shadow:0 0 30px rgba(255,0,168,.35);
}

h2::after{
    content:"";
    display:block;
    width:170px;
    height:4px;
    margin:18px auto 0;
    border-radius:999px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8);
    box-shadow:0 0 18px rgba(0,245,255,.8);
}

.table-wrapper{
    margin-top:36px;
    border-radius:22px;
    border:2px solid transparent;
    background:
        linear-gradient(#11172a,#11172a) padding-box,
        linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;
    box-shadow:
        0 0 35px rgba(0,245,255,.20),
        0 24px 70px rgba(0,0,0,.60);
    overflow:hidden;
}

.table{
    margin:0;
    color:white;
    background:transparent;
}

.table th{
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    color:white;
    padding:16px;
    font-size:14px;
    text-transform:uppercase;
    letter-spacing:.8px;
    border-color:rgba(255,255,255,.12);
}

.table td{
    padding:15px;
    color:#dbe7ff;
    background:rgba(255,255,255,.035);
    border-color:rgba(255,255,255,.09);
    vertical-align:middle;
    font-weight:600;
}

.table tr:hover td{
    background:rgba(0,245,255,.08);
}

.payment-badge{
    display:inline-block;
    padding:7px 13px;
    border-radius:999px;
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    color:#031018;
    font-size:12px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:.6px;
    box-shadow:0 0 18px rgba(0,255,136,.35);
}

.remove-btn{
    border:none;
    border-radius:999px;
    padding:8px 16px;
    background:linear-gradient(135deg,#ff0033,#8b0000);
    color:white;
    text-decoration:none;
    font-size:13px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:.6px;
    box-shadow:0 0 18px rgba(255,0,51,.38);
    transition:.25s ease;
}

.remove-btn:hover{
    color:white;
    transform:translateY(-2px) scale(1.04);
    box-shadow:0 0 28px rgba(255,0,51,.75);
}

.empty-row{
    text-align:center;
    padding:25px !important;
    color:#ffcfdf !important;
    font-weight:900;
}

@media(max-width:768px){
    .top-buttons{
        position:static;
        justify-content:center;
        margin-top:18px;
        flex-wrap:wrap;
    }

    .container{
        padding-top:30px;
    }

    h2{
        font-size:30px;
    }

    .table-wrapper{
        overflow-x:auto;
    }

    .table{
        min-width:760px;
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

<div class="container">

<h2 class="mb-4">Tournament Participants</h2>

<div class="table-wrapper">
<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Tournament</th>
    <th>Payment</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['tournament_name']; ?></td>
    <td>
        <span class="payment-badge">
            <?php echo $row['payment_status']; ?>
        </span>
    </td>
    <td>
        <a href="remove-participant.php?user_id=<?php echo $row['user_id']; ?>&tournament_id=<?php echo $row['tournament_id']; ?>"
           class="remove-btn"
           onclick="return confirm('Remove this participant?');">
            Remove
        </a>
    </td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='5' class='empty-row'>No participants found</td></tr>";
}
?>

</table>
</div>

</div>

</body>
</html>