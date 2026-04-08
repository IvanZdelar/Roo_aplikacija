<?php
session_start();
require_once 'db.php';
require_once 'auth_helpers.php';

if (!isset($_SESSION['user_id']) && !try_remember_login($pdo)) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roo - Dashboard</title>
    <link rel="stylesheet" href="css/main.css" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/x-icon" href="media/svg/LOGO.svg">
</head>
<body style="padding:40px;">
    <h1>Pozdrav, <?= htmlspecialchars($_SESSION['user_name'] ?? 'korisniče') ?>!</h1>
    <p>Uspješno si prijavljen na dashboard.</p>
    <p><a href="kviz.php">Idi na kviz</a></p>
    <p><a href="logout.php">Odjava</a></p>
    <script src="js/main.js"></script>
</body>
</html>