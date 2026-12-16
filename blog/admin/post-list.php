<?php
declare(strict_types=1);
require_once __DIR__.'/includes/auth.php';
admin_require();
$posts = db()->query("SELECT p.id,p.title,p.slug,p.status,p.is_featured,p.published_at,c.name cat FROM posts p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.updated_at DESC")->fetchAll();
?><!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Articles — INSD Journal</title>
<link href="/blog/admin/assets/admin.css" rel="stylesheet">
</head><body class="admin-body">
<?php require __DIR__.'/partials/nav.php'; ?>
<main class="admin-main">
  <div class="admin-head"><h1>Articles</h1><a class="btn" href="post-edit.php">+ New article</a></div>
  <table class="admin-table">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Featured</th><th>Published</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($posts as $p): ?><tr>
      <td><?= e($p['title']) ?></td><td><?= e($p['cat']?:'—') ?></td>
      <td><span class="badge badge-<?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
      <td><?= $p['is_featured']?'★':'—' ?></td>
      <td><?= $p['published_at'] ? e(format_date($p['published_at'],'j M Y H:i')) : '—' ?></td>
      <td><a href="post-edit.php?id=<?= (int)$p['id'] ?>">Edit</a> <a href="preview.php?id=<?= (int)$p['id'] ?>" target="_blank">Preview</a></td>
    </tr><?php endforeach; ?></tbody>
  </table>
</main></body></html>
