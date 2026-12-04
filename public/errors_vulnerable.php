<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$search = $_GET['name'] ?? '';
$products = [];
$error = '';
$sql = '';

if (isset($_GET['name'])) {
    try {
        $sql = "SELECT id, name, price FROM products WHERE name = '$search'";
        $products = $pdo->query($sql)->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 06 — Erreurs SQL", "Recherche de produits par nom exact", "vuln", "GET ?name=", "errors_secure.php");
?>
<section class="card vuln-card">
        <h2>Recherche de produits — Version vulnérable</h2>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Erreur de syntaxe SQL"
                data-hint="Saisissez une apostrophe seule (') pour casser la chaîne SQL et révéler la syntaxe MySQL dans l'exception PDO.">
            Indice
        </button>
        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($search) ?>" placeholder="Exemple : Clavier ou '">
            <button type="submit">Rechercher</button>
        </form>
        <?php if ($sql !== ''): ?>
            <h3>Requête SQL exécutée</h3>
            <pre><?= htmlspecialchars($sql) ?></pre>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="message error">
                <strong>Erreur SQL divulguée :</strong>
                <pre><?= htmlspecialchars($error) ?></pre>
            </div>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
            <div class="product-result">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
            </div>
        <?php endforeach; ?>
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> L'affichage brut de <code>$e->getMessage()</code> divulgue le SGBD et la structure de la requête. Masquer l'erreur sans préparer la requête ne suffit pas.
        </div>
        <?php Layout::renderFooter(true); ?>


