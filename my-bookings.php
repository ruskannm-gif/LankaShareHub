<?php
require_once __DIR__.'/includes/db.php';
requireLogin();
$pageTitle = 'My Bookings';

$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$_SESSION['user_id']]);

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['cancel_id'])) {
    $bid = (int)$_POST['cancel_id'];
    $pdo->prepare("UPDATE bookings SET status='Cancelled' WHERE id=? AND user_id=? AND status IN ('Pending','Approved')")
        ->execute([$bid, $_SESSION['user_id']]);
    header('Location: /lankashare/my-bookings.php?msg=cancelled'); exit;
}

$stmt = $pdo->prepare("
  SELECT b.*, i.name AS item_name, i.image_path, c.name AS cat_name
  FROM bookings b JOIN items i ON i.id=b.item_id JOIN categories c ON c.id=i.category_id
  WHERE b.user_id=? ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
require_once __DIR__.'/includes/header.php';
?>
<div class="container">
  <div class="section">
    <div class="section-header">
      <h2>My Bookings</h2>
      <a href="/lankashare/index.php" class="btn btn-secondary btn-sm">+ Browse Items</a>
    </div>
    <?php if (isset($_GET['booked'])): ?><div class="alert alert-success">✔ Booking submitted! Awaiting admin approval.</div><?php endif; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg']==='cancelled'): ?><div class="alert alert-info">ℹ Booking cancelled.</div><?php endif; ?>
    <?php if (empty($bookings)): ?>
      <div class="empty-state">📅<p>No bookings yet.</p><a href="/lankashare/index.php" class="btn btn-primary mt-2">Browse Items</a></div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Item</th><th>Dates</th><th>Days</th><th>Total</th><th>Late Fee</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
          <tr>
            <td><strong>#<?= $b['id'] ?></strong></td>
            <td><strong><?= esc($b['item_name']) ?></strong><br><small class="tag"><?= esc($b['cat_name']) ?></small></td>
            <td style="font-size:.8rem"><?= esc($b['start_date']) ?><br>→ <?= esc($b['end_date']) ?></td>
            <td><?= $b['total_days'] ?></td>
            <td><?= money($b['total_price']) ?></td>
            <td><?= $b['late_penalty'] > 0 ? '<span style="color:var(--danger)">'.money($b['late_penalty']).'</span>' : '—' ?></td>
            <td><?= statusBadge($b['status']) ?></td>
                        <td>
              <a href="/lankashare/item.php?id=<?= $b['item_id'] ?>" class="btn btn-sm btn-secondary">View</a>
              <?php if (in_array($b['status'], ['Pending','Approved'])): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="cancel_id" value="<?= $b['id'] ?>">
                <button class="btn btn-sm btn-danger" data-confirm="Cancel this booking?">Cancel</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php renderFooter(); ?>
