
<?php
// AESS Welcome Page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AESS - Welcome</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .welcome-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            padding: 55px 70px;
            background: #ffffff;
        }

        .welcome-content {
            flex: 1;
            text-align: center;
        }

        .system-name {
            font-size: 12px;
            font-weight: bold;
            color: #765d69;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 75px;
            text-align: left;
        }

        .welcome-content h1 {
            color: #292929;
            font-size: 27px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 28px;
        }

        .instruction {
            color: #5742bd;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .mode-buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .mode-button {
            width: 150px;
            padding: 10px 15px;
            border: 1px solid #333333;
            background: #ffffff;
            color: #111111;
            text-decoration: none;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            transition: 0.2s;
        }

        .mode-button:hover {
            background: #eafaff;
            border-color: #7565d9;
            color: #5742bd;
        }

        .logo-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .puzzle-logo {
            position: relative;
            width: 150px;
            height: 145px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .puzzle-piece {
            position: absolute;
            width: 48px;
            height: 48px;
            border-radius: 12px;
        }

        .piece-top {
            top: 5px;
            left: 51px;
            background: #22ad61;
            clip-path: polygon(35% 0, 65% 0, 65% 25%, 100% 25%, 100% 100%, 0 100%, 0 25%, 35% 25%);
        }

        .piece-left {
            top: 52px;
            left: 8px;
            background: #3979d0;
            transform: rotate(-10deg);
        }

        .piece-right {
            top: 52px;
            right: 8px;
            background: #e43d4e;
            transform: rotate(10deg);
        }

        .piece-bottom {
            bottom: 0;
            left: 51px;
            background: #f2d52c;
        }

        .logo-heart {
            position: absolute;
            top: 43px;
            left: 47px;
            z-index: 2;
            color: #ffffff;
            font-size: 58px;
            line-height: 1;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .logo-word {
            color: #333333;
            font-size: 43px;
            font-weight: 800;
            letter-spacing: -2px;
            text-align: center;
        }

        .logo-caption {
            color: #333333;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 4px;
            text-align: center;
            margin-top: 2px;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .welcome-container {
                min-height: 90vh;
                flex-direction: column;
                justify-content: center;
                gap: 30px;
                padding: 25px 15px;
            }

            .welcome-content {
                width: 100%;
                order: 1;
            }

            .system-name {
                margin-bottom: 35px;
                text-align: center;
            }

            .welcome-content h1 {
                font-size: 23px;
            }

            .logo-section {
                order: 2;
            }

            .puzzle-logo {
                transform: scale(0.85);
                margin-bottom: 0;
            }

            .logo-word {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

    <main class="welcome-container">

        <section class="welcome-content">

            <div class="system-name">
                Autism Early Screening Support System
            </div>

            <h1>
                WELCOME TO AUTISM<br>
                EARLY SCREENING<br>
                SUPPORT SYSTEM
            </h1>

            <p class="instruction">
                Please choose your mode to sign in
            </p>

            <div class="mode-buttons">

                <a href="auth/login.php" class="mode-button">
                    Parent
                </a>

                <a href="auth/admin-login.php" class="mode-button">
                    Admin
                </a>

            </div>

        </section>

        <section class="logo-section">

            <div class="puzzle-logo">
                <div class="puzzle-piece piece-top"></div>
                <div class="puzzle-piece piece-left"></div>
                <div class="puzzle-piece piece-right"></div>
                <div class="puzzle-piece piece-bottom"></div>
                <div class="logo-heart">♥</div>
            </div>

            <div class="logo-word">autism</div>

            <div class="logo-caption">
                AWARENESS DAY
            </div>

        </section>

    </main>

</body>
</html>
