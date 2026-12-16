<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pdo = db(); $q = trim((string)($_GET['q']??''));
$page = max(1,(int)($_GET['p']??1)); $perPage = (int)get_setting('posts_per_page',(string)POSTS_PER_PAGE); $offset = ($page-1)*$perPage;
$posts = []; $pages = 1; $total = 0;
if ($q !== '') {
    $like = '%'.str_replace(['%','_'],['\%','\_'],$q).'%';
    $cnt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE status='published' AND published_at<=NOW() AND (title LIKE ? OR content LIKE ? OR excerpt LIKE ?)");
    $cnt->execute([$like,$like,$like]); $total = (int)$cnt->fetchColumn(); $pages = max(1,(int)ceil($total/$perPage));
    $st = $pdo->prepare("SELECT p.*,c.name cat_name,c.slug cat_slug,a.display_name author FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN admins a ON a.id=p.author_id WHERE p.status='published' AND p.published_at<=NOW() AND (p.title LIKE ? OR p.content LIKE ? OR p.excerpt LIKE ?) ORDER BY p.published_at DESC LIMIT ? OFFSET ?");
    $st->bindValue(1,$like); $st->bindValue(2,$like); $st->bindValue(3,$like); $st->bindValue(4,$perPage,PDO::PARAM_INT); $st->bindValue(5,$offset,PDO::PARAM_INT);
    $st->execute(); $posts = $st->fetchAll();
}
$pageTitle = ($q?'Search: '.$q:'Search').' — '.SITE_TITLE; $metaDesc='Search INSD Journal';
$canonical = SITE_URL.'search.php'.($q?'?q='.urlencode($q):''); require __DIR__.'/includes/header.php';
?>
<section class="blog-hero"><div class="container">
  <h1>Search</h1>
  <form class="blog-search" method="get" action="search.php">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search articles…">
    <button type="submit"><i class="fa fa-search"></i></button>
  </form>
  <?php if ($q): ?><p><?= $total ?> result<?= $total===1?'':'s' ?> for “<?= e($q) ?>”</p><?php endif; ?>
</div></section>
<section class="blog-listing"><div class="container">
  <?php if ($q && !$posts): ?><p class="empty">No articles matched your search.</p>
  <?php elseif ($posts): ?><div class="row blog-grid">
    <?php foreach ($posts as $p): ?><div class="col-md-4 col-sm-6"><article class="blog-card">
      <?php if ($p['featured_image']): ?><a class="card-img" href="article/<?= e($p['slug']) ?>"><img src="<?= e($p['featured_image']) ?>" alt="<?= e($p['featured_image_alt'] ?: $p['title']) ?>" loading="lazy"></a><?php endif; ?>
      <div class="card-body"><h3><a href="article/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
      <p><?= e($p['excerpt'] ?: excerpt_of($p['content'],140)) ?></p>
      <div class="meta"><span><?= e($p['author']) ?></span><span>·</span><time datetime="<?= e($p['published_at']) ?>"><?= e(format_date($p['published_at'])) ?></time></div></div>
    </article></div><?php endforeach; ?>
  </div>
  <?php if ($pages>1): ?><nav class="blog-pagination">
    <?php if ($page>1): ?><a href="?q=<?= urlencode($q) ?>&p=<?= $page-1 ?>">← Newer</a><?php endif; ?>
    <span>Page <?= $page ?> of <?= $pages ?></span>
    <?php if ($page<$pages): ?><a href="?q=<?= urlencode($q) ?>&p=<?= $page+1 ?>">Older →</a><?php endif; ?>
  </nav><?php endif; ?><?php endif; ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
