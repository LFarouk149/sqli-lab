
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

$pdo->exec("
    CREATE TABLE IF NOT EXISTS users_secure (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )
");

// Création des comptes fictifs avec mots de passe hachés
$accounts = [
    'admin' => 'admin123',
    'student' => 'student123'
];

foreach ($accounts as $username => $password) {
    $check = $pdo->prepare(
        "SELECT id FROM users_secure WHERE username = :username"
    );
    $check->execute(['username' => $username]);

    if (!$check->fetch()) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $insert = $pdo->prepare(
            "INSERT INTO users_secure (username, password)
             VALUES (:username, :password)"
        );

        $insert->execute([
            'username' => $username,
            'password' => $hash
        ]);
    }
}

$message = '';
$messageClass = 'message';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT id, username, password
         FROM users_secure
         WHERE username = :username"
    );

    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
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
    <title>Activité 4 - Login sécurisé</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie II — Activité 4 : Contournement d'authentification</p>
</header>

<main class="container">
    <section class="card">
        <h2>Connexion — Version sécurisée</h2>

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
