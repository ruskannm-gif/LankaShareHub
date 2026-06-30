<?php
require_once dirname(__DIR__).'/includes/db.php';
requireLogin(); requireAdmin();
$pageTitle = 'Manage Bookings';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $bid=(int)($_POST['booking_id']??0);
    $action=$_POST['action']??'';
    $penalty=(float)($_POST['penalty']??0);
    if ($bid && in_array($action,['Approved','Rejected','Returned','Cancelled'])) {
        if ($action==='Returned' && $penalty>0) {
            $pdo->prepare("UPDATE bookings SET status=?,late_penalty=?,updated_at=NOW() WHERE id=?")->execute([$action,$penalty,$bid]);
        } else {
            $pdo->prepare("UPDATE bookings SET status=?,updated_at=NOW() WHERE id=?")->execute([$action,$bid]);
        }
        $bk=$pdo->prepare("SELECT b.user_id,i.name FROM bookings b JOIN items i ON i.id=b.item_id WHERE b.id=?");
        $bk->execute([$bid]); $bk=$bk->fetch();
        if ($bk) addNotification($pdo,$bk['user_id'],"Your booking #{$bid} for \"{$bk['name']}\" has been {$action}.");
    }
    header('Location: /lankashare/admin/bookings.php'); exit;
}

$status=$_GET['status']??'all';
$sql="SELECT b.*,u.full_name,u.email,i.name AS item_name,i.price_per_day FROM bookings b JOIN users u ON u.id=b.user_id JOIN items i ON i.id=b.item_id";
$params=[];
if ($status!=='all'){$sql.=" WHERE b.status=?";$params[]=$status;}
$sql.=" ORDER BY b.created_at DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$bookings=$stmt->fetchAll();
require_once dirname(__DIR__).'/includes/header.php';
?>
<div class="admin-wrap">
  <?php require_once dirname(__DIR__).'/includes/admin-sidebar.php';?>
  <main class="admin-main">
    <h1>📅 Bookings</h1>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem">
      <?php foreach(['all','Pending','Approved','Rejected','Returned','Cancelled'] as $s):?>
        <a href="?status=<?=$s?>" class="btn btn-sm <?=$status===$s?'btn-primary':'btn-secondary'?>"><?=$s?></a>
      <?php endforeach;?>
    </div>
    <?php if(empty($bookings)):?>
      <div class="empty-state">📅<p>No bookings found.</p></div>
    <?php else:?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>User</th><th>Item</th><th>Dates</th><th>Days</th><th>Total</th><th>Late Fee</th><th>Status</th><th>Agreement</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($bookings as $b):?>
          <tr>
            <td><strong>#<?=$b['id']?></strong></td>
            <td><?=esc($b['full_name'])?><br><small><?=esc($b['email'])?></small></td>
            <td><?=esc($b['item_name'])?></td>
            <td style="font-size:.8rem"><?=$b['start_date']?><br>→ <?=$b['end_date']?></td>
            <td><?=$b['total_days']?></td>
            <td><?=money($b['total_price'])?></td>
            <td><?=$b['late_penalty']>0?money($b['late_penalty']):'—'?></td>
            <td><?=statusBadge($b['status'])?></td>
            <td><a href="/lankashare/agreement.php?item_id=<?=$b['item_id']?>" target="_blank" class="btn btn-sm btn-secondary">📄</a></td>
            <td>
              <?php if($b['status']==='Pending'):?>
                <form method="POST" style="display:flex;gap:.3rem;flex-wrap:wrap">
                  <input type="hidden" name="booking_id" value="<?=$b['id']?>">
                  <button name="action" value="Approved" class="btn btn-sm btn-success">Approve</button>
                  <button name="action" value="Rejected" class="btn btn-sm btn-danger">Reject</button>
                </form>
              <?php elseif($b['status']==='Approved'):?>
                <button class="btn btn-sm btn-secondary" onclick="openReturnModal(<?=$b['id']?>,<?=strtotime($b['end_date'])*1000?>,<?=$b['price_per_day']?>)">↩ Return</button>
                <form method="POST" style="display:inline;margin-left:.25rem">
                  <input type="hidden" name="booking_id" value="<?=$b['id']?>">
                  <button name="action" value="Cancelled" class="btn btn-sm btn-danger" data-confirm="Cancel this booking?">Cancel</button>
                </form>
              <?php else:?>—<?php endif;?>
            </td>
          </tr>
          <?php endforeach;?>
        </tbody>
      </table>
    </div>
    <?php endif;?>
  </main>
</div>

<div id="returnModal" class="modal-backdrop hidden">
  <div class="modal-box">
    <button class="modal-close">✖</button>
    <h3>Process Return</h3>
    <form method="POST">
      <input type="hidden" id="return-bid" name="booking_id">
      <input type="hidden" name="action" value="Returned">
      <div class="form-group"><label>Actual return date</label><input type="date" id="return-date" oninput="calcPenalty()"></div>
      <div class="form-group"><label>Late penalty (LKR)</label><input type="number" id="penalty-display" name="penalty" value="0" step="0.01" readonly><div class="form-hint" id="penalty-note"></div></div>
      <button type="submit" class="btn btn-primary btn-block mt-2">Confirm Return</button>
    </form>
  </div>
</div>
<script>
let returnEndTs=0,returnPpd=0;
function openReturnModal(bid,endTs,ppd){
  document.getElementById('return-bid').value=bid;
  returnEndTs=endTs; returnPpd=parseFloat(ppd);
  openModal('returnModal');
}
function calcPenalty(){
  const d=document.getElementById('return-date').value;
  if(!d||!returnEndTs)return;
  const rTs=new Date(d).getTime();
  if(rTs>returnEndTs){
    const ld=Math.ceil((rTs-returnEndTs)/86400000);
    document.getElementById('penalty-display').value=(ld*returnPpd*1.5).toFixed(2);
    document.getElementById('penalty-note').textContent=ld+' late day(s) × 1.5× daily rate';
  } else {
    document.getElementById('penalty-display').value='0.00';
    document.getElementById('penalty-note').textContent='No late fee.';
  }
}
</script>
<?php renderFooter();?>
