<?php
declare(strict_types=1);
require_once __DIR__.'/includes/auth.php';
require_once dirname(__DIR__).'/includes/sanitize.php';
admin_require();
$st = db()->prepare("SELECT p.*,c.name cat_name,a.display_name author FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN admins a ON a.id=p.author_id WHERE p.id=? LIMIT 1");
$st->execute([(int)($_GET['id']??0)]); $post=$st->fetch(); if (!$post) { http_response_code(404); exit('Not found'); }
?><!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Preview — <?= e($post['title']) ?></title>
<link href="/css/bootstrap.min.css" rel="stylesheet">
<link href="/css/style.css" rel="stylesheet">
<link href="assets/blog.css" rel="stylesheet">
</head><body class="blog-body">
<div class="container" style="padding:40px 15px">
  <p style="background:#fff8d6;border:1px solid #f0d060;padding:10px 14px;border-radius:6px">Preview only — status: <b><?= e($post['status']) ?></b>.</p>
  <article class="blog-article"><header class="article-head"><h1><?= e($post['title']) ?></h1>
    <div class="meta"><span>By <?= e($post['author']) ?></span><span>·</span><span><?= e($post['cat_name']?:'Uncategorised') ?></span></div></header>
    <?php if ($post['featured_image']): ?><figure class="article-hero"><img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['featured_image_alt']) ?>"></figure><?php endif; ?>
    <div class="article-content"><?= sanitize_html($post['content']) ?></div>
  </article>
</div></body></html>
