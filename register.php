<?php
require 'includes/config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    if (username_taken($pdo, $u)) $err = 'That username is already taken.';
    elseif (strlen($_POST['password']) < 6) $err = 'Password must be at least 6 characters.';
    else {
        $pdo->prepare('INSERT INTO customer (Customer_name,Customer_phone,Customer_email,Address,Username_customer,Password_customer) VALUES (?,?,?,?,?,?)')
            ->execute([trim($_POST['name']), trim($_POST['phone']), trim($_POST['email']), trim($_POST['address']), $u, password_hash($_POST['password'], PASSWORD_DEFAULT)]);
        header('Location: login.php'); exit;
    }
}
?><!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register | MasaMotor Sport</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="theme-login"><div class="login-box"><h1>Customer Registration</h1>
<?php if ($err) echo '<div class="msg err">' . h($err) . '</div>'; ?>
<form method="post">
<div><label>Full name</label><input name="name" required></div>
<div><label>Phone</label><input name="phone" required></div>
<div><label>Email</label><input type="email" name="email" required></div>
<div><label>Address</label><input name="address" required></div>
<div><label>Username</label><input name="username" required></div>
<div><label>Password</label><input type="password" name="password" required></div>
<button>Create account</button></form>
<p style="text-align:center;font-size:13px"><a href="login.php" style="color:var(--accent2)">Back to login</a></p></div></body></html>
