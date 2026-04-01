<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid token');
    }
    $action = $_POST['action'] ?? 'save';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM faq WHERE id=:id');
        $stmt->execute(['id' => $id]);
    } else {
        $question = trim($_POST['question'] ?? '');
        $answer = trim($_POST['answer'] ?? '');
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE faq SET question=:question, answer=:answer WHERE id=:id');
            $stmt->execute(compact('question', 'answer', 'id'));
        } else {
            $stmt = $pdo->prepare('INSERT INTO faq(question, answer) VALUES(:question,:answer)');
            $stmt->execute(compact('question', 'answer'));
        }
    }
    header('Location: /admin/faq.php'); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM faq WHERE id=:id');
    $stmt->execute(['id' => (int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$rows = $pdo->query('SELECT * FROM faq ORDER BY id DESC')->fetchAll();
adminHeader('FAQ Management');
?>
<h1>FAQ Management</h1>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0); ?>"><input name="question" required maxlength="255" placeholder="Question" value="<?= e($edit['question'] ?? ''); ?>"><textarea name="answer" required placeholder="Answer"><?= e($edit['answer'] ?? ''); ?></textarea><button class="btn">Save FAQ</button></form>
<div class="table-wrap" style="margin-top:1rem"><table class="admin-table"><tr><th>Question</th><th>Actions</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['question']); ?></td><td><a href="?edit=<?= (int)$row['id']; ?>">Edit</a> <form method="post" style="display:inline" onsubmit="return confirm('Delete FAQ?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id']; ?>"><button class="btn btn-secondary" style="padding:.3rem .5rem">Delete</button></form></td></tr><?php endforeach; ?></table></div>
<?php adminFooter(); ?>
