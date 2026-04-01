<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$pdo = getPDO();
$slugs = ['privacy_policy' => 'Privacy Policy', 'terms_service' => 'Terms of Service', 'cookies_policy' => 'Cookies Policy'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid token');
    }
    foreach ($slugs as $slug => $label) {
        $content = trim($_POST[$slug] ?? '');
        $stmt = $pdo->prepare('INSERT INTO site_content(slug,content) VALUES(:slug,:content) ON DUPLICATE KEY UPDATE content=:content');
        $stmt->execute(['slug' => $slug, 'content' => $content]);
    }
    header('Location: /admin/legal.php?saved=1'); exit;
}
adminHeader('Legal Pages');
?>
<h1>Legal Pages Editor</h1>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
<?php foreach ($slugs as $slug => $label): ?>
<label><strong><?= e($label); ?></strong></label>
<textarea name="<?= e($slug); ?>"><?= e(getSetting($slug)); ?></textarea>
<?php endforeach; ?>
<button class="btn">Save Legal Content</button>
</form>
<?php adminFooter(); ?>
