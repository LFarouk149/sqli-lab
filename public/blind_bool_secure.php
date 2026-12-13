<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/SecurityTests.php';
$pdo = Database::getConnection();

$name = $_GET['name'] ?? '';
$found = null;

if (isset($_GET['name'])) {
    $stmt = $pdo->prepare("SELECT id FROM products WHERE name = :name");
    $stmt->execute(['name' => $name]);
    $found = (bool) $stmt->fetch();
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 07 — Blind Booléenne", "Vérification d'existence d'un produit", "sec", "GET ?name=", "blind_bool_vuln.php");
?>
<section class="card sec-card">
        <h2>Recherche — Version sécurisée</h2>
        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Exemple : Clavier">
            <button type="submit">Rechercher</button>
        </form>
        <?php SecurityTests::renderButton('Test — Blind booléenne', '#name', 'Comparez une condition vraie et une condition fausse. Les deux doivent produire la même réponse.', [
            ['title' => 'Tester une condition vraie', 'payload' => "Clavier' AND 1=1 -- -", 'fields' => ['name' => "Clavier' AND 1=1 -- -"], 'expected' => '« Produit introuvable » : la condition SQL ne doit pas être évaluée.'],
            ['title' => 'Comparer avec une condition fausse', 'payload' => "Clavier' AND 1=2 -- -", 'fields' => ['name' => "Clavier' AND 1=2 -- -"], 'expected' => 'Même résultat (« Produit introuvable »); la différence vrai/faux ne révèle rien.'],
        ]); ?>
        <h3>Requête préparée</h3>
        <pre>SELECT id FROM products WHERE name = :name</pre>
        <?php if ($found !== null): ?>
            <?php if ($found): ?>
                <div class="message success">Produit trouvé.</div>
            <?php else: ?>
                <div class="message error">Produit introuvable.</div>
            <?php endif; ?>
        <?php endif; ?>
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Paramétrage de la recherche par nom',
                'code' => "\$stmt = \$pdo->prepare(\"SELECT id FROM products WHERE name = :name\");\n\$stmt->execute(['name' => \$name]);",
                'detail' => "• Dans la version vulnérable, « Clavier' AND 1=1 -- - » renvoyait Vrai et « Clavier' AND 1=2 -- - » renvoyait Faux.\n• Avec :name, MySQL cherche un produit dont le nom littéral est « Clavier' AND 1=1 -- - » : les deux requêtes retournent « Produit introuvable. »."
            ],
            [
                'title' => '2) Neutralisation de l’oracle booléen',
                'code' => "WHERE name = :name",
                'detail' => "• Aucune sous-requête (SUBSTRING, SELECT FROM users) ne peut être injectée dans la clause WHERE.\n• L'attaquant ne peut plus obtenir de réponse oui/non sur le contenu d'autres tables."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Protection Blind Booléenne"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;L'inférence de données par différence binaire (trouvé / introuvable) est impossible car aucune condition logique injectée n'est évaluée par MySQL.&#10;&#10;Modifications appliquées dans blind_bool_secure.php :&#10;Remplacement de \$pdo->query(\"SELECT ... WHERE name = '\$name'\") par une requête préparée PDO avec marqueur :name."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

