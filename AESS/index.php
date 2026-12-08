
<?php
// AESS Welcome / Login Mode Selection Page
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
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        /* Main container */
        .welcome-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;

            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;

            gap: 60px;
            padding: 50px 70px;
            background: #ffffff;
        }

        /* Left: Logo section */
        .logo-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .puzzle-logo {
            position: relative;
            width: 160px;
            height: 150px;
            margin-bottom: 5px;
        }

        .puzzle-piece {
            position: absolute;
            width: 50px;
            height: 50px;
            border-radius: 12px;
        }

        .piece-top {
            top: 5px;
            left: 55px;
            background: #22ad61;
            clip-path: polygon(
                35% 0, 65% 0,
                65% 25%, 100% 25%,
                100% 100%, 0 100%,
                0 25%, 35% 25%
            );
        }

        .piece-left {
            top: 55px;
            left: 10px;
            background: #3979d0;
            transform: rotate(-10deg);
        }

        .piece-right {
            top: 55px;
            right: 10px;
            background: #e43d4e;
            transform: rotate(10deg);
        }

        .piece-bottom {
            bottom: 0;
            left: 55px;
            background: #f2d52c;
        }

        .logo-heart {
            position: absolute;
            top: 44px;
            left: 51px;
            z-index: 2;
            color: #ffffff;
            font-size: 58px;
            line-height: 1;
        }

        .logo-word {
            color: #333333;
            font-size: 48px;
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
            margin-top: 3px;
        }

        /* Right: Welcome section */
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
            margin-bottom: 65px;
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

        /* Parent and Admin buttons */
        .mode-buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .mode-button {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 150px;
            min-height: 45px;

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

        .mode-button:focus {
            outline: 2px solid #7565d9;
            outline-offset: 3px;
        }

        /* Tablet */
        @media (max-width: 850px) {
            .welcome-container {
                gap: 30px;
                padding: 35px 25px;
            }

            .welcome-content h1 {
                font-size: 23px;
            }

            .logo-word {
                font-size: 42px;
            }
        }

        /* Mobile */
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .welcome-container {
                min-height: 95vh;
                flex-direction: column;
                justify-content: center;
                gap: 35px;
                padding: 25px 15px;
            }

            /* Logo appears above */
            .logo-section {
                order: 1;
            }

            /* Welcome content appears below */
            .welcome-content {
                order: 2;
                width: 100%;
            }

            .system-name {
                margin-bottom: 30px;
                font-size: 11px;
            }

            .welcome-content h1 {
                font-size: 23px;
                margin-bottom: 20px;
            }

            .instruction {
                font-size: 12px;
            }

            .puzzle-logo {
                transform: scale(0.85);
                margin-bottom: 0;
            }

            .logo-word {
                font-size: 40px;
            }

            .mode-button {
                width: 150px;
            }
        }
    </style>
</head>

<body>

    <main class="welcome-container">

        <!-- LEFT SIDE: AUTISM LOGO -->
        <section class="logo-section">

            <div class="puzzle-logo">

                <div class="puzzle-piece piece-top"></div>

                <div class="puzzle-piece piece-left"></div>

                <div class="puzzle-piece piece-right"></div>

                <div class="puzzle-piece piece-bottom"></div>

                <div class="logo-heart">♥</div>

            </div>

            <div class="logo-word">
                autism
            </div>

            <div class="logo-caption">
                AWARENESS DAY
            </div>

        </section>


        <!-- RIGHT SIDE: WELCOME AND MODE SELECTION -->
        <section class="welcome-content">

            <div class="system-name">
                AUTISM EARLY SCREENING SUPPORT SYSTEM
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

                <!-- Parent Login -->
                <a href="auth/login.php" class="mode-button">
                    Parent
                </a>

                <!-- NGO Admin Login -->
                <a href="auth/adminlogin.php" class="mode-button">
                    Admin
                </a>

            </div>

        </section>

    </main>

</body>
</html>
