<?php
session_start();
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/SecurityTests.php';
$pdo = Database::getConnection();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS users_secure (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )
");

$accounts = ['admin' => 'admin123', 'student' => 'student123'];
foreach ($accounts as $u =>$p) {
    $check =$pdo->prepare("SELECT id FROM users_secure WHERE username = :username");
    $check->execute(['username' =>$u]);
    if (!$check->fetch()) {
        $insert =$pdo->prepare("INSERT INTO users_secure (username, password) VALUES (:username, :password)");
        $insert->execute(['username' => $u, 'password' => password_hash($p, PASSWORD_DEFAULT)]);
    }
}

$message = '';$messageClass = 'message';
$rateLimit = $_SESSION['secure_login_rate_limit'] ?? ['failures' => 0, 'blocked_until' => 0];
$now = time();
if ($rateLimit['blocked_until'] > 0 && $rateLimit['blocked_until'] <= $now) {
    $rateLimit = ['failures' => 0, 'blocked_until' => 0];
    $_SESSION['secure_login_rate_limit'] = $rateLimit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username =$_POST['username'] ?? '';
    $password =$_POST['password'] ?? '';

    if ($rateLimit['blocked_until'] > $now) {
        $message = "Trop de tentatives. Réessayez dans 60 secondes.";
        $messageClass = 'message error';
    } else {
        $stmt =$pdo->prepare("SELECT id, username, password FROM users_secure WHERE username = :username");
        $stmt->execute(['username' =>$username]);
        $user =$stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($_SESSION['secure_login_rate_limit']);
            $message = "Connexion réussie : " . htmlspecialchars($user['username']);
            $messageClass = 'message success';
        } else {
            $rateLimit['failures']++;
            if ($rateLimit['failures'] >= 3) {
                $rateLimit['blocked_until'] = $now + 60;
                $message = "Trop de tentatives. Réessayez dans 60 secondes.";
            } else {
                $message = "Identifiants incorrects";
            }
            $messageClass = 'message error';
            $_SESSION['secure_login_rate_limit'] = $rateLimit;
        }
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 04 — Authentification", "Authentification sécurisée avec hachage", "sec", "POST username, password", "login_vuln.php");
?>
<section class="card sec-card">
        <h2>Connexion — Version sécurisée</h2>
        <section class="card brute-force-demo" data-login-demo data-demo-user="admin"
                 data-demo-passwords='["123456","password","qwerty","letmein","admin123"]'>
            <h3>Démo locale — essais et contre-mesure</h3>
            <p>Envoie la même courte liste à ce formulaire. La limite de session bloque les essais après trois échecs; une application réelle doit partager les limites par compte et par adresse IP.</p>
            <div class="demo-progress-row"><progress data-demo-progress max="5" value="0"></progress><span data-demo-count>0 / 5 essais</span></div>
            <button type="button" data-demo-run>Lancer la démonstration</button>
            <p class="demo-status" data-demo-status aria-live="polite">Prêt — la liste cible le compte de démonstration admin.</p>
            <ol class="demo-attempts" data-demo-results aria-live="polite"></ol>
        </section>
        <script src="js/login-bruteforce-demo.js?v=2"></script>
        <form method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Se connecter</button>
        </form>
        <?php SecurityTests::renderButton('Test — Authentification sécurisée', '#username', 'Essayez ces tentatives de contournement. Le champ mot de passe est également rempli; envoyez le formulaire pour vérifier le résultat.', [
            ['title' => 'Contourner le mot de passe avec un commentaire', 'payload' => "admin' #", 'fields' => ['username' => "admin' #", 'password' => 'test'], 'expected' => 'La connexion échoue avec « Identifiants incorrects »; le commentaire est traité comme du texte.'],
            ['title' => 'Rendre la condition toujours vraie', 'payload' => "' OR '1'='1' -- -", 'fields' => ['username' => "' OR '1'='1' -- -", 'password' => 'test'], 'expected' => 'La connexion échoue; aucun compte ne doit être retourné par le payload.'],
        ]); ?>
        <h3>Requête préparée</h3>
        <pre>SELECT id, username, password FROM users_secure WHERE username = :username</pre>
        <?php if ($message !== ''): ?>
            <div class="<?= $messageClass ?>"><?= $message ?></div>
        <?php endif; ?>
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Isolation du nom d’utilisateur par requête préparée',
                'code' => "\$stmt = \$pdo->prepare(\"SELECT id, username, password FROM users_secure WHERE username = :username\");\n\$stmt->execute(['username' => \$username]);",
                'detail' => "• On remplace la concaténation '\$username' dans \$pdo->query() par un paramètre nommé :username.\n• Si l'utilisateur saisit « ' OR '1'='1' -- - » ou « admin' # », MySQL cherche littéralement un compte portant ce nom exact et ne l'interprète plus comme du SQL."
            ],
            [
                'title' => '2) Hachage des mots de passe et vérification en PHP',
                'code' => "password_hash(\$p, PASSWORD_DEFAULT)\nif (\$user && password_verify(\$password, \$user['password'])) { ... }",
                'detail' => "• Les mots de passe ne sont plus comparés en clair dans le SQL (AND password = '\$password') et ne sont plus stockés en clair (table dédiée users_secure).\n• La vérification se fait en PHP avec password_verify() contre le hash bcrypt."
            ],
            [
                'title' => '3) Limitation pédagogique des essais',
                'code' => '3 échecs → blocage de la session pendant 60 secondes',
                'detail' => '• Cette démo réduit les essais répétés dans une même session PHP. Pour un vrai déploiement, stocker les limites dans un service partagé et les appliquer par compte et par adresse IP; le compteur de session seul peut être contourné en créant une autre session.'
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Authentification sécurisée"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problèmes traités :&#10;Le contournement SQLi est neutralisé par requête préparée, les mots de passe sont hachés et vérifiés avec password_verify(), et les essais répétés sont limités à trois par session pendant 60 secondes.&#10;&#10;La limite par session sert à la démonstration. Une application réelle doit appliquer un compteur partagé par compte et adresse IP."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

