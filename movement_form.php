<?php
$PAGE_TITLE = "Nouveau mouvement";
require __DIR__ . '/inc/db.php';

$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$products = $pdo->query("SELECT id, name, sku FROM products ORDER BY name")->fetchAll();

require __DIR__ . '/header.php';
?>
<div class="card">
  <h3>Nouveau mouvement</h3>
  <form method="post" action="movement_save.php">
    <label>Produit</label>
    <select required name="product_id">
      <option value="">— choisir —</option>
      <?php foreach ($products as $p): ?>
      <option value="<?= $p['id'] ?>" <?= ($product_id===$p['id'])?'selected':'' ?>>
        <?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['sku']) ?>)
      </option>
      <?php endforeach; ?>
    </select>

    <label>Type</label>
    <select required name="type">
      <option value="IN">Entrée</option>
      <option value="OUT">Sortie</option>
    </select>

    <label>Quantité</label>
    <input required type="number" name="quantity" min="1" value="1">

    <label>Note (optionnel)</label>
    <input name="note" placeholder="Bon de réception, vente, casse, etc.">

    <p><button class="btn-primary" type="submit">Valider</button></p>
  </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
