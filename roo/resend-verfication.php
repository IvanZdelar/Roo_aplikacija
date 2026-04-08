<?php
session_start();
require_once 'db.php';
require_once 'auth_helpers.php';
require_once 'mail_helpers.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = normalize_email($_POST['mail'] ?? '');

    if ($email === '') {
        $error = 'Unesi e-poštu.';
    } else {
        $user = find_user_by_email($pdo, $email);

        if ($user && !(int)$user['is_verified']) {
            $token = create_verification_token($pdo, (int)$user['id']);
            send_verification_email($user['email'], $user['ime'], $token);
        }

        $message = 'Ako račun postoji i nije potvrđen, poslali smo novi verifikacijski link.';
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Roo - Nova verifikacija</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body style="padding:40px;">
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <form method="POST">
        <div class="field-group">
            <input type="email" id="mail" name="mail" placeholder=" ">
            <label for="mail">E-pošta</label>
        </div>
        <button type="submit" class="submit-btn">Pošalji ponovno</button>
    </form>

    <p class="switch-text"><a href="index.php">Natrag</a></p>
</body>
</html>