<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$name = $_GET['name'] ?? '';
$elapsed = null;
$error = '';

if (isset($_GET['name'])) {
    try {
        $start = microtime(true);
        $stmt = $pdo->prepare("SELECT id FROM products WHERE name = :name");
        $stmt->execute(['name' => $name]);
        $stmt->fetch();
        $elapsed = microtime(true) - $start;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "Une erreur est survenue pendant la recherche.";
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 08 — Blind Temporelle", "Mesure du temps d'exécution SQL", "sec", "GET ?name=", "blind_time_vuln.php");
?>
<section class="card sec-card">
        <h2>Recherche — Version sécurisée</h2>
        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Exemple : Clavier">
            <button type="submit">Rechercher</button>
        </form>
        <h3>Requête préparée</h3>
        <pre>SELECT id FROM products WHERE name = :name</pre>
        <?php if ($elapsed !== null): ?>
            <div class="message success">
                Recherche terminée.<br>
                Temps de réponse : <strong><?= number_format($elapsed, 3) ?> secondes</strong>
            </div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Liaison stricte du paramètre :name',
                'code' => "\$stmt = \$pdo->prepare(\"SELECT id FROM products WHERE name = :name\");\n\$stmt->execute(['name' => \$name]);",
                'detail' => "• Le payload « Clavier' AND SLEEP(2) -- - » ou « IF(..., SLEEP(2), 0) » reste une simple chaîne de texte passée à :name.\n• Le moteur SQL n'interprète jamais SLEEP() ni IF() comme des instructions."
            ],
            [
                'title' => '2) Temps d’exécution constant et erreurs journalisées',
                'code' => "catch (PDOException \$e) {\n    error_log(\$e->getMessage());\n    \$error = \"Une erreur est survenue pendant la recherche.\";\n}",
                'detail' => "• Le temps de réponse reste constant (~0.001 s) quel que soit le payload injecté : le canal auxiliaire temporel disparaît complètement."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Protection Blind Temporelle"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;Les attaques par temporisation (SLEEP, BENCHMARK, IF) ne produisent plus aucun délai mesurable.&#10;&#10;Modifications appliquées dans blind_time_secure.php :&#10;Remplacement de \$pdo->query() avec concaténation par \$pdo->prepare() / execute(['name' => \$name]) + journalisation serveur des erreurs."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

