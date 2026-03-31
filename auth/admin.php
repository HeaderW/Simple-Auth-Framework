<?php
session_start();
require_once __DIR__ . '/auth_core.php';
require_once __DIR__ . '/config.php';

$error = '';
if (isset($_POST['logout'])) {
    unset($_SESSION['admin_ok']);
    header('Location: admin.php');
    exit;
}
if (isset($_POST['login_pass'])) {
    if ($_POST['login_pass'] === $admin_password) {
        $_SESSION['admin_ok'] = 1;
    } else {
        $error = 'Hatalı şifre';
    }
}

if (empty($_SESSION['admin_ok'])) {
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Header1337</h1>
    <p class="sub">Admin</p>
    <?php if ($error !== ''): ?><p class="msg"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
    <form method="post" action="">
        <table class="box">
            <tr><th>Şifre</th><td><input type="password" name="login_pass" size="30"></td></tr>
            <tr><td colspan="2"><button type="submit">Giriş</button></td></tr>
        </table>
    </form>
</div>
</body>
</html>
    <?php
    exit;
}

if (isset($_POST['add_key'])) {
    $nk = trim($_POST['new_key'] ?? '');
    $days = (int)($_POST['days'] ?? 30);
    if ($days < 1) {
        $days = 1;
    }
    if ($nk !== '') {
        $keys = load_keys();
        if (find_key_row($keys, $nk) >= 0) {
            $error = 'Key zaten var';
        } else {
            $db = db();
            $exp = time() + $days * 86400;
            $empty = '';
            $stmt = mysqli_prepare($db, 'INSERT INTO licenses (license_key, hwid, expires) VALUES (?, ?, ?)');
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssi', $nk, $empty, $exp);
                if (!mysqli_stmt_execute($stmt)) {
                    $error = 'Kayit hatasi';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $db = db();
    $stmt = mysqli_prepare($db, 'DELETE FROM licenses WHERE id = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['reset_id'])) {
    $id = (int)$_POST['reset_id'];
    $db = db();
    $empty = '';
    $stmt = mysqli_prepare($db, 'UPDATE licenses SET hwid = ? WHERE id = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'si', $empty, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

$keys = load_keys();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Key List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Header1337</h1>
    <p class="sub">Key List</p>
    <?php if ($error !== ''): ?><p class="msg"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>

    <p class="sub">Add New</p>
    <form method="post" action="">
        <table class="box">
            <tr><th>Key</th><td><input type="text" name="new_key" size="36"></td></tr>
            <tr><th>Gün</th><td><input type="number" class="num" name="days" value="30" min="1"></td></tr>
            <tr><td colspan="2"><button type="submit" name="add_key" value="1">Ekle</button></td></tr>
        </table>
    </form>

    <p class="sub">System Status</p>
    <table class="box">
        <tr>
            <th>ID</th>
            <th>Key</th>
            <th>HWID</th>
            <th>Expiry</th>
            <th>Action</th>
        </tr>
        <?php foreach ($keys as $r): ?>
        <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['key'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($r['hwid'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo date('Y-m-d', (int)$r['expires']); ?></td>
            <td>
                <form method="post" action="" style="display:inline" onsubmit="return confirm('Silinsin mi?');">
                    <input type="hidden" name="delete_id" value="<?php echo (int)$r['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
                <form method="post" action="" style="display:inline">
                    <input type="hidden" name="reset_id" value="<?php echo (int)$r['id']; ?>">
                    <button type="submit">Reset HWID</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <form method="post" action="">
        <button type="submit" name="logout" value="1">Çıkış</button>
    </form>
    <p><a href="index.php">index.php</a></p>
</div>
</body>
</html>
