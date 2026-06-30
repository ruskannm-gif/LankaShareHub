<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle='Manage Categories';
$error='';$success='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $cid=(int)($_POST['cat_id']??0);
    $name=trim($_POST['name']??'');
    $desc=trim($_POST['description']??'');
    $icon=trim($_POST['icon']??'box');
    if ($name) {
        $slug=strtolower(preg_replace('/[^a-z0-9]+/i','-',$name));
        if ($cid) { $pdo->prepare("UPDATE categories SET name=?,slug=?,description=?,icon=? WHERE id=?")->execute([$name,$slug,$desc,$icon,$cid]); $success='Category updated.'; }
        else { $pdo->prepare("INSERT INTO categories (name,slug,description,icon) VALUES (?,?,?,?)")->execute([$name,$slug,$desc,$icon]); $success='Category added.'; }
    }
}
if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_GET['delete']]); header('Location: /lankashare/admin/categories.php?deleted=1'); exit; }

$categories=$pdo->query("SELECT c.*,COUNT(i.id) AS item_count FROM categories c LEFT JOIN items i ON i.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
$editing=null;
if (isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM categories WHERE id=?");$s->execute([(int)$_GET['edit']]);$editing=$s->fetch();}
require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php';?>
  <main class="admin-main">
    <h1>🏷 Categories</h1>
    <?php if($success):?><div class="alert alert-success"><?=esc($success)?></div><?php endif;?>
    <?php if(isset($_GET['deleted'])):?><div class="alert alert-info">Category deleted.</div><?php endif;?>
    <div class="chart-wrap" style="margin-bottom:2rem">
      <h3><?=$editing?'Edit Category':'Add Category'?></h3>
      <form method="POST">
        <?php if($editing):?><input type="hidden" name="cat_id" value="<?=$editing['id']?>"><?php endif;?>
        <div class="form-row">
          <div class="form-group"><label>Category Name *</label><input type="text" name="name" required value="<?=esc($editing['name']??'')?>"></div>
          <div class="form-group"><label>Icon (FontAwesome)</label><input type="text" name="icon" value="<?=esc($editing['icon']??'box')?>" placeholder="bicycle, camera, tool…"></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description"><?=esc($editing['description']??'')?></textarea></div>
        <div style="display:flex;gap:.75rem">
          <button type="submit" class="btn btn-primary"><?=$editing?'Update':'Add Category'?></button>
          <?php if($editing):?><a href="/lankashare/admin/categories.php" class="btn btn-secondary">Cancel</a><?php endif;?>
        </div>
      </form>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Items</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($categories as $c):?>
          <tr>
            <td><?=$c['id']?></td>
            <td><strong><?=esc($c['name'])?></strong></td>
            <td><span class="tag"><?=esc($c['slug'])?></span></td>
            <td><?=$c['item_count']?></td>
            <td style="display:flex;gap:.3rem">
              <a href="/lankashare/admin/categories.php?edit=<?=$c['id']?>" class="btn btn-sm btn-secondary">✏</a>
              <a href="/lankashare/admin/categories.php?delete=<?=$c['id']?>" class="btn btn-sm btn-danger" data-confirm="Delete '<?=esc($c['name'])?>'?">🗑</a>
            </td>
          </tr>
          <?php endforeach;?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php renderFooter();?>
