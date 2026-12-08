<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-bold mb-3"><i class="bi bi-qr-code-scan"></i> Validasi Tiket</h5>
        <div id="reader" width="100%"></div>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-primary btn-sm" id="startScan"><i class="bi bi-camera"></i> Kamera</button>
          <button class="btn btn-outline-secondary btn-sm" id="stopScan" style="display:none;"><i class="bi bi-camera-video-off"></i> Stop</button>
        </div>
        <hr>
        <form id="checkForm">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label">Atau masukkan Token QR</label><input type="text" name="token" id="token" class="form-control" placeholder="Tempel token di sini" required></div>
          <button class="btn btn-primary w-100">Validasi</button>
        </form>
        <div id="result" class="mt-3"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Riwayat Check-in</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Tiket</th><th>Peserta</th><th>Petugas</th><th>Waktu</th></tr></thead>
            <tbody>
              <?php if (empty($checkIns)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada check-in.</td></tr>
              <?php else: foreach ($checkIns as $c): ?>
                <tr><td><?= esc($c['ticket_code']) ?></td><td><?= esc($c['attendee_name']) ?></td><td><?= esc($c['officer_name']) ?></td><td class="small"><?= date('d M Y H:i', strtotime($c['checkin_time'])) ?></td></tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const form = document.getElementById('checkForm');
const result = document.getElementById('result');
async function validate(token){
  const fd = new FormData(form);
  fd.set('token', token);
  const res = await fetch('/officer/validation/check', {method:'POST', body:fd, headers:{'X-Requested-With':'XMLHttpRequest'}});
  const data = await res.json();
  if(data.ok){
    result.innerHTML = `<div class="alert alert-success"><strong>${data.message}</strong><br>${data.ticket.name} &middot; ${data.ticket.event}<br><span class="small">${data.ticket.code} &middot; ${data.ticket.category}</span></div>`;
  } else {
    result.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
  }
}
form.addEventListener('submit', e=>{e.preventDefault(); validate(document.getElementById('token').value.trim());});

let scanner=null;
document.getElementById('startScan').onclick = async ()=>{
  scanner = new Html5Qrcode('reader');
  try{
    await scanner.start({facingMode:'environment'}, {fps:10, qrbox:200}, text=>{ validate(text); document.getElementById('token').value=text; }, ()=>{});
    document.getElementById('startScan').style.display='none';
    document.getElementById('stopScan').style.display='inline';
  }catch(e){ result.innerHTML='<div class="alert alert-warning">Tidak dapat mengakses kamera.</div>'; }
};
document.getElementById('stopScan').onclick = async ()=>{
  if(scanner){ await scanner.stop(); scanner.clear(); scanner=null; }
  document.getElementById('startScan').style.display='inline';
  document.getElementById('stopScan').style.display='none';
};
</script>
<?= $this->endSection() ?>