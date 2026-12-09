<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
  <div class="col-md-5">
    <div class="card border-0 overflow-hidden">
      <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #1E1B4B 0%, #6D28D9 100%);">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary mb-2" style="width:44px;height:44px;font-size:1.3rem;">
          <i class="bi bi-ticket-perforated-fill"></i>
        </div>
        <h4 class="fw-bold mb-1">Selamat Datang Kembali</h4>
        <p class="small mb-0 opacity-75">Masuk ke akun TIKETIN Anda</p>
      </div>
      <div class="card-body p-4">
        <form action="/auth/login" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" placeholder="nama@email.com" required>
          </div>
          <div class="mb-4">
            <div class="d-flex justify-content-between">
              <label class="form-label small fw-semibold">Password</label>
              <a href="/forgot-password" class="small text-decoration-none" style="color: var(--primary);">Lupa password?</a>
            </div>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
          </div>
          <button class="btn btn-primary w-100 py-2">Masuk</button>
        </form>
        <p class="text-center mt-4 mb-0 small text-muted">Belum punya akun? <a href="/register" class="fw-semibold text-decoration-none" style="color: var(--primary);">Daftar di sini</a></p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
