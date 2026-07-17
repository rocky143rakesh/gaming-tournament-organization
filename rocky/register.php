<?php
include("database.php");

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

    mysqli_query($conn, $query);

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Register</title>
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
                radial-gradient(circle at 18% 18%, rgba(0, 245, 255, 0.25), transparent 28%),
                radial-gradient(circle at 82% 22%, rgba(255, 0, 93, 0.25), transparent 28%),
                radial-gradient(circle at 50% 100%, rgba(255, 230, 0, 0.16), transparent 30%),
                linear-gradient(135deg, #03040a, #111827 48%, #050510);
            color: #fff;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 44px 44px;
            animation: gridMove 12s linear infinite;
        }

        body::after {
            content: "JOIN LOOT & SHOOT";
            position: absolute;
            top: 7%;
            left: 50%;
            transform: translateX(-50%);
            font-size: clamp(44px, 9vw, 128px);
            font-weight: 900;
            color: rgba(255, 255, 255, 0.055);
            letter-spacing: 3px;
            white-space: nowrap;
            pointer-events: none;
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
            width: 430px;
            max-width: 90%;
            padding: 46px 36px 38px;
            border-radius: 8px;
            background:
                linear-gradient(145deg, rgba(255, 255, 255, 0.11), transparent 34%),
                rgba(8, 13, 28, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(18px);
            box-shadow:
                0 0 38px rgba(0, 245, 255, 0.34),
                0 0 85px rgba(255, 0, 93, 0.24),
                0 28px 80px rgba(0, 0, 0, 0.62),
                inset 0 0 26px rgba(255, 255, 255, 0.04);
        }

        .form-container::before {
            content: "";
            position: absolute;
            inset: -3px;
            z-index: -1;
            border-radius: 11px;
            background: linear-gradient(#ff005d);
            background-size: 320% 320%;
            filter: blur(15px);
            opacity: 0.78;
            animation: neonBorder 5s ease infinite;
        }

        .form-container::after {
            content: "NEW PLAYER";
            position: absolute;
            top: -16px;
            left: 50%;
            transform: translateX(-50%);
            padding: 7px 18px;
            border-radius: 999px;
            background: linear-gradient(90deg, #ffe600, #00ff85);
            color: #03040a;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 2px;
            box-shadow: 0 0 22px rgba(255, 230, 0, 0.45);
        }

        h2 {
            text-align: center;
            margin-bottom: 32px;
            font-size: 42px;
            font-weight: 900;
            line-height: 1;
            text-transform: uppercase;
            color: #fff;
            text-shadow:
                2px 2px 0 #00f5ff,
                -2px -2px 0 #ff005d,
                0 0 26px rgba(255, 255, 255, 0.75);
        }

        h2::before {
            content: "TOURNAMENT REGISTRATION";
            display: block;
            margin-bottom: 12px;
            color: #ffe600;
            font-size: 12px;
            letter-spacing: 4px;
            text-shadow: 0 0 16px #ffe600;
        }

        form {
            display: grid;
            gap: 18px;
        }

        input {
            width: 100%;
            height: 56px;
            padding: 0 18px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            outline: none;
            background:
                linear-gradient(90deg, rgba(0, 245, 255, 0.13), transparent 22%),
                rgba(3, 8, 20, 0.92);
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
                0 0 30px rgba(0, 245, 255, 0.45);
            transform: translateY(-2px);
        }

        button {
            position: relative;
            width: 100%;
            height: 58px;
            margin-top: 4px;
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.82), transparent);
            transition: 0.6s ease;
        }

        button:hover {
            transform: translateY(-3px) scale(1.02);
            filter: brightness(1.12) saturate(1.35);
        }

        button:hover::before {
            transform: translateX(120%) skewX(-20deg);
        }

        @keyframes gridMove {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 44px 44px;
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
                padding: 40px 22px 28px;
            }

            h2 {
                font-size: 34px;
            }

            h2::before {
                font-size: 10px;
                letter-spacing: 3px;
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

        <h2>Create Account</h2>

        <form method="POST">

            <input type="text" name="username" placeholder="Username" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button name="register">Register</button>

        </form>

    </div>

</body>

</html>