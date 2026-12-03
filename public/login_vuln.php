
<?php
$pdo = new PDO(
    "mysql:host=db;dbname=sqli_lab;charset=utf8mb4",
    "root",
    "root",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$message = '';
$messageClass = 'message';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Requête volontairement vulnérable pour le TP
    $sql = "SELECT id, username FROM users WHERE username = '$username' AND password = '$password'";

    $user = $pdo->query($sql)->fetch();

    if ($user) {
        $message = "Connexion réussie : " . htmlspecialchars($user['username']);
        $messageClass = 'message success';
    } else {
        $message = "Identifiants incorrects";
        $messageClass = 'message error';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 4 - Login vulnérable</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie II — Activité 4 : Contournement d'authentification</p>
</header>

<main class="container">
    <section class="card">
        <h2>Connexion — Version vulnérable</h2>

        <form method="POST">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Se connecter</button>
        </form>

        <?php if ($message !== ''): ?>
            <div class="<?= $messageClass ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>
</body>
</html>
