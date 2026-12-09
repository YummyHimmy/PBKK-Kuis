<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
  <div class="col-md-5">
    <div class="card border-0 overflow-hidden">
      <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #1E1B4B 0%, #6D28D9 100%);">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary mb-2" style="width:44px;height:44px;font-size:1.3rem;">
          <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h4 class="fw-bold mb-1">Atur Ulang Password</h4>
        <p class="small mb-0 opacity-75">Buat password baru untuk akun Anda</p>
      </div>
      <div class="card-body p-4">
        <form action="/auth/reset-password" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="token" value="<?= esc($token) ?>">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password Baru</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password baru" required>
          </div>
          <button class="btn btn-primary w-100 py-2">Simpan Password Baru</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
