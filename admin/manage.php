<?php
require '../includes/config.php'; require_role('admin');
$t = $_GET['t'] ?? 'customer';
if (!isset($TABLES[$t])) die('Unknown table');
$def = $TABLES[$t]; $pk = $def['pk']; $cols = $def['cols']; $msg = ''; $err = '';

// Dropdown options for foreign-key columns
$lk = [];
foreach ($cols as $c => $d) if ($d['type'] === 'fk')
    $lk[$c] = $pdo->query("SELECT `{$d['key']}` AS k, {$d['label']} AS l FROM `{$d['table']}` ORDER BY l")->fetchAll(PDO::FETCH_KEY_PAIR);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? ''; $names = []; $vals = [];
    foreach ($cols as $c => $d) {
        $v = trim($_POST[$c] ?? '');
        if ($d['type'] === 'password') {
            if ($v === '') { if ($id === '') $err = 'Password is required for a new record.'; continue; }
            $v = password_hash($v, PASSWORD_DEFAULT);
        } else {
            if ($v === '') $v = null;
            elseif ($d['type'] === 'datetime-local') $v = str_replace('T', ' ', $v);
            if ($v !== null && strncmp($c, 'Username_', 9) === 0 && username_taken($pdo, $v, $t, $id)) $err = 'Username "' . $v . '" is already taken.';
        }
        $names[] = $c; $vals[] = $v;
    }
    if (!$err) {
        if ($id !== '') {
            $pdo->prepare("UPDATE `$t` SET " . implode(',', array_map(fn($c) => "`$c`=?", $names)) . " WHERE `$pk`=?")->execute([...$vals, $id]);
            $msg = 'Record updated.';
        } else {
            $pdo->prepare("INSERT INTO `$t` (`" . implode('`,`', $names) . "`) VALUES (" . implode(',', array_fill(0, count($names), '?')) . ")")->execute($vals);
            $msg = 'Record added.';
        }
    }
}
if (isset($_GET['del'])) {
    try { $pdo->prepare("DELETE FROM `$t` WHERE `$pk`=?")->execute([$_GET['del']]); $msg = 'Record deleted.'; }
    catch (PDOException $e) { $err = 'Cannot delete: this record is used by another table.'; }
}
$edit = null;
if (isset($_GET['edit'])) { $s = $pdo->prepare("SELECT * FROM `$t` WHERE `$pk`=?"); $s->execute([$_GET['edit']]); $edit = $s->fetch(); }
if ($err && $_SERVER['REQUEST_METHOD'] === 'POST') $edit = $_POST + [$pk => $_POST['id'] ?? ''];

page_head($def['label'], 'admin', nav_admin());
echo '<h1>' . h($def['label']) . '</h1>';
if ($msg) echo '<div class="msg">' . h($msg) . '</div>';
if ($err) echo '<div class="msg err">' . h($err) . '</div>';

echo '<form class="f" method="post"><input type="hidden" name="id" value="' . h($edit[$pk] ?? '') . '">';
foreach ($cols as $c => $d) {
    $v = $edit[$c] ?? '';
    echo '<div><label>' . h(str_replace('_', ' ', $c)) . '</label>';
    if ($d['type'] === 'fk') {
        echo '<select name="' . $c . '"><option value="">-- select --</option>';
        foreach ($lk[$c] as $k => $l) echo '<option value="' . h($k) . '"' . ((string)$v === (string)$k ? ' selected' : '') . '>' . h($l) . '</option>';
        echo '</select>';
    } elseif ($d['type'] === 'status') {
        echo '<select name="' . $c . '">';
        foreach ($STATUS as $o) echo '<option' . ($v === $o ? ' selected' : '') . '>' . $o . '</option>';
        echo '</select>';
    } elseif ($d['type'] === 'password') {
        echo '<input type="password" name="' . $c . '" autocomplete="new-password" placeholder="' . ($edit ? 'Leave blank to keep current' : '') . '">';
    } else {
        echo '<input type="' . $d['type'] . '" name="' . $c . '" value="' . h(str_replace(' ', 'T', $v)) . '">';
    }
    echo '</div>';
}
echo '<div style="align-self:end"><button>' . ($edit ? 'Update' : 'Add') . '</button> ' . ($edit ? '<a class="btn del" href="manage.php?t=' . $t . '">Cancel</a>' : '') . '</div></form>';

echo '<div class="wrap"><table><tr><th>ID</th>';
foreach ($cols as $c => $d) echo '<th>' . h(str_replace('_', ' ', $c)) . '</th>';
echo '<th>Actions</th></tr>';
foreach ($pdo->query("SELECT * FROM `$t` ORDER BY `$pk` DESC") as $r) {
    echo '<tr><td>' . $r[$pk] . '</td>';
    foreach ($cols as $c => $d) {
        if ($d['type'] === 'password') echo '<td>••••••</td>';
        elseif ($d['type'] === 'fk') echo '<td>' . h($lk[$c][$r[$c]] ?? $r[$c]) . '</td>';
        elseif ($d['type'] === 'status') echo '<td>' . badge($r[$c]) . '</td>';
        else echo '<td>' . h($r[$c]) . '</td>';
    }
    echo '<td><a class="btn" href="?t=' . $t . '&edit=' . $r[$pk] . '">Edit</a> <a class="btn del" href="?t=' . $t . '&del=' . $r[$pk] . '" onclick="return confirm(\'Delete this record?\')">Delete</a></td></tr>';
}
echo '</table></div>'; page_foot();
