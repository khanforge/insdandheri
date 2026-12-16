<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/includes/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime'=>0,'path'=>'/blog/','secure'=>!empty($_SERVER['HTTPS']),
        'httponly'=>true,'samesite'=>'Lax',
    ]);
    session_start();
}
function admin_require(): void {
    if (empty($_SESSION['admin_id'])) redirect(SITE_URL.'admin/login.php');
}
