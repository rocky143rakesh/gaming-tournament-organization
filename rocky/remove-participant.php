<?php
session_start();
include("database.php");

// 🔐 Admin only
if($_SESSION['role'] != 'admin')
{
    die("Access Denied!");
}

if(isset($_GET['user_id']) && isset($_GET['tournament_id']))
{
    $user_id = $_GET['user_id'];
    $tournament_id = $_GET['tournament_id'];

    mysqli_query($conn,

    "DELETE FROM participants
     WHERE user_id='$user_id'
     AND tournament_id='$tournament_id'");

    echo "
    <script>
    alert('Participant Removed!');
    window.location.href='participants.php';
    </script>
    ";
}
else
{
    echo "Invalid Request!";
}
?>