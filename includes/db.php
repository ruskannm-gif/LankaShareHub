<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lankashare_hub');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'LankaShare Hub');
define('CURRENCY', 'LKR');
define('BASE', '/lankashare');

try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES   => false]
    );
} catch (PDOException $e) {
    die('<h2 style="font-family:sans-serif;color:red;padding:2rem">Database Error: ' . $e->getMessage() . '<br><small>Check db.php and make sure lankashare_hub database is imported.</small></h2>');
}

if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn(): bool { return !empty($_SESSION['user_id']); }
function isAdmin(): bool    { return ($_SESSION['role'] ?? '') === 'admin'; }

function requireLogin(): void {
    if (!isLoggedIn()) { header('Location: /lankashare/login.php'); exit; }
}
function requireAdmin(): void {
    if (!isLoggedIn()) { header('Location: /lankashare/login.php'); exit; }
    if (!isAdmin())    { header('Location: /lankashare/index.php'); exit; }
}

function addNotification(PDO $pdo, int $userId, string $message): void {
    $pdo->prepare("INSERT INTO notifications (user_id,message) VALUES (?,?)")
        ->execute([$userId, $message]);
}

function money(float $n): string {
    return CURRENCY.' '.number_format($n, 2);
}
function esc(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function statusBadge(string $s): string {
    $map = [
        'Pending'   => 'badge-pending',
        'Approved'  => 'badge-approved',
        'Rejected'  => 'badge-rejected',
        'Returned'  => 'badge-returned',
        'Cancelled' => 'badge-cancelled',
    ];
    $cls = $map[$s] ?? 'badge-pending';
    return '<span class="badge '.$cls.'">'.esc($s).'</span>';
}
