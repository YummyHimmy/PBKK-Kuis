<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; color:#0f172a; font-size:12px; }
  .header { background:#123B72; color:#fff; padding:15px; text-align:center; }
  .header h1 { margin:0; font-size:22px; }
  .body { padding:20px; }
  .row { margin-bottom:8px; }
  .label { color:#64748b; display:inline-block; width:130px; }
  .qr { text-align:center; margin:15px 0; }
  .badge { display:inline-block; padding:3px 8px; border-radius:3px; background:#2563EB; color:#fff; font-size:10px; }
  .footer { text-align:center; color:#94a3b8; font-size:10px; margin-top:20px; border-top:1px solid #e2e8f0; padding-top:10px; }
</style>
</head>
<body>
  <div class="header">
    <h1>TIKETIN E-TICKET</h1>
  </div>
  <div class="body">
    <div class="row"><span class="label">Kode Tiket</span><strong><?= esc($ticket['ticket_code']) ?></strong></div>
    <div class="row"><span class="label">Nama Peserta</span><strong><?= esc($ticket['attendee_name']) ?></strong></div>
    <div class="row"><span class="label">Email</span><?= esc($ticket['attendee_email']) ?></div>
    <div class="row"><span class="label">Acara</span><strong><?= esc($ticket['event_name']) ?></strong></div>
    <div class="row"><span class="label">Kategori</span><?= esc($ticket['ticket_name']) ?></div>
    <div class="row"><span class="label">Tanggal</span><?= date('d M Y', strtotime($ticket['event_date'])) ?></div>
    <div class="row"><span class="label">Waktu</span><?= esc(substr($ticket['start_time'],0,5)) ?> - <?= esc(substr($ticket['end_time'],0,5)) ?></div>
    <div class="row"><span class="label">Lokasi</span><?= esc($ticket['venue']) ?></div>
    <div class="row"><span class="label">Status</span><span class="badge"><?= strtoupper($ticket['status']) ?></span></div>
    <div class="qr"><img src="<?= $ticket['qr'] ?>" width="160" height="160"></div>
    <div class="footer">
      Tunjukkan QR Code ini kepada petugas untuk check-in.<br>
      Satu tiket berlaku untuk satu peserta dan satu kali check-in.
    </div>
  </div>
</body>
</html>