
<?php
session_start();
require_once "../config/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$success = "";
$error = "";

$child_name = "";
$birthday = "";
$mykad = "";
$favourite_item = "";
$communication_level = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $child_name = trim($_POST["child_name"] ?? "");
    $birthday = $_POST["birthday"] ?? "";
    $mykad = trim($_POST["mykad"] ?? "");
    $favourite_item = $_POST["favourite_item"] ?? "";
    $communication_level = $_POST["communication_level"] ?? "";

    $photo_path = null;

    // Validate required fields
    if (
        $child_name === "" ||
        $birthday === "" ||
        $favourite_item === "" ||
        $communication_level === ""
    ) {
        $error = "Please fill in all required fields.";

    } elseif (
        strtotime($birthday) === false ||
        strtotime($birthday) > time()
    ) {
        $error = "Please enter a valid date of birth.";

    } else {

        // Handle photo upload
        if (
            isset($_FILES["photo"]) &&
            $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
                $error = "Photo upload failed.";

            } elseif ($_FILES["photo"]["size"] > 5 * 1024 * 1024) {
                $error = "Photo must not exceed 5MB.";

            } else {

                $allowed_types = [
                    "image/jpeg",
                    "image/png",
                    "image/webp"
                ];

                $file_type = mime_content_type(
                    $_FILES["photo"]["tmp_name"]
                );

                if (!in_array($file_type, $allowed_types, true)) {
                    $error = "Only JPG, PNG and WEBP images are allowed.";

                } else {

                    $upload_dir = "../assets/uploads/";

                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $extensions = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    $extension = $extensions[$file_type];
                    $filename = bin2hex(random_bytes(16)) . "." . $extension;
                    $destination = $upload_dir . $filename;

                    if (
                        move_uploaded_file(
                            $_FILES["photo"]["tmp_name"],
                            $destination
                        )
                    ) {
                        $photo_path = "assets/uploads/" . $filename;

                    } else {
                        $error = "Unable to save the uploaded photo.";
                    }
                }
            }
        }

        // Save child profile
        if ($error === "") {

            try {

                $conn->beginTransaction();

                $stmt = $conn->prepare(
                    "INSERT INTO children
                    (
                        user_id,
                        child_name,
                        date_of_birth,
                        mykad,
                        photo,
                        favourite_item,
                        communication_level
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $_SESSION["user_id"],
                    $child_name,
                    $birthday,
                    $mykad !== "" ? $mykad : null,
                    $photo_path,
                    $favourite_item,
                    $communication_level
                ]);

                // Mark initial setup as completed
                $updateStmt = $conn->prepare(
                    "UPDATE users
                     SET profile_setup_completed = 1
                     WHERE user_id = ?"
                );

                $updateStmt->execute([
                    $_SESSION["user_id"]
                ]);

                $conn->commit();

                // Go to Parent Dashboard
                header("Location: parentdashboard.php");
                exit();

            } catch (PDOException $e) {

                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }

                $error = "Unable to save child profile. Please try again.";
            }
        }
    }
}

// Calculate age for display
$age = "";

