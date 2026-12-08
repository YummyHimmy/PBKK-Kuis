<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <a href="/events" class="btn btn-sm btn-nav-login mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Event</a>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card border-0 overflow-hidden mb-4">
        <?php if (!empty($event['poster'])): ?>
          <img src="/<?= esc($event['poster']) ?>" class="w-100" style="max-height: 380px; object-fit: cover;" alt="<?= esc($event['event_name']) ?>">
        <?php else: ?>
          <div class="poster-placeholder" style="height: 300px;"><i class="bi bi-calendar-event"></i></div>
        <?php endif; ?>
        <div class="card-body p-4">
          <span class="badge rounded-pill bg-primary px-3 py-2 mb-3"><?= esc($event['category_name'] ?? '-') ?></span>
          <h2 class="fw-bold mb-3" style="color: var(--indigo-deep);"><?= esc($event['event_name']) ?></h2>
          <div class="row g-3 mb-4 p-3 rounded-4" style="background: #F5F3FF;">
            <div class="col-sm-6">
              <div class="d-flex align-items-center gap-2 small">
                <span class="brand-icon" style="width:32px;height:32px;font-size:0.85rem;"><i class="bi bi-calendar3"></i></span>
                <div>
                  <div class="text-muted" style="font-size:0.75rem;">Tanggal &amp; Waktu</div>
                  <div class="fw-semibold"><?= date('d M Y', strtotime($event['event_date'])) ?> &middot; <?= esc(substr($event['start_time'],0,5)) ?> - <?= esc(substr($event['end_time'],0,5)) ?></div>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex align-items-center gap-2 small">
                <span class="brand-icon" style="width:32px;height:32px;font-size:0.85rem;"><i class="bi bi-geo-alt-fill"></i></span>
                <div>
                  <div class="text-muted" style="font-size:0.75rem;">Lokasi</div>
                  <div class="fw-semibold"><?= esc($event['venue']) ?></div>
                </div>
              </div>
            </div>
            <?php if (!empty($event['address'])): ?>
            <div class="col-sm-6">
              <div class="d-flex align-items-center gap-2 small">
                <span class="brand-icon" style="width:32px;height:32px;font-size:0.85rem;"><i class="bi bi-map"></i></span>
                <div>
                  <div class="text-muted" style="font-size:0.75rem;">Alamat</div>
                  <div class="fw-semibold"><?= esc($event['address']) ?></div>
                </div>
              </div>
            </div>
            <?php endif; ?>
            <div class="col-sm-6">
              <div class="d-flex align-items-center gap-2 small">
                <span class="brand-icon" style="width:32px;height:32px;font-size:0.85rem;"><i class="bi bi-person-badge"></i></span>
                <div>
                  <div class="text-muted" style="font-size:0.75rem;">Penyelenggara</div>
                  <div class="fw-semibold"><?= esc($event['organizer_name'] ?? '-') ?></div>
                </div>
              </div>
            </div>
          </div>
          <h6 class="fw-bold mb-2">Deskripsi Acara</h6>
          <p class="text-secondary mb-0" style="white-space:pre-line; line-height: 1.7;"><?= esc($event['description']) ?></p>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card border-0 sticky-top" style="top: 5.5rem;">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3" style="color: var(--indigo-deep);"><i class="bi bi-ticket-perforated text-primary me-2"></i>Pilih Tiket</h5>
          <?php if (empty($tickets)): ?>
            <div class="alert alert-light border text-muted mb-0">Tiket belum tersedia.</div>
          <?php else: ?>
            <?php foreach ($tickets as $t): ?>
              <?php $avail = max(0, $t['quota'] - $t['reserved_qty'] - $t['sold_qty']); ?>
              <div class="rounded-4 p-3 mb-3" style="border: 1.5px solid rgba(109, 40, 217, 0.14); background: #FAFAFF;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <strong style="color: var(--indigo-deep);"><?= esc($t['ticket_name']) ?></strong>
                  <span class="text-primary fw-bold fs-6">Rp <?= number_format($t['price'],0,',','.') ?></span>
                </div>
                <div class="small text-muted mb-2">Sisa <?= $avail ?> tiket &middot; Maks <?= $t['max_per_order'] ?>/pemesanan</div>
                <?php if ($t['status']==='active' && $avail > 0): ?>
                  <a href="#bookingForm" class="btn btn-sm btn-accent w-100" onclick="selectTicket(<?= $t['id'] ?>,'<?= esc($t['ticket_name']) ?>')">Pilih Kategori Ini</a>
                <?php else: ?>
                  <button class="btn btn-sm btn-secondary w-100" disabled>Habis / Nonaktif</button>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <hr class="my-4">
            <form action="/customer/bookings" method="post" id="bookingForm">
              <?= csrf_field() ?>
              <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
              <input type="hidden" name="ticket_category_id" id="ticket_category_id" required>
              <div class="mb-2">
                <label class="form-label small fw-semibold">Kategori Tiket</label>
                <input type="text" id="ticket_label" class="form-control bg-light" placeholder="Pilih tiket di atas" readonly required>
              </div>
              <div class="mb-2">
                <label class="form-label small fw-semibold">Jumlah</label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" required>
              </div>
              <div class="mb-2">
                <label class="form-label small fw-semibold">Nama Peserta</label>
                <input type="text" name="attendee_name" class="form-control" value="<?= esc(session()->get('user_name')) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Email Peserta</label>
                <input type="email" name="attendee_email" class="form-control" value="<?= esc(session()->get('user_email')) ?>" required>
              </div>
              <?php if (!session()->get('user_id')): ?>
                <a href="/login" class="btn btn-primary w-100 py-2">Masuk untuk Memesan</a>
              <?php else: ?>
                <button class="btn btn-primary w-100 py-2">Lanjut Booking <i class="bi bi-arrow-right ms-1"></i></button>
              <?php endif; ?>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function selectTicket(id, name){
  document.getElementById('ticket_category_id').value = id;
  document.getElementById('ticket_label').value = name;
  document.getElementById('bookingForm').scrollIntoView({behavior:'smooth'});
}
</script>
<?= $this->endSection() ?>
