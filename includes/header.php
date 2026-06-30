<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$notifCount = 0;
if (!empty($_SESSION['user_id'])) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $stmt->execute([$_SESSION['user_id']]);
    $notifCount = (int)$stmt->fetchColumn();
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($pageTitle ?? 'LankaShare Hub') ?> — LankaShare Hub</title>
<link rel="stylesheet" href="/lankashare/assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="/lankashare/index.php" class="nav-brand">Lanka<span>Share</span></a>
  <div class="nav-links">
    <a href="/lankashare/index.php">Browse</a>
    <?php if (isLoggedIn()): ?>
      <?php if (!isAdmin()): ?>
        <a href="/lankashare/my-bookings.php">My Bookings
          <?php if ($notifCount): ?><span class="notif-dot"><?= $notifCount ?></span><?php endif; ?>
        </a>
        <a href="/lankashare/profile.php">Profile</a>
      <?php endif; ?>
      <?php if (isAdmin()): ?>
        <a href="/lankashare/admin/dashboard.php" class="btn-nav-admin">Admin Panel</a>
      <?php endif; ?>
      <a href="/lankashare/logout.php" class="btn-nav-logout">Logout</a>
    <?php else: ?>
      <a href="/lankashare/login.php">Login</a>
      <a href="/lankashare/register.php" class="btn-nav-cta">Register Free</a>
    <?php endif; ?>
  </div>
  <button class="nav-toggle" onclick="this.closest('nav').classList.toggle('open')">&#9776;</button>
</nav>
<?php
function renderFooter(): void { ?>
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand">Lanka<span>Share</span> Hub</div>
    <div class="footer-links">
      <a href="/lankashare/index.php">Browse Items</a>
      <?php if (isLoggedIn() && !isAdmin()): ?>
        <a href="/lankashare/my-bookings.php">My Bookings</a>
      <?php elseif (!isLoggedIn()): ?>
        <a href="/lankashare/register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</footer>
<script src="/lankashare/assets/js/main.js"></script>
</body>
</html>
<?php } ?>
