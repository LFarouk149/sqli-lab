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
        <div class="message success">
            <strong>Correction appliquée :</strong> Validation entière stricte (<code>FILTER_VALIDATE_INT</code>) + paramètre typé <code>PDO::PARAM_INT</code> empêchant toute injection de mot-clé <code>UNION</code>.
        </div>
        <?php Layout::renderFooter(false); ?>

