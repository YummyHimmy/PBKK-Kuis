<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <?php
    $cards = [
      ['Acara', $stats['events'], 'calendar-event', 'primary'],
      ['Tiket Terjual', $stats['tickets_sold'], 'ticket-perforated', 'success'],
      ['Transaksi', $stats['transactions'], 'receipt', 'info'],
      ['Pendapatan', 'Rp'.number_format($stats['revenue'],0,',','.'), 'cash-coin', 'warning'],
      ['Pengguna', $stats['users'], 'people', 'primary'],
      ['Check-in', $stats['check_ins'], 'qr-code-scan', 'success'],
    ];
    if ($isOrganizer) {
        // Organizers have no access to user data.
        $cards = array_values(array_filter($cards, fn ($c) => $c[0] !== 'Pengguna'));
    }
    foreach ($cards as $c): ?>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="card stat-card shadow-sm h-100"><div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div><div class="text-muted small"><?= $c[0] ?></div><h4 class="mb-0"><?= $c[1] ?></h4></div>
          <i class="bi bi-<?= $c[2] ?> icon text-<?= $c[3] ?>"></i>
        </div>
      </div></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Penjualan 7 Hari Terakhir</h5>
        <canvas id="salesChart" height="90"></canvas>
      </div>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Transaksi Terbaru</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Pelanggan</th><th>Acara</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              <?php if (empty($recentBookings)): ?>
                <tr><td colspan="5" class="text-center text-muted">Belum ada transaksi.</td></tr>
              <?php else: foreach ($recentBookings as $b): ?>
                <tr><td><?= esc($b['booking_code']) ?></td><td><?= esc($b['customer_name']) ?></td><td><?= esc($b['event_name']) ?></td><td>Rp<?= number_format($b['total_amount'],0,',','.') ?></td><td><span class="badge bg-<?= $b['status']==='paid'?'success':($b['status']==='pending'?'warning':'secondary') ?>"><?= strtoupper($b['status']) ?></span></td></tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Acara Mendatang</h5>
        <?php foreach ($popularEvents as $e): ?>
          <div class="d-flex align-items-center mb-3">
            <div class="me-2"><i class="bi bi-calendar-event fs-4 text-primary"></i></div>
            <div><div class="fw-semibold small"><?= esc($e['event_name']) ?></div><div class="text-muted small"><?= date('d M Y', strtotime($e['event_date'])) ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<script>
// Chart.js is loaded at the bottom of the layout, so draw once the page has loaded.
document.addEventListener('DOMContentLoaded', function () {
const sales = <?= json_encode(array_values(array_map(fn($s)=>[date('d M', strtotime($s['d'])), (int)$s['total']], $sales))) ?>;
const labels = sales.map(s=>s[0]);
const data = sales.map(s=>s[1]);
new Chart(document.getElementById('salesChart'), {
  type:'line',
  data:{labels:labels,datasets:[{label:'Pendapatan (Rp)',data:data,borderColor:'#2563EB',backgroundColor:'rgba(37,99,235,.1)',fill:true,tension:.3}]},
  options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
});
});
</script>
<?= $this->endSection() ?>