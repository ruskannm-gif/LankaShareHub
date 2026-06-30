<?php
require_once dirname(__DIR__).'/includes/db.php';
header('Content-Type: application/json');
$data   = json_decode(file_get_contents('php://input'), true);
$itemId = (int)($data['item_id'] ?? 0);
$start  = $data['start_date'] ?? '';
$end    = $data['end_date']   ?? '';
if (!$itemId || !$start || !$end || $start >= $end) {
    echo json_encode(['available'=>false]); exit;
}
$c = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE item_id=? AND status IN ('Pending','Approved') AND start_date<=? AND end_date>=?");
$c->execute([$itemId,$end,$start]);
$taken = (int)$c->fetchColumn() > 0;
$r = $pdo->prepare("SELECT price_per_day,deposit FROM items WHERE id=?");
$r->execute([$itemId]);
$row  = $r->fetch();
$days = (int)ceil((strtotime($end)-strtotime($start))/86400);
echo json_encode(['available'=>!$taken,'days'=>$days,'total'=>$days*($row['price_per_day']??0),'deposit'=>$row['deposit']??0]);
