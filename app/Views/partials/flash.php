<?php if (session()->has('success')): ?>
  <div class="alert alert-success alert-dismissible fade show"><?= esc(session('success')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (session()->has('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show"><?= esc(session('error')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (session()->has('errors')): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <ul class="mb-0"><?php foreach (session('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?></ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>