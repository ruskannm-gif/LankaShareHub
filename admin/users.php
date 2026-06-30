<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle='Manage Users';

if (isset($_GET['toggle'])&&(int)$_GET['toggle']!==$_SESSION['user_id']) { $pdo->prepare("UPDATE users SET role=IF(role='admin','user','admin') WHERE id=?")->execute([(int)$_GET['toggle']]); header('Location: /lankashare/admin/users.php'); exit; }
if (isset($_GET['delete'])&&(int)$_GET['delete']!==$_SESSION['user_id']) { $pdo->prepare("DELETE FROM users WHERE id=?")->execute([(int)$_GET['delete']]); header('Location: /lankashare/admin/users.php?deleted=1'); exit; }

$users=$pdo->query("SELECT u.*,COUNT(b.id) AS booking_count FROM users u LEFT JOIN bookings b ON b.user_id=u.id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php';?>
  <main class="admin-main">
    <h1>👥 Users</h1>
    <?php if(isset($_GET['deleted'])):?><div class="alert alert-info">User deleted.</div><?php endif;?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>NIC</th><th>Role</th><th>Bookings</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($users as $u):?>
          <tr>
            <td><?=$u['id']?></td>
            <td><strong><?=esc($u['full_name'])?></strong></td>
            <td><?=esc($u['email'])?></td>
            <td><?=esc($u['phone']??'—')?></td>
            <td><?=esc($u['nic']??'—')?></td>
            <td><?=$u['role']==='admin'?'<span class="badge badge-approved">Admin</span>':'<span class="badge badge-pending">User</span>'?></td>
            <td><?=$u['booking_count']?></td>
            <td style="font-size:.8rem"><?=date('d M Y',strtotime($u['created_at']))?></td>
            <td style="display:flex;gap:.3rem">
              <?php if($u['id']!==(int)$_SESSION['user_id']):?>
                <a href="/lankashare/admin/users.php?toggle=<?=$u['id']?>" class="btn btn-sm btn-secondary" data-confirm="Toggle role?"><?=$u['role']==='admin'?'Make User':'Make Admin'?></a>
                <a href="/lankashare/admin/users.php?delete=<?=$u['id']?>" class="btn btn-sm btn-danger" data-confirm="Delete user?">🗑</a>
              <?php else:?><span class="tag">You</span><?php endif;?>
            </td>
          </tr>
          <?php endforeach;?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php renderFooter();?>
