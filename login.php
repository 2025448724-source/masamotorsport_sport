<?php
require 'includes/config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']); $p = $_POST['password'];

    $s = $pdo->prepare('SELECT * FROM staff WHERE Username_staff=?'); $s->execute([$u]); $st = $s->fetch();
    if ($st && pw_ok($p, $st['Password_staff'])) {
        if (!is_hashed($st['Password_staff']))
            $pdo->prepare('UPDATE staff SET Password_staff=? WHERE Staff_id=?')->execute([password_hash($p, PASSWORD_DEFAULT), $st['Staff_id']]);
        session_regenerate_id(true);
        $_SESSION = ['role' => 'admin', 'id' => $st['Staff_id'], 'username' => $u];
        header('Location: admin/dashboard.php'); exit;
    }
    $s = $pdo->prepare('SELECT * FROM customer WHERE Username_customer=?'); $s->execute([$u]); $c = $s->fetch();
    if ($c && pw_ok($p, $c['Password_customer'])) {
        if (!is_hashed($c['Password_customer']))
            $pdo->prepare('UPDATE customer SET Password_customer=? WHERE Customer_id=?')->execute([password_hash($p, PASSWORD_DEFAULT), $c['Customer_id']]);
        session_regenerate_id(true);
        $_SESSION = ['role' => 'customer', 'id' => $c['Customer_id'], 'username' => $u];
        header('Location: customer/status.php'); exit;
    }
    $err = 'Invalid username or password.';
}
?><!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login | MasaMotor Sport</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="theme-login"><div class="login-box"><h1>🏍️ MASAMOTOR <span style="color:var(--accent)">SPORT</span></h1>
<?php if ($err) echo '<div class="msg err">' . h($err) . '</div>'; ?>
<form method="post"><div><label>Username</label><input name="username" required autofocus></div>
<div><label>Password</label><input type="password" name="password" required></div>
<button>Login</button></form>
<p style="text-align:center;font-size:13px">New customer? <a href="register.php" style="color:var(--accent2)">Register here</a></p></div></body></html>
