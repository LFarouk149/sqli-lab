<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$name = $_GET['name'] ?? '';
$found = null;
$sql = '';

if (isset($_GET['name'])) {
    try {
        $sql = "SELECT id FROM products WHERE name = '$name'";
        $result = $pdo->query($sql)->fetch();
        $found = (bool) $result;
    } catch (PDOException $e) {
        $found = false;
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 07 — Blind Booléenne", "Vérification d'existence d'un produit", "vuln", "GET ?name=", "blind_bool_secure.php");
?>
<section class="card vuln-card">
        <h2>Recherche — Version vulnérable</h2>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Blind Booléenne"
                data-hint="Comparez la réponse entre une condition vraie : Clavier' AND 1=1 --  (Produit trouvé) et une condition fausse : Clavier' AND 1=2 --  (Produit introuvable).">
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
        <?php if ($found !== null): ?>
            <?php if ($found): ?>
                <div class="message success">Produit trouvé.</div>
            <?php else: ?>
                <div class="message error">Produit introuvable.</div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> Même sans afficher de données ni d'erreurs, la différence binaire (trouvé / introuvable) permet d'inférer des données caractère par caractère (ex: <code>SUBSTRING</code>).
        </div>
        <?php Layout::renderFooter(true); ?>


