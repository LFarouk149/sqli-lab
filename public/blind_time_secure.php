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
        <div class="message success">
            <strong>Correction appliquée :</strong> La fonction <code>SLEEP()</code> passée dans le paramètre <code>:name</code> n'est jamais évaluée par le moteur SQL ; le temps d'exécution reste constant (~0.001s).
        </div>
        <?php Layout::renderFooter(false); ?>

