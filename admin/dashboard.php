<?php
require '../includes/config.php'; require_role('admin');
page_head('Dashboard', 'admin', nav_admin());
echo '<h1>Admin Dashboard</h1><div class="cards">';
foreach ($TABLES as $k => $t) {
    $n = $pdo->query("SELECT COUNT(*) FROM `$k`")->fetchColumn();
    echo '<div class="card"><a href="manage.php?t=' . $k . '"><b>' . $n . '</b>' . h($t['label']) . '</a></div>';
}
echo '</div><h2>Jobs In Progress</h2><div class="wrap"><table>
<tr><th>ID</th><th>Customer</th><th>Plate</th><th>Service</th><th>Mechanic</th><th>Date in</th><th>Status</th></tr>';
$q = $pdo->query("SELECT s.Status_id, s.Date_in, s.Status, v.Plat_No, c.Customer_name, sv.Service_name, sf.Staff_name
    FROM vechicle_status s
    LEFT JOIN vehicle v ON v.Vechicle_id = s.Vehicle_id
    LEFT JOIN customer c ON c.Customer_id = v.Customer_id
    LEFT JOIN services sv ON sv.Service_id = s.Service_id
    LEFT JOIN staff sf ON sf.Staff_id = s.Staff_id
    WHERE s.Status IS NULL OR s.Status NOT IN ('Completed','Collected')
    ORDER BY s.Date_in DESC LIMIT 15");
$rows = $q->fetchAll();
if (!$rows) echo '<tr><td colspan="7">No jobs in progress.</td></tr>';
foreach ($rows as $r) echo '<tr><td>' . $r['Status_id'] . '</td><td>' . h($r['Customer_name']) . '</td><td>' . h($r['Plat_No']) . '</td><td>' . h($r['Service_name']) . '</td><td>' . h($r['Staff_name']) . '</td><td>' . h($r['Date_in']) . '</td><td>' . badge($r['Status']) . '</td></tr>';
echo '</table></div>'; page_foot();
