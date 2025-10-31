<?php
$PAGE_TITLE = "Produit";
require __DIR__ . '/inc/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = [
  'name'=>'','sku'=>'','price'=>'0.00','quantity'=>0,'min_qty'=>0
];
if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
  $stmt->execute([$id]);
  $product = $stmt->fetch();
  if (!$product) { http_response_code(404); echo "Produit introuvable"; exit; }
  $PAGE_TITLE = "Éditer • " . $product['name'];
}
require __DIR__ . '/header.php';
?>
<div class="card">
  <h3><?= $id ? "Éditer le produit" : "Nouveau produit" ?></h3>
  <form method="post" action="product_save.php">
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Nom</label>
    <input required name="name" value="<?= htmlspecialchars($product['name']) ?>">

    <label>SKU (unique)</label>
    <input required name="sku" value="<?= htmlspecialchars($product['sku']) ?>">

    <label>Prix (MAD)</label>
    <input required type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>">

    <label>Quantité</label>
    <input required type="number" name="quantity" value="<?= (int)$product['quantity'] ?>">

    <label>Seuil minimum</label>
    <input required type="number" name="min_qty" value="<?= (int)$product['min_qty'] ?>">

    <p><button class="btn-primary" type="submit">Enregistrer</button></p>
  </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
