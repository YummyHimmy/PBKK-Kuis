<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <h3 class="fw-bold mb-4" style="color: var(--indigo-deep);">Profil Saya</h3>
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card border-0 mb-4">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3" style="color: var(--indigo-deep);">Data Akun</h5>
          <p class="mb-2 small"><strong>Nama:</strong> <?= esc($user['name']) ?></p>
          <p class="mb-2 small"><strong>Email:</strong> <?= esc($user['email']) ?></p>
          <p class="mb-2 small"><strong>Telepon:</strong> <?= esc($user['phone'] ?? '-') ?></p>
          <p class="mb-0 small"><strong>Role:</strong> <span class="badge rounded-pill bg-primary"><?= esc(ucfirst($user['role_name'])) ?></span></p>
        </div>
      </div>
      <div class="card border-0">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3" style="color: var(--indigo-deep);">Ubah Password</h5>
          <form action="/customer/profile/password" method="post">
            <?= csrf_field() ?>
            <div class="mb-2"><label class="form-label small fw-semibold">Password Saat Ini</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small fw-semibold">Password Baru</label><input type="password" name="new_password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold">Konfirmasi Password Baru</label><input type="password" name="confirm_password" class="form-control" required></div>
            <button class="btn btn-primary w-100 py-2">Simpan Password</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card border-0">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3" style="color: var(--indigo-deep);">Riwayat Aktivitas</h5>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
              <thead style="background: #F5F3FF;"><tr><th class="py-2">Aktivitas</th><th class="py-2">Detail</th><th class="py-2">Waktu</th></tr></thead>
              <tbody>
                <?php if (empty($logs)): ?>
                  <tr><td colspan="3" class="text-center text-muted py-4">Belum ada aktivitas.</td></tr>
                <?php else: foreach ($logs as $log): ?>
                  <tr><td><?= esc($log['activity']) ?></td><td class="small text-muted"><?= esc($log['description']) ?></td><td class="small text-muted"><?= date('d M Y H:i', strtotime($log['created_at'])) ?></td></tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
