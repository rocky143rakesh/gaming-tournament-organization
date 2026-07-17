<?php
session_start();
include("database.php");

// 🔐 Only Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}
// 🔐 Check Login
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
// Check ID
if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Delete Tournament
    $delete = mysqli_query($conn,
    "DELETE FROM tournaments WHERE id='$id'");

    if($delete)
    {
        echo "<script>
        alert('Tournament Deleted Successfully');
        window.location.href='view_tournaments.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Delete Failed');
        window.location.href='view_tournaments.php';
        </script>";
    }
}
else
{
    header("Location: view_tournaments.php");
}
?>