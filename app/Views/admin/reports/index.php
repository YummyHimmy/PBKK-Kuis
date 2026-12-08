<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Laporan</h5>
  <div class="d-flex gap-2">
    <a href="/admin/reports/export/<?= $type ?>?format=excel" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
    <a href="/admin/reports/export/<?= $type ?>?format=pdf" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
  </div>
</div>

<div class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <form method="get" class="row g-2">
      <div class="col-md-4">
        <select name="type" class="form-select" onchange="this.form.submit()">
          <?php
            $labels = ['events'=>'Daftar Acara','sales'=>'Penjualan Tiket','payments'=>'Transaksi Pembayaran','revenue'=>'Pendapatan per Acara','participants'=>'Daftar Peserta','attendance'=>'Kehadiran Peserta'];
            foreach ($types as $t): ?>
              <option value="<?= $t ?>" <?= $t===$type?'selected':'' ?>><?= $labels[$t] ?? $t ?></option>
            <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead class="table-light"><tr><?php foreach ($report['headers'] as $h): ?><th><?= esc($h) ?></th><?php endforeach; ?></tr></thead>
      <tbody>
        <?php if (empty($report['rows'])): ?>
          <tr><td colspan="<?= count($report['headers']) ?>" class="text-center text-muted py-4">Tidak ada data.</td></tr>
        <?php else: foreach ($report['rows'] as $row): ?>
          <tr><?php foreach ($row as $cell): ?><td><?= esc($cell) ?></td><?php endforeach; ?></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>