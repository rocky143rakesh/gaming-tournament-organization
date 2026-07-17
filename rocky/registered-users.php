<?php
session_start();
include("database.php");

// 🔐 Only admin can access
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

// ✅ DELETE USER
if(isset($_GET['delete']))
{
    $delete_id = $_GET['delete'];

    // Prevent self delete
    if($delete_id == $_SESSION['user_id'])
    {
        echo "<script>alert('You cannot delete yourself');</script>";
    }
    else
    {
        $check_admin = mysqli_query($conn,
        "SELECT * FROM users WHERE id='$delete_id'");

        $admin_data = mysqli_fetch_assoc($check_admin);

        if($admin_data && $admin_data['role'] == 'admin')
        {
            echo "<script>alert('Admin cannot be deleted');</script>";
        }
        else
        {
            mysqli_query($conn,
            "DELETE FROM users WHERE id='$delete_id'");

            echo "<script>
            alert('User Deleted Successfully');
            window.location.href='registered-users.php';
            </script>";
        }
    }
}

// ✅ MAKE ADMIN
if(isset($_GET['make_admin']))
{
    $admin_id = $_GET['make_admin'];

    mysqli_query($conn,
    "UPDATE users SET role='admin'
     WHERE id='$admin_id'");

    echo "<script>
    alert('User Promoted To Admin');
    window.location.href='registered-users.php';
    </script>";
}

// ✅ REMOVE ADMIN
if(isset($_GET['remove_admin']))
{
    $remove_id = $_GET['remove_admin'];

    // Prevent removing yourself
    if($remove_id == $_SESSION['user_id'])
    {
        echo "<script>alert('You cannot remove your own admin access');</script>";
    }
    else
    {
        mysqli_query($conn,
        "UPDATE users SET role='user'
         WHERE id='$remove_id'");

        echo "<script>
        alert('Admin Removed Successfully');
        window.location.href='registered-users.php';
        </script>";
    }
}

// ✅ FETCH USERS
$query = mysqli_query($conn,
"SELECT id, username, email, role
 FROM users
 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Registered Users</title>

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
    radial-gradient(circle at top left,
    rgba(0,255,255,.20), transparent 30%),

    radial-gradient(circle at top right,
    rgba(255,0,150,.20), transparent 30%),

    linear-gradient(135deg,#040711,#070b1d 45%,#14061e);
}

/* Animated Grid */
body::before{
    content:"";
    position:fixed;
    inset:0;

    background-image:
    linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);

    background-size:45px 45px;
    animation:gridMove 15s linear infinite;
    opacity:.6;
}

@keyframes gridMove{
    from{background-position:0 0;}
    to{background-position:45px 45px;}
}

/* Top Buttons */
.top-buttons{
    position:fixed;
    top:20px;
    left:20px;
    display:flex;
    gap:12px;
    z-index:100;
}

.nav-btn{
    text-decoration:none;
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:50px;
    font-weight:bold;

    background:linear-gradient(135deg,#ff005c,#7a00ff);

    box-shadow:0 0 18px rgba(255,0,120,.5);

    transition:.3s;
}

.nav-btn:hover{
    color:white;
    transform:translateY(-3px);
    box-shadow:0 0 28px rgba(255,0,120,.9);
}

.home-btn{
    background:linear-gradient(135deg,#00d4ff,#005dff);
}

/* Container */
.container{
    position:relative;
    z-index:2;
    padding-top:100px;
}

/* Title */
h2{
    text-align:center;
    font-size:42px;
    font-weight:900;
    letter-spacing:2px;

    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* Table Wrapper */
.table-wrapper{
    margin-top:40px;

    border-radius:20px;

    background:
    linear-gradient(#11172a,#11172a) padding-box,
    linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;

    border:2px solid transparent;

    overflow:hidden;

    box-shadow:
    0 0 35px rgba(0,245,255,.2),
    0 20px 60px rgba(0,0,0,.6);
}

/* Table */
.table{
    margin:0;
    color:white;
}
/* FORCE BRIGHT TEXT */

.table td,
.table td a,
.table td span,
.table th{
    color:#ffffff !important;
}

/* Bright Email Text */
.table td{
    font-size:16px;
    font-weight:700;
    text-shadow:0 0 6px rgba(255,255,255,0.4);
}

/* Hover Effect */
.table tr:hover td{
    color:#ffffff !important;
}

/* Button Text */
.action-btn{
    color:white !important;
}

/* Bright Role Badge */
.role-badge{
    color:#000 !important;
    font-weight:900;
}

/* Neon Glow */
.table-wrapper{
    box-shadow:
    0 0 20px rgba(0,255,255,.3),
    0 0 50px rgba(255,0,150,.2),
    0 0 80px rgba(0,255,255,.15);
}

.table th{
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    color:white;
    padding:16px;
    text-transform:uppercase;
    border-color:rgba(255,255,255,.1);
}

.table td{
    padding:15px;
    background:rgba(255,255,255,.03);
    border-color:rgba(255,255,255,.08);
    vertical-align:middle;
}

.table tr:hover td{
    background:rgba(0,255,255,.07);
}

/* Role Badge */
.role-badge{
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:bold;
    text-transform:uppercase;
}

.admin-role{
    background:linear-gradient(135deg,#ffcc00,#ff6600);
    color:black;
}

.user-role{
    background:linear-gradient(135deg,#00ff88,#00c2ff);
    color:black;
}

/* Buttons */
.action-btn{
    border:none;
    padding:8px 15px;
    border-radius:30px;
    font-size:12px;
    font-weight:bold;
    text-decoration:none;
    color:white;
    transition:.3s;
    display:inline-block;
    margin:2px;
}

.delete-btn{
    background:linear-gradient(135deg,#ff0033,#8b0000);
}

.admin-btn{
    background:linear-gradient(135deg,#00ff88,#008cff);
}

.remove-btn{
    background:linear-gradient(135deg,#ff8800,#ff0055);
}

.action-btn:hover{
    color:white;
    transform:scale(1.05);
}

/* Responsive */
@media(max-width:768px){

    .top-buttons{
        position:static;
        justify-content:center;
        margin-top:20px;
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
        min-width:900px;
    }
}

</style>

</head>

<body>

<!-- TOP BUTTONS -->
<div class="top-buttons">

<button onclick="history.back()" class="nav-btn">
⬅ Back
</button>

<a href="dashboard.php" class="nav-btn home-btn">
🏠 Dashboard
</a>

</div>

<div class="container">

<h2>👥 Registered Users</h2>

<div class="table-wrapper">

<table class="table table-bordered table-hover">

<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Actions</th>
</tr>

<?php

if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['username']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>

<?php if($row['role'] == 'admin') { ?>

<span class="role-badge admin-role">
ADMIN
</span>

<?php } else { ?>

<span class="role-badge user-role">
USER
</span>

<?php } ?>

</td>

<td>

<!-- MAKE ADMIN -->
<?php if($row['role'] == 'user') { ?>

<a href="registered-users.php?make_admin=<?php echo $row['id']; ?>"
class="action-btn admin-btn"
onclick="return confirm('Make this user admin?');">

Make Admin

</a>

<?php } ?>

<!-- REMOVE ADMIN -->
<?php if($row['role'] == 'admin') { ?>

<a href="registered-users.php?remove_admin=<?php echo $row['id']; ?>"
class="action-btn remove-btn"
onclick="return confirm('Remove admin access?');">

Remove Admin

</a>

<?php } ?>

<!-- DELETE -->
<?php if($row['role'] != 'admin') { ?>

<a href="registered-users.php?delete=<?php echo $row['id']; ?>"
class="action-btn delete-btn"
onclick="return confirm('Delete this user?');">

Delete

</a>

<?php } ?>

</td>

</tr>

<?php
    }
}
else
{
    echo "<tr>
    <td colspan='5' class='text-center p-4'>
    No Users Found
    </td>
    </tr>";
}
?>

</table>

</div>

</div>

</body>
</html>