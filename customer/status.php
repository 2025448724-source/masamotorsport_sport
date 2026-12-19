<?php
require '../includes/config.php'; require_role('customer');
$cid = (int)$_SESSION['id'];
$me = $pdo->prepare('SELECT Customer_name FROM customer WHERE Customer_id=?'); $me->execute([$cid]);

page_head('Vehicle Status', 'customer', nav_customer());
echo '<h1>Welcome, ' . h($me->fetchColumn() ?: $_SESSION['username']) . '</h1><h2>Vehicle Status</h2>
<div class="wrap"><table><tr><th>Plate</th><th>Motorcycle</th><th>Service</th><th>Mechanic</th><th>Date in</th><th>Date out</th><th>Status</th></tr>';
$s = $pdo->prepare("SELECT v.Plat_No, v.Brand, v.Model, sv.Service_name, sf.Staff_name, st.Date_in, st.Date_out, st.Status
    FROM vechicle_status st
    JOIN vehicle v ON v.Vechicle_id = st.Vehicle_id
    LEFT JOIN services sv ON sv.Service_id = st.Service_id
    LEFT JOIN staff sf ON sf.Staff_id = st.Staff_id
    WHERE v.Customer_id = ?
    ORDER BY st.Date_in DESC");
$s->execute([$cid]);
$rows = $s->fetchAll();
if (!$rows) echo '<tr><td colspan="7">No service records yet.</td></tr>';
foreach ($rows as $r) echo '<tr><td>' . h($r['Plat_No']) . '</td><td>' . h($r['Brand'] . ' ' . $r['Model']) . '</td><td>' . h($r['Service_name']) . '</td><td>' . h($r['Staff_name']) . '</td><td>' . h($r['Date_in']) . '</td><td>' . h($r['Date_out']) . '</td><td>' . badge($r['Status']) . '</td></tr>';
echo '</table></div>'; page_foot();
