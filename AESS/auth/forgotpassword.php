
<?php

// Use Malaysia timezone (UTC+8)
date_default_timezone_set("Asia/Kuala_Lumpur");

session_start();

require_once "../config/db.php";
require_once "../config/mail.php";

$error = "";
$success = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? "");

    if (empty($email)) {
        $error = "Please enter your email address.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } else {

        $sql = "SELECT user_id, full_name FROM users WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            try {

                // Generate secure random token
                $token = bin2hex(random_bytes(32));

                // Hash token before storing in database
                $tokenHash = hash("sha256", $token);

                // Token expires after 1 hour (Malaysia time)
                $expiresAt = date("Y-m-d H:i:s", time() + 3600);

                // Delete previous reset requests for this user
                $deleteSql = "
                    DELETE FROM password_resets
                    WHERE user_id = :user_id
                ";

                $deleteStmt = $conn->prepare($deleteSql);
                $deleteStmt->execute([
                    "user_id" => $user["user_id"]
                ]);

                // Save new reset token
                $insertSql = "
                    INSERT INTO password_resets
                    (user_id, token_hash, expires_at)
                    VALUES
                    (:user_id, :token_hash, :expires_at)
                ";

                $insertStmt = $conn->prepare($insertSql);

                $insertStmt->execute([
                    "user_id" => $user["user_id"],
                    "token_hash" => $tokenHash,
                    "expires_at" => $expiresAt
                ]);

                // Reset password link
                $resetLink = "http://localhost/AESS/auth/reset-password.php?token=" . urlencode($token);

                // Email subject
                $subject = "AESS - Password Reset Request";

                // Email content
                $htmlBody = "
                    <h2>Password Reset Request</h2>

                    <p>Hello " . htmlspecialchars($user["full_name"]) . ",</p>

                    <p>We received a request to reset your AESS account password.</p>

                    <p>Click the link below to reset your password:</p>

                    <p>
                        <a href='" . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . "'
                           style='background-color:#527c9d;
                                  color:white;
                                  padding:12px 20px;
                                  text-decoration:none;
                                  border-radius:6px;
                                  display:inline-block;'>
                            Reset Password
                        </a>
                    </p>

                    <p>This link will expire in 1 hour.</p>

                    <p>If you did not request a password reset, please ignore this email.</p>

                    <p>Regards,<br>AESS Support System</p>
                ";

                // Send reset email
                $mailSent = sendAessEmail(
                    $email,
                    $user["full_name"],
                    $subject,
                    $htmlBody
                );

                if ($mailSent) {

                    $success = "A password reset link has been sent to your email address.";

                } else {

                    // Remove token if email sending fails
                    $removeSql = "
                        DELETE FROM password_resets
                        WHERE token_hash = :token_hash
                    ";

                    $removeStmt = $conn->prepare($removeSql);
                    $removeStmt->execute([
                        "token_hash" => $tokenHash
                    ]);

                    $error = "Unable to send the reset email. Please try again later.";
                }

            } catch (Throwable $e) {

                error_log("AESS Password Reset Error: " . $e->getMessage());

                $error = "Something went wrong. Please try again later.";
            }

        } else {

            $error = "No account found with this email address.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | AESS</title>

    <link rel="stylesheet" href="../assets/forgot.css">
</head>

<body class="forgot-page">

    <div class="forgot-container">

        <!-- Header -->
        <header class="forgot-header">
            <div class="forgot-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>
        </header>

        <!-- Main Content -->
        <main class="forgot-main">

            <!-- Left Information -->
            <section class="forgot-info">

                <h1>🔑 Reset Password</h1>

                <p>
                    Enter your registered email and we'll send you an email to
                    reset your password.
                </p>

            </section>

            <!-- Right Form -->
            <section class="forgot-form-section">

                <form method="POST" action="" class="forgot-form">

                    <?php if (!empty($error)): ?>
                        <div class="forgot-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="forgot-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <div class="forgot-input-group">

                        <span class="forgot-email-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="1"></rect>
                                <path d="M3 7l9 7 9-7"></path>
                            </svg>
                        </span>

                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            value="<?php echo htmlspecialchars($email); ?>"
                            required
                        >

                    </div>

                    <button type="submit" class="forgot-submit">
                        Send Reset Link
                    </button>

                </form>

            </section>

            <!-- Back Link -->
            <a href="login.php" class="forgot-back">
                ← Back to Sign In
            </a>

        </main>

    </div>

</body>
</html>
