<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/rss+xml; charset=utf-8');
$pdo = db();
$posts = $pdo->query("SELECT p.*,a.display_name author FROM posts p LEFT JOIN admins a ON a.id=p.author_id WHERE p.status='published' AND p.published_at<=NOW() ORDER BY p.published_at DESC LIMIT 20")->fetchAll();
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
?>
<rss version="2.0"><channel>
  <title><?= e(SITE_TITLE) ?></title><link><?= e(SITE_URL) ?></link><description><?= e(SITE_TAGLINE) ?></description><language>en-in</language>
<?php foreach ($posts as $p): ?>
  <item><title><?= e($p['title']) ?></title><link><?= e(SITE_URL.'article/'.$p['slug']) ?></link>
  <guid isPermaLink="true"><?= e(SITE_URL.'article/'.$p['slug']) ?></guid>
  <pubDate><?= date(DATE_RSS,strtotime($p['published_at'])) ?></pubDate>
  <author><?= e($p['author']) ?></author>
  <description><?= e($p['excerpt'] ?: excerpt_of($p['content'],300)) ?></description></item>
<?php endforeach; ?>
</channel></rss>
