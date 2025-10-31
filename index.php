<?php
$PAGE_TITLE = "Dashboard";
require __DIR__ . '/inc/db.php';
require __DIR__ . '/header.php';

$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$lowStock = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE quantity <= min_qty")->fetchColumn();
$lastMovements = $pdo->query("
    SELECT m.*, p.name AS product_name FROM movements m
    JOIN products p ON p.id = m.product_id
    ORDER BY m.created_at DESC LIMIT 8
")->fetchAll();
?>
<div class="grid cols-3">
  <div class="card">
    <h3>Produits</h3>
    <div class="stat"><?= $totalProducts ?></div>
    <small>Total produits</small>
  </div>
  <div class="card">
    <h3>Alertes stock</h3>
    <div class="stat"><?= $lowStock ?></div>
    <small>Produits sous le minimum</small>
  </div>
  <div class="card">
    <h3>Actions rapides</h3>
    <p><a class="link" href="product_form.php">Créer un produit</a></p>
    <p><a class="link" href="movement_form.php">Créer un mouvement</a></p>
    <p><a class="link" href="products.php">Voir tous les produits</a></p>
  </div>
</div>

<div class="card" style="margin-top:14px">
  <h3>Derniers mouvements</h3>
  <table class="table">
    <thead><tr><th>Date</th><th>Produit</th><th>Type</th><th>Qté</th><th>Note</th></tr></thead>
    <tbody>
      <?php foreach ($lastMovements as $mv): ?>
      <tr>
        <td><?= htmlspecialchars($mv['created_at']) ?></td>
        <td><?= htmlspecialchars($mv['product_name']) ?></td>
        <td><span class="badge <?= $mv['type']==='OUT'?'danger':'warn' ?>"><?= htmlspecialchars($mv['type']) ?></span></td>
        <td><?= (int)$mv['quantity'] ?></td>
        <td><?= htmlspecialchars($mv['note'] ?? '') ?></td>
      </tr>
      <?php endforeach; if (!$lastMovements): ?>
      <tr><td colspan="5">Aucun mouvement pour le moment.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
