<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h3 class="fw-bold mb-1" style="color: var(--indigo-deep);">Semua Acara</h3>
      <p class="text-muted small mb-0">Temukan dan pesan tiket acara favoritmu di sini</p>
    </div>
  </div>

  <form method="get" class="card border-0 p-3 mb-4">
    <div class="row g-2 align-items-center">
      <div class="col-md-6">
        <div class="input-group">
          <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
          <input type="text" name="search" value="<?= esc($search ?? '') ?>" class="form-control border-start-0 ps-0" placeholder="Cari nama acara...">
        </div>
      </div>
      <div class="col-md-4">
        <select name="category" class="form-select">
          <option value="">Semua Kategori</option>
          <?php foreach (($categories ?? []) as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= (isset($category) && (int)$category===(int)$cat['id'])?'selected':'' ?>><?= esc($cat['category_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary w-100 py-2">Filter</button>
      </div>
    </div>
  </form>

  <?php if (!empty($categories)): ?>
    <div class="d-flex flex-wrap gap-2 mb-4">
      <a href="/events<?= !empty($search) ? '?search=' . urlencode($search) : '' ?>" class="cat-pill <?= empty($category) ? 'active' : '' ?>">
        <i class="bi bi-grid-fill"></i> Semua Event
      </a>
      <?php foreach ($categories as $cat): ?>
        <a href="/events?category=<?= $cat['id'] ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" class="cat-pill <?= (isset($category) && (int)$category === (int)$cat['id']) ? 'active' : '' ?>">
          <i class="bi bi-calendar2-event"></i> <?= esc($cat['category_name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if (empty($events)): ?>
    <div class="card border-0 p-5 text-center">
      <div class="mb-2 text-primary fs-1"><i class="bi bi-search"></i></div>
      <h5 class="fw-bold">Tidak ada acara ditemukan</h5>
      <p class="text-muted small mb-0">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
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
