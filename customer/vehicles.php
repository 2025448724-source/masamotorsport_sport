<?php
require '../includes/config.php'; require_role('customer');
$cid = (int)$_SESSION['id']; $msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [strtoupper(trim($_POST['plat'])), trim($_POST['brand']), trim($_POST['model'])];
    if (!empty($_POST['id'])) {   // edit: only if the bike belongs to this customer
        $pdo->prepare('UPDATE vehicle SET Plat_No=?, Brand=?, Model=? WHERE Vechicle_id=? AND Customer_id=?')->execute([...$d, $_POST['id'], $cid]);
        $msg = 'Motorcycle updated.';
    } else {
        $pdo->prepare('INSERT INTO vehicle (Customer_id, Plat_No, Brand, Model) VALUES (?,?,?,?)')->execute([$cid, ...$d]);
        $msg = 'Motorcycle added.';
    }
}
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM vehicle WHERE Vechicle_id=? AND Customer_id=?'); $s->execute([$_GET['edit'], $cid]); $edit = $s->fetch();
}

page_head('My Motorcycles', 'customer', nav_customer());
echo '<h1>My Motorcycles</h1>';
if ($msg) echo '<div class="msg">' . h($msg) . '</div>';
echo '<div class="wrap"><table><tr><th>Plate No</th><th>Brand</th><th>Model</th><th></th></tr>';
$s = $pdo->prepare('SELECT * FROM vehicle WHERE Customer_id=? ORDER BY Vechicle_id DESC'); $s->execute([$cid]);
$rows = $s->fetchAll();
if (!$rows) echo '<tr><td colspan="4">No motorcycles added yet.</td></tr>';
foreach ($rows as $r) echo '<tr><td>' . h($r['Plat_No']) . '</td><td>' . h($r['Brand']) . '</td><td>' . h($r['Model']) . '</td><td><a class="btn" href="?edit=' . $r['Vechicle_id'] . '">Edit</a></td></tr>';
echo '</table></div><h2>' . ($edit ? 'Edit Motorcycle' : 'Add a Motorcycle') . '</h2>
<p class="hint">Add the motorcycle you want the workshop to service. The workshop will then create the service job for it.</p>
<form class="f" method="post"><input type="hidden" name="id" value="' . h($edit['Vechicle_id'] ?? '') . '">
  <div><label>Plate No</label><input name="plat" value="' . h($edit['Plat_No'] ?? '') . '" required></div>
  <div><label>Brand</label><input name="brand" value="' . h($edit['Brand'] ?? '') . '" required></div>
  <div><label>Model</label><input name="model" value="' . h($edit['Model'] ?? '') . '" required></div>
  <div style="align-self:end"><button>' . ($edit ? 'Update' : '+ Add Motorcycle') . '</button> ' . ($edit ? '<a class="btn del" href="vehicles.php">Cancel</a>' : '') . '</div></form>';
page_foot();
