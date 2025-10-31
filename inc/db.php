<?php
// Charge la config locale si présente, sinon sample.
$configPath = __DIR__ . '/config.local.php';
if (!file_exists($configPath)) {
  $configPath = __DIR__ . '/config.sample.php';
}
$CFG = require $configPath;

$DB_HOST = $CFG['DB_HOST'] ?? 'localhost';
$DB_NAME = $CFG['DB_NAME'] ?? 'mini_stock';
$DB_USER = $CFG['DB_USER'] ?? 'stock_user';
$DB_PASS = $CFG['DB_PASS'] ?? 'stock_pass';
$DB_CHARSET = $CFG['DB_CHARSET'] ?? 'utf8mb4';

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];
try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
  http_response_code(500);
  echo "<h2>Connexion BD échouée</h2>";
  echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
  echo "<p><a href='/install.php'>Lancer l'installeur</a></p>";
  exit;
}
