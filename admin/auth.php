<?php
require_once __DIR__ . '/../config/db.php';

function requireAdmin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin/login.php');
        exit;
    }
}

function requireAdminPostCsrf(): void
{
    requireAdmin();
    requirePost();
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }
}

function adminHeader(string $title): void
{
    echo '<!doctype html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . '</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>';
    echo '<div class="admin-layout"><aside class="sidebar"><h3>InsperteInsights</h3>';
    echo '<a href="/admin/dashboard.php">Dashboard</a><a href="/admin/experts.php">Experts</a><a href="/admin/contacts.php">Contacts</a><a href="/admin/unsubscribers.php">Unsubscribers</a><a href="/admin/faq.php">FAQ</a><a href="/admin/legal.php">Legal Pages</a><a href="/admin/logout.php">Logout</a></aside><section style="padding:1rem">';
}

function adminFooter(): void
{
    echo '</section></div></body></html>';
}
