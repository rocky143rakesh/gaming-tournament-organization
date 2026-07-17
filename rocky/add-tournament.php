<?php
session_start();
include("database.php");

// Login check
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

// Only admin can add tournament
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    die("Access Denied! Only admin can add tournaments.");
}

$message = "";

if(isset($_POST['add_tournament']))
{
    $name = $_POST['name'];
    $game = $_POST['game'];
    $entry_fee = $_POST['entry_fee'];
    $prize_pool = $_POST['prize_pool'];
    $max_players = $_POST['max_players'];
    $start_date = $_POST['start_date'];
    $status = $_POST['status'];

    if($name == "" || $game == "" || $entry_fee == "" || $prize_pool == "" || $max_players == "" || $start_date == "")
    {
        $message = "All fields are required!";
    }
    else
    {
        $query = mysqli_query($conn,
        "INSERT INTO tournaments
        (name, game, entry_fee, prize_pool, max_players, start_date, status)
        VALUES
        ('$name','$game','$entry_fee','$prize_pool','$max_players','$start_date','$status')");

        if($query)
        {
            $message = "Tournament added successfully!";
        }
        else
        {
            $message = "Failed to add tournament!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Tournament</title>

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
        radial-gradient(circle at 20% 20%, rgba(0,245,255,.22), transparent 32%),
        radial-gradient(circle at 80% 15%, rgba(255,0,168,.22), transparent 30%),
        linear-gradient(135deg,#040711,#070b1d 45%,#14061e);
    color:white;
    font-family:'Segoe UI',Arial,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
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

.form-card{
    position:relative;
    z-index:2;
    width:520px;
    max-width:95vw;
    padding:35px;
    border-radius:22px;
    border:2px solid transparent;
    background:
        linear-gradient(#11172a,#11172a) padding-box,
        linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;
    box-shadow:
        0 0 35px rgba(0,245,255,.22),
        0 24px 70px rgba(0,0,0,.65);
}

h2{
    text-align:center;
    font-size:32px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:1px;
    margin-bottom:25px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

label{
    font-weight:800;
    margin-bottom:6px;
    color:#dbe7ff;
}

.form-control,
.form-select{
    background:#0b1020;
    border:1px solid rgba(0,245,255,.35);
    color:white;
    border-radius:12px;
    padding:12px;
}

.form-control:focus,
.form-select:focus{
    background:#0b1020;
    color:white;
    border-color:#ff00a8;
    box-shadow:0 0 18px rgba(255,0,168,.35);
}

.form-select option{
    background:#0b1020;
    color:white;
}

.btn-add{
    width:100%;
    border:none;
    border-radius:15px;
    padding:14px;
    margin-top:12px;
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    color:#031018;
    font-size:18px;
    font-weight:1000;
    text-transform:uppercase;
    letter-spacing:1px;
    box-shadow:0 0 24px rgba(0,255,136,.55);
    transition:.25s ease;
}

.btn-add:hover{
    transform:translateY(-3px);
    background:linear-gradient(135deg,#ffe600,#00ff88);
}

.message{
    text-align:center;
    margin-bottom:18px;
    font-weight:900;
    color:#00ff88;
}

@media(max-width:600px){
    body{
        padding-top:110px;
    }

    .top-buttons{
        left:50%;
        transform:translateX(-50%);
        justify-content:center;
        flex-wrap:wrap;
    }

    .form-card{
        padding:28px 20px;
    }

    h2{
        font-size:26px;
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

<div class="form-card">

<h2>Add Tournament</h2>

<?php if($message != "") { ?>
    <div class="message">
        <?php echo $message; ?>
    </div>
<?php } ?>

<form method="POST">

    <div class="mb-3">
        <label>Tournament Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter tournament name">
    </div>

    <div class="mb-3">
        <label>Game Name</label>
        <input type="text" name="game" class="form-control" placeholder="Example: BGMI, Valorant, Free Fire">
    </div>

    <div class="mb-3">
        <label>Entry Fee</label>
        <input type="number" name="entry_fee" class="form-control" placeholder="Enter entry fee">
    </div>

    <div class="mb-3">
        <label>Prize Pool</label>
        <input type="number" name="prize_pool" class="form-control" placeholder="Enter prize pool">
    </div>

    <div class="mb-3">
        <label>Maximum Players</label>
        <input type="number" name="max_players" class="form-control" placeholder="Enter max players">
    </div>

    <div class="mb-3">
        <label>Start Date</label>
        <input type="datetime-local" name="start_date" class="form-control">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="open">Open</option>
            <option value="closed">Closed</option>
        </select>
    </div>

    <button type="submit" name="add_tournament" class="btn-add">
        Add Tournament
    </button>

</form>

</div>

</body>
</html>