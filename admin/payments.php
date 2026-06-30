<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle='Payments';

if ($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['payment_id'])) {
    $pdo->prepare("UPDATE payments SET status='paid',paid_at=NOW() WHERE id=?")->execute([(int)$_POST['payment_id']]);
    header('Location: /lankashare/admin/payments.php?marked=1'); exit;
}

$payments=$pdo->query("SELECT p.*,b.start_date,b.end_date,b.status AS b_status,u.full_name,i.name AS item_name FROM payments p JOIN bookings b ON b.id=p.booking_id JOIN users u ON u.id=b.user_id JOIN items i ON i.id=b.item_id ORDER BY p.created_at DESC")->fetchAll();
$total=$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn();
require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php';?>
  <main class="admin-main">
    <div class="flex-between mb-2">
      <h1>💳 Payments</h1>
      <div class="stat-card" style="padding:.75rem 1.25rem;flex-direction:row;align-items:center;gap:.75rem">💰<div><div class="stat-num" style="font-size:1.3rem"><?=money($total)?></div><div class="stat-label">Total Collected</div></div></div>
    </div>
    <?php if(isset($_GET['marked'])):?><div class="alert alert-success">Payment marked as paid.</div><?php endif;?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Pay #</th><th>Booking #</th><th>User</th><th>Item</th><th>Amount</th><th>Method</th><th>Status</th><th>Paid At</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach($payments as $p):?>
          <tr>
            <td>#<?=$p['id']?></td>
            <td>#<?=$p['booking_id']?></td>
            <td><?=esc($p['full_name'])?></td>
            <td><?=esc($p['item_name'])?></td>
            <td><?=money($p['amount'])?></td>
            <td><span class="tag"><?=esc($p['method'])?></span></td>
            <td><?=$p['status']==='paid'?'<span class="badge badge-approved">Paid</span>':'<span class="badge badge-pending">Unpaid</span>'?></td>
            <td style="font-size:.8rem"><?=$p['paid_at']?date('d M Y H:i',strtotime($p['paid_at'])):'—'?></td>
            <td><?php if($p['status']!=='paid'):?><form method="POST" style="display:inline"><input type="hidden" name="payment_id" value="<?=$p['id']?>"><button class="btn btn-sm btn-success">Mark Paid</button></form><?php else:?>—<?php endif;?></td>
          </tr>
          <?php endforeach;?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php renderFooter();?>
