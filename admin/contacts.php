<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$rows = getPDO()->query('SELECT * FROM contacts ORDER BY id DESC')->fetchAll();
adminHeader('Contacts');
?>
<h1>Contacts <a class="btn btn-secondary" href="/admin/export.php?type=contacts">Export CSV</a></h1>
<div class="table-wrap"><table class="admin-table"><tr><th>Name</th><th>Email</th><th>Message</th><th>Created</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['name']); ?></td><td><?= e($row['email']); ?></td><td><?= e($row['message']); ?></td><td><?= e($row['created_at']); ?></td></tr><?php endforeach; ?>
</table></div>
<?php adminFooter(); ?>
