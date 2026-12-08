
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../vendor/autoload.php";

function sendAessEmail($recipientEmail, $recipientName, $subject, $htmlBody)
{
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();

        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        $mail->Username = "limning0429@gmail.com";

        // Enter your NEW Google App Password locally.
        // Do not share it or upload it to GitHub.
        $mail->Password = "efcl efkt zhec goij";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = "UTF-8";

        $mail->setFrom(
            "limning0429@gmail.com",
            "efcl efkt zhec goij"
        );

        $mail->addAddress($recipientEmail, $recipientName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = strip_tags($htmlBody);

        $mail->send();

        return true;

    } catch (Exception $e) {

        error_log("AESS Mail Error: " . $mail->ErrorInfo);

        return false;
    }
}
