<?php
require_once __DIR__.'/includes/db.php';
$pageTitle = 'Browse Items';

$catId  = isset($_GET['cat'])  ? (int)$_GET['cat']  : 0;
$search = isset($_GET['q'])    ? trim($_GET['q'])    : '';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql    = "SELECT i.*, c.name AS cat_name, c.icon AS cat_icon FROM items i JOIN categories c ON c.id=i.category_id WHERE i.status='available'";
$params = [];
if ($catId)  { $sql .= " AND i.category_id=?"; $params[] = $catId; }
if ($search) { $sql .= " AND (i.name LIKE ? OR i.description LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY i.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$iconMap = ['bicycle'=>'fa-bicycle','camera'=>'fa-camera','tool'=>'fa-wrench','dress'=>'fa-vest','speaker'=>'fa-volume-high'];
require_once __DIR__.'/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <h1>Rent <em>anything</em> you need,<br>return when you're done.</h1>
    <p>Bikes, cameras, tools, dresses and event equipment — all in one place.</p>
  </div>
</section>
<div class="container">
  <section class="section">
    <div class="filter-bar">
      <form method="GET" style="display:contents">
        <input type="search" name="q" id="item-search" placeholder="Search items…" value="<?= esc($search) ?>">
        <button type="submit" class="btn btn-secondary btn-sm"> Search</button>
      </form>
      <a class="cat-pill <?= !$catId ? 'active':'' ?>" href="/lankashare/index.php">All</a>
      <?php foreach ($categories as $cat): ?>
        <a class="cat-pill <?= $catId==$cat['id'] ? 'active':'' ?>"
           href="/lankashare/index.php?cat=<?= $cat['id'] ?><?= $search ? '&q='.urlencode($search):'' ?>">
          <?= esc($cat['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php if (empty($items)): ?>
      <div class="empty-state">📦<p>No items found.</p></div>
    <?php else: ?>
    <div class="items-grid">
      <?php foreach ($items as $item):
        $icon = $iconMap[$item['cat_icon']] ?? 'fa-box';
      ?>
      <div class="item-card" data-name="<?= esc($item['name']) ?>" onclick="location.href='/lankashare/item.php?id=<?= $item['id'] ?>'">
        <div class="item-card-img">
          <?php if ($item['image_path'] && file_exists(__DIR__.'/'.$item['image_path'])): ?>
            <img src="/lankashare/<?= esc($item['image_path']) ?>" alt="<?= esc($item['name']) ?>">
          <?php else: ?>
            
          <?php endif; ?>
        </div>
        <div class="item-card-body">
          <div class="item-card-cat"><?= esc($item['cat_name']) ?></div>
          <div class="item-card-name"><?= esc($item['name']) ?></div>
          <div class="item-card-desc"><?= esc($item['description'] ?? '') ?></div>
          <div class="item-card-footer">
            <div class="item-price"><?= money($item['price_per_day']) ?> <span>/ day</span></div>
            <span class="btn btn-primary btn-sm">View</span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </section>
</div>
<?php renderFooter(); ?>
