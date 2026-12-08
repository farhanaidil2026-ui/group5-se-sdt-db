
<?php
session_start();
require_once "../config/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$full_name = $_SESSION["full_name"] ?? "Parent";

// Check whether the user has completed initial setup
$stmt = $conn->prepare("
    SELECT profile_setup_completed
    FROM users
    WHERE user_id = ?
");
$stmt->execute([$userId]);
$setup = $stmt->fetch(PDO::FETCH_ASSOC);

// If setup is already completed, go directly to Parent Dashboard
if ($setup && (int)$setup["profile_setup_completed"] === 1) {
    header("Location: parentdashboard.php");
    exit();
}

// Handle Skip button
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["skip"])) {

    $stmt = $conn->prepare("
        UPDATE users
        SET profile_setup_completed = 1
        WHERE user_id = ?
    ");

    $stmt->execute([$userId]);

    header("Location: parentdashboard.php");
    exit();
}

// Check whether this parent already has a child profile
$sql = "
    SELECT child_id, child_name, photo
    FROM children
    WHERE user_id = :user_id
    ORDER BY child_id DESC
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->execute(["user_id" => $userId]);
$child = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welcome | AESS</title>

    <link rel="stylesheet" href="../assets/dashboard.css">
</head>

<body>

<div class="dashboard-layout">

    <!-- Desktop Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </div>

        <p class="sidebar-heading">YOUR WORKSPACE</p>

        <nav class="sidebar-nav">

            <a href="home.php" class="nav-link">
                <span>⌂</span> Home
            </a>

            <a href="childprofile.php" class="nav-link">
                <span>♙</span> Child Profile
            </a>

            <a href="parentdashboard.php" class="nav-link">
                <span>▤</span> Parent Dashboard
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="../auth/logout.php" class="sidebar-small-link">
                Log out
            </a>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <!-- Top Header -->
        <header class="top-header">

            <div class="mobile-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

            <div class="header-right">
                <span>Parent mode</span>
                <a href="home.php" class="switch-mode">
                    Switch mode
                </a>
                <span class="notification-icon">♧</span>
            </div>

        </header>


        <!-- Welcome Content -->
        <section class="welcome-section">

            <div class="breadcrumb">
                Home / Welcome
            </div>

            <div class="welcome-card">

                <div class="welcome-text">

                    <h1>Welcome, <?= htmlspecialchars($full_name) ?>!</h1>

                    <p>
                        Early screening helps identify developmental
                        needs earlier.
                    </p>

                    <a href="childprofile.php" class="create-profile-btn">

                        <?php
                        echo $child
                            ? "View Your Child Profile"
                            : "Create Your Child Profile";
                        ?>

                        <span>→</span>

                    </a>

                    <!-- Skip Button -->
                    <form method="POST" action="" style="margin-top: 15px;">

                        <button
                            type="submit"
                            name="skip"
                            value="1"
                            style="
                                background: transparent;
                                border: none;
                                color: #666;
                                font-size: 15px;
                                cursor: pointer;
                                text-decoration: underline;
                                padding: 8px 0;
                            "
                        >
                            Skip for now
                        </button>

                    </form>

                </div>


                <div class="welcome-image">

                    <img
                        src="../assets/images/welcome-child.png"
                        alt="Child illustration"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >

                    <div class="image-placeholder">
                        <span>🌼</span>
                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
