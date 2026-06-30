<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle = 'Dashboard';

$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalItems    = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status IN ('Approved','Returned')")->fetchColumn();
$pendingCount  = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn();

$recentBookings = $pdo->query("
    SELECT b.*, u.full_name, i.name AS item_name
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN items i ON i.id = b.item_id
    ORDER BY b.created_at DESC LIMIT 8
")->fetchAll();

require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php'; ?>
  <main class="admin-main">
    <h1>📊 Dashboard</h1>

    <!-- Stat Cards -->
    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-num"><?= $totalUsers ?></div>
        <div class="stat-label">Registered Users</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-num"><?= $totalItems ?></div>
        <div class="stat-label">Total Items</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-num"><?= $totalBookings ?></div>
        <div class="stat-label">Total Bookings</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-num" style="font-size:1.3rem"><?= money($totalRevenue) ?></div>
        <div class="stat-label">Total Revenue</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-num" style="color:var(--warning)"><?= $pendingCount ?></div>
        <div class="stat-label">Pending Bookings</div>
      </div>
    </div>

    <!-- Recent Bookings -->
    <h3 style="margin-bottom:1rem">🕐 Recent Bookings</h3>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Item</th>
            <th>Dates</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentBookings)): ?>
            <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--text3)">No bookings yet.</td></tr>
          <?php else: foreach ($recentBookings as $b): ?>
          <tr>
            <td><strong>#<?= $b['id'] ?></strong></td>
            <td><?= esc($b['full_name']) ?></td>
            <td><?= esc($b['item_name']) ?></td>
            <td style="font-size:.8rem"><?= $b['start_date'] ?> → <?= $b['end_date'] ?></td>
            <td><?= money($b['total_price']) ?></td>
            <td><?= statusBadge($b['status']) ?></td>
            <td><a href="/lankashare/admin/bookings.php" class="btn btn-sm btn-secondary">Manage</a></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Quick Links -->
    <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:2rem">
      <a href="/lankashare/admin/categories.php" class="btn btn-secondary">🏷 Categories</a>
      <a href="/lankashare/admin/items.php"      class="btn btn-secondary">📦 Items</a>
      <a href="/lankashare/admin/bookings.php"   class="btn btn-secondary">📅 Bookings</a>
      <a href="/lankashare/admin/payments.php"   class="btn btn-secondary">💳 Payments</a>
      <a href="/lankashare/admin/users.php"      class="btn btn-secondary">👥 Users</a>
      <a href="/lankashare/admin/reports.php"    class="btn btn-secondary">📈 Reports</a>
    </div>
  </main>
</div>
<?php renderFooter(); ?>
