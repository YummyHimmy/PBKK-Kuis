<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="/admin/events" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="card shadow-sm border-0">
  <div class="card-body">
    <h5 class="fw-bold mb-3">Edit Acara</h5>
    <form action="/admin/events/<?= $event['id'] ?>/update" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Nama Acara</label><input type="text" name="event_name" value="<?= esc($event['event_name']) ?>" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Kategori</label>
          <select name="category_id" class="form-select">
            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int)$c['id']===(int)$event['category_id']?'selected':'' ?>><?= esc($c['category_name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="event_date" value="<?= esc($event['event_date']) ?>" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Jam Mulai</label><input type="time" name="start_time" value="<?= esc($event['start_time']) ?>" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Jam Selesai</label><input type="time" name="end_time" value="<?= esc($event['end_time']) ?>" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Venue</label><input type="text" name="venue" value="<?= esc($event['venue']) ?>" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Alamat</label><input type="text" name="address" value="<?= esc($event['address']) ?>" class="form-control"></div>
        <div class="col-md-6">
          <label class="form-label">Poster</label>
          <?php if (!empty($event['poster'])): ?><div class="mb-2"><img src="/<?= esc($event['poster']) ?>" height="80"></div><?php endif; ?>
          <input type="file" name="poster" class="form-control" accept="image/*">
        </div>
        <div class="col-md-6"><label class="form-label">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['published'=>'Published','draft'=>'Draft','archived'=>'Archived'] as $k=>$v): ?>
              <option value="<?= $k ?>" <?= $event['status']===$k?'selected':'' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4"><?= esc($event['description']) ?></textarea></div>
      </div>
      <div class="mt-4"><button class="btn btn-primary">Simpan Perubahan</button></div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>