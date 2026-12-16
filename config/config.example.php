<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(0);

define('APP_NAME', 'Sawa Rent Car');
define('DEFAULT_LANG', 'ar');

// -----------------------------------------------------------------------------
// Canonical site domain — LOCALHOST ONLY (single source of truth)
// This applies to this LOCAL copy only; the live production server is unchanged.
// Change the domain in one place only: here (or via the SITE_URL env var).
// Local scheme is http:// because the XAMPP vhost has no TLS certificate;
// switch to https:// here once sawarent.com is live with SSL.
// -----------------------------------------------------------------------------
define('SITE_DOMAIN', 'sawarent.com');

function env_str(string $key, string $default): string {
    $v = getenv($key);
    if ($v === false || $v === '') { return $default; }
    return (string)$v;
}

$defaultDbHost = 'localhost';
$defaultDbName = 'u920699383_sawa';
$defaultDbUser = 'u920699383_sawa';
$defaultDbPass = 'Mohammed@#!135';

define('SITE_URL', rtrim(env_str('SITE_URL', 'http://' . SITE_DOMAIN), '/'));
define('SITE_EMAIL', env_str('SITE_EMAIL', 'info@' . SITE_DOMAIN));

define('DB_HOST', env_str('DB_HOST', $defaultDbHost));
define('DB_NAME', env_str('DB_NAME', $defaultDbName));
define('DB_USER', env_str('DB_USER', $defaultDbUser));
define('DB_PASS', env_str('DB_PASS', $defaultDbPass));

$dbPortEnv = getenv('DB_PORT');
define('DB_PORT', $dbPortEnv !== false && $dbPortEnv !== '' ? (int)$dbPortEnv : 3306);

define('UPLOADS_DIR', __DIR__ . '/../uploads');
define('UPLOADS_URL', 'uploads');

define('CARS_SOURCE_DIR', '');
