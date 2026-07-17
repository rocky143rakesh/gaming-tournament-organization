<?php
session_start();
include("database.php");

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* =========================
   ADMIN BLOCK POPUP
========================= */
if ($_SESSION['role'] == 'admin') {
?>
    <!DOCTYPE html>
    <html>

    <head>

        <title>Access Denied</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                margin: 0;
                padding: 0;
                height: 100vh;

                display: flex;
                justify-content: center;
                align-items: center;

                overflow: hidden;

                font-family: 'Segoe UI', sans-serif;

                background:
                    radial-gradient(circle at top left,
                        rgba(255, 0, 100, 0.25), transparent 30%),

                    radial-gradient(circle at bottom right,
                        rgba(0, 255, 255, 0.2), transparent 30%),

                    linear-gradient(135deg, #050816, #0b1026, #15061e);
            }

            /* Popup Card */
            .popup-card {

                width: 420px;

                padding: 40px;

                border-radius: 25px;

                text-align: center;

                color: white;

                background: rgba(15, 20, 40, 0.9);

                border: 2px solid transparent;

                background:
                    linear-gradient(#11172a, #11172a) padding-box,
                    linear-gradient(135deg, #ff005c, #7a00ff, #00f5ff) border-box;

                box-shadow:
                    0 0 35px rgba(255, 0, 120, 0.45),
                    0 0 55px rgba(0, 245, 255, 0.25);

                animation: popup 0.5s ease;
            }

            @keyframes popup {

                from {
                    transform: scale(0.7);
                    opacity: 0;
                }

                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            /* Icon */
            .icon {

                font-size: 70px;

                margin-bottom: 15px;

                text-shadow: 0 0 20px red;
            }

            /* Heading */
            .popup-card h2 {

                font-size: 32px;

                font-weight: 900;

                margin-bottom: 15px;

                background: linear-gradient(90deg, #ff005c, #00f5ff);

                -webkit-background-clip: text;

                -webkit-text-fill-color: transparent;
            }

            /* Text */
            .popup-card p {

                color: #d7e7ff;

                font-size: 18px;

                margin-bottom: 30px;
            }

            /* Button */
            .popup-btn {

                text-decoration: none;

                display: inline-block;

                padding: 14px 28px;

                border-radius: 999px;

                font-weight: bold;

                font-size: 16px;

                color: white;

                background: linear-gradient(135deg, #ff005c, #7a00ff);

                box-shadow: 0 0 20px rgba(255, 0, 120, 0.5);

                transition: 0.3s;
            }

            .popup-btn:hover {

                transform: translateY(-3px) scale(1.05);

                color: white;

                box-shadow: 0 0 30px rgba(255, 0, 120, 0.8);
            }
        </style>

    </head>

    <body>

        <div class="popup-card">

            <div class="icon">
                🚫
            </div>

            <h2>Access Denied</h2>

            <p>
                Admins cannot join tournaments or make payments.
            </p>

            <a href="dashboard.php" class="popup-btn">
                ⬅ Back to Dashboard
            </a>

        </div>

    </body>

    </html>

<?php
    exit();
}

/* =========================
   TOURNAMENT CHECK
========================= */

if (!isset($_GET['id'])) {
    die("Tournament ID Missing");
}

$tournament_id = $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM tournaments WHERE id='$tournament_id'"
);

$tournament = mysqli_fetch_assoc($query);

if (!$tournament) {
    die("Tournament Not Found");
}

$amount = $tournament['entry_fee'];

$token = md5(uniqid());

$_SESSION['payment_data'] = [
    'token' => $token,
    'tournament_id' => $tournament_id,
    'amount' => $amount,
    'expires' => time() + 300
];
?>

<!DOCTYPE html>
<html>

<head>

    <title>Payment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            min-height: 100vh;

            color: white;

            font-family: 'Segoe UI', Arial, sans-serif;

            display: flex;
            justify-content: center;
            align-items: center;

            overflow: hidden;

            background:
                radial-gradient(circle at 20% 20%, rgba(0, 245, 255, .25), transparent 32%),
                radial-gradient(circle at 80% 15%, rgba(255, 0, 168, .25), transparent 30%),
                radial-gradient(circle at 50% 90%, rgba(255, 230, 0, .13), transparent 35%),
                linear-gradient(135deg, #040711, #070b1d 45%, #14061e);
        }

        /* GRID */
        body::before {

            content: "";

            position: fixed;

            inset: 0;

            background-image:
                linear-gradient(rgba(255, 255, 255, .045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .045) 1px, transparent 1px);

            background-size: 46px 46px;

            animation: gridMove 18s linear infinite;

            opacity: .7;

            pointer-events: none;
        }

        @keyframes gridMove {

            from {
                background-position: 0 0;
            }

            to {
                background-position: 46px 46px;
            }
        }

        .back {
            position: fixed;
            top: 22px;
            left: 22px;
            display: flex;
            gap: 14px;
            z-index: 10;
            background-color: blueviolet;
        }

        .nav-btn {
            text-decoration: none;
            border: none;
            color: white;
            padding: 11px 20px;
            border-radius: 999px;
            font-weight: 900;
            letter-spacing: .4px;
            background: linear-gradient(135deg, #ff005c, #7a00ff);
            box-shadow: 0 0 18px rgba(255, 0, 120, .55);
            transition: .25s ease;
            cursor: pointer;
        }

        .nav-btn:hover {
            color: white;
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 0 30px rgba(255, 0, 120, .9);
        }

        /* Payment Card */
        .card {

            position: relative;

            z-index: 2;

            width: 430px;

            max-width: 92vw;

            padding: 34px;

            text-align: center;

            color: white;

            border-radius: 22px;

            border: 2px solid transparent;

            background:
                linear-gradient(#11172a, #11172a) padding-box,
                linear-gradient(135deg, #00f5ff, #ff00a8, #ffe600) border-box;

            box-shadow:
                0 0 35px rgba(0, 245, 255, .22),
                0 24px 70px rgba(0, 0, 0, .65);
        }

        .card h2 {

            font-size: 32px;

            font-weight: 1000;

            margin-bottom: 18px;

            background: linear-gradient(90deg, #00f5ff, #ff00a8, #ffe600);

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;
        }

        .card h4 {

            font-size: 24px;

            font-weight: 900;

            margin: 22px 0 14px;

            color: #ffffff;
        }

        .card p {

            margin: 10px 0 26px;

            padding: 13px 22px;

            border-radius: 999px;

            background: rgba(0, 245, 255, .08);

            border: 1px solid rgba(0, 245, 255, .35);

            color: #dbe7ff;

            font-size: 18px;

            font-weight: 800;
        }

        /* BUTTON */
        button[type="submit"] {

            width: 100%;

            border: none;

            border-radius: 15px;

            padding: 15px 18px;

            background: linear-gradient(135deg, #00ff88, #00c2ff);

            color: #031018;

            font-size: 18px;

            font-weight: 1000;

            cursor: pointer;

            transition: .25s ease;
        }

        button[type="submit"]:hover {

            transform: translateY(-3px) scale(1.02);

            background: linear-gradient(135deg, #ffe600, #00ff88);
        }
    </style>

</head>

<body>
    <div class="back">
        <button onclick="history.back()" class="nav-btn">
            ⬅ Back
        </button>
    </div>

    <div class="card">

        <h2>💳 Demo Payment</h2>

        <h4>
            <?php echo $tournament['name']; ?>
        </h4>

        <p>
            Amount: ₹<?php echo $amount; ?>
        </p>

        <form method="POST" action="join-tournament.php">

            <input type="hidden"
                name="token"
                value="<?php echo $token; ?>">

            <button type="submit">
                Unlock Slot
            </button>

        </form>

    </div>

</body>

</html>