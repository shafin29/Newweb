<?php
require_once __DIR__ . '/../config/db.php';

requirePost();
if (isSpamBot()) {
    jsonResponse(false, 'Unable to process request.');
}
if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    jsonResponse(false, 'Security validation failed.');
}

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Please provide a valid email address.');
}

$pdo = getPDO();
$exists = $pdo->prepare('SELECT id FROM unsubscribers WHERE email = :email LIMIT 1');
$exists->execute(['email' => $email]);
if ($exists->fetch()) {
    jsonResponse(true, 'This email is already unsubscribed.');
}

$stmt = $pdo->prepare('INSERT INTO unsubscribers(email, created_at) VALUES(:email,NOW())');
$stmt->execute(compact('email'));

$time = date('Y-m-d H:i:s');
$subject = 'New unsubscribe request';
$body = "New unsubscribe request:\nEmail: {$email}\nTime: {$time}";
$headers = 'From: noreply@insperteinsights.com';
@mail(ADMIN_NOTIFICATION_EMAIL, $subject, $body, $headers);

jsonResponse(true, 'Your unsubscribe request has been recorded.');
