<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/SecurityTests.php';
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
        <?php SecurityTests::renderButton('Test — Erreurs SQL', '#name', 'Essayez de provoquer une erreur ou d’extraire des informations. Remplissez le champ puis envoyez le formulaire.', [
            ['title' => 'Déclencher une erreur SQL avec une apostrophe', 'payload' => "'", 'fields' => ['name' => "'"], 'expected' => 'La requête préparée renvoie simplement « Aucun produit trouvé »; aucune erreur SQL brute ne doit être affichée.'],
            ['title' => 'Tenter une extraction par erreur', 'payload' => "Clavier' AND EXTRACTVALUE(1, CONCAT(0x7e, VERSION())) -- -", 'fields' => ['name' => "Clavier' AND EXTRACTVALUE(1, CONCAT(0x7e, VERSION())) -- -"], 'expected' => 'Le payload est recherché comme un nom littéral; aucune version SQL ni erreur technique ne doit apparaître.'],
        ]); ?>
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
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Suppression de l’injection via requête préparée',
                'code' => "\$stmt = \$pdo->prepare(\"SELECT id, name, price FROM products WHERE name = :name\");\n\$stmt->execute(['name' => \$search]);",
                'detail' => "• Une apostrophe (') ou un payload « ' AND EXTRACTVALUE(...) -- - » est traité comme un simple texte de recherche.\n• Aucune erreur de syntaxe SQL n'est déclenchée et EXTRACTVALUE() n'est jamais exécuté."
            ],
            [
                'title' => '2) Masquage des erreurs techniques côté client',
                'code' => "catch (PDOException \$e) {\n    error_log(\$e->getMessage());\n    \$message = \"Une erreur est survenue. Veuillez réessayer.\";\n}",
                'detail' => "• On supprime l'affichage de \$e->getMessage() dans le HTML.\n• L'erreur réelle est journalisée côté serveur avec error_log(), tandis que l'utilisateur ne voit qu'un message générique ne divulguant ni le SGBD ni le schéma."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Protection Error-Based SQLi"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;Double correction : plus d'injection SQL possible (apostrophe / EXTRACTVALUE neutralisés) et plus de fuite d'informations techniques dans les messages d'erreur.&#10;&#10;Modifications appliquées dans errors_secure.php :&#10;Passage à prepare()/execute() + remplacement de l'affichage brut de PDOException par error_log() et un message générique."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

