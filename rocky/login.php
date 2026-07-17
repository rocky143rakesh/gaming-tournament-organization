<?php
session_start();
include("database.php");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // 🔥 ROLE BASED REDIRECT
            if ($user['role'] == 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: users.php");
            }
            exit();
        } else {
            echo "Wrong Password";
        }
    } else {
        echo "User not found";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background:
                radial-gradient(circle at top left, #00f5ff55, transparent 28%),
                radial-gradient(circle at bottom right, #ff005d55, transparent 30%),
                linear-gradient(135deg, #04040a, #111827 45%, #050510);
            color: #fff;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 45px 45px;
            animation: gridMove 12s linear infinite;
        }

        body::after {
            content: "LOOT & SHOOT";
            position: absolute;
            top: 8%;
            left: 50%;
            transform: translateX(-50%);
            font-size: clamp(45px, 9vw, 130px);
            font-weight: 900;
            color: rgba(255, 255, 255, 0.05);
            letter-spacing: 4px;
            white-space: nowrap;
        }

        .back {
            position: fixed;
            top: 22px;
            left: 22px;
            display: flex;
            gap: 14px;
            z-index: 10;
        }

        .form-container {
            position: relative;
            z-index: 2;
            width: 410px;
            max-width: 90%;
            padding: 45px 35px;
            border-radius: 8px;
            background: rgba(10, 15, 30, 0.86);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(18px);

        }

        .form-container::before {
            content: "";
            position: absolute;
            inset: -3px;
            z-index: -1;
            border-radius: 10px;
            background: linear-gradient(#2ab8f5);

            background-size: 300% 300%;
            filter: blur(14px);
            opacity: 0.75;
            animation: neonBorder 5s ease infinite;
        }

        h2 {
            text-align: center;
            margin-bottom: 32px;
            font-size: 46px;
            font-weight: 900;
            text-transform: uppercase;
            color: #fff;
            text-shadow:
                2px 2px 0 #00f5ff,
                -2px -2px 0 #ff005d,
                0 0 25px rgba(255, 255, 255, 0.7);
        }

        h2::before {
            content: "PLAYER ACCESS";
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            letter-spacing: 5px;
            color: #ffe600;
            text-shadow: 0 0 15px #ffe600;
        }

        input {
            width: 100%;
            height: 56px;
            margin-bottom: 18px;
            padding: 0 18px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            outline: none;
            background: rgba(3, 8, 20, 0.9);
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            box-shadow: inset 0 0 15px rgba(0, 245, 255, 0.08);
            transition: 0.3s ease;
        }

        input::placeholder {
            color: #9fb3c8;
            text-transform: uppercase;
        }

        input:focus {
            border-color: #00f5ff;
            box-shadow:
                0 0 0 4px rgba(0, 245, 255, 0.12),
                0 0 28px rgba(0, 245, 255, 0.45);
            transform: translateY(-2px);
        }

        button {
            position: relative;
            width: 100%;
            height: 58px;
            border: none;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            background: linear-gradient(90deg, #ffe600, #00ff85, #00f5ff);
            color: #050510;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow:
                0 0 25px rgba(0, 245, 255, 0.45),
                0 15px 35px rgba(0, 0, 0, 0.45);
            transition: 0.3s ease;
        }

        button::before {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-120%) skewX(-20deg);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
            transition: 0.6s ease;
        }

        button:hover {
            transform: translateY(-3px) scale(1.02);
            filter: brightness(1.1) saturate(1.3);
        }

        button:hover::before {
            transform: translateX(120%) skewX(-20deg);
        }

        .error {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            color: #ffd6df;
            font-weight: 800;
            background: rgba(255, 0, 93, 0.18);
            border: 1px solid rgba(255, 0, 93, 0.55);
            box-shadow: 0 0 20px rgba(255, 0, 93, 0.25);
        }

        @keyframes gridMove {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 45px 45px;
            }
        }

        @keyframes neonBorder {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 35px 22px;
            }

            h2 {
                font-size: 36px;
            }

            body::after {
                font-size: 42px;
            }
        }
    </style>


</head>

<body>
    <div class="back">
        <button onclick="history.back()" class="nav-btn">
            ⬅ Back
        </button>
    </div>

    <div class="form-container">

        <h2>Login</h2>

        <?php if (isset($error)) { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">

            <input type="email" name="email" placeholder="Email">

            <input type="password" name="password" placeholder="Password">

            <button name="login">Login</button>

        </form>

    </div>

</body>

</html>