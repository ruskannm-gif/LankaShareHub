<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function sidebarLink(string $href, string $icon, string $label, string $current): string {
    $active = basename($href) === $current ? ' active' : '';
    return "<a href='$href' class='sidebar-link$active'>$icon $label</a>";
}
?>
<aside class="admin-sidebar">
  <div class="sidebar-label">Overview</div>
  <?= sidebarLink('/lankashare/admin/dashboard.php','📊','Dashboard',$currentPage) ?>
  <div class="sidebar-label">Catalogue</div>
  <?= sidebarLink('/lankashare/admin/categories.php','🏷','Categories',$currentPage) ?>
  <?= sidebarLink('/lankashare/admin/items.php','📦','Items',$currentPage) ?>
  <div class="sidebar-label">Operations</div>
  <?= sidebarLink('/lankashare/admin/bookings.php','📅','Bookings',$currentPage) ?>
  <?= sidebarLink('/lankashare/admin/payments.php','💳','Payments',$currentPage) ?>
  <div class="sidebar-label">Users</div>
  <?= sidebarLink('/lankashare/admin/users.php','👥','All Users',$currentPage) ?>
  <div class="sidebar-label">Reports</div>
  <?= sidebarLink('/lankashare/admin/reports.php','📈','Analytics',$currentPage) ?>
  <div style="margin-top:2rem;border-top:1px solid rgba(255,255,255,0.1);padding-top:1rem">
    <a href="/lankashare/index.php" class="sidebar-link">← Back to Site</a>
    <a href="/lankashare/logout.php" class="sidebar-link" style="color:#ff8080">⏻ Logout</a>
  </div>
</aside>
