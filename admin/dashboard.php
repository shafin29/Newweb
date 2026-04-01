<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
adminHeader('Dashboard');
$pdo = getPDO();
$experts = (int)$pdo->query('SELECT COUNT(*) FROM experts')->fetchColumn();
$contacts = (int)$pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
$unsubs = (int)$pdo->query('SELECT COUNT(*) FROM unsubscribers')->fetchColumn();
?>
<h1>Dashboard</h1>
<div class="grid grid-3"><div class="card"><h3>Total Experts</h3><p><?= $experts; ?></p></div><div class="card"><h3>Total Contacts</h3><p><?= $contacts; ?></p></div><div class="card"><h3>Total Unsubscribers</h3><p><?= $unsubs; ?></p></div></div>
<?php adminFooter(); ?>
