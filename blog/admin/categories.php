<?php
declare(strict_types=1);
require_once __DIR__.'/includes/auth.php';
admin_require();
$pdo = db(); $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    if (($_POST['action']??'')==='create') {
        $name=trim((string)($_POST['name']??'')); $desc=trim((string)($_POST['description']??''));
        if ($name==='') $errors[]='Name is required.';
        else { $slug=unique_slug($pdo,'categories',slugify($name)); $pdo->prepare("INSERT INTO categories (name,slug,description) VALUES (?,?,?)")->execute([$name,$slug,$desc?:null]); redirect('categories.php'); }
    }
    if (($_POST['action']??'')==='delete') { $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)($_POST['id']??0)]); redirect('categories.php'); }
}
$cats = $pdo->query("SELECT c.*,COUNT(p.id) cnt FROM categories c LEFT JOIN posts p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
?><!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Categories — INSD Journal</title>
<link href="/blog/admin/assets/admin.css" rel="stylesheet">
</head><body class="admin-body">
<?php require __DIR__.'/partials/nav.php'; ?>
<main class="admin-main">
  <h1>Categories</h1>
  <?php foreach ($errors as $err): ?><div class="admin-error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" class="admin-form admin-form-inline"><?= csrf_field() ?>
    <input type="hidden" name="action" value="create">
    <label>Name<input type="text" name="name" required></label>
    <label>Description<input type="text" name="description"></label>
    <button type="submit" class="btn">Add category</button>
  </form>
  <table class="admin-table">
    <thead><tr><th>Name</th><th>Slug</th><th>Description</th><th>Posts</th><th></th></tr></thead>
    <tbody><?php foreach ($cats as $c): ?><tr>
      <td><?= e($c['name']) ?></td><td><code><?= e($c['slug']) ?></code></td><td><?= e($c['description']) ?></td><td><?= (int)$c['cnt'] ?></td>
      <td><form method="post" onsubmit="return confirm('Delete this category?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button type="submit" class="link-danger">Delete</button></form></td>
    </tr><?php endforeach; ?></tbody>
  </table>
</main></body></html>
