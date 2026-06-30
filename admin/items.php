<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle='Manage Items';
$error='';$success='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $iid=(int)($_POST['item_id']??0);
    $catId=(int)$_POST['category_id'];
    $name=trim($_POST['name']??'');
    $desc=trim($_POST['description']??'');
    $price=(float)$_POST['price_per_day'];
    $dep=(float)($_POST['deposit']??0);
    $status=$_POST['status']??'available';
    $imgPath=$_POST['existing_img']??null;
    if (!empty($_FILES['image']['name'])) {
        $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
        if (!in_array($ext,['jpg','jpeg','png','webp'])) { $error='Invalid image format.'; }
        elseif ($_FILES['image']['size']>3*1024*1024) { $error='Image must be under 3MB.'; }
        else {
            $fname='uploads/items/'.uniqid().'.'.$ext;
            $dest=dirname(__DIR__).'/'.$fname;
            if(!is_dir(dirname($dest)))mkdir(dirname($dest),0775,true);
            move_uploaded_file($_FILES['image']['tmp_name'],$dest);
            $imgPath=$fname;
        }
    }
    if (!$error && $name && $catId && $price>0) {
        if ($iid) {
            $pdo->prepare("UPDATE items SET category_id=?,name=?,description=?,price_per_day=?,deposit=?,image_path=?,status=? WHERE id=?")->execute([$catId,$name,$desc,$price,$dep,$imgPath,$status,$iid]);
            $success='Item updated.';
        } else {
            $pdo->prepare("INSERT INTO items (category_id,name,description,price_per_day,deposit,image_path,status) VALUES (?,?,?,?,?,?,?)")->execute([$catId,$name,$desc,$price,$dep,$imgPath,$status]);
            $success='Item added.';
        }
    } elseif(!$error) { $error='Fill all required fields.'; }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM items WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: /lankashare/admin/items.php?deleted=1'); exit;
}

$categories=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$items=$pdo->query("SELECT i.*,c.name AS cat_name FROM items i JOIN categories c ON c.id=i.category_id ORDER BY i.created_at DESC")->fetchAll();
$editing=null;
if (isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM items WHERE id=?");$s->execute([(int)$_GET['edit']]);$editing=$s->fetch();}
require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php';?>
  <main class="admin-main">
    <h1>📦 Items</h1>
    <?php if($error):?><div class="alert alert-error">⚠ <?=esc($error)?></div><?php endif;?>
    <?php if($success):?><div class="alert alert-success">✔ <?=esc($success)?></div><?php endif;?>
    <?php if(isset($_GET['deleted'])):?><div class="alert alert-info">Item deleted.</div><?php endif;?>
    <div class="chart-wrap" style="margin-bottom:2rem">
      <h3><?=$editing?'Edit Item':'Add New Item'?></h3>
      <form method="POST" enctype="multipart/form-data">
        <?php if($editing):?><input type="hidden" name="item_id" value="<?=$editing['id']?>"><input type="hidden" name="existing_img" value="<?=esc($editing['image_path']??'')?>"> <?php endif;?>
        <div class="form-row">
          <div class="form-group"><label>Item Name *</label><input type="text" name="name" required value="<?=esc($editing['name']??'')?>"></div>
          <div class="form-group"><label>Category *</label><select name="category_id" required><?php foreach($categories as $c):?><option value="<?=$c['id']?>" <?=($editing['category_id']??0)==$c['id']?'selected':''?>><?=esc($c['name'])?></option><?php endforeach;?></select></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description"><?=esc($editing['description']??'')?></textarea></div>
        <div class="form-row">
          <div class="form-group"><label>Price per Day (LKR) *</label><input type="number" name="price_per_day" step="0.01" min="0" required value="<?=$editing['price_per_day']??''?>"></div>
          <div class="form-group"><label>Security Deposit (LKR)</label><input type="number" name="deposit" step="0.01" min="0" value="<?=$editing['deposit']??'0'?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Status</label><select name="status"><option value="available" <?=($editing['status']??'')==='available'?'selected':''?>>Available</option><option value="unavailable" <?=($editing['status']??'')==='unavailable'?'selected':''?>>Unavailable</option></select></div>
          <div class="form-group"><label>Image (jpg/png/webp, max 3MB)</label><input type="file" id="img-upload" name="image" accept="image/*"><?php if($editing&&$editing['image_path']):?><div class="form-hint">Current: <?=esc(basename($editing['image_path']))?></div><?php endif;?><img id="img-preview" style="display:none;max-width:120px;max-height:80px;border-radius:6px;margin-top:.5rem;object-fit:cover" src="" alt="Preview"></div>
        </div>
        <div style="display:flex;gap:.75rem">
          <button type="submit" class="btn btn-primary"><?=$editing?'Update Item':'Add Item'?></button>
          <?php if($editing):?><a href="/lankashare/admin/items.php" class="btn btn-secondary">Cancel</a><?php endif;?>
        </div>
      </form>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Category</th><th>Price/Day</th><th>Deposit</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($items as $it):?>
          <tr>
            <td><?=$it['id']?></td>
            <td><strong><?=esc($it['name'])?></strong></td>
            <td><?=esc($it['cat_name'])?></td>
            <td><?=money($it['price_per_day'])?></td>
            <td><?=money($it['deposit'])?></td>
            <td><?=$it['status']==='available'?'<span class="badge badge-approved">Available</span>':'<span class="badge badge-cancelled">Unavailable</span>'?></td>
            <td style="display:flex;gap:.3rem">
              <a href="/lankashare/admin/items.php?edit=<?=$it['id']?>" class="btn btn-sm btn-secondary">✏</a>
              <a href="/lankashare/admin/items.php?delete=<?=$it['id']?>" class="btn btn-sm btn-danger" data-confirm="Delete this item?">🗑</a>
            </td>
          </tr>
          <?php endforeach;?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php renderFooter();?>
