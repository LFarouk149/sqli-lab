<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/SecurityTests.php';
$pdo = Database::getConnection();

$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
$hasInput = isset($_GET['product_id']);
$valid = !$hasInput || ($productId !== false &&$productId !== null && $productId >= 1);$products = [];

if ($hasInput &&$valid) {
    $stmt =$pdo->prepare("SELECT id, name, price FROM products WHERE id = :product_id");
    $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);$stmt->execute();
    $products =$stmt->fetchAll();
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 05 — Injection UNION", "Recherche d’un produit par son identifiant", "sec", "GET ?product_id=", "products_vulnerable.php");
?>
<section class="card sec-card">
        <h2>Recherche de produits — Version sécurisée</h2>
        <form method="GET">
            <label for="product_id">ID du produit</label>
            <input type="text" id="product_id" name="product_id" value="<?= htmlspecialchars($_GET['product_id'] ?? '') ?>">
            <p class="field-note">L’ID saisi correspond directement à l’ID du produit : 1 = Clavier, 2 = Souris, 3 = Écran.</p>
            <button type="submit">Rechercher</button>
        </form>
        <?php SecurityTests::renderButton('Test — Injection UNION', '#product_id', 'Ces payloads tentent d’ajouter un faux résultat ou de lire une autre table. Remplissez le champ puis envoyez le formulaire.', [
            ['title' => 'Ajouter un faux produit avec UNION', 'payload' => "-1 UNION SELECT 101, 'Produit fictif', 99.99", 'fields' => ['product_id' => "-1 UNION SELECT 101, 'Produit fictif', 99.99"], 'expected' => 'L’ID est refusé; le faux produit ne doit pas apparaître.'],
            ['title' => 'Tenter de lire la table users', 'payload' => '-1 UNION SELECT id, username, 0 FROM users', 'fields' => ['product_id' => '-1 UNION SELECT id, username, 0 FROM users'], 'expected' => 'La validation refuse la valeur avant la requête SQL.'],
        ]); ?>
        <h3>Requête préparée</h3>
        <pre>SELECT id, name, price FROM products WHERE id = :product_id</pre>
        <?php if (!$valid): ?>
            <div class="message error">ID de produit invalide.</div>
        <?php elseif ($hasInput): ?>
            <h3>Produits trouvés</h3>
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as$product): ?>
                    <div class="product-result">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p>ID produit : <?= htmlspecialchars((string)$product['id']) ?></p>
                        <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="message">Aucun produit trouvé.</p>
            <?php endif; ?>
        <?php endif; ?>
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Validation entière stricte avant la requête',
                'code' => "\$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);\n\$valid = !\$hasInput || (\$productId !== false && \$productId !== null && \$productId >= 1);",
                'detail' => "• Toute tentative contenant « -1 UNION SELECT ... » ou un nombre négatif échoue à FILTER_VALIDATE_INT / >= 1 et affiche simplement « ID de produit invalide. » sans exécuter de requête SQL."
            ],
            [
                'title' => '2) Paramètre typé PDO::PARAM_INT',
                'code' => "\$stmt = \$pdo->prepare(\"SELECT id, name, price FROM products WHERE id = :product_id\");\n\$stmt->bindValue(':product_id', \$productId, PDO::PARAM_INT);",
                'detail' => "• On supprime \$pdo->query(\"SELECT ... WHERE id = \$productId\").\n• Le moteur SQL n'accepte qu'une valeur scalaire liée à :product_id : impossible d'injecter un mot-clé UNION pour lire la table users ou information_schema."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Protection contre UNION"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;L'extraction de tables arbitraires (users, information_schema) via UNION SELECT est bloquée.&#10;&#10;Modifications appliquées dans products_secure.php :&#10;Filtrage strict de product_id comme entier positif + exécution via requête préparée PDO typée (PDO::PARAM_INT)."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

