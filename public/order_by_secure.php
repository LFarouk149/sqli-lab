<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/SecurityTests.php';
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
        <?php SecurityTests::renderButton('Test — ORDER BY', '#sort', 'Ces valeurs tentent d’injecter une expression ou un délai dans le tri. Remplissez le champ puis envoyez le formulaire.', [
            ['title' => 'Injecter une condition dans la colonne de tri', 'payload' => '(SELECT CASE WHEN (1=1) THEN price ELSE name END)', 'fields' => ['sort' => '(SELECT CASE WHEN (1=1) THEN price ELSE name END)'], 'expected' => 'La colonne inconnue retombe sur « name »; la condition SQL ne change pas le tri.'],
            ['title' => 'Tenter un délai dans le sens du tri', 'payload' => 'DESC, SLEEP(2)', 'fields' => ['sort' => 'name', 'direction' => 'DESC, SLEEP(2)'], 'expected' => 'La direction invalide retombe sur ASC; SLEEP(2) ne doit pas être exécuté.'],
        ]); ?>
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
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Liste blanche stricte des colonnes',
                'code' => "\$allowed = ['name' => 'name', 'price' => 'price', 'id' => 'id'];\n\$column = \$allowed[\$sort] ?? 'name';",
                'detail' => "• PDO ne permet pas de paramétrer un nom de colonne (:col) dans ORDER BY.\n• On associe donc l'entrée utilisateur à un tableau fermé de colonnes autorisées (\$allowed). Toute expression comme « (SELECT CASE ...) » ou « IF(1=1, SLEEP(1), name) » n'existe pas comme clé et retombe sur 'name'."
            ],
            [
                'title' => '2) Liste blanche stricte de la direction (ASC / DESC)',
                'code' => "\$direction = strtoupper(\$_GET['direction'] ?? 'ASC');\nif (!in_array(\$direction, ['ASC', 'DESC'], true)) {\n    \$direction = 'ASC';\n}",
                'detail' => "• La comparaison stricte in_array(..., true) garantit que seule 'ASC' ou 'DESC' peut être insérée après le nom de colonne.\n• Ainsi, la requête finale n'utilise jamais directement la chaîne saisie par l'utilisateur."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Protection ORDER BY"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;Les injections d'expressions CASE ou SLEEP dans la clause ORDER BY sont totalement impossibles.&#10;&#10;Modifications appliquées dans order_by_secure.php :&#10;Mise en place d'une double liste blanche stricte (mapping \$allowed pour la colonne + in_array strict pour ASC/DESC) avec repli sécurisé sur name ASC."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

