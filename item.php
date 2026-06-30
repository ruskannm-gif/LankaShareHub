<?php
require_once __DIR__.'/includes/db.php';
$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT i.*, c.name AS cat_name, c.icon AS cat_icon FROM items i JOIN categories c ON c.id=i.category_id WHERE i.id=?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { header('Location: /lankashare/index.php'); exit; }

$pageTitle = $item['name'];
$error = '';
$iconMap = ['bicycle'=>'fa-bicycle','camera'=>'fa-camera','tool'=>'fa-wrench','dress'=>'fa-vest','speaker'=>'fa-volume-high'];
$icon = $iconMap[$item['cat_icon']] ?? 'fa-box';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $start = $_POST['start_date'] ?? '';
    $end   = $_POST['end_date']   ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if (!$start || !$end || $start >= $end) {
        $error = 'Please select valid start and end dates.';
    } else {
        $conflict = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE item_id=? AND status IN ('Pending','Approved') AND start_date<=? AND end_date>=?");
        $conflict->execute([$id, $end, $start]);
        if ($conflict->fetchColumn() > 0) {
            $error = 'Sorry, this item is already booked for the selected dates.';
        } else {
            $days  = (int)ceil((strtotime($end) - strtotime($start)) / 86400);
            $total = $days * $item['price_per_day'];
            $pdo->prepare("INSERT INTO bookings (user_id,item_id,start_date,end_date,total_days,total_price,notes) VALUES (?,?,?,?,?,?,?)")
                ->execute([$_SESSION['user_id'], $id, $start, $end, $days, $total, $notes]);
            $bId = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO payments (booking_id,amount) VALUES (?,?)")->execute([$bId, $total]);
            $admins = $pdo->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
            foreach ($admins as $a) addNotification($pdo, $a['id'], "New booking #{$bId} for \"{$item['name']}\" by {$_SESSION['full_name']}.");
            addNotification($pdo, $_SESSION['user_id'], "Your booking #{$bId} for \"{$item['name']}\" is pending approval.");
            header("Location: /lankashare/my-bookings.php?booked=1");
            exit;
        }
    }
}
require_once __DIR__.'/includes/header.php';
?>
<div class="container">
  <div class="detail-grid">
    <div>
      <div style="margin-bottom:0.75rem"><a href="/lankashare/index.php" style="color:var(--text3);font-size:.85rem">← Back to browse</a></div>
      <div class="item-card-cat"><?= esc($item['cat_name']) ?></div>
      <h1 style="margin:0.4rem 0 1rem"><?= esc($item['name']) ?></h1>
      <div class="detail-img">
        <?php if ($item['image_path'] && file_exists(__DIR__.'/'.$item['image_path'])): ?>
          <img src="/lankashare/<?= esc($item['image_path']) ?>" alt="<?= esc($item['name']) ?>">
        <?php else: ?>
          
        <?php endif; ?>
      </div>
      <div style="margin-top:1.75rem">
        <h3>About this item</h3>
        <p style="margin-top:.5rem"><?= nl2br(esc($item['description'] ?? '')) ?></p>
        <div style="margin-top:1.25rem;display:flex;gap:1rem;flex-wrap:wrap">
          <div class="tag">🏷<?= money($item['price_per_day']) ?>/day</div>
          <div class="tag">🛡Deposit: <?= money($item['deposit']) ?></div>
          <div class="tag">✔<?= ucfirst($item['status']) ?></div>
        </div>
      </div>
    </div>
    <div>
      <div class="booking-card">
        <h3>Book this item</h3>
        <div class="price-display">
          <div class="price-big"><?= money($item['price_per_day']) ?></div>
          <div class="price-unit">per day · Deposit: <?= money($item['deposit']) ?></div>
        </div>
        <?php if (!isLoggedIn()): ?>
          <div class="alert alert-info" style="flex-direction:column;align-items:flex-start;gap:.75rem">
            <strong>Login Required to Book</strong>
            <p style="margin:0;font-size:.85rem;color:var(--text2)">Create a free account to book this item.</p>
            <div style="display:flex;gap:.5rem;flex-wrap:wrap">
              <a href="/lankashare/register.php" class="btn btn-primary btn-sm">Register Free</a>
              <a href="/lankashare/login.php" class="btn btn-secondary btn-sm">Login</a>
            </div>
          </div>
        <?php elseif ($item['status'] !== 'available'): ?>
          <div class="alert alert-error">🚫 Currently unavailable.</div>
        <?php else: ?>
          <?php if ($error): ?><div class="alert alert-error">⚠ <?= esc($error) ?></div><?php endif; ?>
          <form method="POST">
            <input type="hidden" id="item_id" value="<?= $id ?>">
            <div class="form-group"><label>Start date</label><input type="date" id="start_date" name="start_date" required></div>
            <div class="form-group"><label>End date</label><input type="date" id="end_date" name="end_date" required></div>
            <div id="avail-indicator" class="availability-indicator avail-check" style="display:none"></div>
            <div id="price-calc" style="display:none;margin:1rem 0">
              <div class="calc-row"><span>Rental days</span><span id="calc-days">—</span></div>
              <div class="calc-row"><span>Rental price</span><span id="calc-price">—</span></div>
              <div class="calc-row"><span>Security deposit</span><span id="calc-deposit">—</span></div>
            </div>
            <div class="form-group"><label>Notes (optional)</label><textarea name="notes" placeholder="Any special requirements…"></textarea></div>
             <p style="font-size:.78rem;color:var(--text2);margin-bottom:.75rem">
                By booking, you agree to return the item on time and in good condition. Late returns incur a 1.5× daily penalty.
              </p>
              <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.85rem">
                <input type="checkbox" name="agreed_terms" value="1" style="width:16px;height:16px;accent-color:var(--accent)">
                I have read and agree to the <a href="/lankashare/agreement.php?item_id=<?= $id ?>" target="_blank">Rental Agreement</a>
              </label>
            

            <button id="book-btn" type="submit" class="btn btn-primary btn-block" disabled>
              📅 Request Booking
            </button>
          </form>
          <p style="font-size:.78rem;color:var(--text3);margin-top:.75rem;text-align:center">Subject to admin approval.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php renderFooter(); ?>
