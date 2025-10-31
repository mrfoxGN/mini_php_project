<?php
if (!isset($PAGE_TITLE)) { $PAGE_TITLE = "Mini Stock v2"; }
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($PAGE_TITLE) ?></title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<header class="topbar">
  <div class="container flex between center">
    <h1 class="logo">📦 Mini Stock v2</h1>
    <nav class="nav">
      <a href="index.php">Dashboard</a>
      <a href="products.php">Produits</a>
      <a href="movements.php">Mouvements</a>
      <a class="btn" href="product_form.php">+ Produit</a>
      <a class="btn" href="movement_form.php">+ Mouvement</a>
      <a href="install.php" title="Installeur">⚙️</a>
    </nav>
  </div>
</header>
<main class="container">
