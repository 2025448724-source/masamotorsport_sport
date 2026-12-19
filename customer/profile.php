<?php
require '../includes/config.php'; require_role('customer');
$cid = (int)$_SESSION['id']; $msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_details'])) {
        $pdo->prepare('UPDATE customer SET Customer_name=?, Customer_phone=?, Customer_email=?, Address=? WHERE Customer_id=?')
            ->execute([trim($_POST['name']), trim($_POST['phone']), trim($_POST['email']), trim($_POST['address']), $cid]);
        $msg = 'Your details have been updated.';
    }
    if (isset($_POST['save_password'])) {
        $s = $pdo->prepare('SELECT Password_customer FROM customer WHERE Customer_id=?'); $s->execute([$cid]);
        if (!pw_ok($_POST['current'], $s->fetchColumn())) $err = 'Current password is incorrect.';
        elseif (strlen($_POST['new']) < 6) $err = 'New password must be at least 6 characters.';
        elseif ($_POST['new'] !== $_POST['confirm']) $err = 'New passwords do not match.';
        else {
            $pdo->prepare('UPDATE customer SET Password_customer=? WHERE Customer_id=?')->execute([password_hash($_POST['new'], PASSWORD_DEFAULT), $cid]);
            $msg = 'Password changed.';
        }
    }
}
$me = $pdo->prepare('SELECT * FROM customer WHERE Customer_id=?'); $me->execute([$cid]); $me = $me->fetch();

page_head('My Profile', 'customer', nav_customer());
echo '<h1>My Profile</h1>';
if ($msg) echo '<div class="msg">' . h($msg) . '</div>';
if ($err) echo '<div class="msg err">' . h($err) . '</div>';
echo '<form class="f" method="post">
  <div><label>Username</label><input value="' . h($me['Username_customer']) . '" readonly></div>
  <div><label>Full name</label><input name="name" value="' . h($me['Customer_name']) . '" required></div>
  <div><label>Phone</label><input name="phone" value="' . h($me['Customer_phone']) . '" required></div>
  <div><label>Email</label><input type="email" name="email" value="' . h($me['Customer_email']) . '" required></div>
  <div><label>Address</label><input name="address" value="' . h($me['Address']) . '" required></div>
  <div style="align-self:end"><button name="save_details">Save Changes</button></div></form>
<h2>Change Password</h2>
<form class="f" method="post">
  <div><label>Current password</label><input type="password" name="current" required></div>
  <div><label>New password</label><input type="password" name="new" required></div>
  <div><label>Confirm new password</label><input type="password" name="confirm" required></div>
  <div style="align-self:end"><button name="save_password">Change Password</button></div></form>';
page_foot();
