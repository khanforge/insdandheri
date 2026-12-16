<?php
declare(strict_types=1);
require_once __DIR__.'/includes/auth.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $u = trim((string)($_POST['username']??'')); $p = (string)($_POST['password']??'');
    if ($u===''||$p==='') $error='Enter username and password.';
    else {
        $st = db()->prepare("SELECT * FROM admins WHERE username=? OR email=? LIMIT 1");
        $st->execute([$u,$u]); $a = $st->fetch();
        if ($a && password_verify($p,$a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']=(int)$a['id']; $_SESSION['admin_name']=$a['display_name'];
            db()->prepare("UPDATE admins SET last_login=NOW() WHERE id=?")->execute([(int)$a['id']]);
            redirect(SITE_URL.'/admin/index.php');
        }
        $error='Invalid credentials.';
    }
}
?><!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin login — INSD Journal</title>
<link href="/blog/admin/assets/admin.css" rel="stylesheet">
</head><body class="admin-login-body">
<div class="admin-login-card">
  <h1>INSD Journal</h1><p>Admin sign in</p>
  <?php if ($error): ?><div class="admin-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <label>Username or email<input type="text" name="username" required autofocus></label>
    <label>Password<input type="password" name="password" required></label>
    <button type="submit">Sign in</button>
  </form>
</div></body></html>
