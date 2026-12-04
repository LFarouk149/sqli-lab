<?php
require_once __DIR__ . '/../src/Database.php';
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
        <h3>Requête préparée</h3>
        <pre>SELECT id, username, password FROM users_secure WHERE username = :username</pre>
        <?php if ($message !== ''): ?>
            <div class="<?= $messageClass ?>"><?= $message ?></div>
        <?php endif; ?>
        <div class="message success">
            <strong>Correction appliquée :</strong> Requête préparée PDO pour isoler le nom d'utilisateur, combinée au hachage <code>password_hash()</code> et vérification via <code>password_verify()</code>.
        </div>
        <?php Layout::renderFooter(false); ?>

