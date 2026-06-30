<?php
require_once __DIR__.'/includes/db.php';
requireLogin();
$pageTitle = 'My Profile';
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $addr  = trim($_POST['address'] ?? '');
    $curPw = $_POST['current_password'] ?? '';
    $newPw = $_POST['new_password'] ?? '';
    $conf  = $_POST['confirm_password'] ?? '';
    $stmt  = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!password_verify($curPw, $user['password_hash'])) {
        $error = 'Current password is incorrect.';
    } else {
        $hash = $user['password_hash'];
        if ($newPw) {
            if (strlen($newPw) < 8) { $error = 'New password must be at least 8 characters.'; }
            elseif ($newPw !== $conf) { $error = 'New passwords do not match.'; }
            else { $hash = password_hash($newPw, PASSWORD_BCRYPT); }
        }
        if (!$error) {
            $pdo->prepare("UPDATE users SET full_name=?,phone=?,address=?,password_hash=? WHERE id=?")
                ->execute([$name,$phone,$addr,$hash,$_SESSION['user_id']]);
            $_SESSION['full_name'] = $name;
            $success = 'Profile updated!';
        }
    }
}
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$bStats = $pdo->prepare("SELECT status, COUNT(*) AS cnt FROM bookings WHERE user_id=? GROUP BY status");
$bStats->execute([$_SESSION['user_id']]);
$bStatRows = $bStats->fetchAll(PDO::FETCH_KEY_PAIR);
require_once __DIR__.'/includes/header.php';
?>
<div class="container" style="max-width:700px;padding:3rem 1.5rem">
  <h2 style="margin-bottom:.25rem">My Profile</h2>
  <p style="margin-bottom:2rem">Manage your account details</p>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem">
    <?php foreach ([['Pending','badge-pending'],['Approved','badge-approved'],['Returned','badge-returned'],['Cancelled','badge-cancelled']] as [$s,$cls]): ?>
    <div class="stat-card" style="align-items:center;text-align:center;padding:1rem">
      <div class="stat-num" style="font-size:1.6rem"><?= $bStatRows[$s] ?? 0 ?></div>
      <span class="badge <?= $cls ?>"><?= $s ?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if ($error): ?><div class="alert alert-error">⚠ <?= esc($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success">✔ <?= esc($success) ?></div><?php endif; ?>
  <div class="form-card" style="margin:0;max-width:100%">
    <form method="POST">
      <div class="form-row">
        <div class="form-group"><label>Full Name</label><input type="text" name="full_name" required value="<?= esc($user['full_name']) ?>"></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?= esc($user['phone'] ?? '') ?>"></div>
      </div>
      <div class="form-group"><label>Address</label><textarea name="address"><?= esc($user['address'] ?? '') ?></textarea></div>
      <div class="form-group"><label>Email</label><input type="email" value="<?= esc($user['email']) ?>" disabled style="opacity:.5"></div>
      <hr class="divider">
      <h4 style="margin-bottom:1rem">Change Password</h4>
      <div class="form-group"><label>Current Password *</label><input type="password" name="current_password" required></div>
      <div class="form-row">
        <div class="form-group"><label>New Password</label><input type="password" name="new_password" placeholder="Leave blank to keep"></div>
        <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password"></div>
      </div>
      <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
  </div>
</div>
<?php renderFooter(); ?>
