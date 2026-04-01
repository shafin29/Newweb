<?php $pageTitle = 'Privacy Policy | InsperteInsights'; include __DIR__ . '/includes/header.php';
$content = getSetting('privacy_policy', 'We respect your privacy and process personal data only for expert matching, communication, and legal compliance.');
?>
<section class="section container"><h1>Privacy Policy</h1><div class="card"><?= nl2br(e($content)); ?></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
