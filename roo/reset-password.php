<?php
session_start();
require_once 'db.php';
require_once 'auth_helpers.php';

$error = '';
$success = '';
$token = $_GET['token'] ?? ($_POST['token'] ?? '');

$user = $token ? validate_reset_token($pdo, $token) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lozinka = $_POST['lozinka'] ?? '';
    $potvrda = $_POST['potvrda'] ?? '';

    if (!$user) {
        $error = 'Reset link nije valjan ili je istekao.';
    } elseif ($lozinka === '' || $potvrda === '') {
        $error = 'Unesi novu lozinku i potvrdu.';
    } elseif (strlen($lozinka) < 8) {
        $error = 'Lozinka mora imati barem 8 znakova.';
    } elseif ($lozinka !== $potvrda) {
        $error = 'Lozinke se ne podudaraju.';
    } else {
        complete_password_reset($pdo, (int)$user['id'], $lozinka);
        $success = 'Lozinka je promijenjena. Sada se možeš prijaviti.';
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Roo - Reset lozinke</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body style="padding:40px;">
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <div class="field-group">
            <input type="password" id="lozinka" name="lozinka" placeholder=" ">
            <label for="lozinka">Nova lozinka</label>
        </div>

        <div class="field-group">
            <input type="password" id="potvrda" name="potvrda" placeholder=" ">
            <label for="potvrda">Potvrda lozinke</label>
        </div>

        <button type="submit" class="submit-btn">Spremi novu lozinku</button>
    </form>
    <?php endif; ?>

    <p class="switch-text"><a href="index.php">Natrag</a></p>
</body>
</html>