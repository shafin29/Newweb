<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid token');
    }
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM experts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: /admin/experts.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;
$where = '';
$params = [];
if ($q !== '') {
    $where = ' WHERE name LIKE :q OR email LIKE :q ';
    $params['q'] = '%' . $q . '%';
}
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM experts' . $where);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $limit));
$stmt = $pdo->prepare('SELECT * FROM experts' . $where . ' ORDER BY id DESC LIMIT :lim OFFSET :off');
foreach ($params as $k => $v) $stmt->bindValue(':' . $k, $v);
$stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

adminHeader('Experts');
?>
<h1>Experts <a class="btn btn-secondary" href="/admin/export.php?type=experts">Export CSV</a></h1>
<form method="get" style="margin:0 0 1rem"><input name="q" value="<?= e($q); ?>" placeholder="Search by name or email" style="max-width:320px"><button class="btn">Search</button></form>
<div class="table-wrap"><table class="admin-table"><tr><th>Name</th><th>LinkedIn</th><th>Email</th><th>Experience</th><th>Created</th><th>Action</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['name']); ?></td><td><a href="<?= e($row['linkedin']); ?>" target="_blank" rel="noopener">Profile</a></td><td><?= e($row['email']); ?></td><td><?= e($row['experience']); ?></td><td><?= e($row['created_at']); ?></td><td><form method="post" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id']; ?>"><button class="btn btn-secondary">Delete</button></form></td></tr><?php endforeach; ?>
</table></div>
<p>Page <?= $page; ?> of <?= $pages; ?></p>
<?php adminFooter(); ?>
