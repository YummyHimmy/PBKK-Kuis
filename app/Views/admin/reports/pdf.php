<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<style>
  body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#0f172a;}
  h2{color:#123B72;text-align:center;}
  table{width:100%;border-collapse:collapse;margin-top:15px;}
  th,td{border:1px solid #cbd5e1;padding:5px;font-size:10px;}
  th{background:#123B72;color:#fff;}
  tr:nth-child(even){background:#f1f5f9;}
</style></head>
<body>
  <h2>TIKETIN &mdash; Laporan <?= esc(ucfirst($type)) ?></h2>
  <p style="text-align:center;color:#64748b;">Dicetak: <?= date('d M Y H:i') ?></p>
  <table>
    <thead><tr><?php foreach ($report['headers'] as $h): ?><th><?= esc($h) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
      <?php if (empty($report['rows'])): ?>
        <tr><td colspan="<?= count($report['headers']) ?>" style="text-align:center;">Tidak ada data.</td></tr>
      <?php else: foreach ($report['rows'] as $row): ?>
        <tr><?php foreach ($row as $cell): ?><td><?= esc($cell) ?></td><?php endforeach; ?></tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</body></html>