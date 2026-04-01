<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$rows = getPDO()->query('SELECT * FROM unsubscribers ORDER BY id DESC')->fetchAll();
adminHeader('Unsubscribers');
?>
<h1>Unsubscribers <a class="btn btn-secondary" href="/admin/export.php?type=unsubscribers">Export CSV</a></h1>
<div class="table-wrap"><table class="admin-table"><tr><th>Email</th><th>Created</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['email']); ?></td><td><?= e($row['created_at']); ?></td></tr><?php endforeach; ?>
</table></div>
<?php adminFooter(); ?>
