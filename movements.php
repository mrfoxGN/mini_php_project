<?php
$PAGE_TITLE = "Mouvements";
require __DIR__ . '/inc/db.php';
require __DIR__ . '/header.php';

$rows = $pdo->query("
  SELECT m.*, p.name AS product_name, p.sku AS product_sku
  FROM movements m
  JOIN products p ON p.id = m.product_id
  ORDER BY m.created_at DESC
  LIMIT 100
")->fetchAll();
?>
<div class="card">
  <h3>Mouvements</h3>
  <p><a class="btn-primary" href="movement_form.php">+ Nouveau mouvement</a></p>
  <table class="table">
    <thead><tr><th>Date</th><th>Produit</th><th>Type</th><th>Qté</th><th>Note</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['created_at']) ?></td>
        <td><?= htmlspecialchars($r['product_name']) ?> <small>(<?= htmlspecialchars($r['product_sku']) ?>)</small></td>
        <td><span class="badge <?= $r['type']==='OUT'?'danger':'warn' ?>"><?= htmlspecialchars($r['type']) ?></span></td>
        <td><?= (int)$r['quantity'] ?></td>
        <td><?= htmlspecialchars($r['note'] ?? '') ?></td>
      </tr>
      <?php endforeach; if(!$rows): ?>
      <tr><td colspan="5">Aucun mouvement.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
