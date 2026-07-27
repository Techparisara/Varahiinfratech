<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
ob_start();

date_default_timezone_set('Asia/Kolkata');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', $protocol . '://' . $host);
define('SITE_NAME', 'Varahi Infratech');
define('ADMIN_EMAIL', 'info@varahiinfratech.com');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('PROJECT_IMAGES_PATH', UPLOAD_PATH . 'projects/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
