
<?php
session_start();
require_once "../config/db.php";

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../parent/dashboard.php");
    exit();
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if (empty($email) || empty($password)) {
        $error = "Please enter your email and password.";
    } else {

        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];

            header("Location: ../parent/dashboard.php");
            exit();

        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | AESS</title>

    <link rel="stylesheet" href="../assets/login.css">
</head>

<body class="login-body">

    <div class="login-container">

        <!-- Header -->
        <header class="login-header">

            <div class="login-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

            <a href="../index.php" class="login-back">
                ← Back
            </a>

        </header>

        <!-- Main Content -->
        <main class="login-main">

            <!-- Left: Branding and Logo -->
            <section class="login-visual">

                <div class="shape shape-pink"></div>
                <div class="shape shape-green"></div>

                <div class="login-visual-content">

                    <h2>
                        AUTISM EARLY SCREENING<br>
                        SUPPORT SYSTEM
                    </h2>

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSXes1COcO7JF7yk8_mCONl3_OJLOI-vACFFVlOzWJjYQ&s=10"
                        alt="Autism Awareness Day"
                        class="autism-logo"
                    >

                </div>

            </section>

            <!-- Right: Login Form -->
            <section class="login-form-section">

                <div class="login-form-wrapper">

                    <h1>Sign In</h1>

                    <?php if (!empty($error)): ?>
                        <div class="login-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">

                        <!-- Email -->
                        <div class="login-input-group">

                            <span class="input-icon" aria-hidden="true">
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
                        <div class="login-input-group">

                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    <circle cx="12" cy="15" r="1"></circle>
                                    <path d="M12 16v2"></path>
                                </svg>
                            </span>

                            <div class="password-wrapper">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    onclick="togglePassword()"
                                    aria-label="Show or hide password"
                                >
                                    <svg id="eye-icon" viewBox="0 0 24 24">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>

                            </div>

                        </div>

                        <!-- Forgot Password -->
                        <div class="login-forgot">
                            <a href="forgotpassword.php">
                                Forgot password?
                            </a>
                        </div>

                        <!-- Sign In -->
                        <button type="submit" class="login-submit">
                            Sign In
                        </button>

                    </form>

                    <p class="login-register">
                        Don't have an account?
                        <a href="signup.php">Sign Up</a>
                    </p>

                </div>

            </section>

        </main>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eye-icon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";

                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"></path>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.1 3.9"></path>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"></path>
                `;
            } else {
                passwordInput.type = "password";

                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
            }
        }
    </script>

</body>
</html>
