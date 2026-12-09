<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Daftar Acara</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#eventModal"><i class="bi bi-plus-lg"></i> Tambah Acara</button>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Nama</th><th>Kategori</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php if (empty($events)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada acara.</td></tr>
        <?php else: foreach ($events as $e): ?>
          <tr>
            <td class="fw-semibold"><?= esc($e['event_name']) ?></td>
            <td><?= esc($e['category_name'] ?? '-') ?></td>
            <td><?= date('d M Y', strtotime($e['event_date'])) ?></td>
            <td><?= esc($e['venue']) ?></td>
            <td><span class="badge bg-<?= $e['status']==='published'?'success':($e['status']==='archived'?'secondary':'warning') ?>"><?= strtoupper($e['status']) ?></span></td>
            <td class="text-nowrap">
              <a href="/admin/ticket-categories/<?= $e['id'] ?>" class="btn btn-sm btn-outline-success" title="Kategori Tiket"><i class="bi bi-ticket-perforated"></i></a>
              <a href="/admin/events/<?= $e['id'] ?>/officers" class="btn btn-sm btn-outline-info" title="Petugas"><i class="bi bi-person-badge"></i></a>
              <a href="/admin/events/<?= $e['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
              <form action="/admin/events/<?= $e['id'] ?>/delete" method="post" class="d-inline" onsubmit="return confirm('Arsipkan acara ini?')">
                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Arsipkan"><i class="bi bi-archive"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="eventModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="/admin/events" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header"><h5 class="modal-title">Tambah Acara</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama Acara</label><input type="text" name="event_name" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Kategori</label>
              <select name="category_id" class="form-select" required>
                <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= esc($c['category_name']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="event_date" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Jam Mulai</label><input type="time" name="start_time" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Jam Selesai</label><input type="time" name="end_time" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Venue</label><input type="text" name="venue" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Alamat</label><input type="text" name="address" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Poster</label><input type="file" name="poster" class="form-control" accept="image/*"></div>
            <div class="col-md-6"><label class="form-label">Status</label>
              <select name="status" class="form-select"><option value="published">Published</option><option value="draft">Draft</option></select>
            </div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>