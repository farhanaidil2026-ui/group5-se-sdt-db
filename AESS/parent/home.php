
<?php
session_start();

require_once "../config/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$userId = $_SESSION["user_id"];
$userName = $_SESSION["full_name"] ?? "Parent";

// Check whether profile setup has been completed or skipped
$stmt = $conn->prepare("
    SELECT profile_setup_completed
    FROM users
    WHERE user_id = ?
");

$stmt->execute([$userId]);
$profileStatus = $stmt->fetchColumn();

// Decide Parent Mode destination
$parentModeLink = ($profileStatus == 1)
    ? "parentdashboard.php"
    : "dashboard.php";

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

    <title>Home - AESS</title>

    <link rel="stylesheet" href="../assets/home.css">
</head>

<body class="home-page">

<!-- HEADER -->
<header class="home-header">

    <div class="home-brand">
        AUTISM EARLY SCREENING<br>
        SUPPORT SYSTEM
    </div>

    <div class="header-mode">
        <span>Parent Mode</span>
        <a href="<?= e($parentModeLink) ?>">Switch Mode</a>
    </div>

</header>


<div class="home-layout">

    <!-- SIDEBAR -->
    <aside class="home-sidebar">

        <p class="sidebar-heading">YOUR WORKSPACE</p>

        <nav class="sidebar-menu">

            <a href="home.php" class="active">
                <span>⌂</span> Home
            </a>

            <a href="childprofile.php">
                <span>♙</span> Child Profile
            </a>

            <a href="<?= e($parentModeLink) ?>">
                <span>▤</span> Parent Dashboard
            </a>

        </nav>

        <div class="sidebar-extra">

            <a href="<?= e($parentModeLink) ?>">Parent Mode</a>

            <a href="../auth/logout.php">Log Out</a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="home-main">

        <div class="breadcrumb">
            Home&nbsp; / &nbsp;Choose Mode
        </div>

        <h1 class="page-title">Choose Mode</h1>


        <!-- MODE NAVIGATION -->
        <div class="mode-bar">

            <a href="home.php" class="mode-home active-mode">
                HOME
            </a>

            <a href="#" class="mode-button">
                CHILD MODE
            </a>

            <a href="<?= e($parentModeLink) ?>" class="mode-button">
                PARENT MODE
            </a>

            <a href="../auth/logout.php" class="mode-logout">
                LOG OUT
            </a>

        </div>


        <!-- WELCOME SECTION -->
        <section class="welcome-section">

            <h2>Hello, <?= e($userName) ?>!</h2>

            <p>Let's help your child grow and thrive.</p>

        </section>


        <!-- CHILD PROFILE -->
        <section class="child-card">

            <?php if ($child): ?>

                <?php if (!empty($child["photo"])): ?>

                    <img
                        src="../<?= e($child["photo"]) ?>"
                        alt="Child photo"
                        class="child-avatar"
                    >

                <?php else: ?>

                    <div class="child-avatar placeholder-avatar">
                        👧
                    </div>

                <?php endif; ?>


                <div class="child-information">

                    <span>Child</span>

                    <h3><?= e($child["child_name"]) ?></h3>

                    <a href="childprofile.php">Edit Profile</a>

                </div>

            <?php else: ?>

                <div class="child-avatar placeholder-avatar">
                    👧
                </div>

                <div class="child-information">

                    <span>Child Profile</span>

                    <h3>No profile added yet</h3>

                    <a href="childprofile.php">Create Profile</a>

                </div>

            <?php endif; ?>

        </section>


        <!-- QUICK ACCESS -->
        <section class="quick-section">

            <h3>Quick Access</h3>

            <div class="quick-grid">

                <a href="#" class="quick-card mchat-card">

                    <div class="quick-icon">▤</div>

                    <div>
                        <h4>M-CHAT-R™</h4>
                        <p>Start or continue M-CHAT screening</p>
                    </div>

                </a>


                <a href="#" class="quick-card customization-card">

                    <div class="quick-icon">☷</div>

                    <div>
                        <h4>Customization</h4>
                        <p>Customize your child's experience</p>
                    </div>

                </a>

            </div>

        </section>

    </main>

</div>


<!-- MOBILE BOTTOM NAVIGATION -->
<nav class="mobile-bottom-nav">

    <a href="home.php" class="bottom-link active-bottom">

        <span>⌂</span>
        <small>Home</small>

    </a>

    <a href="childprofile.php" class="bottom-link">

        <span>♙</span>
        <small>Child Profile</small>

    </a>

    <a href="<?= e($parentModeLink) ?>" class="bottom-link">

        <span>▤</span>
        <small>Parent</small>

    </a>

    <a href="../auth/logout.php" class="bottom-link">

        <span>↪</span>
        <small>Log Out</small>

    </a>

</nav>

</body>
</html>
