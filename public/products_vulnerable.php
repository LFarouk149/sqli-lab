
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

$category = $_GET['category_id'] ?? '1';

$sql = "SELECT id, name, price FROM products WHERE category_id = $category";

$products = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 5 - UNION vulnérable</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie II — Activité 5 : Injection SQL avec UNION</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche de produits — Version vulnérable</h2>

        <form method="GET">
            <label for="category_id">Identifiant de catégorie</label>
            <input type="text" id="category_id" name="category_id"
                   value="<?= htmlspecialchars($category) ?>">
            <button type="submit">Rechercher</button>
        </form>

        <h3>Produits trouvés</h3>

        <?php foreach ($products as $product): ?>
            <div class="product-result">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Identifiant : <?= htmlspecialchars((string)$product['id']) ?></p>
                <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
            </div>
        <?php endforeach; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>
</body>
</html>
