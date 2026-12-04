<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$search = $_GET['name'] ?? '';
$products = [];
$message = '';

if (isset($_GET['name'])) {
    try {
        $stmt = $pdo->prepare("SELECT id, name, price FROM products WHERE name = :name");
        $stmt->execute(['name' => $search]);
        $products = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $message = "Une erreur est survenue. Veuillez réessayer.";
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 06 — Erreurs SQL", "Recherche de produits par nom exact", "sec", "GET ?name=", "errors_vulnerable.php");
?>
<section class="card sec-card">
        <h2>Recherche de produits — Version sécurisée</h2>
        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($search) ?>" placeholder="Exemple : Clavier">
            <button type="submit">Rechercher</button>
        </form>
        <h3>Requête préparée</h3>
        <pre>SELECT id, name, price FROM products WHERE name = :name</pre>
        <?php if ($message !== ''): ?>
            <div class="message error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['name']) && count($products) === 0 && $message === ''): ?>
            <p class="message">Aucun produit trouvé.</p>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
            <div class="product-result">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
            </div>
        <?php endforeach; ?>
        <div class="message success">
            <strong>Correction appliquée :</strong> Requête préparée PDO + journalisation serveur (<code>error_log()</code>) avec message générique côté client.
        </div>
        <?php Layout::renderFooter(false); ?>

