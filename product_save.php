<?php
require __DIR__ . '/inc/db.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$sku = trim($_POST['sku'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);
$min_qty = (int)($_POST['min_qty'] ?? 0);

if ($name==='' || $sku==='') { die("Champs requis manquants."); }

try {
  if ($id) {
    $stmt = $pdo->prepare("UPDATE products SET name=?, sku=?, price=?, quantity=?, min_qty=? WHERE id=?");
    $stmt->execute([$name,$sku,$price,$quantity,$min_qty,$id]);
  } else {
    $stmt = $pdo->prepare("INSERT INTO products (name, sku, price, quantity, min_qty) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$sku,$price,$quantity,$min_qty]);
    $id = (int)$pdo->lastInsertId();
  }
  header("Location: products.php");
  exit;
} catch (PDOException $e) {
  echo "Erreur: " . htmlspecialchars($e->getMessage());
}
