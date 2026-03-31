<?php
require_once __DIR__ . '/config.php';

function db() {
    global $db_host, $db_user, $db_pass, $db_name;
    static $mysqli = null;
    if ($mysqli === null) {
        $mysqli = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
        if (!$mysqli) {
            exit('Veritabani baglantisi yok');
        }
        mysqli_set_charset($mysqli, 'utf8mb4');
    }
    return $mysqli;
}

function load_keys() {
    $db = db();
    $res = mysqli_query($db, 'SELECT id, license_key, hwid, expires FROM licenses ORDER BY id');
    if (!$res) {
        return [];
    }
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = [
            'id' => (int)$r['id'],
            'key' => $r['license_key'],
            'hwid' => $r['hwid'],
            'expires' => (int)$r['expires'],
        ];
    }
    return $rows;
}

function find_key_row(&$keys, $key) {
    foreach ($keys as $i => $row) {
        if (isset($row['key']) && $row['key'] === $key) {
            return $i;
        }
    }
    return -1;
}

function check_login($key, $hwid) {
    $key = trim($key);
    $hwid = trim($hwid);
    if ($key === '' || $hwid === '') {
        return 'invalid_key';
    }
    $db = db();
    $stmt = mysqli_prepare($db, 'SELECT id, hwid, expires FROM licenses WHERE license_key = ? LIMIT 1');
    if (!$stmt) {
        return 'invalid_key';
    }
    mysqli_stmt_bind_param($stmt, 's', $key);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    if (!$row) {
        return 'invalid_key';
    }
    if (time() > (int)$row['expires']) {
        return 'expired';
    }
    $stored = (string)$row['hwid'];
    if ($stored === '') {
        $id = (int)$row['id'];
        $u = mysqli_prepare($db, 'UPDATE licenses SET hwid = ? WHERE id = ? AND hwid = \'\'');
        if ($u) {
            mysqli_stmt_bind_param($u, 'si', $hwid, $id);
            mysqli_stmt_execute($u);
            mysqli_stmt_close($u);
        }
        return 'ok';
    }
    if ($stored !== $hwid) {
        return 'wrong_hwid';
    }
    return 'ok';
}
