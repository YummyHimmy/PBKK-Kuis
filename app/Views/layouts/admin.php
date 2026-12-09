<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Management' ?> &middot; TIKETIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#123B72; --secondary:#2563EB; --accent:#F59E0B; --bg:#F1F5F9; }
        body { font-family:'Inter',sans-serif; background:var(--bg); color:#0f172a; }
        .btn-primary { background:var(--primary); border-color:var(--primary); }
        .btn-primary:hover { background:#0d2c56; border-color:#0d2c56; }
        .text-primary { color:var(--primary) !important; }
        .sidebar { width:240px; min-height:100vh; background:var(--primary); color:#cbd5e1; position:fixed; }
        .sidebar a { color:#cbd5e1; text-decoration:none; display:block; padding:.7rem 1.2rem; border-radius:.4rem; }
        .sidebar a:hover, .sidebar a.active { background:var(--secondary); color:#fff; }
        .sidebar .brand { font-weight:700; font-size:1.25rem; color:#fff; padding:1.2rem; }
        .main { margin-left:240px; padding:1.5rem; }
        .stat-card { border:none; border-radius:.6rem; }
        .stat-card .icon { font-size:1.8rem; opacity:.5; }
        @media(max-width:768px){ .sidebar{position:static;width:100%;min-height:auto;} .main{margin-left:0;} }
    </style>
</head>
<body>
<div class="d-flex">
  <div class="sidebar">
    <div class="brand"><i class="bi bi-ticket-perforated-fill"></i> TIKETIN</div>
    <?php $role = session()->get('role_name'); $cur = uri_string(); ?>
    <?php $isOfficer = $role === 'officer'; // officers only have access to QR validation ?>
    <?php if (!$isOfficer): ?>
      <a href="/admin/dashboard" class="<?= $cur==='admin/dashboard'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <?php endif; ?>
    <?php if ($role==='admin'): ?>
      <a href="/admin/users" class="<?= str_starts_with($cur,'admin/users')?'active':'' ?>"><i class="bi bi-people"></i> Pengguna</a>
    <?php endif; ?>
    <?php if (!$isOfficer): ?>
      <a href="/admin/events" class="<?= str_starts_with($cur,'admin/events')?'active':'' ?>"><i class="bi bi-calendar-event"></i> Acara</a>
      <a href="/admin/bookings" class="<?= str_starts_with($cur,'admin/bookings')?'active':'' ?>"><i class="bi bi-receipt"></i> Booking</a>
      <a href="/admin/payments" class="<?= str_starts_with($cur,'admin/payments')?'active':'' ?>"><i class="bi bi-credit-card"></i> Pembayaran</a>
    <?php endif; ?>
    <a href="/officer/validation" class="<?= str_starts_with($cur,'officer')?'active':'' ?>"><i class="bi bi-qr-code-scan"></i> Validasi QR</a>
    <?php if (!$isOfficer): ?>
      <a href="/admin/reports" class="<?= str_starts_with($cur,'admin/reports')?'active':'' ?>"><i class="bi bi-bar-chart"></i> Laporan</a>
    <?php endif; ?>
    <hr class="bg-secondary mx-3">
    <a href="/" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat Situs</a>
    <a href="/customer/profile" target="_blank" rel="noopener"><i class="bi bi-person"></i> Akun Saya</a>
  </div>
  <div class="main flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0"><?= $title ?? 'Management' ?></h4>
      <span class="text-muted small"><i class="bi bi-person-circle"></i> <?= esc(session()->get('user_name')) ?> &middot; <?= esc(ucfirst(session()->get('role_name'))) ?></span>
    </div>
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
// Eye icon to show/hide every password field.
var pwToggleStyle = document.createElement('style');
pwToggleStyle.textContent = '.pw-toggle{color:#6c757d;border-radius:8px;transition:color .15s,background-color .15s;}'
  + '.pw-toggle:hover,.pw-toggle:focus-visible{color:#212529;background-color:rgba(15,23,42,.07);}';
document.head.appendChild(pwToggleStyle);
document.querySelectorAll('input[type="password"]').forEach(function (input) {
  var btn = document.createElement('button');
  btn.type = 'button';
  // Icon sits inside the field: no border or background of its own.
  btn.className = 'btn btn-link pw-toggle position-absolute top-50 end-0 translate-middle-y border-0 shadow-none px-2 py-1 me-2';
  btn.title = 'Tampilkan password';
  btn.innerHTML = '<i class="bi bi-eye"></i>';
  btn.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.title = show ? 'Sembunyikan password' : 'Tampilkan password';
    btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
  });
  var wrap = document.createElement('div');
  wrap.className = 'position-relative';
  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);
  wrap.appendChild(btn);
  input.style.paddingRight = '2.75rem'; // keep text clear of the icon
});
</script>
</body>
</html>