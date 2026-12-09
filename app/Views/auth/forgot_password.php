<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
  <div class="col-md-5">
    <div class="card border-0 overflow-hidden">
      <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #1E1B4B 0%, #6D28D9 100%);">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary mb-2" style="width:44px;height:44px;font-size:1.3rem;">
          <i class="bi bi-key-fill"></i>
        </div>
        <h4 class="fw-bold mb-1">Lupa Password</h4>
        <p class="small mb-0 opacity-75">Masukkan email akun Anda untuk menerima link atur ulang password</p>
      </div>
      <div class="card-body p-4">
        <form action="/auth/forgot-password" method="post">
          <?= csrf_field() ?>
          <div class="mb-4">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" placeholder="nama@email.com" required>
          </div>
          <button class="btn btn-primary w-100 py-2">Kirim Link Reset</button>
        </form>
        <p class="text-center mt-4 mb-0 small text-muted">Ingat password? <a href="/login" class="fw-semibold text-decoration-none" style="color: var(--primary);">Kembali ke halaman masuk</a></p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
