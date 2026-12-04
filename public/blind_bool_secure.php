<?php
require_once __DIR__ . '/../src/Database.php';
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
        <h3>Requête préparée</h3>
        <pre>SELECT id FROM products WHERE name = :name</pre>
        <?php if ($found !== null): ?>
            <?php if ($found): ?>
                <div class="message success">Produit trouvé.</div>
            <?php else: ?>
                <div class="message error">Produit introuvable.</div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="message success">
            <strong>Correction appliquée :</strong> L'entrée est liée comme chaîne littérale via <code>:name</code> ; toute condition booléenne injectée est recherchée littéralement et retourne toujours faux.
        </div>
        <?php Layout::renderFooter(false); ?>

