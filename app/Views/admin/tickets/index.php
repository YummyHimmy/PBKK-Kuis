<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="/admin/events" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<h5 class="fw-bold mb-3">Kategori Tiket &mdash; <?= esc($event['event_name']) ?></h5>

<div class="card shadow-sm border-0 mb-4">
  <div class="card-body">
    <h6 class="fw-bold">Tambah Kategori Tiket</h6>
    <form action="/admin/ticket-categories/<?= $event['id'] ?>" method="post" class="row g-2">
      <?= csrf_field() ?>
      <div class="col-md-3"><input type="text" name="ticket_name" class="form-control" placeholder="Nama (VIP/Regular)" required></div>
      <div class="col-md-2"><input type="number" name="price" class="form-control" placeholder="Harga" required></div>
      <div class="col-md-2"><input type="number" name="quota" class="form-control" placeholder="Kuota" required></div>
      <div class="col-md-2"><input type="number" name="max_per_order" class="form-control" placeholder="Maks/order" value="10"></div>
      <div class="col-md-3"><button class="btn btn-primary">Tambah</button></div>
    </form>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Nama</th><th>Harga</th><th>Kuota</th><th>Reserved</th><th>Terjual</th><th>Sisa</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($tickets)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">Belum ada kategori tiket.</td></tr>
        <?php else: foreach ($tickets as $t): $avail=max(0,$t['quota']-$t['reserved_qty']-$t['sold_qty']); ?>
          <tr>
            <td class="fw-semibold"><?= esc($t['ticket_name']) ?></td>
            <td>Rp<?= number_format($t['price'],0,',','.') ?></td>
            <td><?= $t['quota'] ?></td>
            <td><?= $t['reserved_qty'] ?></td>
            <td><?= $t['sold_qty'] ?></td>
            <td><span class="badge bg-<?= $avail>0?'success':'danger' ?>"><?= $avail ?></span></td>
            <td><?= strtoupper($t['status']) ?></td>
            <td>
              <form action="/admin/ticket-categories/<?= $event['id'] ?>/delete/<?= $t['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>