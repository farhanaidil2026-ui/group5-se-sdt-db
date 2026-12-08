
<?php
session_start();
require_once "../config/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$userName = $_SESSION["full_name"] ?? "Parent";

// Get latest child profile
$stmt = $conn->prepare("
    SELECT child_id, child_name, photo
    FROM children
    WHERE user_id = ?
    ORDER BY child_id DESC
    LIMIT 1
");
$stmt->execute([$userId]);
$child = $stmt->fetch(PDO::FETCH_ASSOC);

// Get parent profile completion
$stmt = $conn->prepare("
    SELECT profile_data
    FROM parent_profiles
    WHERE user_id = ?
");
$stmt->execute([$userId]);
$parentProfile = $stmt->fetchColumn();

$hasParentProfile = !empty($parentProfile);

// Escape output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Parent Dashboard | AESS</title>

    <link rel="stylesheet" href="../assets/parentdashboard.css">

    <style>
        /* Notification */
        .db-header-right {
            position: relative;
        }

        .db-notification,
        .db-mobile-notification {
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .db-notification svg,
        .db-mobile-notification svg {
            width: 21px;
            height: 21px;
            stroke: #333;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .notification-panel {
            display: none;
            position: absolute;
            top: 42px;
            right: 0;
            width: 300px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.13);
            padding: 18px;
            z-index: 1000;
        }

        .notification-panel.show {
            display: block;
        }

        .notification-panel h3 {
            font-size: 16px;
            margin: 0 0 12px;
        }

        .notification-empty {
            font-size: 13px;
            color: #888;
            padding: 15px 0;
            line-height: 1.5;
        }

        .notification-close {
            display: block;
            margin-top: 10px;
            border: none;
            background: #f0eafb;
            color: #7562a7;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }

        .db-mobile-header {
            position: relative;
        }

        .mobile-notification-panel {
            display: none;
            position: absolute;
            top: 55px;
            right: 12px;
            width: min(300px, calc(100vw - 24px));
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.13);
            padding: 18px;
            z-index: 1000;
        }

        .mobile-notification-panel.show {
            display: block;
        }

        /* Child profile information */
        .db-child-info {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            font-size: 13px;
            color: #777;
        }

        .db-child-info strong {
            color: #333;
        }

        .db-child-photo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
        }

        .db-child-placeholder {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f0eafb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Sidebar links */
        .db-sidebar-bottom a {
            text-decoration: none;
            cursor: pointer;
        }

        .db-sidebar-nav a {
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body class="dashboard-page">

    <!-- DESKTOP HEADER -->
    <header class="db-header">

        <div class="db-brand">
            <span>AUTISM EARLY SCREENING</span>
            <span>SUPPORT SYSTEM</span>
        </div>

        <div class="db-header-right">

            <span>Parent mode</span>

            <a href="home.php" class="db-switch">
                Switch mode
            </a>

            <!-- Notification Button -->
            <button
                class="db-notification"
                type="button"
                id="notificationButton"
                aria-label="Notifications"
                aria-expanded="false"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>
            </button>

            <!-- Notification Panel -->
            <div class="notification-panel" id="notificationPanel">

                <h3>Notifications</h3>

                <p class="notification-empty">
                    You don't have any new notifications.
                </p>

                <button
                    type="button"
                    class="notification-close"
                    id="closeNotification"
                >
                    Close
                </button>

            </div>

        </div>

    </header>


    <!-- MOBILE TOP BAR -->
    <header class="db-mobile-header">

        <button
            type="button"
            class="db-menu-button"
            id="menuButton"
            aria-label="Open navigation menu"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <span class="db-mobile-mode">Parent Mode</span>

        <button
            class="db-mobile-notification"
            type="button"
            id="mobileNotificationButton"
            aria-label="Notifications"
            aria-expanded="false"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>
        </button>

        <div class="mobile-notification-panel" id="mobileNotificationPanel">

            <h3>Notifications</h3>

            <p class="notification-empty">
                You don't have any new notifications.
            </p>

            <button
                type="button"
                class="notification-close"
                id="closeMobileNotification"
            >
                Close
            </button>

        </div>

    </header>


    <div class="db-layout">

        <!-- SIDEBAR -->
        <aside class="db-sidebar" id="sidebar">

            <p class="db-sidebar-title">YOUR WORKSPACE</p>

            <nav class="db-sidebar-nav">

                <a href="home.php" class="db-nav-link">
                    <span class="db-nav-icon">⌂</span>
                    <span>Home</span>
                </a>

                <a href="childprofile.php" class="db-nav-link">
                    <span class="db-nav-icon">♙</span>
                    <span>Child Profile</span>
                </a>

                <a href="profile.php" class="db-nav-link">
                    <span class="db-nav-icon">♧</span>
                    <span>BPPOKU Profile</span>
                </a>

                <a href="parentdashboard.php" class="db-nav-link active">
                    <span class="db-nav-icon">▤</span>
                    <span>Parent Dashboard</span>
                </a>

            </nav>

            <div class="db-sidebar-bottom">

                <a href="home.php">
                    Home / Switch Mode
                </a>

                <a href="../auth/logout.php">
                    Log out
                </a>

            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="db-main">

            <div class="db-breadcrumb">
                Home <span>/</span> Parent Mode
            </div>


            <!-- WELCOME -->
            <section class="db-welcome">

                <h1>
                    Hello, <?= e($userName) ?>!
                    <span class="db-wave">👋</span>
                </h1>

                <p>Let's help your child grow and thrive.</p>

                <?php if ($child): ?>

                    <div class="db-child-info">

                        <?php if (!empty($child["photo"])): ?>

                            <img
                                src="../<?= e($child["photo"]) ?>"
                                alt="Child photo"
                                class="db-child-photo"
                            >

                        <?php else: ?>

                            <div class="db-child-placeholder">👧</div>

                        <?php endif; ?>

                        <span>
                            Child:
                            <strong><?= e($child["child_name"]) ?></strong>
                        </span>

                        <a href="childprofile.php">Edit Profile</a>

                    </div>

                <?php else: ?>

                    <div class="db-child-info">
                        <span>No child profile added yet.</span>
                        <a href="childprofile.php">Create Profile</a>
                    </div>

                <?php endif; ?>

            </section>


            <!-- QUICK ACCESS CARDS -->
            <section class="db-card-grid">

                <!-- M-CHAT-R -->
                <a href="#" class="db-card">

                    <div class="db-card-icon db-icon-screening">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <rect x="10" y="5" width="25" height="37" rx="2"/>
                            <path d="M16 12h13M16 18h13M16 24h13M16 30h13M16 36h8"/>
                            <path d="M6 12h2M6 18h2M6 24h2M6 30h2M6 36h2"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>M-CHAT-R™</h2>

                        <p>
                            Start or continue<br>
                            M-Chat screening
                        </p>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>


                <!-- CUSTOMIZATION -->
                <a href="#" class="db-card">

                    <div class="db-card-icon">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M7 13h34M7 24h34M7 35h34"/>
                            <circle cx="18" cy="13" r="4"/>
                            <circle cx="31" cy="24" r="4"/>
                            <circle cx="15" cy="35" r="4"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>Customization</h2>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>


                <!-- PARENT VOICE -->
                <a href="recordvoice.php" class="db-card">

                    <div class="db-card-icon">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M7 19h8l12-9v28l-12-9H7z"/>
                            <path d="M34 19l7 10M41 19l-7 10"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>Parent voice</h2>

                        <p>Record voice</p>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>


                <!-- CHILDREN PROFILE -->
                <a href="childprofile.php" class="db-card">

                    <div class="db-card-icon">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <circle cx="24" cy="14" r="8"/>
                            <path d="M9 42v-5c0-8 6-13 15-13s15 5 15 13v5"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>Children Profile</h2>

                        <p>
                            <?= $child ? "Edit profile" : "Create profile" ?>
                        </p>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>

            </section>


            <!-- BPPOKU PROFILE SHORTCUT -->
            <section class="db-profile-shortcut"
                style="
                    margin-top: 25px;
                    background: white;
                    padding: 20px;
                    border-radius: 13px;
                "
            >

                <h2 style="font-size:17px; margin-top:0;">
                    Parent / Guardian Information
                </h2>

                <p style="font-size:14px; color:#777;">
                    Manage your BPPOKU profile and personal information.
                </p>

                <a
                    href="profile.php"
                    style="
                        display:inline-block;
                        margin-top:8px;
                        color:#7562a7;
                        text-decoration:none;
                        font-size:14px;
                        font-weight:bold;
                    "
                >
                    <?= $hasParentProfile ? "View / Edit BPPOKU Profile" : "Complete BPPOKU Profile" ?>
                    →
                </a>

            </section>

        </main>

    </div>


    <script>
        // Mobile sidebar
        const menuButton = document.getElementById("menuButton");
        const sidebar = document.getElementById("sidebar");

        if (menuButton && sidebar) {
            menuButton.addEventListener("click", function () {

                sidebar.classList.toggle("show");

                const isOpen = sidebar.classList.contains("show");

                menuButton.setAttribute("aria-expanded", isOpen);
            });
        }


        // Desktop notification
        const notificationButton =
            document.getElementById("notificationButton");

        const notificationPanel =
            document.getElementById("notificationPanel");

        const closeNotification =
            document.getElementById("closeNotification");

        notificationButton.addEventListener("click", function (event) {

            event.stopPropagation();

            notificationPanel.classList.toggle("show");

            notificationButton.setAttribute(
                "aria-expanded",
                notificationPanel.classList.contains("show")
            );
        });

        closeNotification.addEventListener("click", function () {

            notificationPanel.classList.remove("show");

            notificationButton.setAttribute("aria-expanded", "false");
        });


        // Mobile notification
        const mobileNotificationButton =
            document.getElementById("mobileNotificationButton");

        const mobileNotificationPanel =
            document.getElementById("mobileNotificationPanel");

        const closeMobileNotification =
            document.getElementById("closeMobileNotification");

        mobileNotificationButton.addEventListener("click", function (event) {

            event.stopPropagation();

            mobileNotificationPanel.classList.toggle("show");

            mobileNotificationButton.setAttribute(
                "aria-expanded",
                mobileNotificationPanel.classList.contains("show")
            );
        });

        closeMobileNotification.addEventListener("click", function () {

            mobileNotificationPanel.classList.remove("show");

            mobileNotificationButton.setAttribute("aria-expanded", "false");
        });


        // Close notification when clicking outside
        document.addEventListener("click", function (event) {

            if (
                notificationPanel &&
                !notificationPanel.contains(event.target) &&
                !notificationButton.contains(event.target)
            ) {
                notificationPanel.classList.remove("show");
                notificationButton.setAttribute("aria-expanded", "false");
            }

            if (
                mobileNotificationPanel &&
                !mobileNotificationPanel.contains(event.target) &&
                !mobileNotificationButton.contains(event.target)
            ) {
                mobileNotificationPanel.classList.remove("show");
                mobileNotificationButton.setAttribute("aria-expanded", "false");
            }

        });
    </script>
<button type="button" class="page-back-button" onclick="goBack()">
    ← Back
</button>
</body>
</html>
