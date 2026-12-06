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
        <?php
        $hintPayloads = json_encode([
            ['label' => 'Condition vraie → affiche « Produit trouvé. »', 'value' => "Clavier' AND 1=1 -- -"],
            ['label' => 'Condition fausse → affiche « Produit introuvable. »', 'value' => "Clavier' AND 1=2 -- -"],
            ['label' => "Tester si le 1er caractère du mot de passe admin est 'a'", 'value' => "Clavier' AND SUBSTRING((SELECT password FROM users WHERE username='admin'), 1, 1) = 'a' -- -"],
        ], JSON_UNESCAPED_UNICODE);
        $explainItems = json_encode([
            [
                'title' => '1) Oracle binaire — Condition VRAIE',
                'code' => "Clavier' AND 1=1 -- -",
                'detail' => "• Requête générée : SELECT id FROM products WHERE name = 'Clavier' AND 1=1 -- -'\n• Le produit 'Clavier' existe ET 1=1 est vrai → fetch() renvoie une ligne → la page affiche « Produit trouvé. ».\n• « -- - » commente la quote finale."
            ],
            [
                'title' => '2) Oracle binaire — Condition FAUSSE',
                'code' => "Clavier' AND 1=2 -- -",
                'detail' => "• Le produit 'Clavier' existe, MAIS 1=2 est faux → la clause WHERE est fausse → fetch() renvoie false → la page affiche « Produit introuvable. ».\n• Cette différence (1 bit d'information : vrai/faux) suffit pour deviner toute la base."
            ],
            [
                'title' => '3) Deviner un secret caractère par caractère',
                'code' => "Clavier' AND SUBSTRING((SELECT password FROM users WHERE username='admin'), 1, 1) = 'a' -- -",
                'detail' => "• La sous-requête récupère le mot de passe d'admin.\n• SUBSTRING(..., 1, 1) extrait uniquement le 1er caractère.\n• On le compare à 'a' : si la page répond « Produit trouvé. », le 1er caractère est bien 'a' ; sinon on teste 'b', 'c', etc., puis la position 2, 3..."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Blind Booléenne"
                data-hint-target="#name"
                data-hint="Comparez la réponse entre une condition vraie : Clavier' AND 1=1 -- - (Produit trouvé) et une condition fausse : Clavier' AND 1=2 -- - (Produit introuvable)."
                data-hint-payloads="<?= htmlspecialchars($hintPayloads, ENT_QUOTES, 'UTF-8') ?>">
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
        <div class="explain-actions">
            <button class="explain-button" type="button"
                    data-explain-title="Explication — Blind SQLi Booléenne"
                    data-explain-heading="Analyse de la faille et des payloads"
                    data-explain-summary="Pourquoi c'est vulnérable :&#10;Ici, ni les données ni les erreurs SQL ne sont affichées : l'application indique seulement si le produit existe ou non.&#10;Pourtant, comme $name est concaténé dans WHERE name = '$name', un attaquant peut poser des questions oui/non à la base via AND <condition>."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>


