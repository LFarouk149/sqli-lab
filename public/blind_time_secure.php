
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

$name = $_GET['name'] ?? '';
$elapsed = null;
$error = '';

if (isset($_GET['name'])) {
    try {
        $start = microtime(true);

        $stmt = $pdo->prepare(
            "SELECT id FROM products WHERE name = :name"
        );

        $stmt->execute(['name' => $name]);
        $stmt->fetch();

        $elapsed = microtime(true) - $start;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "Une erreur est survenue pendant la recherche.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 8 - Blind SQLi sécurisée</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie III — Activité 8 : Blind SQLi temporelle</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche — Version sécurisée</h2>

        <form method="GET">
            <label for="name">Nom du produit</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name) ?>"
                placeholder="Exemple : Clavier"
            >
            <button type="submit">Rechercher</button>
        </form>

        <?php if ($elapsed !== null): ?>
            <div class="message success">
                Recherche terminée.
                <br>
                Temps de réponse :
                <strong><?= number_format($elapsed, 3) ?> secondes</strong>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="message error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>

</body>
</html>
