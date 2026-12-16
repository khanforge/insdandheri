<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$slug = trim((string)($_GET['slug']??'')); if ($slug==='') { http_response_code(404); exit('Not found'); }
$cs = $pdo->prepare("SELECT * FROM categories WHERE slug=? LIMIT 1"); $cs->execute([$slug]); $cat = $cs->fetch();
if (!$cat) { http_response_code(404); exit('Category not found'); }
$perPage = (int)get_setting('posts_per_page',(string)POSTS_PER_PAGE);
$page = max(1,(int)($_GET['p']??1)); $offset = ($page-1)*$perPage;
$cnt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id=? AND status='published' AND published_at<=NOW()");
$cnt->execute([(int)$cat['id']]); $total = (int)$cnt->fetchColumn();
$pages = max(1,(int)ceil($total/$perPage));
$st = $pdo->prepare("SELECT p.*,c.name cat_name,c.slug cat_slug,a.display_name author FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN admins a ON a.id=p.author_id WHERE p.category_id=? AND p.status='published' AND p.published_at<=NOW() ORDER BY p.published_at DESC LIMIT ? OFFSET ?");
$st->bindValue(1,(int)$cat['id'],PDO::PARAM_INT); $st->bindValue(2,$perPage,PDO::PARAM_INT); $st->bindValue(3,$offset,PDO::PARAM_INT);
$st->execute(); $posts = $st->fetchAll();
$pageTitle = $cat['name'].' — '.SITE_TITLE; $metaDesc = $cat['description'] ?: ('Articles in '.$cat['name']);
$canonical = SITE_URL.'category/'.$cat['slug'].($page>1?'?p='.$page:'');
require __DIR__.'/includes/header.php';
?>
<section class="blog-hero"><div class="container"><h1><?= e($cat['name']) ?></h1><?php if ($cat['description']): ?><p><?= e($cat['description']) ?></p><?php endif; ?></div></section>
<section class="blog-listing"><div class="container">
  <?php if (!$posts): ?><p class="empty">No articles in this category yet.</p>
  <?php else: ?><div class="row blog-grid">
    <?php foreach ($posts as $p): ?><div class="col-md-4 col-sm-6"><article class="blog-card">
      <?php if ($p['featured_image']): ?><a class="card-img" href="/blog/article/<?= e($p['slug']) ?>"><img src="<?= e($p['featured_image']) ?>" alt="<?= e($p['featured_image_alt'] ?: $p['title']) ?>" loading="lazy"></a><?php endif; ?>
      <div class="card-body"><h3><a href="/blog/article/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
      <p><?= e($p['excerpt'] ?: excerpt_of($p['content'],140)) ?></p>
      <div class="meta"><span><?= e($p['author']) ?></span><span>·</span><time datetime="<?= e($p['published_at']) ?>"><?= e(format_date($p['published_at'])) ?></time></div></div>
    </article></div><?php endforeach; ?>
  </div>
  <?php if ($pages>1): ?><nav class="blog-pagination">
    <?php if ($page>1): ?><a href="?p=<?= $page-1 ?>">← Newer</a><?php endif; ?>
    <span>Page <?= $page ?> of <?= $pages ?></span>
    <?php if ($page<$pages): ?><a href="?p=<?= $page+1 ?>">Older →</a><?php endif; ?>
  </nav><?php endif; ?><?php endif; ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
