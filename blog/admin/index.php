<?php
declare(strict_types=1);
require_once __DIR__.'/includes/auth.php';
admin_require();
$pdo = db();
$stats = [
 'published'=>(int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn(),
 'drafts'=>(int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn(),
 'scheduled'=>(int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='scheduled'")->fetchColumn(),
 'views'=>(int)$pdo->query("SELECT COALESCE(SUM(views),0) FROM posts")->fetchColumn(),
];
$recent = $pdo->query("SELECT p.id,p.title,p.slug,p.status,p.published_at,p.views,c.name cat FROM posts p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.updated_at DESC LIMIT 8")->fetchAll();
?><!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard — INSD Journal</title>
<!-- <link href="<?= e(SITE_URL) ?>admin/assets/admin.css" rel="stylesheet"> -->
<link href="/blog/admin/assets/admin.css" rel="stylesheet">
</head><body class="admin-body">
<?php require __DIR__.'/partials/nav.php'; ?>
<main class="admin-main">
  <h1>Dashboard</h1>
  <div class="stat-grid">
    <div class="stat"><span><?= $stats['published'] ?></span><small>Published</small></div>
    <div class="stat"><span><?= $stats['drafts'] ?></span><small>Drafts</small></div>
    <div class="stat"><span><?= $stats['scheduled'] ?></span><small>Scheduled</small></div>
    <div class="stat"><span><?= $stats['views'] ?></span><small>Total views</small></div>
  </div>
  <h2>Recent articles</h2>
  <table class="admin-table">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Published</th><th></th></tr></thead>
    <tbody><?php foreach ($recent as $r): ?><tr>
      <td><?= e($r['title']) ?></td><td><?= e($r['cat']?:'—') ?></td>
      <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
      <td><?= (int)$r['views'] ?></td>
      <td><?= $r['published_at'] ? e(format_date($r['published_at'],'j M Y H:i')) : '—' ?></td>
      <td><a href="post-edit.php?id=<?= (int)$r['id'] ?>">Edit</a></td>
    </tr><?php endforeach; ?></tbody>
  </table>
</main></body></html>
