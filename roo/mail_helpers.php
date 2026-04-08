<?php
require_once __DIR__ . '/config.php';

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_smtp_mail(string $toEmail, string $toName, string $subject, string $htmlBody, string $plainBody = ''): bool
{
    $phpmailer = new PHPMailer(true);

    try {
        $phpmailer->isSMTP();
        $phpmailer->Host = MAIL_HOST;
        $phpmailer->SMTPAuth = true;
        $phpmailer->Port = MAIL_PORT;
        $phpmailer->Username = MAIL_USERNAME;
        $phpmailer->Password = MAIL_PASSWORD;
        $phpmailer->SMTPSecure = MAIL_ENCRYPTION;
        $phpmailer->CharSet = 'UTF-8';

        $phpmailer->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
        $phpmailer->addAddress($toEmail, $toName);

        $phpmailer->isHTML(true);
        $phpmailer->Subject = $subject;
        $phpmailer->Body = $htmlBody;
        $phpmailer->AltBody = $plainBody !== '' ? $plainBody : strip_tags($htmlBody);

        return $phpmailer->send();
    } catch (Exception $e) {
        echo 'Mailer Error: ' . $phpmailer->ErrorInfo;
        return false;
    }
}

function send_verification_email(string $email, string $name, string $token): bool
{
    $verifyUrl = APP_URL . '/verify.php?token=' . urlencode($token);

    $subject = 'Potvrdi svoj Roo račun';

    $html = "
        <h2>Pozdrav, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "!</h2>
        <p>Klikni na link ispod da potvrdiš svoj račun:</p>
        <p><a href=\"{$verifyUrl}\">Potvrdi račun</a></p>
        <p>Ako gumb ne radi, kopiraj ovaj link:</p>
        <p>{$verifyUrl}</p>
        <p>Link vrijedi 24 sata.</p>
    ";

    $plain = "Pozdrav, {$name}!\n\nPotvrdi račun ovdje:\n{$verifyUrl}\n\nLink vrijedi 24 sata.";

    return send_smtp_mail($email, $name, $subject, $html, $plain);
}

function send_reset_email(string $email, string $name, string $token): bool
{
    $resetUrl = APP_URL . '/reset-password.php?token=' . urlencode($token);

    $subject = 'Roo - Reset lozinke';

    $html = "
        <h2>Pozdrav, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "!</h2>
        <p>Klikni na link ispod za promjenu lozinke:</p>
        <p><a href=\"{$resetUrl}\">Resetiraj lozinku</a></p>
        <p>Ako gumb ne radi, kopiraj ovaj link:</p>
        <p>{$resetUrl}</p>
        <p>Link vrijedi 1 sat.</p>
    ";

    $plain = "Pozdrav, {$name}!\n\nReset lozinke ovdje:\n{$resetUrl}\n\nLink vrijedi 1 sat.";

    return send_smtp_mail($email, $name, $subject, $html, $plain);
}