<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// ===================================
// إعدادات قاعدة البيانات
// ===================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'herfa_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// إعدادات الموقع
define('SITE_NAME', 'حرفة');
define('SITE_URL', 'http://localhost/New%20folder');
define('UPLOAD_PATH', __DIR__ . '/../uploads/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
