<?php
declare(strict_types=1);
require_once __DIR__.'/includes/auth.php';
require_once dirname(__DIR__).'/includes/sanitize.php';
admin_require();
$pdo = db(); $id = (int)($_GET['id']??0);
$post = ['id'=>0,'title'=>'','slug'=>'','excerpt'=>'','content'=>'','featured_image'=>'','featured_image_alt'=>'','og_image'=>'','category_id'=>null,'status'=>'draft','is_featured'=>0,'seo_title'=>'','meta_description'=>'','canonical_url'=>'','published_at'=>null];
if ($id>0) {
    $st = $pdo->prepare("SELECT * FROM posts WHERE id=? LIMIT 1"); $st->execute([$id]); $f=$st->fetch();
    if (!$f) { http_response_code(404); exit('Post not found'); } $post=$f;
}

$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $title=trim((string)($_POST['title']??'')); $slugIn=trim((string)($_POST['slug']??''));
    $excerpt=trim((string)($_POST['excerpt']??'')); $content=(string)($_POST['content']??'');
    $catId = ($_POST['category_id']??'')!=='' ? (int)$_POST['category_id'] : null;
    $status = in_array($_POST['status']??'', ['draft','scheduled','published'], true) ? $_POST['status'] : 'draft';
    $featured = !empty($_POST['is_featured'])?1:0;
    $seoTitle=trim((string)($_POST['seo_title']??'')); $metaDesc=trim((string)($_POST['meta_description']??''));
    $canonical=trim((string)($_POST['canonical_url']??'')); $pubAt=trim((string)($_POST['published_at']??''));
    $altText=trim((string)($_POST['featured_image_alt']??''));
    if ($title==='') $errors[]='Title is required.';
    if ($content==='') $errors[]='Content is required.';
    $featured_image=$post['featured_image']; $og_image=$post['og_image'];
    if (!empty($_FILES['featured_image']['name'])) {
        $f=$_FILES['featured_image'];
        if ($f['error']===UPLOAD_ERR_OK) {
            if ($f['size']>MAX_UPLOAD_BYTES) $errors[]='Featured image exceeds '.(MAX_UPLOAD_BYTES/1048576).' MB.';
            else {
                $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
                if (!in_array($mime, ALLOWED_IMAGE_MIME, true)) $errors[]='Unsupported image type.';
                else {
                    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0755,true);
                    $ext=match($mime){'image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif',default=>'bin'};
                    $fname=date('Ymd-His').'-'.bin2hex(random_bytes(4)).'.'.$ext;
                    if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR.'/'.$fname)) $featured_image='/blog/uploads/'.$fname;
                    else $errors[]='Could not save uploaded image.';
                }
            }
        } elseif ($f['error']!==UPLOAD_ERR_NO_FILE) $errors[]='Upload error ('.$f['error'].').';
    }
    if (!$errors) {
        $slug = $slugIn!=='' ? slugify($slugIn) : slugify($title);
        $slug = unique_slug($pdo,'posts',$slug,$id>0?$id:null);
        $clean = sanitize_html($content);
        $pubAtDb=null;
        if ($status==='published') $pubAtDb = $pubAt!=='' ? date('Y-m-d H:i:s',strtotime($pubAt)) : date('Y-m-d H:i:s');
        elseif ($status==='scheduled' && $pubAt!=='') $pubAtDb = date('Y-m-d H:i:s',strtotime($pubAt));
        if ($id>0) {
            $pdo->prepare("UPDATE posts SET title=?,slug=?,excerpt=?,content=?,featured_image=?,featured_image_alt=?,og_image=?,category_id=?,status=?,is_featured=?,seo_title=?,meta_description=?,canonical_url=?,published_at=? WHERE id=?")->execute([$title,$slug,$excerpt,$clean,$featured_image,$altText,$og_image,$catId,$status,$featured,$seoTitle,$metaDesc,$canonical,$pubAtDb,$id]);
        } else {
            $authorId=(int)$_SESSION['admin_id'];
            $pdo->prepare("INSERT INTO posts (title,slug,excerpt,content,featured_image,featured_image_alt,og_image,category_id,author_id,status,is_featured,seo_title,meta_description,canonical_url,published_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute([$title,$slug,$excerpt,$clean,$featured_image,$altText,$og_image,$catId,$authorId,$status,$featured,$seoTitle,$metaDesc,$canonical,$pubAtDb]);
            $id=(int)$pdo->lastInsertId();
        }
        redirect('post-edit.php?id='.$id.'&saved=1');
    }
}

$cats = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();
?><!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $id?'Edit':'New' ?> article — INSD Journal</title>
<link href="/blog/admin/assets/admin.css" rel="stylesheet">
</head><body class="admin-body">
<?php require __DIR__.'/partials/nav.php'; ?>
<main class="admin-main">
  <h1><?= $id?'Edit article':'New article' ?></h1>
  <?php if (!empty($_GET['saved'])): ?><div class="admin-success">Saved.</div><?php endif; ?>
  <?php foreach ($errors as $err): ?><div class="admin-error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <label>Title<input type="text" name="title" value="<?= e($_POST['title']??$post['title']) ?>" required></label>
    <label>Slug (leave empty to auto-generate)<input type="text" name="slug" value="<?= e($_POST['slug']??$post['slug']) ?>"></label>
    <label>Excerpt<textarea name="excerpt" rows="3"><?= e($_POST['excerpt']??$post['excerpt']) ?></textarea></label>
    <label>Content<textarea id="editor" name="content" rows="18"><?= e($_POST['content']??$post['content']) ?></textarea></label>
    <label>Category<select name="category_id"><option value="">— none —</option>
      <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ((int)($_POST['category_id']??$post['category_id'])===(int)$c['id'])?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select></label>
    <label>Status<select name="status">
      <?php foreach (['draft','scheduled','published'] as $s): ?><option value="<?= $s ?>" <?= (($_POST['status']??$post['status'])===$s)?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
    </select></label>
    <label>Publish / schedule date (optional; YYYY-MM-DD HH:MM)<input type="text" name="published_at" value="<?= e($_POST['published_at']??($post['published_at']?date('Y-m-d H:i',strtotime($post['published_at'])):'')) ?>" placeholder="2026-01-15 10:00"></label>
    <label class="checkbox"><input type="checkbox" name="is_featured" value="1" <?= (!empty($_POST['is_featured'])||!empty($post['is_featured']))?'checked':'' ?>> Mark as featured</label>
    <fieldset><legend>Featured image</legend>
      <?php if ($post['featured_image']): ?><img src="<?= e($post['featured_image']) ?>" alt="" style="max-width:260px;border-radius:6px"><?php endif; ?>
      <input type="file" name="featured_image" accept="image/*">
      <label>Image alt text<input type="text" name="featured_image_alt" value="<?= e($_POST['featured_image_alt']??$post['featured_image_alt']) ?>"></label>
    </fieldset>
    <fieldset><legend>SEO</legend>
      <label>SEO title<input type="text" name="seo_title" value="<?= e($_POST['seo_title']??$post['seo_title']) ?>"></label>
      <label>Meta description<textarea name="meta_description" rows="2"><?= e($_POST['meta_description']??$post['meta_description']) ?></textarea></label>
      <label>Canonical URL (optional)<input type="url" name="canonical_url" value="<?= e($_POST['canonical_url']??$post['canonical_url']) ?>"></label>
    </fieldset>
    <button type="submit" class="btn">Save article</button>
  </form>
</main>
<script src="<?= e(SITE_URL) ?>admin/assets/editor.js"></script>
</body></html>
