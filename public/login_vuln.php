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
        <button class="hint-button" type="button"
                data-hint-title="Indice — Contournement Login"
                data-hint="Fermez la quote et commentez la vérification du mot de passe (attention à l'espace final après --) : ' OR '1'='1' -- ">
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
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> Le commentaire SQL <code>-- </code> neutralise la condition <code>AND password = ...</code>, et <code>OR '1'='1'</code> rend la clause <code>WHERE</code> toujours vraie.
        </div>
        <?php Layout::renderFooter(true); ?>


