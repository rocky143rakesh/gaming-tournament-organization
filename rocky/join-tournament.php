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

// 🚫 Block admin
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin')
{
    die("Admins cannot join tournaments!");
}

/* ✅ DEBUG */
echo "<pre>";
print_r($_POST);
print_r($_SESSION);
echo "</pre>";
/* ✅ DEBUG END */

// ✅ ONLY CHECK POST
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    // ✅ Session exists?
    if(!isset($_SESSION['payment_data']))
    {
        die("Payment Session Missing!");
    }

    $data = $_SESSION['payment_data'];

    // ✅ Token exists?
    if(!isset($_POST['token']))
    {
        die("Token Missing!");
    }

    // 🔐 Validate token
    if($_POST['token'] != $data['token'])
    {
        die("Invalid Token!");
    }

    // ⏱ Expiry check
    if(time() > $data['expires'])
    {
        unset($_SESSION['payment_data']);
        die("Payment Expired!");
    }

    $tournament_id = $data['tournament_id'];
    $amount = $data['amount'];

    // ✅ Tournament fetch
    $query = mysqli_query($conn,
    "SELECT * FROM tournaments WHERE id='$tournament_id'");

    $tournament = mysqli_fetch_assoc($query);

    if(!$tournament)
    {
        die("Tournament Not Found!");
    }

    // 💰 Amount validation
    if($tournament['entry_fee'] != $amount)
    {
        die("Amount Mismatch!");
    }

    // ❌ Already joined?
    $check = mysqli_query($conn,
    "SELECT * FROM participants
     WHERE user_id='$user_id'
     AND tournament_id='$tournament_id'");

    if(mysqli_num_rows($check) > 0)
    {
        die("Already Joined!");
    }

    // 👥 Player count
    $count_query = mysqli_query($conn,
    "SELECT COUNT(*) as total
     FROM participants
     WHERE tournament_id='$tournament_id'");

    $count = mysqli_fetch_assoc($count_query)['total'];

    // ❌ Full check
    if($count >= $tournament['max_players'])
    {
        die("Tournament Full!");
    }

    // ✅ Insert participant
    mysqli_query($conn,
    "INSERT INTO participants
    (user_id, tournament_id, payment_status)
    VALUES
    ('$user_id','$tournament_id','paid')");

    // ✅ Insert payment
    mysqli_query($conn,
    "INSERT INTO payments
    (user_id, tournament_id, amount, payment_status)
    VALUES
    ('$user_id','$tournament_id','$amount','success')");

    // 🔥 Remove session
    unset($_SESSION['payment_data']);

    header("Location: payment-success.php");
    exit();
}
else
{
    die("Invalid Access!");
}
?>