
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

$search = $_GET['name'] ?? '';
$products = [];
$error = '';

if (isset($_GET['name'])) {
    try {
        // Requête volontairement vulnérable pour le TP
        $sql = "SELECT id, name, price FROM products WHERE name = '$search'";
        $products = $pdo->query($sql)->fetchAll();
    } catch (PDOException $e) {
        // Affichage des détails de l'erreur dans le laboratoire
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 6 - Erreurs SQL vulnérables</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie II — Activité 6 : Injection SQL basée sur les erreurs</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche de produits — Version vulnérable</h2>

        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Exemple : Clavier">
            <button type="submit">Rechercher</button>
        </form>

        <?php if ($error !== ''): ?>
            <div class="message error">
                <strong>Erreur SQL :</strong>
                <pre><?= htmlspecialchars($error) ?></pre>
            </div>
        <?php endif; ?>

        <?php foreach ($products as $product): ?>
            <div class="product-result">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
            </div>
        <?php endforeach; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>
</body>
</html>
