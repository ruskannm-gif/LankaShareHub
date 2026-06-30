<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle = 'Reports & Analytics';

$stats = [
  'total_users'    => $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
  'total_items'    => $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn(),
  'total_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
  'total_revenue'  => $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status IN ('Approved','Returned')")->fetchColumn(),
  'late_fees'      => $pdo->query("SELECT COALESCE(SUM(late_penalty),0) FROM bookings WHERE late_penalty>0")->fetchColumn(),
  'pending'        => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn(),
  'approved'       => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Approved'")->fetchColumn(),
  'returned'       => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Returned'")->fetchColumn(),
  'cancelled'      => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Cancelled'")->fetchColumn(),
  'rejected'       => $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Rejected'")->fetchColumn(),
];

$topItems = $pdo->query("
  SELECT i.name, COUNT(b.id) AS cnt, COALESCE(SUM(b.total_price),0) AS rev
  FROM items i
  LEFT JOIN bookings b ON b.item_id=i.id AND b.status IN ('Approved','Returned')
  GROUP BY i.id ORDER BY cnt DESC LIMIT 8
")->fetchAll();

require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <h1>📈 Reports & Analytics</h1>

    <div class="stat-grid">
      <div class="stat-card"><div class="stat-icon">👤</div><div class="stat-num"><?= $stats['total_users'] ?></div><div class="stat-label">Total Users</div></div>
      <div class="stat-card"><div class="stat-icon">📦</div><div class="stat-num"><?= $stats['total_items'] ?></div><div class="stat-label">Items Listed</div></div>
      <div class="stat-card"><div class="stat-icon">📅</div><div class="stat-num"><?= $stats['total_bookings'] ?></div><div class="stat-label">Total Bookings</div></div>
      <div class="stat-card"><div class="stat-icon">💰</div><div class="stat-num" style="font-size:1.2rem"><?= money($stats['total_revenue']) ?></div><div class="stat-label">Total Revenue</div></div>
      <div class="stat-card"><div class="stat-icon">⏱</div><div class="stat-num" style="font-size:1.2rem"><?= money($stats['late_fees']) ?></div><div class="stat-label">Late Fee Revenue</div></div>
    </div>

    <h3 style="margin-bottom:1rem">Booking Status Breakdown</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:1rem;margin-bottom:2rem">
      <?php foreach([
        ['Pending',   $stats['pending'],   'badge-pending'],
        ['Approved',  $stats['approved'],  'badge-approved'],
        ['Returned',  $stats['returned'],  'badge-returned'],
        ['Cancelled', $stats['cancelled'], 'badge-cancelled'],
        ['Rejected',  $stats['rejected'],  'badge-rejected'],
      ] as [$label,$count,$badge]): ?>
      <div class="stat-card" style="align-items:center;text-align:center">
        <div class="stat-num"><?= $count ?></div>
        <span class="badge <?= $badge ?>"><?= $label ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <h3 style="margin-bottom:1rem">🏆 Top Items by Bookings</h3>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Rank</th><th>Item Name</th><th>Total Bookings</th><th>Revenue</th></tr></thead>
        <tbody>
          <?php if (empty($topItems)): ?>
            <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text3)">No data yet.</td></tr>
          <?php else: foreach ($topItems as $i => $row): ?>
          <tr>
            <td><strong>#<?= $i+1 ?></strong></td>
            <td><strong><?= esc($row['name']) ?></strong></td>
            <td><?= $row['cnt'] ?></td>
            <td><?= money($row['rev']) ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php renderFooter(); ?>
