<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
  <div class="col-md-6">
    <div class="card border-0 overflow-hidden">
      <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #1E1B4B 0%, #6D28D9 100%);">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary mb-2" style="width:44px;height:44px;font-size:1.3rem;">
          <i class="bi bi-person-plus-fill"></i>
        </div>
        <h4 class="fw-bold mb-1">Buat Akun TIKETIN</h4>
        <p class="small mb-0 opacity-75">Daftar sekarang untuk memesan tiket acara favoritmu</p>
      </div>
      <div class="card-body p-4">
        <form action="/auth/register" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="name" value="<?= esc(old('name')) ?>" class="form-control" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">No. Telepon</label>
              <input type="text" name="phone" value="<?= esc(old('phone')) ?>" class="form-control">
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Konfirmasi Password</label>
              <input type="password" name="password_confirm" class="form-control" required>
            </div>
          </div>
          <button class="btn btn-primary w-100 py-2">Daftar Sekarang</button>
        </form>
        <p class="text-center mt-4 mb-0 small text-muted">Sudah punya akun? <a href="/login" class="fw-semibold text-decoration-none" style="color: var(--primary);">Masuk di sini</a></p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
