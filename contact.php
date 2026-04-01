<?php $pageTitle = 'Contact Us | InsperteInsights'; include __DIR__ . '/includes/header.php'; ?>
<section class="section container">
  <h1>Contact InsperteInsights</h1>
  <p class="muted">Tell us what you need. We will respond quickly.</p>
  <form class="ajax-form form-card" data-endpoint="/api/submit_contact.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
    <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;">
    <input type="text" name="name" placeholder="Full name" required maxlength="120">
    <input type="email" name="email" placeholder="Work email" required maxlength="160">
    <textarea name="message" placeholder="How can we help?" required maxlength="2000"></textarea>
    <button type="submit" class="btn">Send Message</button>
    <div class="form-message"></div>
  </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
