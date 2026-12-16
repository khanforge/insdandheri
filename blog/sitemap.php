<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/xml; charset=utf-8');
$pdo = db();
$posts = $pdo->query("SELECT slug,updated_at FROM posts WHERE status='published' AND published_at<=NOW() ORDER BY published_at DESC")->fetchAll();
$cats  = $pdo->query("SELECT slug FROM categories ORDER BY name")->fetchAll();
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= e(SITE_URL) ?></loc><changefreq>daily</changefreq><priority>1.0</priority></url>
<?php foreach ($cats as $c): ?>
  <url><loc><?= e(SITE_URL.'category/'.$c['slug']) ?></loc><changefreq>weekly</changefreq><priority>0.6</priority></url>
<?php endforeach; ?>
<?php foreach ($posts as $p): ?>
  <url><loc><?= e(SITE_URL.'article/'.$p['slug']) ?></loc><lastmod><?= date('c',strtotime($p['updated_at'])) ?></lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>
<?php endforeach; ?>
</urlset>
