<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'insd_blog');
define('DB_USER', 'insd_blog_user');
define('DB_PASS', 'insd@123');
define('DB_CHARSET', 'utf8mb4');

// define('SITE_URL', 'https://www.insdandheri.com/blog/');
define('SITE_URL', 'http://local-insd.com/blog/');
define('SITE_TITLE', 'INSD Journal');
define('SITE_TAGLINE', 'Design education, practice and perspective from INSD Andheri / Ghatkopar');
define('POSTS_PER_PAGE', 9);

define('BLOG_ROOT', dirname(__DIR__));
define('UPLOAD_DIR', BLOG_ROOT . '/uploads');
define('UPLOAD_URL', SITE_URL . 'uploads/');

define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);
define('ALLOWED_IMAGE_MIME', ['image/jpeg','image/png','image/webp','image/gif']);

define('DEBUG', false);
if (DEBUG) { ini_set('display_errors','1'); error_reporting(E_ALL); }
else { ini_set('display_errors','0'); error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE); }

date_default_timezone_set('Asia/Kolkata');
