<?php

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/vendor/autoload.php';

function sendTwoFactorMail(string $toEmail, string $toName, string $kod, int $expiryMinutes = 5): bool
{
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug  = SMTP::DEBUG_OFF; // Fejlesztéskor: SMTP::DEBUG_SERVER
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tihanyil724@gmail.com';
        $mail->Password   = 'faes qyeg duuc khxh';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Recipients
        $mail->setFrom('tihanyil724@gmail.com', 'Biztonsági ellenőrzés');
        $mail->addAddress($toEmail, $toName);

        // Content
        $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
        $safeKod  = htmlspecialchars($kod, ENT_QUOTES, 'UTF-8');

        $mail->isHTML(true);
        $mail->Subject = 'Kétfaktoros belépési kód';
        $mail->Body    = "Szia {$safeName}!<br>A kétfaktoros belépési kódod: <b>{$safeKod}</b><br>{$expiryMinutes} percig érvényes.";
        $mail->AltBody = "Szia {$toName}! A kétfaktoros belépési kódod: {$kod} ({$expiryMinutes} percig érvényes).";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

// Kompatibilitási alias, ha bárhol a régebbi néven hívnák
function sendTwoFactorCodeEmail(
    string $recipientEmail,
    string $recipientName,
    string $code,
    int $expiryMinutes = 5
): bool {
    return sendTwoFactorMail($recipientEmail, $recipientName, $code, $expiryMinutes);
}
