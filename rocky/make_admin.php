<?php
session_start();
include("database.php");

// 🔐 Only Admin Access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

// ✅ Check User ID
if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Update role to admin
    $update = mysqli_query($conn,
    "UPDATE users
     SET role='admin'
     WHERE id='$id'");

    if($update)
    {
        echo "<script>
        alert('User promoted to Admin Successfully');
        window.location.href='registered-users.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Failed to make admin');
        window.location.href='registered-users.php';
        </script>";
    }
}
else
{
    header("Location: registered-users.php");
}
?>