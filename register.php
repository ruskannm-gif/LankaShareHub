<?php
require_once __DIR__.'/includes/db.php';
if (isLoggedIn()) { header('Location: /lankashare/index.php'); exit; }
$pageTitle = 'Register';
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $nic   = trim($_POST['nic'] ?? '');
    $addr  = trim($_POST['address'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $conf  = $_POST['confirm'] ?? '';
    if (!$name || !$email || !$pass) { $error = 'All required fields must be filled.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = 'Invalid email address.'; }
    elseif (strlen($pass) < 8) { $error = 'Password must be at least 8 characters.'; }
    elseif ($pass !== $conf) { $error = 'Passwords do not match.'; }
    else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);
        if ($check->fetch()) { $error = 'Email already registered.'; }
        else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users (full_name,email,phone,nic,address,password_hash) VALUES (?,?,?,?,?,?)")
                ->execute([$name,$email,$phone,$nic,$addr,$hash]);
            $success = 'Account created! You can now log in.';
        }
    }
}
require_once __DIR__.'/includes/header.php';
?>
<div class="container">
  <div class="form-card" style="max-width:560px">
    <h2>Create Account</h2>
    <p class="sub">Join LankaShare Hub — free to register</p>
    <?php if ($error): ?><div class="alert alert-error">⚠ <?= esc($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success">✔ <?= esc($success) ?> <a href="/lankashare/login.php">Login now</a></div><?php endif; ?>
    <form method="POST">
      <div class="form-row">
        <div class="form-group"><label>Full Name *</label><input type="text" name="full_name" required value="<?= esc($_POST['full_name'] ?? '') ?>"></div>
        <div class="form-group"><label>NIC Number</label><input type="text" name="nic" value="<?= esc($_POST['nic'] ?? '') ?>" placeholder="000000000V"></div>
      </div>
      <div class="form-group"><label>Email Address *</label><input type="email" name="email" required value="<?= esc($_POST['email'] ?? '') ?>"></div>
      <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" value="<?= esc($_POST['phone'] ?? '') ?>" placeholder="+94 77 123 4567"></div>
      <div class="form-group"><label>Address</label><textarea name="address"><?= esc($_POST['address'] ?? '') ?></textarea></div>
      <div class="form-row">
        <div class="form-group"><label>Password *</label><input type="password" name="password" required placeholder="Min 8 characters"></div>
        <div class="form-group"><label>Confirm Password *</label><input type="password" name="confirm" required placeholder="Repeat password"></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block mt-2">Create Account</button>
    </form>
    <hr class="divider">
    <p class="text-center" style="font-size:.875rem;color:var(--text2)">Already registered? <a href="/lankashare/login.php">Sign in</a></p>
  </div>
</div>
<?php renderFooter(); ?>
