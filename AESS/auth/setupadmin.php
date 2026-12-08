
<?php
require_once "../config/db.php";

// Change these before running this setup file.
$adminUsername = "admin";
$adminPassword = "123";

try {
    $check = $conn->query("SELECT COUNT(*) FROM admins");
    $adminCount = (int)$check->fetchColumn();

    if ($adminCount > 0) {
        exit("An admin account already exists. Delete this setup file.");
    }

    $passwordHash = password_hash($adminPassword, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO admins (username, password_hash)
        VALUES (?, ?)
    ");

    $stmt->execute([$adminUsername, $passwordHash]);

    echo "Admin account created successfully. Delete setup-admin.php now.";

} catch (PDOException $e) {
    exit("Unable to create admin account. Check your database setup.");
}
