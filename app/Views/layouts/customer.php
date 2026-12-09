<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TIKETIN' ?> &middot; TIKETIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6D28D9;
            --primary-light: #7C3AED;
            --primary-dark: #5B21B6;
            --indigo-deep: #1E1B4B;
            --indigo-mid: #312E81;
            --accent: #FBBF24;
            --accent-bright: #FCD34D;
            --bg: #F8F7FF;
            --surface: #FFFFFF;
            --text-main: #1E1B4B;
            --text-muted: #64748B;
            --border-soft: rgba(109, 40, 217, 0.1);
            --shadow-card: 0 10px 30px rgba(30, 27, 75, 0.06);
            --shadow-hover: 0 18px 40px rgba(109, 40, 217, 0.14);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main { flex: 1; }

        /* Navbar */
        .navbar-tiketin {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(30, 27, 75, 0.06);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
            color: var(--indigo-deep) !important;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-dark));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            box-shadow: 0 4px 12px rgba(109, 40, 217, 0.28);
        }
        .navbar-tiketin .nav-link {
            font-weight: 600;
            font-size: 0.94rem;
            color: #475569;
            padding: 0.5rem 0.9rem;
            position: relative;
            transition: color 0.2s ease;
        }
        .navbar-tiketin .nav-link:hover,
        .navbar-tiketin .nav-link.active {
            color: var(--primary);
        }
        .navbar-tiketin .nav-link.active::after {
            content: '';
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0;
            height: 2.5px;
            border-radius: 999px;
            background: var(--primary);
        }

        /* Buttons */
        .btn {
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            border: none;
            box-shadow: 0 4px 14px rgba(109, 40, 217, 0.25);
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(109, 40, 217, 0.35);
        }
        .btn-outline-primary {
            color: var(--primary);
            border-color: rgba(109, 40, 217, 0.3);
        }
        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .btn-nav-login {
            border: 1.5px solid #E2E8F0;
            color: var(--indigo-deep);
            background: #fff;
            padding: 0.45rem 1.15rem;
            font-size: 0.9rem;
        }
        .btn-nav-login:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #F5F3FF;
        }
        .btn-nav-register {
            padding: 0.45rem 1.25rem;
            font-size: 0.9rem;
        }
        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--indigo-deep);
            font-weight: 700;
        }
        .btn-accent:hover {
            background: #F59E0B;
            border-color: #F59E0B;
            color: var(--indigo-deep);
        }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }

        /* Cards & Surfaces */
        .card {
            border-radius: 18px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
        }
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #E2E8F0;
            padding: 0.6rem 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.2rem rgba(109, 40, 217, 0.15);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            background: radial-gradient(circle at 80% 25%, rgba(139, 92, 246, 0.55) 0%, transparent 45%),
                        radial-gradient(circle at 15% 80%, rgba(109, 40, 217, 0.45) 0%, transparent 40%),
                        linear-gradient(125deg, #16134A 0%, #2B1F76 48%, #5B28C8 100%);
            color: #fff;
            padding: 4rem 0 6.5rem;
            overflow: hidden;
        }
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 0.82rem;
            font-weight: 600;
            color: #EDE9FE;
            backdrop-filter: blur(6px);
        }
        .hero-title {
            font-weight: 800;
            font-size: clamp(2rem, 3.8vw, 3.1rem);
            line-height: 1.15;
            letter-spacing: -0.025em;
        }
        .hero-title .text-gold {
            color: var(--accent-bright);
        }
        .hero-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            line-height: 0;
            pointer-events: none;
        }
        .hero-wave svg {
            display: block;
            width: 100%;
            height: 64px;
        }
        .hero-feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Category Pills */
        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 1.05rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            background: #FFFFFF;
            color: #475569;
            border: 1px solid #E2E8F0;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .cat-pill:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #F5F3FF;
        }
        .cat-pill.active {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #FFFFFF;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(109, 40, 217, 0.28);
        }

        /* Event Cards */
        .event-card {
            border-radius: 18px;
            border: 1px solid rgba(30, 27, 75, 0.06);
            overflow: hidden;
            background: #fff;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            box-shadow: var(--shadow-card);
        }
        .event-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
        }
        .event-poster-wrap {
            position: relative;
            height: 195px;
            overflow: hidden;
            background: linear-gradient(135deg, #2E1F7A, #6D28D9);
        }
        .event-poster-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .event-card:hover .event-poster-wrap img {
            transform: scale(1.05);
        }
        .event-poster-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(20, 17, 50, 0.88) 0%, rgba(20, 17, 50, 0.2) 55%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1rem 1.15rem;
        }
        .event-badge-float {
            position: absolute;
            top: 0.85rem;
            left: 0.85rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #F97316, #EF4444);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .event-fav-btn {
            position: absolute;
            top: 0.85rem;
            right: 0.85rem;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(20, 17, 50, 0.45);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        .poster-placeholder {
            height: 195px;
            background: linear-gradient(135deg, #2E1F7A 0%, #6D28D9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.45);
            font-size: 2.5rem;
        }

        /* Stat Cards (Customer Dashboard) */
        .stat-card .icon {
            font-size: 1.85rem;
            opacity: 0.85;
        }

        /* Footer */
        footer.footer-tiketin {
            background: #141132;
            color: #CBD5E1;
            padding: 2.5rem 0;
            margin-top: 4rem;
            border-top: 1px solid rgba(124, 58, 237, 0.2);
        }
    </style>
</head>
<body>
<?php
$uri = trim(uri_string(), '/');
$isHome = ($uri === '');
$isEvents = str_starts_with($uri, 'events');
$isDashboard = str_starts_with($uri, 'customer/dashboard');
$isTickets = str_starts_with($uri, 'customer/tickets');
$isBookings = str_starts_with($uri, 'customer/bookings');
?>
<nav class="navbar navbar-expand-lg navbar-tiketin sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/">
      <span class="brand-icon"><i class="bi bi-ticket-perforated-fill"></i></span>
      <span>TIKETIN</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-auto gap-lg-2">
        <li class="nav-item"><a class="nav-link <?= $isHome ? 'active' : '' ?>" href="/">Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= $isEvents ? 'active' : '' ?>" href="/events">Semua Acara</a></li>
        <?php if (session()->get('user_id')): ?>
          <li class="nav-item"><a class="nav-link <?= $isDashboard ? 'active' : '' ?>" href="/customer/dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link <?= $isBookings ? 'active' : '' ?>" href="/customer/bookings">Pesanan</a></li>
          <li class="nav-item"><a class="nav-link <?= $isTickets ? 'active' : '' ?>" href="/customer/tickets">Tiket Saya</a></li>
          <?php if (in_array(session()->get('role_name'), ['admin','organizer'])): ?>
            <li class="nav-item"><a class="nav-link" href="/admin/dashboard">Management</a></li>
          <?php endif; ?>
          <?php if (session()->get('role_name') === 'officer'): ?>
            <li class="nav-item"><a class="nav-link" href="/officer/validation">Validasi QR</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav align-items-lg-center gap-2">
        <li class="nav-item d-none d-lg-block">
          <a class="nav-link px-2" href="/events" title="Cari Event"><i class="bi bi-search"></i></a>
        </li>
        <?php if (session()->get('user_id')): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
              <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:30px;height:30px;font-size:0.8rem;">
                <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
              </span>
              <span><?= esc(session()->get('user_name')) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
              <li><a class="dropdown-item py-2" href="/customer/profile"><i class="bi bi-person me-2"></i>Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="/logout" method="post" class="px-3 py-1">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger w-100">Logout</button>
                </form>
              </li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-nav-login" href="/login">Masuk</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-nav-register" href="/register">Daftar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?= $this->renderSection('hero') ?>

<main class="py-4">
  <div class="container">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
  </div>
</main>

<footer class="footer-tiketin">
  <div class="container">
    <div class="row align-items-center gy-3">
      <div class="col-md-6 text-center text-md-start">
        <div class="d-inline-flex align-items-center gap-2 fw-bold text-white fs-5 mb-1">
          <span class="brand-icon" style="width:28px;height:28px;font-size:0.85rem;"><i class="bi bi-ticket-perforated-fill"></i></span>
          TIKETIN
        </div>
        <div class="small text-secondary">Platform Tiket Event Terpercaya &middot; Online Ticket Booking &amp; Management System</div>
      </div>
      <div class="col-md-6 text-center text-md-end small">
        <a href="/events" class="text-decoration-none text-light opacity-75 me-3">Jelajahi Event</a>
        <a href="/login" class="text-decoration-none text-light opacity-75 me-3">Masuk</a>
        <span class="opacity-75">&copy; <?= date('Y') ?> TIKETIN</span>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
