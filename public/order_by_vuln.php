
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

$sort = $_GET['sort'] ?? 'name';

$error = '';
$products = [];

try {
    // Requête volontairement vulnérable pour le TP
    $sql = "SELECT id, name, price FROM products ORDER BY $sort";
    $products = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 9 - ORDER BY vulnérable</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie III — Activité 9 : Injection dans ORDER BY</p>
</header>

<main class="container">
    <section class="card">
        <h2>Tri des produits — Version vulnérable</h2>

        <form method="GET">
            <label for="sort">Colonne de tri</label>
            <select name="sort" id="sort">
                <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nom</option>
                <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>Prix</option>
                <option value="id" <?= $sort === 'id' ? 'selected' : '' ?>>Identifiant</option>
            </select>

            <label for="custom_sort">Ou saisir une expression de tri pour le TP</label>
            <input
                type="text"
                id="custom_sort"
                name="sort"
                value="<?= htmlspecialchars($sort) ?>"
            >

            <button type="submit">Trier</button>
        </form>

        <?php if ($error !== ''): ?>
            <div class="message error">
                Erreur SQL :
                <pre><?= htmlspecialchars($error) ?></pre>
            </div>
        <?php endif; ?>

        <?php if (count($products) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Prix</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$product['id']) ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= htmlspecialchars((string)$product['price']) ?> DA</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>

</body>
</html>
