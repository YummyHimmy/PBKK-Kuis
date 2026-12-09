<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Manajemen Pengguna</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#userModal"><i class="bi bi-plus-lg"></i> Tambah Pengguna</button>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td class="fw-semibold"><?= esc($u['name']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><span class="badge bg-primary"><?= esc(ucfirst($u['role_name'])) ?></span></td>
            <td><span class="badge bg-<?= $u['status']==='active'?'success':'secondary' ?>"><?= strtoupper($u['status']) ?></span></td>
            <td class="text-nowrap">
              <button class="btn btn-sm btn-outline-primary" onclick='editUser(<?= json_encode($u) ?>)'><i class="bi bi-pencil"></i></button>
              <form action="/admin/users/<?= $u['id'] ?>/toggle" method="post" class="d-inline">
                <?= csrf_field() ?><button class="btn btn-sm btn-outline-<?= $u['status']==='active'?'danger':'success' ?>"><i class="bi bi-<?= $u['status']==='active'?'pause':'play' ?>"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="userForm" action="/admin/users" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="user_id">
        <div class="modal-header"><h5 class="modal-title" id="userTitle">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label class="form-label">Nama</label><input type="text" name="name" id="u_name" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" id="u_email" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Telepon</label><input type="text" name="phone" id="u_phone" class="form-control"></div>
          <div class="mb-2"><label class="form-label">Password <span class="text-muted small">(kosongkan jika tidak diubah)</span></label><input type="password" name="password" id="u_password" class="form-control"></div>
          <div class="mb-2"><label class="form-label">Role</label>
            <select name="role_id" id="u_role" class="form-select">
              <?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= esc(ucfirst($r['role_name'])) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function editUser(u){
  document.getElementById('user_id').value = u.id;
  document.getElementById('userForm').action = '/admin/users/'+u.id+'/update';
  document.getElementById('userTitle').textContent = 'Edit Pengguna';
  document.getElementById('u_name').value = u.name;
  document.getElementById('u_email').value = u.email;
  document.getElementById('u_phone').value = u.phone || '';
  document.getElementById('u_password').value = '';
  document.getElementById('u_password').required = false;
  document.getElementById('u_role').value = u.role_id;
  // Bootstrap's JS is loaded at the bottom of the layout, after this script,
  // so the modal instance is created only when the button is clicked.
  bootstrap.Modal.getOrCreateInstance(document.getElementById('userModal')).show();
}
document.querySelector('[data-bs-target="#userModal"]').addEventListener('click', ()=>{
  document.getElementById('userForm').reset(); // clear values left from a previous edit
  document.getElementById('userForm').action='/admin/users';
  document.getElementById('userTitle').textContent='Tambah Pengguna';
  document.getElementById('user_id').value='';
  document.getElementById('u_password').required=true;
});
</script>
<?= $this->endSection() ?>