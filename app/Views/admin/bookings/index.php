<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h5 class="fw-bold mb-3">Data Booking</h5>
<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Kode</th><th>Pelanggan</th><th>Acara</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($bookings)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada booking.</td></tr>
        <?php else: foreach ($bookings as $b): ?>
          <tr>
            <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
            <td><?= esc($b['customer_name']) ?><br><span class="text-muted small"><?= esc($b['customer_email']) ?></span></td>
            <td><?= esc($b['event_name']) ?></td>
            <td><?= date('d M Y H:i', strtotime($b['booking_date'])) ?></td>
            <td>Rp<?= number_format($b['total_amount'],0,',','.') ?></td>
            <td><span class="badge bg-<?= $b['status']==='paid'?'success':($b['status']==='pending'?'warning':'secondary') ?>"><?= strtoupper($b['status']) ?></span></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>