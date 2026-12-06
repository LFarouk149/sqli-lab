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
        <?php
        $hintPayloads = json_encode([
            ['label' => 'Condition vraie → trie les produits par prix (Souris en 1er)', 'value' => '(SELECT CASE WHEN (1=1) THEN price ELSE name END)'],
            ['label' => 'Condition fausse → trie les produits par nom (Clavier en 1er)', 'value' => '(SELECT CASE WHEN (1=2) THEN price ELSE name END)'],
            ['label' => 'Injection temporelle dans ORDER BY (délai ~3s)', 'value' => 'IF(1=1, SLEEP(1), name)'],
        ], JSON_UNESCAPED_UNICODE);
        $explainItems = json_encode([
            [
                'title' => '1) Tri conditionnel — Condition VRAIE',
                'code' => '(SELECT CASE WHEN (1=1) THEN price ELSE name END)',
                'detail' => "• Requête générée : SELECT id, name, price FROM products ORDER BY (SELECT CASE WHEN (1=1) THEN price ELSE name END)\n• Comme 1=1 est vrai, CASE renvoie la colonne price : les produits sont triés par prix croissant (Souris 1200, Clavier 2500, Ecran 35000)."
            ],
            [
                'title' => '2) Tri conditionnel — Condition FAUSSE',
                'code' => '(SELECT CASE WHEN (1=2) THEN price ELSE name END)',
                'detail' => "• Comme 1=2 est faux, CASE bascule sur ELSE name : les produits sont triés alphabétiquement (Clavier, Ecran, Souris).\n• En remplaçant 1=1 par une sous-requête sur users, l'ordre d'affichage révèle une information booléenne."
            ],
            [
                'title' => '3) Injection temporelle dans ORDER BY',
                'code' => 'IF(1=1, SLEEP(1), name)',
                'detail' => "• MySQL évalue l'expression de tri pour chacune des 3 lignes de products.\n• Quand la condition est vraie, SLEEP(1) s'exécute sur chaque ligne (~3 secondes au total), permettant une Blind SQLi temporelle même sans clause WHERE."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Injection ORDER BY"
                data-hint-target="#sort"
                data-hint="PDO ne peut pas lier un nom de colonne. Essayez : (SELECT CASE WHEN (1=1) THEN price ELSE name END) ou IF(1=1, SLEEP(1), name)"
                data-hint-payloads="<?= htmlspecialchars($hintPayloads, ENT_QUOTES, 'UTF-8') ?>">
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
        <div class="explain-actions">
            <button class="explain-button" type="button"
                    data-explain-title="Explication — Injection ORDER BY"
                    data-explain-heading="Analyse de la faille et des payloads"
                    data-explain-summary="Pourquoi c'est vulnérable :&#10;$sort est injecté directement après ORDER BY :&#10;SELECT id, name, price FROM products ORDER BY $sort&#10;Contrairement aux valeurs littérales dans WHERE, les identifiants SQL (noms de colonnes, ASC/DESC) ne peuvent pas être liés avec un marqueur PDO (:param). Sans liste blanche, toute expression SQL (CASE, IF, SLEEP) est évaluée."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>


