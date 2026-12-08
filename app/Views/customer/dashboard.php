<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h3 class="fw-bold mb-1" style="color: var(--indigo-deep);">Halo, <?= esc(session()->get('user_name')) ?> 👋</h3>
      <p class="text-muted small mb-0">Ringkasan pemesanan dan tiket acara Anda</p>
    </div>
    <a href="/events" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Pesan Tiket Baru</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card stat-card border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
          <div>
            <div class="text-muted small fw-semibold mb-1">Total Booking</div>
            <h3 class="fw-bold mb-0" style="color: var(--indigo-deep);"><?= $stats['total_bookings'] ?></h3>
          </div>
          <span class="brand-icon" style="width:46px;height:46px;font-size:1.3rem;"><i class="bi bi-receipt"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card stat-card border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
          <div>
            <div class="text-muted small fw-semibold mb-1">Lunas</div>
            <h3 class="fw-bold mb-0 text-success"><?= $stats['paid'] ?></h3>
          </div>
          <span class="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width:46px;height:46px;font-size:1.3rem;"><i class="bi bi-check-circle-fill"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card stat-card border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
          <div>
            <div class="text-muted small fw-semibold mb-1">Menunggu Bayar</div>
            <h3 class="fw-bold mb-0 text-warning"><?= $stats['pending'] ?></h3>
          </div>
          <span class="rounded-3 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center" style="width:46px;height:46px;font-size:1.3rem;"><i class="bi bi-hourglass-split"></i></span>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0" style="color: var(--indigo-deep);">Booking Terbaru</h5>
    <a href="/customer/bookings" class="btn btn-sm btn-outline-primary">Semua Booking</a>
  </div>
  <div class="card border-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead style="background: #F5F3FF;"><tr><th class="py-3 ps-4">Kode</th><th class="py-3">Acara</th><th class="py-3">Tanggal</th><th class="py-3">Total</th><th class="py-3">Status</th><th class="py-3 pe-4"></th></tr></thead>
        <tbody>
          <?php if (empty($bookings)): ?>
            <tr><td colspan="6" class="text-center text-muted py-5">Belum ada booking.</td></tr>
          <?php else: foreach ($bookings as $b): ?>
            <tr>
              <td class="ps-4"><strong><?= esc($b['booking_code']) ?></strong></td>
              <td><?= esc($b['event_name']) ?></td>
              <td><?= date('d M Y', strtotime($b['booking_date'])) ?></td>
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
