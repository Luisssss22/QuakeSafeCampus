<?php
/**
 * USAT Smart School Earthquake Preparedness System
 * Configuration File
 * 
 * Edit this file to configure database connection and application settings
 */

// Database Configuration
// Using PostgreSQL database (compatible with LAMP stack - just replace with MySQL credentials)
define('DB_HOST', getenv('PGHOST') ?: 'localhost');
define('DB_PORT', getenv('PGPORT') ?: '5432');
define('DB_NAME', getenv('PGDATABASE') ?: 'usat_school');
define('DB_USER', getenv('PGUSER') ?: 'postgres');
define('DB_PASS', getenv('PGPASSWORD') ?: '');

// For MySQL/XAMPP, comment above and use these instead:
// define('DB_HOST', 'localhost');
// define('DB_PORT', '3306');
// define('DB_NAME', 'usat_school');
// define('DB_USER', 'root');
// define('DB_PASS', '');

// Application Settings
define('SITE_NAME', 'USAT Smart School Earthquake Preparedness');
define('SITE_URL', 'http://localhost:5000');
define('UPLOAD_MAX_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_UPLOAD_TYPES', ['csv']);

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_NAME', 'USAT_SESSION');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 6);

// Timezone
date_default_timezone_set('Asia/Manila');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// File Upload Directory
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

// Ensure upload directory exists
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
