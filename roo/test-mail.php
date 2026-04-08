<?php
require_once 'mail_helpers.php';

$sent = send_smtp_mail(
    'test@example.com',
    'Test User',
    'Roo test email',
    '<h1>Radi!</h1><p>Mailtrap + PHPMailer radi.</p>',
    'Mailtrap + PHPMailer radi.'
);

echo $sent ? 'Mail sent successfully.' : 'Mail failed.';