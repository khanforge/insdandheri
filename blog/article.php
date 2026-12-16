<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/sanitize.php';
$pdo = db();
$slug = trim((string)($_GET['slug']??'')); if ($slug==='') { http_response_code(404); exit('Not found'); }
$st = $pdo->prepare("SELECT p.*,c.name cat_name,c.slug cat_slug,a.display_name author FROM posts p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN admins a ON a.id=p.author_id WHERE p.slug=? AND p.status='published' AND p.published_at<=NOW() LIMIT 1");
$st->execute([$slug]); $post = $st->fetch(); if (!$post) { http_response_code(404); exit('Article not found'); }
$pdo->prepare("UPDATE posts SET views=views+1 WHERE id=?")->execute([(int)$post['id']]);
$rel = $pdo->prepare("SELECT p.slug,p.title,p.featured_image,p.featured_image_alt,p.published_at FROM posts p WHERE p.status='published' AND p.published_at<=NOW() AND p.id<>? AND (p.category_id=? OR ? IS NULL) ORDER BY p.published_at DESC LIMIT 3");
$rel->execute([(int)$post['id'],$post['category_id'],$post['category_id']]); $related = $rel->fetchAll();
$pageTitle = ($post['seo_title'] ?: $post['title']).' — '.SITE_TITLE;
$metaDesc  = $post['meta_description'] ?: excerpt_of($post['content'],160);
$canonical = $post['canonical_url'] ?: (SITE_URL.'article/'.$post['slug']);
$ogImage   = $post['og_image'] ?: ($post['featured_image'] ?: (SITE_URL.'assets/og-default.jpg'));
$bodyClass = 'blog-body article-page';
require __DIR__.'/includes/header.php';
$jsonLd = ['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post['title'],'description'=>$metaDesc,'image'=>$ogImage,'datePublished'=>date('c',strtotime($post['published_at'])),'dateModified'=>date('c',strtotime($post['updated_at'])),'author'=>['@type'=>'Person','name'=>$post['author']],'publisher'=>['@type'=>'Organization','name'=>'International School of Design (INSD) Andheri / Ghatkopar','logo'=>['@type'=>'ImageObject','url'=>SITE_URL.'../images/new-logo.png']],'mainEntityOfPage'=>['@type'=>'WebPage','@id'=>$canonical]];
?>
<script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<article class="blog-article"><div class="container">
  <nav class="breadcrumbs"><a href="<?= e(SITE_URL) ?>">Blog</a>
    <?php if ($post['cat_name']): ?><span>/</span><a href="category/<?= e($post['cat_slug']) ?>"><?= e($post['cat_name']) ?></a><?php endif; ?>
    <span>/</span><span><?= e($post['title']) ?></span></nav>
  <header class="article-head">
    <?php if ($post['cat_name']): ?><a class="cat-label" href="category/<?= e($post['cat_slug']) ?>"><?= e($post['cat_name']) ?></a><?php endif; ?>
    <h1><?= e($post['title']) ?></h1>
    <div class="meta"><span>By <?= e($post['author']) ?></span><span>·</span><time datetime="<?= e($post['published_at']) ?>"><?= e(format_date($post['published_at'])) ?></time></div>
  </header>
  <?php if ($post['featured_image']): ?><figure class="article-hero"><img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['featured_image_alt'] ?: $post['title']) ?>"></figure><?php endif; ?>
  <div class="article-content"><?= sanitize_html($post['content']) ?></div>
  <div class="article-share"><span>Share:</span>
    <?php $su=urlencode($canonical); $stt=urlencode($post['title']); ?>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $su ?>" target="_blank" rel="noopener">Facebook</a>
    <a href="https://twitter.com/intent/tweet?url=<?= $su ?>&text=<?= $stt ?>" target="_blank" rel="noopener">Twitter</a>
    <a href="https://wa.me/?text=<?= $stt ?>%20<?= $su ?>" target="_blank" rel="noopener">WhatsApp</a>
  </div>
</div></article>
<?php if ($related): ?><section class="blog-related"><div class="container"><h2>Related articles</h2><div class="row">
  <?php foreach ($related as $r): ?><div class="col-md-4 col-sm-6"><article class="blog-card">
    <?php if ($r['featured_image']): ?><a class="card-img" href="article/<?= e($r['slug']) ?>"><img src="<?= e($r['featured_image']) ?>" alt="<?= e($r['featured_image_alt'] ?: $r['title']) ?>" loading="lazy"></a><?php endif; ?>
    <div class="card-body"><h3><a href="article/<?= e($r['slug']) ?>"><?= e($r['title']) ?></a></h3>
    <div class="meta"><time datetime="<?= e($r['published_at']) ?>"><?= e(format_date($r['published_at'])) ?></time></div></div>
  </article></div><?php endforeach; ?>
</div></div></section><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
