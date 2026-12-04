<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$sort = $_GET['sort'] ?? 'name';
$error = '';
$products = [];
$sql = "SELECT id, name, price FROM products ORDER BY $sort";

try {
    $products = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    $error = $e->getMessage();
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 09 — Injection ORDER BY", "Tri dynamique de la liste des produits", "vuln", "GET ?sort=", "order_by_secure.php");
?>
<section class="card vuln-card">
        <h2>Tri des produits — Version vulnérable</h2>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Injection ORDER BY"
                data-hint="PDO ne peut pas lier un nom de colonne. Essayez un tri conditionnel ou temporel : (SELECT CASE WHEN (1=1) THEN price ELSE name END) ou IF(1=1, SLEEP(1), name)">
            Indice
        </button>
        <form method="GET">
            <label for="sort">Expression de tri (colonne ou payload SQL)</label>
            <input type="text" id="sort" name="sort" value="<?= htmlspecialchars($sort) ?>" placeholder="name, price, id...">
            <button type="submit">Trier</button>
        </form>
        <h3>Requête SQL exécutée</h3>
        <pre><?= htmlspecialchars($sql) ?></pre>
        <?php if ($error !== ''): ?>
            <div class="message error">Erreur SQL :<pre><?= htmlspecialchars($error) ?></pre></div>
        <?php endif; ?>
        <?php if (count($products) > 0): ?>
            <table>
                <thead><tr><th>ID</th><th>Produit</th><th>Prix</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$product['id']) ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= htmlspecialchars((string)$product['price']) ?> DA</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> Les identifiants SQL (noms de colonnes, <code>ASC</code>/<code>DESC</code>) font partie de la structure de la requête et ne peuvent pas être protégés par des marqueurs PDO <code>:param</code>.
        </div>
        <?php Layout::renderFooter(true); ?>


