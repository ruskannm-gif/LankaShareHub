<?php
require_once __DIR__.'/includes/db.php';
$itemId = (int)($_GET['item_id'] ?? 0);
$item = null;
if ($itemId) {
    $s = $pdo->prepare("SELECT i.*, c.name AS cat_name FROM items i JOIN categories c ON c.id=i.category_id WHERE i.id=?");
    $s->execute([$itemId]);
    $item = $s->fetch();
}
$today     = date('d F Y');
$userName  = $_SESSION['full_name'] ?? 'Customer';
$itemName  = $item ? $item['name'] : 'Rental Item';
$priceDay  = $item ? money($item['price_per_day']) : 'LKR —';
$deposit   = $item ? money($item['deposit']) : 'LKR —';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rental Agreement — LankaShare Hub</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'DM Sans', sans-serif; background: #f5f5f0; color: #1a1a1a; }
  .toolbar {
    background: #1f3864; color: #fff; padding: 0.85rem 2rem;
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 10;
  }
  .toolbar h3 { font-family: 'Playfair Display', serif; font-size: 1.1rem; }
  .btn-print {
    background: #e8b86d; color: #000; border: none; padding: 0.5rem 1.2rem;
    border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.875rem;
    display: flex; align-items: center; gap: 0.4rem;
  }
  .btn-print:hover { background: #c49a47; }
  .page {
    max-width: 820px; margin: 2rem auto;
    background: #fff; padding: 3rem;
    border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.1);
  }
  .logo-header { text-align: center; margin-bottom: 2rem; border-bottom: 3px solid #1f3864; padding-bottom: 1.5rem; }
  .logo-header h1 { font-family: 'Playfair Display', serif; font-size: 2rem; color: #1f3864; }
  .logo-header h1 span { color: #e8b86d; }
  .logo-header h2 { font-size: 1.1rem; color: #444; margin-top: 0.5rem; letter-spacing: 2px; text-transform: uppercase; }
  .meta-table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; }
  .meta-table td { padding: 0.6rem 1rem; border: 1px solid #ddd; font-size: 0.9rem; }
  .meta-table td:first-child { background: #f0f4ff; font-weight: 600; width: 35%; }
  h3 { color: #1f3864; margin: 1.75rem 0 0.75rem; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.05em; }
  ol { padding-left: 1.5rem; }
  ol li { margin-bottom: 0.6rem; font-size: 0.9rem; line-height: 1.7; color: #333; }
  .sign-section { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 3rem; padding-top: 2rem; border-top: 2px solid #eee; }
  .sign-box { text-align: center; }
  .sign-line { border-top: 1px solid #333; margin: 3rem 0 0.5rem; }
  .sign-box p { font-size: 0.8rem; color: #666; }
  .watermark { text-align: center; margin-top: 2rem; font-size: 0.75rem; color: #aaa; }
  @media print {
    .toolbar { display: none; }
    body { background: #fff; }
    .page { box-shadow: none; margin: 0; border-radius: 0; }
  }
</style>
</head>
<body>
<div class="toolbar">
  <h3>📄 Rental Agreement — LankaShare Hub</h3>
  <button class="btn-print" onclick="window.print()">🖨 Print / Save as PDF</button>
</div>
<div class="page">
  <div class="logo-header">
    <h1>Lanka<span>Share</span> Hub</h1>
    <h2>Rental Agreement</h2>
  </div>

  <table class="meta-table">
    <tr><td>Agreement Date</td><td><?= $today ?></td></tr>
    <tr><td>Customer Name</td><td><?= esc($userName) ?></td></tr>
    <tr><td>Item Name</td><td><?= esc($itemName) ?></td></tr>
    <tr><td>Category</td><td><?= esc($item ? $item['cat_name'] : '—') ?></td></tr>
    <tr><td>Daily Rental Rate</td><td><?= $priceDay ?></td></tr>
    <tr><td>Security Deposit</td><td><?= $deposit ?></td></tr>
    <tr><td>Agreement Reference</td><td>LSH-<?= date('Ymd') ?>-<?= str_pad($itemId, 4, '0', STR_PAD_LEFT) ?></td></tr>
  </table>

  <h3>1. Parties to the Agreement</h3>
  <ol>
    <li>This Rental Agreement ("Agreement") is entered into between <strong>LankaShare Hub</strong> ("Company") and the registered customer ("Renter") identified above.</li>
    <li>By submitting a booking request, the Renter agrees to all terms and conditions outlined in this Agreement.</li>
  </ol>

  <h3>2. Rental Terms</h3>
  <ol>
    <li>The Renter agrees to rent the item specified above for the dates selected during the booking process.</li>
    <li>The rental period begins at 9:00 AM on the start date and ends at 6:00 PM on the end date.</li>
    <li>The daily rental rate applies for each calendar day within the rental period.</li>
    <li>Total rental price is calculated as: Daily Rate × Number of Days.</li>
  </ol>

  <h3>3. Security Deposit</h3>
  <ol>
    <li>A refundable security deposit is required before the item is handed over.</li>
    <li>The deposit will be returned within 3 business days after the item is returned and inspected.</li>
    <li>The Company reserves the right to deduct costs for damage, loss, or excessive wear from the deposit.</li>
  </ol>

  <h3>4. Renter Responsibilities</h3>
  <ol>
    <li>The Renter must use the item only for its intended purpose and handle it with reasonable care.</li>
    <li>The Renter must not lend, sub-rent, or transfer the item to any third party.</li>
    <li>The Renter is responsible for any theft, damage, or loss of the item during the rental period.</li>
    <li>The item must be returned in the same condition as it was received, subject to normal wear and tear.</li>
  </ol>

  <h3>5. Late Returns & Penalties</h3>
  <ol>
    <li>Items must be returned by 6:00 PM on the agreed end date.</li>
    <li>Late returns will incur a penalty charge of <strong>1.5× the daily rental rate per late day</strong>.</li>
    <li>If the item is not returned within 7 days of the end date without prior notice, it will be considered lost and the full replacement value will be charged.</li>
  </ol>

  <h3>6. Cancellation Policy</h3>
  <ol>
    <li>Cancellations made more than 48 hours before the start date will receive a full refund of any advance payment.</li>
    <li>Cancellations made within 48 hours of the start date may be subject to a cancellation fee equivalent to one day's rental.</li>
    <li>No-shows on the start date without prior notice will forfeit any advance payment made.</li>
  </ol>

  <h3>7. Liability</h3>
  <ol>
    <li>LankaShare Hub is not liable for any injury, damage, or loss caused to the Renter or third parties during the use of the rented item.</li>
    <li>The Renter assumes full responsibility for safe and lawful use of the item.</li>
    <li>The Company does not provide insurance coverage for rented items.</li>
  </ol>

  <h3>8. Governing Law</h3>
  <ol>
    <li>This Agreement is governed by the laws of Sri Lanka.</li>
    <li>Any disputes arising from this Agreement shall be resolved through mutual negotiation or, if necessary, through the appropriate courts of Sri Lanka.</li>
  </ol>

  <div class="sign-section">
    <div class="sign-box">
      <div class="sign-line"></div>
      <p><strong>Renter's Signature</strong></p>
      <p><?= esc($userName) ?></p>
      <p>Date: _______________</p>
    </div>
    <div class="sign-box">
      <div class="sign-line"></div>
      <p><strong>Authorised by LankaShare Hub</strong></p>
      <p>Manager / Administrator</p>
      <p>Date: _______________</p>
    </div>
  </div>

  <div class="watermark">
    This document was generated by LankaShare Hub · <?= $today ?> · For queries contact admin@lankashare.com
  </div>
</div>
</body>
</html>
