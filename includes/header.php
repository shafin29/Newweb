<?php
require_once __DIR__ . '/../config/db.php';
$currentPath = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME); ?></title>
    <meta name="description" content="InsperteInsights is a premium expert network connecting businesses with vetted professionals worldwide.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="logo" href="/index.php">InsperteInsights</a>
        <button class="menu-toggle" aria-label="Toggle menu">☰</button>
        <nav class="nav">
            <?php
            $links = [
                'index.php' => 'Home',
                'about.php' => 'About Us',
                'become-expert.php' => 'Become an Expert',
                'contact.php' => 'Contact Us',
                'faq.php' => 'FAQ',
            ];
            foreach ($links as $file => $label):
                $active = $currentPath === $file ? 'active' : '';
                ?>
                <a class="<?= $active; ?>" href="/<?= $file; ?>"><?= e($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main>
