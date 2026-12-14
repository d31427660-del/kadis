<?php
// ─── KADIS — Database & App Configuration ───────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_NAME',     'kadis_beauty');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

define('APP_NAME',    'KADIS Beauty');
define('APP_URL',     'http://localhost/kadis');
define('APP_VERSION', '1.0.0');

// Session lifetime (seconds)
define('SESSION_LIFETIME', 86400 * 30); // 30 days

// Upload paths
define('UPLOAD_DIR',  __DIR__ . '/../uploads/');
define('UPLOAD_URL',  APP_URL . '/uploads/');

// Timezone
date_default_timezone_set('Europe/Minsk');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
