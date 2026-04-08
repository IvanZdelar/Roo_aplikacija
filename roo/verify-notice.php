<?php
session_start();

if (empty($_SESSION['pending_verification_email'])) {
    header('Location: index.php');
    exit;
}

$email = $_SESSION['pending_verification_email'];
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roo - Potvrdi e-poštu</title>
    <link rel="stylesheet" href="css/main.css" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width:700px; padding-top:80px;">
        <div class="alert alert-success">
            <h2 style="margin-bottom: 15px;">Još samo jedan korak ✉️</h2>
            <p>Poslali smo verifikacijski link na:</p>
            <p><strong><?= htmlspecialchars($email) ?></strong></p>
            <p>Provjeri svoju e-poštu i klikni na link za potvrdu računa.</p>
            <p>Nakon potvrde ćemo te automatski prijaviti i preusmjeriti na kviz.</p>
        </div>

        <p class="switch-text">
            <a href="resend-verification.php">Pošalji ponovno verifikaciju</a><br>
            <a href="index.php">Povratak na prijavu</a>
        </p>
    </div>
</body>
</html>