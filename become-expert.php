<?php $pageTitle = 'Become an Expert | InsperteInsights'; include __DIR__ . '/includes/header.php'; ?>
<section class="section container">
  <h1>Become an Expert</h1>
  <p>Join a curated network of industry professionals and participate in paid consulting opportunities.</p>
  <form class="ajax-form form-card" data-endpoint="/api/submit_expert.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
    <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;">
    <input type="text" name="name" placeholder="Full name" required maxlength="120">
    <input type="url" name="linkedin" placeholder="LinkedIn profile URL" required maxlength="255">
    <input type="email" name="email" placeholder="Professional email" required maxlength="160">
    <textarea name="experience" placeholder="Professional Experience" required maxlength="2500"></textarea>
    <button type="submit" class="btn">Submit Application</button>
    <div class="form-message"></div>
  </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
