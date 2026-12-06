<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$category = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
$hasInput = isset($_GET['category_id']);
$valid = !$hasInput || ($category !== false &&$category !== null && $category >= 1);$products = [];

if ($hasInput &&$valid) {
    $stmt =$pdo->prepare("SELECT id, name, price FROM products WHERE category_id = :category");
    $stmt->bindValue(':category', $category, PDO::PARAM_INT);$stmt->execute();
    $products =$stmt->fetchAll();
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 05 — Injection UNION", "Filtrage des produits par catégorie", "sec", "GET ?category_id=", "products_vulnerable.php");
?>
<section class="card sec-card">
        <h2>Recherche de produits — Version sécurisée</h2>
        <form method="GET">
            <label for="category_id">Identifiant de catégorie</label>
            <input type="text" id="category_id" name="category_id" value="<?= htmlspecialchars($_GET['category_id'] ?? '') ?>">
            <button type="submit">Rechercher</button>
        </form>
        <h3>Requête préparée</h3>
        <pre>SELECT id, name, price FROM products WHERE category_id = :category</pre>
        <?php if (!$valid): ?>
            <div class="message error">Catégorie invalide.</div>
        <?php elseif ($hasInput): ?>
            <h3>Produits trouvés</h3>
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as$product): ?>
                    <div class="product-result">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p>Identifiant : <?= htmlspecialchars((string)$product['id']) ?></p>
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
                'code' => "\$category = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);\n\$valid = !\$hasInput || (\$category !== false && \$category !== null && \$category >= 1);",
                'detail' => "• Toute tentative contenant « -1 UNION SELECT ... » ou un nombre négatif échoue à FILTER_VALIDATE_INT / >= 1 et affiche simplement « Catégorie invalide. » sans exécuter de requête SQL."
            ],
            [
                'title' => '2) Paramètre typé PDO::PARAM_INT',
                'code' => "\$stmt = \$pdo->prepare(\"SELECT id, name, price FROM products WHERE category_id = :category\");\n\$stmt->bindValue(':category', \$category, PDO::PARAM_INT);",
                'detail' => "• On supprime \$pdo->query(\"SELECT ... WHERE category_id = \$category\").\n• Le moteur SQL n'accepte qu'une valeur scalaire liée à :category : impossible d'injecter un mot-clé UNION pour lire la table users ou information_schema."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Protection contre UNION"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;L'extraction de tables arbitraires (users, information_schema) via UNION SELECT est bloquée.&#10;&#10;Modifications appliquées dans products_secure.php :&#10;Filtrage strict de category_id comme entier positif + exécution via requête préparée PDO typée (PDO::PARAM_INT)."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

