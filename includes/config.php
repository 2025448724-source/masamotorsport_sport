<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=masamotor_sport;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
require __DIR__ . '/tables.php';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function require_role($role) {
    if (($_SESSION['role'] ?? '') !== $role) { header('Location: ../login.php'); exit; }
}

function is_hashed($s) { return strncmp((string)$s, '$2y$', 4) === 0; }

// Accepts hashed passwords, and plain-text ones typed directly in phpMyAdmin.
function pw_ok($input, $stored) {
    return is_hashed($stored) ? password_verify($input, $stored) : hash_equals((string)$stored, (string)$input);
}

// Is this username already used by any staff or customer?
function username_taken($pdo, $u, $table = null, $id = null) {
    foreach ([['staff', 'Username_staff', 'Staff_id'], ['customer', 'Username_customer', 'Customer_id']] as [$t, $c, $k]) {
        $sql = "SELECT 1 FROM `$t` WHERE `$c`=?"; $p = [$u];
        if ($t === $table && $id !== null && $id !== '') { $sql .= " AND `$k`<>?"; $p[] = $id; }
        $s = $pdo->prepare($sql); $s->execute($p);
        if ($s->fetch()) return true;
    }
    return false;
}

function nav_admin() {
    global $TABLES;
    $n = ['dashboard.php' => 'Dashboard'];
    foreach ($TABLES as $k => $d) $n["manage.php?t=$k"] = $d['label'];
    return $n;
}
function nav_customer() {
    return ['status.php' => 'Vehicle Status', 'vehicles.php' => 'My Motorcycles', 'profile.php' => 'My Profile'];
}

function page_head($title, $theme, $nav) {
    $cur = basename($_SERVER['SCRIPT_NAME']) . (isset($_GET['t']) ? '?t=' . $_GET['t'] : '');
    $css = '../assets/style.css?v=' . filemtime(__DIR__ . '/../assets/style.css');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>' . h($title) . ' | MasaMotor Sport</title><link rel="stylesheet" href="' . $css . '"></head>
    <body class="theme-' . $theme . '"><div class="layout"><aside>
    <div class="brand">🏍️ MASAMOTOR <span>SPORT</span></div>
    <div class="role">' . ($theme === 'admin' ? 'ADMIN PANEL' : 'CUSTOMER PORTAL') . '</div><nav>';
    foreach ($nav as $url => $label) echo '<a href="' . $url . '"' . ($url === $cur ? ' class="active"' : '') . '>' . h($label) . '</a>';
    echo '</nav><a href="../logout.php" class="out">Logout (' . h($_SESSION['username']) . ')</a></aside>
    <div class="content"><main>';
}
function page_foot() { echo '</main><footer>© MasaMotor Sport</footer></div></div></body></html>'; }

function badge($s) { return '<span class="badge ' . h(str_replace(' ', '', $s)) . '">' . h($s) . '</span>'; }
