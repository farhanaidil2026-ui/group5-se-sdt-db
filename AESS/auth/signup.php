
<?php
session_start();
require_once "../config/db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: ../parent/dashboard.php");
    exit();
}

$error = "";
$full_name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";
    $privacy = isset($_POST['privacy']);

    if (
        empty($full_name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {
        $error = "Please complete all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";

    } elseif (!$privacy) {
        $error = "Please agree to the BPPOKU data privacy guidelines.";

    } else {

        $checkSql = "SELECT user_id FROM users WHERE email = :email";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->execute(['email' => $email]);

        if ($checkStmt->fetch()) {
            $error = "This email is already registered.";

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, email, password_hash)
                    VALUES (:full_name, :email, :password_hash)";

            $stmt = $conn->prepare($sql);

            $success = $stmt->execute([
                'full_name' => $full_name,
                'email' => $email,
                'password_hash' => $password_hash
            ]);

            if ($success) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | AESS</title>

    <link rel="stylesheet" href="../assets/signup.css">
</head>

<body class="signup-body">

    <div class="signup-container">

        <!-- Header -->
        <header class="signup-header">

            <div class="signup-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

        </header>

        <!-- Main Content -->
        <main class="signup-main">

            <!-- Left Introduction Area -->
            <section class="signup-visual">

                <div class="signup-shape signup-shape-pink"></div>
                <div class="signup-shape signup-shape-green"></div>

                <div class="signup-intro">
                    <h2>Create Your Account</h2>
                    <p>Join our early intervention community.</p>
                </div>

            </section>

            <!-- Right Form Area -->
            <section class="signup-form-section">

                <div class="signup-form-wrapper">

                    <h1>Create Your Account</h1>

                    <p class="signup-subtitle">
                        Join our early intervention community.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="signup-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">

                        <!-- Full Name -->
                        <div class="signup-input-group">

                            <span class="signup-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"></path>
                                </svg>
                            </span>

                            <input
                                type="text"
                                name="full_name"
                                placeholder="Full Name"
                                value="<?php echo htmlspecialchars($full_name); ?>"
                                autocomplete="name"
                                required
                            >

                        </div>

                        <!-- Email -->
                        <div class="signup-input-group">

                            <span class="signup-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                    <path d="M3 7l9 7 9-7"></path>
                                </svg>
                            </span>

                            <input
                                type="email"
                                name="email"
                                placeholder="Email"
                                value="<?php echo htmlspecialchars($email); ?>"
                                autocomplete="email"
                                required
                            >

                        </div>

                        <!-- Password -->
                        <div class="signup-input-group">

                            <span class="signup-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                </svg>
                            </span>

                            <div class="signup-password-wrapper">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="signup-toggle"
                                    onclick="toggleSignupPassword('password', 'eye-password')"
                                    aria-label="Show or hide password"
                                >
                                    <svg id="eye-password" viewBox="0 0 24 24">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>

                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="signup-input-group">

                            <span class="signup-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                </svg>
                            </span>

                            <div class="signup-password-wrapper">

                                <input
                                    type="password"
                                    id="confirm_password"
                                    name="confirm_password"
                                    placeholder="Confirmation Password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="signup-toggle"
                                    onclick="toggleSignupPassword('confirm_password', 'eye-confirm')"
                                    aria-label="Show or hide confirmation password"
                                >
                                    <svg id="eye-confirm" viewBox="0 0 24 24">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>

                            </div>
                        </div>

                        <!-- Privacy Agreement -->
                        <div class="signup-divider"></div>

                        <label class="signup-privacy">
                            <input
                                type="checkbox"
                                name="privacy"
                                value="1"
                                required
                            >

                            <span>
                                I agree to BPPOKU data privacy guidelines.
                            </span>
                        </label>

                        <!-- Submit -->
                        <button type="submit" class="signup-submit">
                            Sign Up &amp; Verify Email
                        </button>

                    </form>

                    <p class="signup-footer">
                        Already have an account?
                        <a href="login.php">Sign In</a>
                    </p>

                </div>

            </section>

        </main>

    </div>

    <script>
        function toggleSignupPassword(inputId, iconId) {

            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {

                input.type = "text";

                icon.innerHTML = `
                    <path d="M3 3l18 18"></path>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7s-1.2 2.4-3.1 4"></path>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"></path>
                `;

            } else {

                input.type = "password";

                icon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
            }
        }
    </script>

</body>
</html>
