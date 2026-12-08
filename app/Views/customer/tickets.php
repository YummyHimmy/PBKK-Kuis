<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <h3 class="fw-bold mb-1" style="color: var(--indigo-deep);">Tiket Saya</h3>
  <p class="text-muted small mb-4">Tunjukkan QR Code di bawah ini saat check-in di lokasi acara</p>
  <?php if (empty($tickets)): ?>
    <div class="card border-0 p-5 text-center">
      <div class="mb-2 text-primary fs-1"><i class="bi bi-ticket-perforated"></i></div>
      <h5 class="fw-bold">Belum ada tiket</h5>
      <p class="text-muted small mb-3">Pesan acara terlebih dahulu untuk mendapatkan e-ticket Anda.</p>
      <div><a href="/events" class="btn btn-primary px-4">Jelajahi Event</a></div>
    </div>
  <?php else: ?>
  <div class="row g-4">
    <?php foreach ($tickets as $t): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 overflow-hidden h-100">
          <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1E1B4B, #6D28D9);">
            <span class="small fw-bold"><i class="bi bi-ticket-perforated-fill me-1 text-warning"></i> E-TICKET</span>
            <span class="badge rounded-pill bg-<?= $t['status']==='valid'?'success':($t['status']==='used'?'secondary':'danger') ?>"><?= strtoupper($t['status']) ?></span>
          </div>
          <div class="card-body text-center p-4">
            <div class="d-inline-block p-2 rounded-4 mb-3" style="background: #F5F3FF; border: 1.5px dashed #C4B5FD;">
              <img src="<?= $t['qr'] ?>" alt="QR" style="width:140px;height:140px;">
            </div>
            <h5 class="fw-bold mb-1" style="color: var(--indigo-deep);"><?= esc($t['event_name']) ?></h5>
            <p class="text-primary small fw-semibold mb-2"><?= esc($t['ticket_name']) ?> &middot; <?= esc($t['ticket_code']) ?></p>
            <div class="small text-muted mb-1"><i class="bi bi-person me-1"></i> <?= esc($t['attendee_name']) ?></div>
            <div class="small text-muted mb-1"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($t['event_date'])) ?></div>
            <div class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i> <?= esc($t['venue']) ?></div>
            <a href="/customer/tickets/<?= esc($t['ticket_code']) ?>/pdf" class="btn btn-primary w-100"><i class="bi bi-download me-1"></i> Unduh PDF</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
