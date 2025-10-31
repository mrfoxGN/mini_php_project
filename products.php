<?php
$PAGE_TITLE = "Produits";
require __DIR__ . '/inc/db.php';
require __DIR__ . '/header.php';

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<div class="card">
  <h3>Produits</h3>
  <p><a class="btn-primary" href="product_form.php">+ Nouveau produit</a></p>
  <table class="table">
    <thead><tr><th>Nom</th><th>SKU</th><th>Prix</th><th>Qté</th><th>Min</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
      <tr>
        <td><?= htmlspecialchars($p['name']) ?> <?= ($p['quantity'] <= $p['min_qty']) ? '<span class="badge danger">Bas</span>' : '' ?></td>
        <td><?= htmlspecialchars($p['sku']) ?></td>
        <td><?= number_format($p['price'], 2, ',', ' ') ?> MAD</td>
        <td><?= (int)$p['quantity'] ?></td>
        <td><?= (int)$p['min_qty'] ?></td>
        <td class="actions">
          <a class="link" href="product_form.php?id=<?= $p['id'] ?>">Éditer</a>
          <a class="link" href="movement_form.php?product_id=<?= $p['id'] ?>">+ Mouvement</a>
          <a class="link" style="color:#f87171" href="product_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
        </td>
      </tr>
      <?php endforeach; if(!$products): ?>
      <tr><td colspan="6">Aucun produit.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
