<?php
require_once __DIR__ . '/auth_core.php';

if (isset($_REQUEST['action']) && $_REQUEST['action'] === 'login' && isset($_REQUEST['key'], $_REQUEST['hwid'])) {
    header('Content-Type: text/plain; charset=utf-8');
    echo check_login($_REQUEST['key'], $_REQUEST['hwid']);
    exit;
}

$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['key'], $_POST['hwid'])) {
    $result = check_login($_POST['key'], $_POST['hwid']);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Header1337</h1>
    <p class="sub">Key Login</p>
    <?php if ($result !== ''): ?>
        <p class="msg">Sonuç: <?php echo htmlspecialchars($result, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <form method="post" action="">
        <table class="box">
            <tr><th>Key</th><td><input type="text" name="key" size="40"></td></tr>
            <tr><th>HWID</th><td><input type="text" name="hwid" size="40"></td></tr>
            <tr><td colspan="2"><button type="submit">Gönder</button></td></tr>
        </table>
    </form>
</div>
</body>
</html>
