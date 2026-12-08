<?= $this->extend('layouts/customer') ?>

<?= $this->section('hero') ?>
<section class="hero-section">
  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="hero-pill mb-3">
          <i class="bi bi-stars text-warning"></i> Platform Tiket Event Terpercaya
        </span>
        <h1 class="hero-title mb-3">
          Temukan, Pesan, dan Nikmati Berbagai <span class="text-gold">Event Favoritmu</span>
        </h1>
        <p class="lead mb-4" style="color: #E0E7FF; font-size: 1.05rem; max-width: 560px;">
          Konser, seminar, workshop, festival, olahraga, dan berbagai acara menarik lainnya &mdash; lebih mudah, aman, dan 100% online di <strong>TIKETIN</strong>.
        </p>

        <form action="/events" method="get" class="bg-white p-1 rounded-4 shadow-lg d-flex align-items-center gap-2 mb-4" style="max-width: 540px;">
          <span class="ps-3 text-muted"><i class="bi bi-search"></i></span>
          <input type="text" name="search" value="<?= esc($search ?? '') ?>" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari konser, seminar, festival...">
          <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 text-nowrap">
            Cari Event <i class="bi bi-arrow-right ms-1"></i>
          </button>
        </form>

        <div class="row g-3 pt-2">
          <div class="col-sm-4">
            <div class="d-flex align-items-start gap-2">
              <span class="hero-feature-icon"><i class="bi bi-lightning-charge-fill text-warning"></i></span>
              <div>
                <div class="fw-bold small">Cepat &amp; Mudah</div>
                <div style="font-size: 0.76rem; color: #CBD5E1;">Pemesanan online hanya beberapa klik</div>
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="d-flex align-items-start gap-2">
              <span class="hero-feature-icon"><i class="bi bi-shield-check text-info"></i></span>
              <div>
                <div class="fw-bold small">Aman &amp; Terpercaya</div>
                <div style="font-size: 0.76rem; color: #CBD5E1;">Transaksi terenkripsi &amp; tiket resmi</div>
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="d-flex align-items-start gap-2">
              <span class="hero-feature-icon"><i class="bi bi-qr-code-scan text-light"></i></span>
              <div>
                <div class="fw-bold small">E-Tiket (QR Code)</div>
                <div style="font-size: 0.76rem; color: #CBD5E1;">Tiket digital, praktis &amp; instan</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5 d-none d-lg-block">
        <div class="position-relative mx-auto" style="max-width: 390px;">
          <!-- Background decorative glow card -->
          <div class="rounded-4 p-4 position-relative" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(16px); box-shadow: 0 25px 60px rgba(15, 10, 45, 0.45);">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="badge rounded-pill px-3 py-2" style="background: rgba(252, 211, 77, 0.2); color: #FCD34D; font-weight: 700;">
                <i class="bi bi-ticket-perforated-fill me-1"></i> E-TIKET RESMI
              </span>
              <span class="small fw-semibold text-white-50">TIKETIN PASS</span>
            </div>

            <div class="bg-white text-dark rounded-4 p-4 text-center shadow-sm">
              <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2" style="width: 112px; height: 112px; background: #F5F3FF; border: 2px dashed #C4B5FD;">
                <i class="bi bi-qr-code" style="font-size: 4.5rem; color: #1E1B4B;"></i>
              </div>
              <div class="fw-bold fs-6 text-dark">Music Fest &amp; Live Events</div>
              <div class="small text-muted mb-2">Scan QR saat check-in di lokasi</div>
              <div class="d-flex justify-content-center gap-2">
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1">Instan</span>
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1">Terverifikasi</span>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 pt-1 small text-white-50">
              <span><i class="bi bi-calendar-check me-1 text-warning"></i> Check-in 100% Digital</span>
              <span class="fw-bold text-white">#TIKETIN</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-wave">
    <svg viewBox="0 0 1440 70" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,28 C360,78 1080,78 1440,28 L1440,70 L0,70 Z" fill="#F8F7FF"></path>
    </svg>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="py-3">
  <!-- Header & Category Pills -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h3 class="fw-bold mb-1" style="color: var(--indigo-deep);">Event Populer</h3>
      <p class="text-muted small mb-0">Pilih kategori atau jelajahi acara terbaru untukmu</p>
    </div>
    <a href="/events" class="text-decoration-none fw-bold small" style="color: var(--primary);">
      Lihat Semua Event <i class="bi bi-arrow-right ms-1"></i>
    </a>
  </div>

  <div class="d-flex flex-wrap gap-2 mb-4 pb-1">
    <a href="/events" class="cat-pill <?= empty($category) ? 'active' : '' ?>">
      <i class="bi bi-grid-fill"></i> Semua Event
    </a>
    <?php foreach ($categories as $cat): ?>
      <a href="/events?category=<?= $cat['id'] ?>" class="cat-pill <?= (isset($category) && (int)$category === (int)$cat['id']) ? 'active' : '' ?>">
        <i class="bi bi-calendar2-event"></i> <?= esc($cat['category_name']) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if (empty($events)): ?>
    <div class="card border-0 p-5 text-center">
      <div class="mb-2 text-primary fs-1"><i class="bi bi-calendar-x"></i></div>
      <h5 class="fw-bold">Belum ada acara tersedia</h5>
      <p class="text-muted small mb-0">Coba kata kunci atau kategori lain, atau kembali lagi nanti.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($events as $idx => $ev): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card event-card h-100">
            <div class="event-poster-wrap">
              <?php if (!empty($ev['poster'])): ?>
                <img src="/<?= esc($ev['poster']) ?>" alt="<?= esc($ev['event_name']) ?>">
              <?php else: ?>
                <div class="poster-placeholder"><i class="bi bi-calendar-event"></i></div>
              <?php endif; ?>
              <span class="event-badge-float" style="<?= $idx % 2 === 1 ? 'background: linear-gradient(135deg, #10B981, #059669);' : '' ?>">
                <?= esc($ev['category_name'] ?? 'Event') ?>
              </span>
              <a href="/events/<?= esc($ev['slug']) ?>" class="event-fav-btn" title="Lihat Detail">
                <i class="bi bi-heart"></i>
              </a>
              <div class="event-poster-overlay">
                <h5 class="fw-bold text-white mb-0 text-truncate"><?= esc($ev['event_name']) ?></h5>
              </div>
            </div>
            <div class="card-body d-flex flex-column p-3">
              <div class="text-muted small mb-2 d-flex align-items-center gap-2">
                <i class="bi bi-calendar3 text-primary"></i>
                <span><?= date('D, d M Y', strtotime($ev['event_date'])) ?> &middot; <?= esc(substr($ev['start_time'], 0, 5)) ?></span>
              </div>
              <div class="text-muted small mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-geo-alt-fill text-primary"></i>
                <span class="text-truncate"><?= esc($ev['venue']) ?></span>
              </div>
              <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                <span class="small fw-semibold text-muted"><?= esc($ev['organizer_name'] ?? 'TIKETIN') ?></span>
                <a href="/events/<?= esc($ev['slug']) ?>" class="btn btn-primary btn-sm px-3">Beli Tiket</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
