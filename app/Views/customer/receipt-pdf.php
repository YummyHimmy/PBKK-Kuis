<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; color:#0f172a; font-size:12px; }
  .header { background:#123B72; color:#fff; padding:15px; text-align:center; }
  .header h1 { margin:0; font-size:20px; }
  .header p { margin:4px 0 0; font-size:11px; }
  .body { padding:20px; }
  .row { margin-bottom:6px; }
  .label { color:#64748b; display:inline-block; width:150px; }
  .status { display:inline-block; padding:3px 10px; border-radius:3px; background:#16a34a; color:#fff; font-size:11px; font-weight:bold; }
  h3 { font-size:13px; margin:18px 0 8px; color:#123B72; }
  table { width:100%; border-collapse:collapse; }
  th { background:#f1f5f9; text-align:left; padding:6px; font-size:11px; }
  td { padding:6px; border-bottom:1px solid #e2e8f0; }
  .right { text-align:right; }
  .total td { font-weight:bold; font-size:13px; border-bottom:none; }
  .footer { text-align:center; color:#94a3b8; font-size:10px; margin-top:24px; border-top:1px solid #e2e8f0; padding-top:10px; }
</style>
</head>
<body>
  <div class="header">
    <h1>BUKTI TRANSAKSI</h1>
    <p>TIKETIN &middot; <?= esc($booking['booking_code']) ?></p>
  </div>
  <div class="body">
    <div class="row"><span class="label">Status</span><span class="status">LUNAS</span></div>
    <div class="row"><span class="label">Kode Booking</span><strong><?= esc($booking['booking_code']) ?></strong></div>
    <div class="row"><span class="label">Tanggal Pemesanan</span><?= date('d M Y H:i', strtotime($booking['booking_date'])) ?></div>
    <div class="row"><span class="label">Nama Pemesan</span><?= esc($booking['customer_name']) ?></div>
    <div class="row"><span class="label">Email</span><?= esc($booking['customer_email']) ?></div>

    <h3>Pembayaran</h3>
    <div class="row"><span class="label">Referensi</span><?= esc($payment['payment_reference'] ?? '-') ?></div>
    <div class="row"><span class="label">Metode</span><?= esc(ucwords(str_replace('_', ' ', $payment['payment_method'] ?? '-'))) ?></div>
    <div class="row"><span class="label">Waktu Pembayaran</span><?= !empty($payment['paid_at']) ? date('d M Y H:i', strtotime($payment['paid_at'])) : '-' ?></div>

    <h3>Acara</h3>
    <div class="row"><span class="label">Nama Acara</span><strong><?= esc($booking['event_name']) ?></strong></div>
    <div class="row"><span class="label">Tanggal</span><?= date('d M Y', strtotime($booking['event_date'])) ?></div>
    <div class="row"><span class="label">Lokasi</span><?= esc($booking['venue']) ?></div>

    <h3>Rincian</h3>
    <table>
      <tr><th>Kategori Tiket</th><th class="right">Harga</th><th class="right">Qty</th><th class="right">Subtotal</th></tr>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= esc($it['ticket_name']) ?></td>
          <td class="right">Rp <?= number_format($it['unit_price'], 0, ',', '.') ?></td>
          <td class="right"><?= $it['quantity'] ?></td>
          <td class="right">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
        </tr>
      <?php endforeach; ?>
      <tr><td colspan="3" class="right">Subtotal</td><td class="right">Rp <?= number_format($booking['subtotal'], 0, ',', '.') ?></td></tr>
      <tr><td colspan="3" class="right">Biaya Admin</td><td class="right">Rp <?= number_format($booking['admin_fee'], 0, ',', '.') ?></td></tr>
      <tr><td colspan="3" class="right">Diskon</td><td class="right">Rp <?= number_format($booking['discount'], 0, ',', '.') ?></td></tr>
      <tr class="total"><td colspan="3" class="right">Total Dibayar</td><td class="right">Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></td></tr>
    </table>

    <div class="footer">
      Dokumen ini adalah bukti transaksi yang sah dan diterbitkan otomatis oleh TIKETIN.<br>
      Dicetak pada <?= date('d M Y H:i') ?>
    </div>
  </div>
</body>
</html>
