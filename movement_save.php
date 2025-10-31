<?php
require __DIR__ . '/inc/db.php';

$product_id = (int)($_POST['product_id'] ?? 0);
$type = $_POST['type'] ?? 'IN';
$quantity = max(1, (int)($_POST['quantity'] ?? 1));
$note = trim($_POST['note'] ?? '');

if (!$product_id || !in_array($type, ['IN','OUT'], true)) {
  die("Requête invalide");
}
$pdo->beginTransaction();
try {
  $stmt = $pdo->prepare("INSERT INTO movements (product_id, type, quantity, note) VALUES (?,?,?,?)");
  $stmt->execute([$product_id, $type, $quantity, $note]);

  if ($type === 'IN') {
    $stmt2 = $pdo->prepare("UPDATE products SET quantity = quantity + ? WHERE id=?");
  } else {
    $stmt2 = $pdo->prepare("UPDATE products SET quantity = GREATEST(quantity - ?, 0) WHERE id=?");
  }
  $stmt2->execute([$quantity, $product_id]);

  $pdo->commit();
  header("Location: movements.php");
  exit;
} catch (Exception $e) {
  $pdo->rollBack();
  echo "Erreur: " . htmlspecialchars($e->getMessage());
}
