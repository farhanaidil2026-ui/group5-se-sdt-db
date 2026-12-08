
<?php

require_once __DIR__ . "/config/mail.php";

// Put the email address where you want to receive the test email
$recipientEmail = "limlining@graduate.utm.my";

$result = sendAessEmail(
    $recipientEmail,
    "AESS Test",
    "AESS Email Test",
    "
    <h2>Hello!</h2>
    <p>This is a test email from Autism Early Screening Support System.</p>
    <p>If you receive this email, Gmail SMTP is working successfully.</p>
    "
);

if ($result) {
    echo "SUCCESS! Email sent successfully.";
} else {
    echo "FAILED! Please check your Gmail SMTP configuration.";
}
