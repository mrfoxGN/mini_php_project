<?php
$PAGE_TITLE = "Installeur";
require __DIR__ . '/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $host = trim($_POST['host'] ?? 'localhost');
  $db   = trim($_POST['db'] ?? 'mini_stock');
  $user = trim($_POST['user'] ?? 'stock_user');
  $pass = trim($_POST['pass'] ?? '');
  $seed = isset($_POST['seed']) ? true : false;

  try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    // Créer tables
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        sku VARCHAR(64) NOT NULL UNIQUE,
        price DECIMAL(10,2) NOT NULL DEFAULT 0,
        quantity INT NOT NULL DEFAULT 0,
        min_qty INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

      CREATE TABLE IF NOT EXISTS movements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        type ENUM('IN','OUT') NOT NULL,
        quantity INT NOT NULL,
        note VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_mov_prod FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    if ($seed) {
      $stmt = $pdo->prepare("INSERT IGNORE INTO products (name, sku, price, quantity, min_qty) VALUES (?,?,?,?,?)");
      foreach ([
        ['Clavier mécanique','KB-001', 399.90, 25, 5],
        ['Souris gaming','MS-404', 249.00, 40, 8],
        ['Écran 24"','SC-240', 1399.00, 12, 3],
        ['SSD 1To','SSD-1T', 1099.00, 30, 6],
      ] as $p) { $stmt->execute($p); }
    }

    // Écrire config.local.php
    $cfg = "<?php\nreturn " . var_export([
      'DB_HOST' => $host,
      'DB_NAME' => $db,
      'DB_USER' => $user,
      'DB_PASS' => $pass,
      'DB_CHARSET' => 'utf8mb4',
    ], true) . ";\n";
    file_put_contents(__DIR__ . '/inc/config.local.php', $cfg);

    echo "<div class='card'><h3>✅ Installation terminée</h3><p>Config écrite dans <code>inc/config.local.php</code>.</p><p><a class='btn-primary' href='index.php'>Aller au dashboard</a></p></div>";
    require __DIR__ . '/footer.php';
    exit;
  } catch (Throwable $e) {
    echo "<div class='card'><h3>❌ Erreur</h3><pre>" . htmlspecialchars($e->getMessage()) . "</pre></div>";
  }
}
?>
<div class="card">
  <h3>Installeur Mini Stock v2</h3>
  <form method="post">
    <label>DB Host</label>
    <input name="host" value="<?= htmlspecialchars($_POST['host'] ?? 'localhost') ?>" required>
    <label>Database</label>
    <input name="db" value="<?= htmlspecialchars($_POST['db'] ?? 'mini_stock') ?>" required>
    <label>User</label>
    <input name="user" value="<?= htmlspecialchars($_POST['user'] ?? 'stock_user') ?>" required>
    <label>Password</label>
    <input name="pass" type="password" value="<?= htmlspecialchars($_POST['pass'] ?? '') ?>">
    <label><input type="checkbox" name="seed" <?= isset($_POST['seed'])?'checked':'' ?>> Insérer des données de test</label>
    <p><button class="btn-primary" type="submit">Installer</button></p>
  </form>
  <p>Besoin d'aide ? <a class="link" href="README.md">Voir README</a></p>
</div>
<?php require __DIR__ . '/footer.php'; ?>
