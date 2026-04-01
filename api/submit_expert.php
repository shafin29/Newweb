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
$linkedin = trim($_POST['linkedin'] ?? '');
$email = trim($_POST['email'] ?? '');
$experience = trim($_POST['experience'] ?? '');

if ($name === '' || strlen($name) < 2 || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || !filter_var($linkedin, FILTER_VALIDATE_URL) || strlen($experience) < 20 || strlen($experience) > 2500) {
    jsonResponse(false, 'Please provide valid details.');
}

$stmt = getPDO()->prepare('INSERT INTO experts(name, linkedin, email, experience, created_at) VALUES(:name,:linkedin,:email,:experience,NOW())');
$stmt->execute(compact('name', 'linkedin', 'email', 'experience'));

jsonResponse(true, 'Application submitted successfully. Our team will review and contact you.');
