<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="/admin/events" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<h5 class="fw-bold mb-3">Petugas Acara &mdash; <?= esc($event['event_name']) ?></h5>

<div class="card shadow-sm border-0 mb-4">
  <div class="card-body">
    <h6 class="fw-bold">Tugaskan Petugas</h6>
    <?php if (empty($available)): ?>
      <p class="text-muted mb-0">Tidak ada petugas aktif yang bisa ditugaskan. Semua petugas sudah ditugaskan, atau belum ada akun dengan role officer.</p>
    <?php else: ?>
      <form action="/admin/events/<?= $event['id'] ?>/officers" method="post" class="row g-2">
        <?= csrf_field() ?>
        <div class="col-md-6">
          <select name="officer_id" class="form-select" required>
            <option value="">Pilih petugas...</option>
            <?php foreach ($available as $o): ?>
              <option value="<?= $o['id'] ?>"><?= esc($o['name']) ?> (<?= esc($o['email']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3"><button class="btn btn-primary">Tugaskan</button></div>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Status Akun</th><th>Ditugaskan</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($assigned)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Belum ada petugas yang ditugaskan.</td></tr>
        <?php else: foreach ($assigned as $a): ?>
          <tr>
            <td class="fw-semibold"><?= esc($a['name']) ?></td>
            <td><?= esc($a['email']) ?></td>
            <td><span class="badge bg-<?= $a['status'] === 'active' ? 'success' : 'secondary' ?>"><?= strtoupper($a['status']) ?></span></td>
            <td><?= $a['assigned_at'] ? date('d M Y H:i', strtotime($a['assigned_at'])) : '-' ?></td>
            <td>
              <form action="/admin/events/<?= $event['id'] ?>/officers/<?= $a['id'] ?>/delete" method="post" class="d-inline" onsubmit="return confirm('Hapus penugasan petugas ini?')">
                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Hapus penugasan"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
