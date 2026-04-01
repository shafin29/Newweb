<?php require_once __DIR__ . '/../config/db.php'; ?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3>InsperteInsights</h3>
            <p>Connecting global businesses with trusted industry experts.</p>
            <p><strong>Email:</strong> <?= e(CONTACT_EMAIL); ?></p>
        </div>
        <div>
            <h4>Navigation</h4>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/about.php">About Us</a></li>
                <li><a href="/become-expert.php">Become an Expert</a></li>
                <li><a href="/contact.php">Contact Us</a></li>
            </ul>
        </div>
        <div>
            <h4>Legal</h4>
            <ul>
                <li><a href="/privacy.php">Privacy Policy</a></li>
                <li><a href="/terms.php">Terms of Service</a></li>
                <li><a href="/cookies.php">Cookies Policy</a></li>
                <li><a href="/faq.php">FAQ</a></li>
            </ul>
        </div>
        <div>
            <h4>Unsubscribe</h4>
            <form class="ajax-form" data-endpoint="/api/unsubscribe.php" data-success="Unsubscribe request submitted." >
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>">
    <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;">
                <input type="email" name="email" placeholder="Your email" required>
                <button type="submit" class="btn btn-secondary">Unsubscribe</button>
                <div class="form-message"></div>
            </form>
        </div>
    </div>
    <div class="container footer-bottom">© <?= date('Y'); ?> InsperteInsights. All rights reserved.</div>
</footer>
<script>window.CSRF_TOKEN = "<?= e(csrfToken()); ?>";</script>
<script src="/assets/js/main.js"></script>
</body>
</html>
