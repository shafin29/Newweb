<?php
require_once __DIR__ . '/auth.php';
$error = '';
$_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
$_SESSION['login_lock_until'] = $_SESSION['login_lock_until'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Security validation failed.';
    } elseif (time() < (int)$_SESSION['login_lock_until']) {
        $error = 'Too many failed attempts. Please try again later.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = getPDO()->prepare('SELECT id, password FROM admin_users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_lock_until'] = 0;
            header('Location: /admin/dashboard.php');
            exit;
        }

        $_SESSION['login_attempts']++;
        if ($_SESSION['login_attempts'] >= 5) {
            $_SESSION['login_lock_until'] = time() + 600;
            $_SESSION['login_attempts'] = 0;
        }
        $error = 'Invalid credentials.';
    }
}
?>
<!doctype html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<section class="section container" style="max-width:460px"><div class="form-card"><h1>Admin Login</h1>
<?php if ($error): ?><p class="error"><?= e($error); ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>"><input name="username" required placeholder="Username" maxlength="80"><input type="password" name="password" required placeholder="Password"><button class="btn">Login</button></form>
</div></section></body></html>
