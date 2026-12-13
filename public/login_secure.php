<?php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username =$_POST['username'] ?? '';
    $password =$_POST['password'] ?? '';

    $stmt =$pdo->prepare("SELECT id, username, password FROM users_secure WHERE username = :username");
    $stmt->execute(['username' =>$username]);
    $user =$stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {$message = "Connexion réussie : " . htmlspecialchars($user['username']);$messageClass = 'message success';
    } else {
        $message = "Identifiants incorrects";
        $messageClass = 'message error';
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 04 — Authentification", "Authentification sécurisée avec hachage", "sec", "POST username, password", "login_vuln.php");
?>
<section class="card sec-card">
        <h2>Connexion — Version sécurisée</h2>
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
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Authentification sécurisée"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;Le contournement d'authentification par fermeture de quote et commentaire (-- - / #) est totalement neutralisé, et les mots de passe ne sont plus stockés ni comparés en clair.&#10;&#10;Modifications appliquées dans login_secure.php :&#10;Requête préparée sur username uniquement + stockage haché dans users_secure + vérification via password_verify()."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

