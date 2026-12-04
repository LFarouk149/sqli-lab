<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$allowed = ['name' => 'name', 'price' => 'price', 'id' => 'id'];
$sort = $_GET['sort'] ?? 'name';
$direction = strtoupper($_GET['direction'] ?? 'ASC');

$column = $allowed[$sort] ?? 'name';
if (!in_array($direction, ['ASC', 'DESC'], true)) {
    $direction = 'ASC';
}

$sql = "SELECT id, name, price FROM products ORDER BY $column $direction";
$products = $pdo->query($sql)->fetchAll();
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 09 — Injection ORDER BY", "Tri sécurisé par liste blanche", "sec", "GET ?sort=&direction=", "order_by_vuln.php");
?>
<section class="card sec-card">
        <h2>Tri des produits — Version sécurisée</h2>
        <form method="GET">
            <label for="sort">Colonne de tri</label>
            <select name="sort" id="sort">
                <option value="name" <?= $column === 'name' ? 'selected' : '' ?>>Nom</option>
                <option value="price" <?= $column === 'price' ? 'selected' : '' ?>>Prix</option>
                <option value="id" <?= $column === 'id' ? 'selected' : '' ?>>Identifiant</option>
            </select>
            <label for="direction">Sens du tri</label>
            <select name="direction" id="direction">
                <option value="ASC" <?= $direction === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                <option value="DESC" <?= $direction === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
            </select>
            <button type="submit">Trier</button>
        </form>
        <h3>Requête SQL construite via liste blanche</h3>
        <pre><?= htmlspecialchars($sql) ?></pre>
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
        <div class="message success">
            <strong>Correction appliquée :</strong> Utilisation d'une <strong>liste blanche stricte</strong> (<code>$allowed</code> pour les colonnes et <code>in_array(..., ['ASC', 'DESC'], true)</code> pour la direction). Toute valeur non reconnue bascule sur <code>name ASC</code>.
        </div>
        <?php Layout::renderFooter(false); ?>

