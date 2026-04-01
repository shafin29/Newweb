<?php

declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'insperteinsights';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'InsperteInsights';
const BASE_URL = '';
const CONTACT_EMAIL = 'contact@insperteinsights.com';
const ADMIN_NOTIFICATION_EMAIL = 'moienabbas14@gmail.com';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

