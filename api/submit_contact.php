<?php
require_once __DIR__ . '/../config/db.php';

requirePost();
if (isSpamBot()) {
    jsonResponse(false, 'Unable to process request.');
}
if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    jsonResponse(false, 'Security validation failed.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || strlen($name) < 2 || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10 || strlen($message) > 2000) {
    jsonResponse(false, 'Please fill all fields correctly.');
}

$stmt = getPDO()->prepare('INSERT INTO contacts(name, email, message, created_at) VALUES(:name,:email,:message,NOW())');
$stmt->execute(compact('name', 'email', 'message'));

jsonResponse(true, 'Message received. We will get back to you soon.');
