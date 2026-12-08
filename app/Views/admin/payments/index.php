<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h5 class="fw-bold mb-3">Data Pembayaran</h5>
<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Referensi</th><th>Booking</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Tanggal</th></tr></thead>
      <tbody>
        <?php if (empty($payments)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
        <?php else: foreach ($payments as $p): ?>
          <tr>
            <td class="fw-semibold"><?= esc($p['payment_reference']) ?></td>
            <td><?= esc($p['booking_code']) ?></td>
            <td><?= esc($p['customer_name']) ?></td>
            <td><?= esc(ucfirst(str_replace('_',' ',$p['payment_method']))) ?></td>
            <td>Rp<?= number_format($p['amount'],0,',','.') ?></td>
            <td><span class="badge bg-<?= $p['payment_status']==='paid'?'success':($p['payment_status']==='pending'?'warning':'secondary') ?>"><?= strtoupper($p['payment_status']) ?></span></td>
            <td><?= date('d M Y H:i', strtotime($p['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>