if ($birthday !== "" && strtotime($birthday) !== false) {

    $birthDate = new DateTime($birthday);
    $today = new DateTime();

    $age = $today->diff($birthDate)->y;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Child Profile | AESS</title>

    <link rel="stylesheet" href="../assets/childprofile.css">
</head>

<body class="child-profile-page">

    <!-- TOP HEADER -->
    <header class="cp-header">

        <div class="cp-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </div>

        <div class="cp-header-right">
            <span>Parent mode</span>
            <a href="home.php">Switch mode</a>
            <a href="../auth/logout.php" title="Log out">↪</a>
        </div>

    </header>

    <div class="cp-layout">

        <!-- SIDEBAR -->
        <aside class="cp-sidebar">

            <p class="cp-sidebar-title">YOUR WORKSPACE</p>

            <a href="home.php" class="cp-nav-link">
                <span>⌂</span> Home
            </a>

            <a href="childprofile.php" class="cp-nav-link active">
                <span>♙</span> Child Profile
            </a>

            <a href="parentdashboard.php" class="cp-nav-link">
                <span>▤</span> Parent Dashboard
            </a>

            <div class="cp-sidebar-bottom">
                <a href="../auth/logout.php">Log out</a>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="cp-main">

            <div class="cp-breadcrumb">
                Home / Child Profile
            </div>

            <h1 class="cp-page-title">
                Let's build your child's profile!
            </h1>

            <?php if ($error !== ""): ?>
                <div class="cp-message cp-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                action=""
                enctype="multipart/form-data"
                class="cp-form"
            >

                <!-- PHOTO + CHILD INFORMATION -->
                <section class="cp-information-card">

                    <div class="cp-photo-column">

                        <label for="photo" class="cp-photo-upload">

                            <img
                                id="photo-preview"
                                src=""
                                alt="Child photo preview"
                                style="display:none;"
                            >

                            <span id="photo-placeholder">
                                <span class="cp-camera">▣</span>
                                <strong>＋ Add a photo</strong>
                            </span>

                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                accept="image/jpeg,image/png,image/webp"
                            >

                        </label>

                        <p class="cp-photo-hint">
                            Used to customize the Communication Board buttons.
                        </p>

                    </div>

                    <div class="cp-child-details">

                        <h2>About your child</h2>

                        <div class="cp-fields-grid">

                            <div class="cp-field">

                                <label for="child_name">
                                    What's their name?
                                </label>

                                <input
                                    type="text"
                                    id="child_name"
                                    name="child_name"
                                    placeholder="e.g. Aisyah"
                                    value="<?= htmlspecialchars($child_name) ?>"
                                    required
                                >

                            </div>

                            <div class="cp-field">

                                <label for="birthday">
                                    When is their birthday?
                                </label>

                                <input
                                    type="date"
                                    id="birthday"
                                    name="birthday"
                                    value="<?= htmlspecialchars($birthday) ?>"
                                    max="<?= date('Y-m-d') ?>"
                                    required
                                >

                            </div>

                            <div class="cp-field">

                                <label for="age">
                                    Age
                                </label>

                                <input
                                    type="text"
                                    id="age"
                                    value="<?= $age !== "" ? htmlspecialchars($age . " years old") : "Automatically calculated" ?>"
                                    readonly
                                >

                            </div>

                            <div class="cp-field">

                                <label for="mykad">
                                    MyKad
                                </label>

                                <input
                                    type="text"
                                    id="mykad"
                                    name="mykad"
                                    placeholder="e.g. 000000000000"
                                    value="<?= htmlspecialchars($mykad) ?>"
                                >

                            </div>

                        </div>

                    </div>

                </section>

                <!-- FAVOURITE ITEM -->
                <section class="cp-option-card">

                    <h2>What do they love? <span>*</span></h2>

                    <p class="cp-option-hint">
                        Choose only one
                    </p>

                    <div class="cp-choice-group">

                        <?php
                        $favourites = [
                            "Apple" => "🍎",
                            "Puzzle" => "🧩",
                            "Pets" => "🐾",
                            "Cars" => "🚗"
                        ];
                        ?>

                        <?php foreach ($favourites as $item => $emoji): ?>

                            <label class="cp-choice">

                                <input
                                    type="radio"
                                    name="favourite_item"
                                    value="<?= htmlspecialchars($item) ?>"
                                    <?= $favourite_item === $item ? "checked" : "" ?>
                                    required
                                >

                                <span>
                                    <?= $emoji ?> <?= htmlspecialchars($item) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <p class="cp-small-note">
                        * Used to customize the Communication Board buttons.
                    </p>

                </section>

                <!-- COMMUNICATION LEVEL -->
                <section class="cp-option-card">

                    <h2>Communication level <span>*</span></h2>

                    <p class="cp-option-hint">
                        Choose only one
                    </p>

                    <div class="cp-choice-group cp-communication-group">

                        <?php
                        $levels = [
                            "Non-verbal",
                            "Single Words",
                            "Short Phrases"
                        ];
                        ?>

                        <?php foreach ($levels as $level): ?>

                            <label class="cp-choice">

                                <input
                                    type="radio"
                                    name="communication_level"
                                    value="<?= htmlspecialchars($level) ?>"
                                    <?= $communication_level === $level ? "checked" : "" ?>
                                    required
                                >

                                <span>
                                    <?= htmlspecialchars($level) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </section>

                <!-- ACTION BUTTONS -->
                <div class="cp-actions">

                    <button
                        type="reset"
                        class="cp-save-button"
                        onclick="resetPhotoPreview()"
                    >
                        Clear
                    </button>

                    <button
                        type="submit"
                        class="cp-start-button"
                    >
                        Save Profile
                    </button>

                </div>

            </form>

        </main>

    </div>

    <script>

        // Preview uploaded photo
        const photoInput = document.getElementById("photo");
        const photoPreview = document.getElementById("photo-preview");
        const photoPlaceholder = document.getElementById("photo-placeholder");

        photoInput.addEventListener("change", function () {

            const file = this.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function (event) {
                    photoPreview.src = event.target.result;
                    photoPreview.style.display = "block";
                    photoPlaceholder.style.display = "none";
                };

                reader.readAsDataURL(file);
            }
        });

        function resetPhotoPreview() {
            photoPreview.src = "";
            photoPreview.style.display = "none";
            photoPlaceholder.style.display = "flex";
        }

        // Automatically calculate age from birthday
        const birthdayInput = document.getElementById("birthday");
        const ageInput = document.getElementById("age");

        birthdayInput.addEventListener("change", function () {

            if (!this.value) {
                ageInput.value = "Automatically calculated";
                return;
            }

            const birthDate = new Date(this.value + "T00:00:00");
            const today = new Date();

            let age = today.getFullYear() - birthDate.getFullYear();

            const monthDifference = today.getMonth() - birthDate.getMonth();

            if (
                monthDifference < 0 ||
                (
                    monthDifference === 0 &&
                    today.getDate() < birthDate.getDate()
                )
            ) {
                age--;
            }

            ageInput.value = age + " years old";
        });

    </script>

</body>
</html>
