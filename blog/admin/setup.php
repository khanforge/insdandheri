<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/includes/functions.php';
$pdo = db();
$username='admin'; $email='pannache@insdandheri.com'; $password='ChangeMe123!';
$hash = password_hash($password, PASSWORD_DEFAULT);
$st = $pdo->prepare("SELECT id FROM admins WHERE username=? OR email=? LIMIT 1");
$st->execute([$username,$email]); $row = $st->fetch();
if ($row) { $pdo->prepare("UPDATE admins SET password_hash=? WHERE id=?")->execute([$hash,(int)$row['id']]); echo "Admin existed — password updated. DELETE THIS FILE NOW."; }
else { $pdo->prepare("INSERT INTO admins (username,email,password_hash,display_name) VALUES (?,?,?,?)")->execute([$username,$email,$hash,'INSD Editorial']); echo "Admin created: admin / ChangeMe123!. DELETE THIS FILE NOW."; }
