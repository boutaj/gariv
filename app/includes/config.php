<?php

define('KeniBoutaj', true);

// Database Settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_NAME', 'boutaj');
define('DB_PASS', '');
define('DB_PREFIX', '');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');

// External Paths
define('URL_PATH', 'http://localhost/boutaj');

// Internal Paths
define('PUBLIC_PATH', 'public');
define('THEME_PATH', 'theme');
define('STORAGE_PATH', 'storage');
define('UPLOADS_PATH', 'uploads');

/**
 * For developers: KeniBoutaj debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use debug
 * in their development environments.
 *
 * 1 - development
 * 2 - production
 */
define('ENVIRONMENT', 'development');

// Miscellaneous
define('COOKIE_PATH', preg_replace('|https?://[^/]+|i', '', URL_PATH) . '/');