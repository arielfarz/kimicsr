<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_inventaris_bii');

// Application configuration
define('APP_NAME', 'PT Budi Indah Inti Perkasa - Sistem Inventaris CSR');

// Dynamic base URL detection
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
$domainName = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

// Get current directory path relative to document root
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
$dir = dirname($scriptName);
if ($dir === '/' || $dir === '\\') {
    $dir = '';
} else {
    // If the path contains /public, we strip it so BASEURL points to the project root
    if (strpos($dir, '/public') !== false) {
        $dir = str_replace('/public', '', $dir);
    }
}

// Remove trailing slash
$dir = rtrim($dir, '/');

define('BASEURL', $protocol . $domainName . $dir);
