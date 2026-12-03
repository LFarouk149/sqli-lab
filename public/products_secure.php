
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

$category = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
$hasInput = isset($_GET['category_id']);
$valid = !$hasInput || ($category !== false && $category !== null && $category >= 1);

$products = [];

if ($hasInput && $valid) {
    $stmt = $pdo->prepare(
        "SELECT id, name, price FROM products WHERE category_id = :category"
    );
    $stmt->bindValue(':category', $category, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 5 - UNION sécurisé</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie II — Activité 5 : Injection SQL avec UNION</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche de produits — Version sécurisée</h2>

        <form method="GET">
            <label for="category_id">Identifiant de catégorie</label>
            <input type="text" id="category_id" name="category_id"
                   value="<?= htmlspecialchars($_GET['category_id'] ?? '') ?>">
            <button type="submit">Rechercher</button>
        </form>

        <?php if (!$valid): ?>
            <div class="message error">Catégorie invalide.</div>
        <?php elseif ($hasInput): ?>

            <h3>Produits trouvés</h3>

            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-result">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p>Identifiant : <?= htmlspecialchars((string)$product['id']) ?></p>
                        <p>Prix : <?= htmlspecialchars((string)$product['price']) ?> DA</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="message">Aucun produit trouvé.</p>
            <?php endif; ?>

        <?php endif; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>
</body>
</html>
