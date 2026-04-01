<?php $pageTitle = 'Cookies Policy | InsperteInsights'; include __DIR__ . '/includes/header.php';
$content = getSetting('cookies_policy', 'We use essential and analytics cookies to improve website functionality, performance, and security.');
?>
<section class="section container"><h1>Cookies Policy</h1><div class="card"><?= nl2br(e($content)); ?></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
