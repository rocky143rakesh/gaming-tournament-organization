<?php
session_start();
include("database.php");
// 🔐 Login check
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Update leaderboard positions
mysqli_query($conn, "SET @pos = 0");

mysqli_query($conn, "
UPDATE leaderboard l
JOIN (
    SELECT id, (@pos := @pos + 1) AS new_position
    FROM leaderboard
    ORDER BY score DESC
) ranked ON l.id = ranked.id
SET l.position = ranked.new_position
");

$query = mysqli_query($conn,
"SELECT users.username, tournaments.name AS tournament, leaderboard.score, leaderboard.position
 FROM leaderboard
 JOIN users ON leaderboard.user_id = users.id
 JOIN tournaments ON leaderboard.tournament_id = tournaments.id
 ORDER BY leaderboard.score DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Leaderboard</title>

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
        radial-gradient(circle at 70% 90%, rgba(255,230,0,.13), transparent 34%),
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
    font-size:44px;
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
    padding:16px;
    color:#dbe7ff;
    background:rgba(255,255,255,.035);
    border-color:rgba(255,255,255,.09);
    vertical-align:middle;
    font-weight:700;
}

.table tr:hover td{
    background:rgba(0,245,255,.08);
}

.rank{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:42px;
    height:34px;
    border-radius:999px;
    color:#031018;
    font-weight:1000;
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    box-shadow:0 0 18px rgba(0,255,136,.38);
}

.rank-1{
    background:linear-gradient(135deg,#ffe600,#ff9f00);
    box-shadow:0 0 24px rgba(255,230,0,.7);
}

.rank-2{
    background:linear-gradient(135deg,#dfe9ff,#8ea7ff);
    box-shadow:0 0 22px rgba(200,220,255,.55);
}

.rank-3{
    background:linear-gradient(135deg,#ff9f43,#b85c00);
    color:white;
    box-shadow:0 0 22px rgba(255,159,67,.55);
}

.player-name{
    color:white;
    font-weight:1000;
    text-shadow:0 0 12px rgba(0,245,255,.45);
}

.score{
    color:#00ff88;
    font-weight:1000;
    text-shadow:0 0 14px rgba(0,255,136,.55);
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
        font-size:31px;
    }

    .table-wrapper{
        overflow-x:auto;
    }

    .table{
        min-width:720px;
    }
}
</style>

</head>

<body>

<div class="top-buttons">
    <button onclick="history.back()" class="nav-btn">
        Back
    </button>

    <a href="index.php" class="nav-btn home-btn">
        Home
    </a>
</div>

<div class="container">

<h2 class="text-center mb-4">Leaderboard</h2>

<div class="table-wrapper">
<table class="table table-bordered">

<tr>
    <th>Rank</th>
    <th>Player</th>
    <th>Tournament</th>
    <th>Score</th>
</tr>

<?php
if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
        $rank_class = "";

        if($row['position'] == 1)
        {
            $rank_class = "rank-1";
        }
        elseif($row['position'] == 2)
        {
            $rank_class = "rank-2";
        }
        elseif($row['position'] == 3)
        {
            $rank_class = "rank-3";
        }
?>

<tr>
    <td>
        <span class="rank <?php echo $rank_class; ?>">
            #<?php echo $row['position']; ?>
        </span>
    </td>

    <td class="player-name">
        <?php echo $row['username']; ?>
    </td>

    <td>
        <?php echo $row['tournament']; ?>
    </td>

    <td class="score">
        <?php echo $row['score']; ?>
    </td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='4' class='empty-row'>No leaderboard scores found</td></tr>";
}
?>

</table>
</div>

</div>

</body>
</html>