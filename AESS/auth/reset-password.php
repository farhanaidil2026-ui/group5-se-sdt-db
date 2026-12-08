
<?php
require_once "../config/db.php";

$message = "";
$messageType = "error";

$token = trim($_GET["token"] ?? $_POST["token"] ?? "");

$validToken = false;
$resetRecord = null;

// ======================================
// 1. VERIFY RESET TOKEN
// ======================================

if ($token !== "") {

    $tokenHash = hash("sha256", $token);

    $stmt = $conn->prepare("
        SELECT id, user_id
        FROM password_resets
        WHERE token_hash = :token_hash
          AND used_at IS NULL
          AND expires_at > NOW()
        LIMIT 1
    ");

    $stmt->execute([
        "token_hash" => $tokenHash
    ]);

    $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);

    $validToken = (bool) $resetRecord;

    if (!$validToken) {
        $message = "This reset link is invalid or has expired. Please request a new one.";
    }

} else {

    $message = "Reset token is missing. Please use the link sent to your email.";

}


// ======================================
// 2. PROCESS PASSWORD RESET
// ======================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && $validToken) {

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($password === "" || $confirmPassword === "") {

        $message = "Please fill in both password fields.";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";

    } elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";

    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {

            $conn->beginTransaction();

            // Check token again before updating
            $checkToken = $conn->prepare("
                SELECT id, user_id
                FROM password_resets
                WHERE id = :id
                  AND used_at IS NULL
                  AND expires_at > NOW()
                LIMIT 1
                FOR UPDATE
            ");

            $checkToken->execute([
                "id" => $resetRecord["id"]
            ]);

            $currentToken = $checkToken->fetch(PDO::FETCH_ASSOC);

            if (!$currentToken) {

                throw new Exception("Reset token is invalid or expired.");

            }

            // Update user password
            $updateUser = $conn->prepare("
                UPDATE users
                SET password_hash = :password_hash
                WHERE user_id = :user_id
            ");

            $updateUser->execute([
                "password_hash" => $passwordHash,
                "user_id" => $currentToken["user_id"]
            ]);

            if ($updateUser->rowCount() !== 1) {
                throw new Exception("Unable to update user password.");
            }

            // Mark token as used
            $updateToken = $conn->prepare("
                UPDATE password_resets
                SET used_at = NOW()
                WHERE id = :id
            ");

            $updateToken->execute([
                "id" => $currentToken["id"]
            ]);

            $conn->commit();

            $message = "Your password has been reset successfully. You can now sign in.";
            $messageType = "success";

            // Hide password form after successful reset
            $validToken = false;

        } catch (Exception $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            error_log("AESS Reset Password Error: " . $e->getMessage());

            $message = "Unable to reset your password. Please try again.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password - AESS</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            width: 360px;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #383838;
        }

        p {
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            background: #383838;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #222;
        }

        .message {
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .error {
            background: #fff0ed;
            color: #a33;
        }

        .success {
            background: #e8f7e9;
            color: #287a35;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #383838;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>🔑 Reset Password</h2>

    <p>Enter your new password below.</p>

    <?php if ($message !== ""): ?>

        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <?php if ($validToken): ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="token"
                value="<?= htmlspecialchars($token) ?>"
            >

            <input
                type="password"
                name="password"
                placeholder="New Password"
                minlength="8"
                required
            >

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm New Password"
                minlength="8"
                required
            >

            <button type="submit">
                Reset Password
            </button>

        </form>

    <?php endif; ?>


    <a href="login.php">← Back to Sign In</a>

</div>

</body>
</html>
