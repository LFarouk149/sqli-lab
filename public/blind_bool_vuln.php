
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
$found = null;

if (isset($_GET['name'])) {
    // Requête volontairement vulnérable pour le TP
    $sql = "SELECT id FROM products WHERE name = '$name'";
    $result = $pdo->query($sql)->fetch();

    $found = (bool) $result;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 7 - Blind SQLi booléenne</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie III — Activité 7 : Blind SQLi booléenne</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche — Version vulnérable</h2>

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

        <?php if ($found !== null): ?>
            <?php if ($found): ?>
                <div class="message success">Produit trouvé.</div>
            <?php else: ?>
                <div class="message error">Produit introuvable.</div>
            <?php endif; ?>
        <?php endif; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
    
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>

</body>
</html>
