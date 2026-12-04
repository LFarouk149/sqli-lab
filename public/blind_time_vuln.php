<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$name = $_GET['name'] ?? '';
$elapsed = null;
$error = '';
$sql = '';

if (isset($_GET['name'])) {
    try {
        $start = microtime(true);
        $sql = "SELECT id FROM products WHERE name = '$name'";
        $pdo->query($sql)->fetch();
        $elapsed = microtime(true) - $start;
    } catch (PDOException $e) {
        $error = "Une erreur est survenue pendant la recherche.";
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 08 — Blind Temporelle", "Mesure du temps d'exécution SQL", "vuln", "GET ?name=", "blind_time_secure.php");
?>
<section class="card vuln-card">
        <h2>Recherche — Version vulnérable</h2>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Blind Temporelle"
                data-hint="Injectez un délai conditionnel MySQL avec SLEEP(2) : Clavier' AND SLEEP(2) --  et observez le temps de réponse (~2.000 secondes).">
            Indice
        </button>
        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Exemple : Clavier">
            <button type="submit">Rechercher</button>
        </form>
        <?php if ($sql !== ''): ?>
            <h3>Requête SQL exécutée</h3>
            <pre><?= htmlspecialchars($sql) ?></pre>
        <?php endif; ?>
        <?php if ($elapsed !== null): ?>
            <div class="message success">
                Recherche terminée.<br>
                Temps de réponse : <strong><?= number_format($elapsed, 3) ?> secondes</strong>
            </div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> L'exécution de fonctions SQL temporelles (<code>SLEEP()</code>, <code>BENCHMARK()</code>) crée un canal auxiliaire mesurable même lorsque la réponse HTTP est totalement identique.
        </div>
        <?php Layout::renderFooter(true); ?>


