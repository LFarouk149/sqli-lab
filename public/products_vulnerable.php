<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$category = $_GET['category_id'] ?? '1';$products = [];
$error = '';$sql = "SELECT id, name, price FROM products WHERE category_id = $category";

try {
    $products = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    $error =$e->getMessage();
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 05 — Injection UNION", "Filtrage des produits par catégorie", "vuln", "GET ?category_id=", "products_secure.php");
?>
<section class="card vuln-card">
        <h2>Recherche de produits — Version vulnérable</h2>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Injection UNION (3 colonnes)"
                data-hint="Le SELECT original retourne 3 colonnes (id, name, price). Essayez : -1 UNION SELECT 101, 'Produit fictif', 99.99 ou extrayez les utilisateurs avec : -1 UNION SELECT id, username, 0 FROM users">
            Indice
        </button>
        <form method="GET">
            <label for="category_id">Identifiant de catégorie</label>
            <input type="text" id="category_id" name="category_id" value="<?= htmlspecialchars($category) ?>">
            <button type="submit">Rechercher</button>
        </form>
        <h3>Requête SQL exécutée</h3>
        <pre><?= htmlspecialchars($sql) ?></pre>
        <?php if ($error !== ''): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <h3>Produits trouvés</h3>
        <?php foreach ($products as$product): ?>
            <div class="product-result">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Identifiant : <?= htmlspecialchars((string)$product['id']) ?></p>
                <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
            </div>
        <?php endforeach; ?>
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> <code>UNION SELECT</code> permet d'ajouter des lignes arbitraires provenant d'autres tables ayant le même nombre de colonnes (3).
        </div>
        <?php Layout::renderFooter(true); ?>


