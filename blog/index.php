<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$perPage = (int)get_setting('posts_per_page', (string)POSTS_PER_PAGE); if ($perPage<1) $perPage=9;
$page = max(1,(int)($_GET['p']??1)); $offset = ($page-1)*$perPage;
$total = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='published' AND published_at<=NOW()")->fetchColumn();
$pages = max(1,(int)ceil($total/$perPage)); if ($page>$pages) $page=$pages;
$featured = $pdo->query("SELECT p.*,c.name cat_name,c.slug cat_slug,a.display_name author FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN admins a ON a.id=p.author_id WHERE p.status='published' AND p.published_at<=NOW() AND p.is_featured=1 ORDER BY p.published_at DESC LIMIT 1")->fetch();
$st = $pdo->prepare("SELECT p.*,c.name cat_name,c.slug cat_slug,a.display_name author FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN admins a ON a.id=p.author_id WHERE p.status='published' AND p.published_at<=NOW() ".($featured?"AND p.id<>?":"")." ORDER BY p.published_at DESC LIMIT ? OFFSET ?");
$params = $featured ? [(int)$featured['id'],$perPage,$offset] : [$perPage,$offset];
foreach ($params as $i=>$v) $st->bindValue($i+1,$v,PDO::PARAM_INT);
$st->execute(); $posts = $st->fetchAll();
$cats = $pdo->query("SELECT c.*,COUNT(p.id) cnt FROM categories c LEFT JOIN posts p ON p.category_id=c.id AND p.status='published' AND p.published_at<=NOW() GROUP BY c.id ORDER BY c.name")->fetchAll();
$pageTitle = SITE_TITLE.' — '.SITE_TAGLINE; $metaDesc = SITE_TAGLINE;
$canonical = SITE_URL.($page>1?'?p='.$page:''); require __DIR__.'/includes/header.php';
?>
<section class="blog-hero"><div class="container">
  <h1>INSD <span>Journal</span></h1><p><?= e(SITE_TAGLINE) ?></p>
  <form class="blog-search" method="get" action="search.php">
    <input type="search" name="q" placeholder="Search articles…">
    <button type="submit"><i class="fa fa-search"></i></button>
  </form>
</div></section>
<?php if ($featured): ?>
<section class="blog-featured"><div class="container"><article class="featured-card">
  <?php if ($featured['featured_image']): ?><a class="featured-img" href="article/<?= e($featured['slug']) ?>"><img src="<?= e($featured['featured_image']) ?>" alt="<?= e($featured['featured_image_alt'] ?: $featured['title']) ?>" loading="eager"></a><?php endif; ?>
  <div class="featured-body">
    <?php if ($featured['cat_name']): ?><a class="cat-label" href="category/<?= e($featured['cat_slug']) ?>"><?= e($featured['cat_name']) ?></a><?php endif; ?>
    <h2><a href="article/<?= e($featured['slug']) ?>"><?= e($featured['title']) ?></a></h2>
    <p><?= e($featured['excerpt'] ?: excerpt_of($featured['content'],220)) ?></p>
    <div class="meta"><span><?= e($featured['author']) ?></span><span>·</span><time datetime="<?= e($featured['published_at']) ?>"><?= e(format_date($featured['published_at'])) ?></time></div>
  </div>
</article></div></section>
<?php endif; ?>
<section class="blog-listing"><div class="container">
  <?php if ($cats): ?><div class="cat-filter">
    <a href="<?= e(SITE_URL) ?>" class="active">All</a>
    <?php foreach ($cats as $c): ?><a href="category/<?= e($c['slug']) ?>"><?= e($c['name']) ?> <small>(<?= (int)$c['cnt'] ?>)</small></a><?php endforeach; ?>
  </div><?php endif; ?>
  <?php if (!$posts): ?><p class="empty">No articles published yet.</p>
  <?php else: ?><div class="row blog-grid">
    <?php foreach ($posts as $p): ?><div class="col-md-4 col-sm-6"><article class="blog-card">
      <?php if ($p['featured_image']): ?><a class="card-img" href="article/<?= e($p['slug']) ?>"><img src="<?= e($p['featured_image']) ?>" alt="<?= e($p['featured_image_alt'] ?: $p['title']) ?>" loading="lazy"></a><?php endif; ?>
      <div class="card-body">
        <?php if ($p['cat_name']): ?><a class="cat-label" href="category/<?= e($p['cat_slug']) ?>"><?= e($p['cat_name']) ?></a><?php endif; ?>
        <h3><a href="article/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
        <p><?= e($p['excerpt'] ?: excerpt_of($p['content'],140)) ?></p>
        <div class="meta"><span><?= e($p['author']) ?></span><span>·</span><time datetime="<?= e($p['published_at']) ?>"><?= e(format_date($p['published_at'])) ?></time></div>
      </div>
    </article></div><?php endforeach; ?>
  </div>
  <?php if ($pages>1): ?><nav class="blog-pagination">
    <?php if ($page>1): ?><a href="?p=<?= $page-1 ?>">← Newer</a><?php endif; ?>
    <span>Page <?= $page ?> of <?= $pages ?></span>
    <?php if ($page<$pages): ?><a href="?p=<?= $page+1 ?>">Older →</a><?php endif; ?>
  </nav><?php endif; ?><?php endif; ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
