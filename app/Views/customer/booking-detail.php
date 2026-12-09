<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>
<div class="py-3">
  <a href="/customer/bookings" class="btn btn-sm btn-nav-login mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card border-0 mb-4">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0" style="color: var(--indigo-deep);"><?= esc($booking['booking_code']) ?></h4>
            <span class="badge rounded-pill bg-<?= $booking['status']==='paid'?'success':($booking['status']==='pending'?'warning text-dark':'secondary') ?> px-3 py-2"><?= strtoupper($booking['status']) ?></span>
          </div>
          <p class="text-muted mb-1"><i class="bi bi-calendar-event text-primary me-2"></i> <?= esc($booking['event_name']) ?></p>
          <p class="text-muted mb-1"><i class="bi bi-geo-alt text-primary me-2"></i> <?= esc($booking['venue']) ?> &middot; <?= date('d M Y', strtotime($booking['event_date'])) ?></p>
          <p class="text-muted mb-0"><i class="bi bi-person text-primary me-2"></i> <?= esc($booking['customer_name']) ?> (<?= esc($booking['customer_email']) ?>)</p>
        </div>
      </div>

      <div class="card border-0">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3" style="color: var(--indigo-deep);">Rincian Tiket</h5>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead style="background: #F5F3FF;"><tr><th>Kategori</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
              <tbody>
                <?php foreach ($items as $it): ?>
                  <tr><td><?= esc($it['ticket_name']) ?></td><td>Rp <?= number_format($it['unit_price'],0,',','.') ?></td><td><?= $it['quantity'] ?></td><td class="text-end">Rp <?= number_format($it['subtotal'],0,',','.') ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="d-flex justify-content-end pt-2">
            <ul class="list-unstyled text-end mb-0 small">
              <li class="text-muted mb-1">Subtotal: Rp <?= number_format($booking['subtotal'],0,',','.') ?></li>
              <li class="text-muted mb-1">Biaya Admin: Rp <?= number_format($booking['admin_fee'],0,',','.') ?></li>
              <li class="text-muted mb-2">Diskon: Rp <?= number_format($booking['discount'],0,',','.') ?></li>
              <li class="fw-bold fs-5" style="color: var(--primary);">Total: Rp <?= number_format($booking['total_amount'],0,',','.') ?></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3" style="color: var(--indigo-deep);">Pembayaran</h5>
          <?php if ($booking['status']==='pending'): ?>
            <?php if ($payment && $payment['payment_status']==='pending'): ?>
              <p class="small text-muted mb-1">Referensi: <strong><?= esc($payment['payment_reference']) ?></strong></p>
              <p class="small text-muted mb-2">Metode: <?= esc(ucfirst(str_replace('_',' ',$payment['payment_method']))) ?></p>
            <?php endif; ?>
            <p class="small text-danger mb-3"><i class="bi bi-clock me-1"></i> Bayar sebelum <?= date('H:i', strtotime($booking['expired_at'])) ?></p>
            <?php if ($midtrans->isEnabled()): ?>
            <form action="/customer/bookings/<?= esc($booking['booking_code']) ?>/pay" method="post">
              <?= csrf_field() ?>
              <p class="small text-muted mb-3">Pilih metode pembayaran (Virtual Account, QRIS, e-wallet, dan lainnya) di jendela Midtrans.</p>
              <button class="btn btn-primary w-100 py-2">Bayar Sekarang</button>
            </form>
            <?php if ($payment && $payment['payment_status']==='pending'): ?>
              <a href="/customer/bookings/<?= esc($booking['booking_code']) ?>/payment-status" class="btn btn-outline-primary w-100 py-2 mt-2">Saya sudah bayar, cek status</a>
            <?php endif; ?>
            <?php else: ?>
            <form action="/customer/bookings/<?= esc($booking['booking_code']) ?>/pay" method="post">
              <?= csrf_field() ?>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Metode Pembayaran</label>
                <select name="payment_method" class="form-select">
                  <option value="bank_transfer">Transfer Bank</option>
                  <option value="virtual_account">Virtual Account</option>
                  <option value="qris">QRIS</option>
                  <option value="ewallet">E-Wallet</option>
                </select>
              </div>
              <button class="btn btn-primary w-100 py-2">Bayar Sekarang (Sandbox)</button>
            </form>
            <?php endif; ?>
          <?php elseif ($booking['status']==='paid'): ?>
            <div class="alert alert-success rounded-3"><i class="bi bi-check-circle me-1"></i> Pembayaran berhasil.</div>
            <a href="/customer/tickets" class="btn btn-primary w-100 py-2">Lihat E-Ticket</a>
            <a href="/customer/bookings/<?= esc($booking['booking_code']) ?>/receipt" class="btn btn-outline-primary w-100 py-2 mt-2"><i class="bi bi-receipt me-1"></i> Unduh Bukti Transaksi</a>
          <?php else: ?>
            <div class="alert alert-secondary rounded-3 mb-0">Status: <?= strtoupper($booking['status']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php if ($snapToken && $midtrans->isEnabled()): ?>
<script src="<?= esc($midtrans->snapJsUrl()) ?>" data-client-key="<?= esc($midtrans->clientKey()) ?>"></script>
<script>
// Open the Midtrans payment popup, then let the server confirm the result with Midtrans.
(function () {
  var statusUrl = '/customer/bookings/<?= esc($booking['booking_code'], 'js') ?>/payment-status';
  var check = function () { window.location.href = statusUrl; };
  window.snap.pay(<?= json_encode($snapToken) ?>, { onSuccess: check, onPending: check, onError: check, onClose: check });
})();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
