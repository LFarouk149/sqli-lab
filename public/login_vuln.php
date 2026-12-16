<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$message = '';
$messageClass = 'message';$sql = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username =$_POST['username'] ?? '';
    $password =$_POST['password'] ?? '';

    try {
        $sql = "SELECT id, username FROM users WHERE username = '$username' AND password = '$password'";
        $user = $pdo->query($sql)->fetch();

        if ($user) {$message = "Connexion réussie : " . htmlspecialchars($user['username']);$messageClass = 'message success';
        } else {
            $message = "Identifiants incorrects";
            $messageClass = 'message error';
        }
    } catch (PDOException $e) {$message = "Erreur SQL : " . htmlspecialchars($e->getMessage());$messageClass = 'message error';
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 04 — Authentification", "Contournement de formulaire de connexion", "vuln", "POST username, password", "login_secure.php");
?>
<section class="card vuln-card">
        <h2>Connexion — Version vulnérable</h2>
        <section class="card brute-force-demo" data-login-demo data-demo-user="farouk"
                 data-demo-passwords='["123456","password","qwerty","farouk"]'>
            <h3>Démo locale — essais de mots de passe</h3>
            <p>Envoie ces quatre mots de passe de démonstration à ce formulaire local. Cette version ne limite pas les tentatives.</p>
            <div class="demo-progress-row"><progress data-demo-progress max="4" value="0"></progress><span data-demo-count>0 / 4 essais</span></div>
            <button type="button" data-demo-run>Lancer la démonstration</button>
            <p class="demo-status" data-demo-status aria-live="polite">Prêt — la liste cible le compte de démonstration farouk.</p>
            <ol class="demo-attempts" data-demo-results aria-live="polite"></ol>
        </section>
        <script src="js/login-bruteforce-demo.js?v=2"></script>
        <?php
        $hintPayloads = json_encode([
            ['label' => 'Contourner la connexion (premier compte : admin)', 'value' => "' OR '1'='1' -- -", 'extra' => ['#password' => '123']],
            ['label' => 'Cibler le compte admin avec # (commentaire MySQL)', 'value' => "admin' #", 'extra' => ['#password' => '123']],
            ['label' => 'Cibler le compte student', 'value' => "student' #", 'extra' => ['#password' => '123']],
        ], JSON_UNESCAPED_UNICODE);
        $explainItems = json_encode([
            [
                'title' => '1) Connexion universelle avec commentaire -- -',
                'code' => "' OR '1'='1' -- -",
                'detail' => "• Requête générée : SELECT id, username FROM users WHERE username = '' OR '1'='1' -- -' AND password = '123'\n• La 1re apostrophe (') ferme prématurément username = ''.\n• OR '1'='1' ajoute une condition toujours vraie.\n• « -- - » démarre un commentaire MySQL (car -- est suivi d'un espace) : toute la suite « ' AND password = '123' » est ignorée. La base retourne la 1re ligne (admin)."
            ],
            [
                'title' => '2) Cibler un compte précis avec #',
                'code' => "admin' #",
                'detail' => "• Requête générée : SELECT id, username FROM users WHERE username = 'admin' #' AND password = '123'\n• « admin' » garde la condition username = 'admin'.\n• « # » est un commentaire natif MySQL (aucun espace requis après #), ce qui neutralise la vérification du mot de passe."
            ],
            [
                'title' => '3) Cibler student avec #',
                'code' => "student' #",
                'detail' => "• Même principe que admin' # : la clause WHERE vérifie uniquement username = 'student' et ignore le mot de passe."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Contournement Login"
                data-hint-target="#username"
                data-hint="Fermez la quote et commentez la vérification du mot de passe (avec n'importe quel mot de passe, ex : 123). Essayez : ' OR '1'='1' -- - ou admin' #"
                data-hint-payloads="<?= htmlspecialchars($hintPayloads, ENT_QUOTES, 'UTF-8') ?>">
            Indice
        </button>
        <form method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required placeholder="admin ou ' OR '1'='1' -- ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Se connecter</button>
        </form>
        <?php if ($sql !== ''): ?>
            <h3>Requête SQL exécutée</h3>
            <pre><?= htmlspecialchars($sql) ?></pre>
        <?php endif; ?>
        <?php if ($message !== ''): ?>
            <div class="<?= $messageClass ?>"><?= $message ?></div>
        <?php endif; ?>
        <div class="explain-actions">
            <button class="explain-button" type="button"
                    data-explain-title="Explication — Contournement d'authentification"
                    data-explain-heading="Analyse de la faille et des payloads"
                    data-explain-summary="Pourquoi c'est vulnérable :&#10;Dans login_vuln.php, la requête concatène directement $username et $password entre apostrophes :&#10;SELECT id, username FROM users WHERE username = '$username' AND password = '$password'&#10;En injectant une apostrophe suivie d'un commentaire SQL (-- - ou #), l'attaquant sort de la chaîne de caractères et supprime le contrôle du mot de passe."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>


