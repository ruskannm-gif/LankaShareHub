<?php
require_once __DIR__.'/includes/db.php';
if (isLoggedIn()) { header('Location: /lankashare/index.php'); exit; }
$pageTitle = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt  = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];
        header('Location: '.($user['role']==='admin' ? '/lankashare/admin/dashboard.php' : '/lankashare/index.php'));
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
require_once __DIR__.'/includes/header.php';
?>
<div class="container">
  <div class="form-card">
    <h2>Welcome back</h2>
    <p class="sub">Sign in to your LankaShare Hub account</p>
    <?php if ($error): ?><div class="alert alert-error">⚠ <?= esc($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Email address</label>
        <input type="email" name="email" required value="<?= esc($_POST['email'] ?? '') ?>" placeholder="you@example.com">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-primary btn-block mt-2">Sign In</button>
    </form>
    <hr class="divider">
    <p class="text-center" style="font-size:.875rem;color:var(--text2)">
      Don't have an account? <a href="/lankashare/register.php">Register here</a>
    </p>
    <p class="text-center mt-1" style="font-size:.78rem;color:var(--text3)">
      Admin: admin@lankashare.com / password
    </p>
  </div>
</div>
<?php renderFooter(); ?>
