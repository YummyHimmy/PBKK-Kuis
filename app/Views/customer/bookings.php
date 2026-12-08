<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <h3 class="fw-bold mb-1" style="color: var(--indigo-deep);">Riwayat Pemesanan</h3>
  <p class="text-muted small mb-4">Daftar seluruh transaksi pemesanan tiket Anda</p>
  <div class="card border-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead style="background: #F5F3FF;"><tr><th class="py-3 ps-4">Kode</th><th class="py-3">Acara</th><th class="py-3">Tanggal</th><th class="py-3">Total</th><th class="py-3">Status</th><th class="py-3 pe-4"></th></tr></thead>
        <tbody>
          <?php if (empty($bookings)): ?>
            <tr><td colspan="6" class="text-center text-muted py-5">Belum ada pemesanan.</td></tr>
          <?php else: foreach ($bookings as $b): ?>
            <tr>
              <td class="ps-4"><strong><?= esc($b['booking_code']) ?></strong></td>
              <td><?= esc($b['event_name']) ?></td>
              <td><?= date('d M Y H:i', strtotime($b['booking_date'])) ?></td>
              <td class="fw-semibold">Rp <?= number_format($b['total_amount'],0,',','.') ?></td>
              <td><span class="badge rounded-pill bg-<?= $b['status']==='paid'?'success':($b['status']==='pending'?'warning text-dark':'secondary') ?> px-3 py-1"><?= strtoupper($b['status']) ?></span></td>
              <td class="pe-4 text-end"><a href="/customer/bookings/<?= esc($b['booking_code']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
