<?php $pageTitle = 'Terms of Service | InsperteInsights'; include __DIR__ . '/includes/header.php';
$content = getSetting('terms_service', 'By using InsperteInsights, you agree to provide accurate information and use the platform lawfully and professionally.');
?>
<section class="section container"><h1>Terms of Service</h1><div class="card"><?= nl2br(e($content)); ?></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
