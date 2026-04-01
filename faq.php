<?php $pageTitle = 'FAQ | InsperteInsights'; include __DIR__ . '/includes/header.php';
$items = [];
try {
    $items = getPDO()->query('SELECT question, answer FROM faq ORDER BY id DESC')->fetchAll();
} catch (Throwable $e) {}
?>
<section class="section container">
  <h1>Frequently Asked Questions</h1>
  <div class="grid">
    <?php foreach ($items as $item): ?>
      <div class="card fade-in"><h3><?= e($item['question']); ?></h3><p><?= nl2br(e($item['answer'])); ?></p></div>
    <?php endforeach; ?>
    <?php if (!$items): ?><p>No FAQs added yet.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
