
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

// Liste blanche des colonnes autorisées
$allowed = [
    'name' => 'name',
    'price' => 'price',
    'id' => 'id'
];

$sort = $_GET['sort'] ?? 'name';
$direction = $_GET['direction'] ?? 'ASC';

// Vérification du choix de colonne
$column = $allowed[$sort] ?? 'name';

// Vérification du sens de tri
$direction = strtoupper($direction);
if (!in_array($direction, ['ASC', 'DESC'], true)) {
    $direction = 'ASC';
}

// Les identifiants SQL proviennent exclusivement de la liste blanche
$sql = "SELECT id, name, price FROM products ORDER BY $column $direction";

$products = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 9 - ORDER BY sécurisé</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie III — Activité 9 : Injection dans ORDER BY</p>
</header>

<main class="container">
    <section class="card">
        <h2>Tri des produits — Version sécurisée</h2>

        <form method="GET">
            <label for="sort">Colonne de tri</label>
            <select name="sort" id="sort">
                <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nom</option>
                <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>Prix</option>
                <option value="id" <?= $sort === 'id' ? 'selected' : '' ?>>Identifiant</option>
            </select>

            <label for="direction">Sens du tri</label>
            <select name="direction" id="direction">
                <option value="ASC" <?= $direction === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                <option value="DESC" <?= $direction === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
            </select>

            <button type="submit">Trier</button>
        </form>

        <h3>Produits</h3>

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

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>

</body>
</html>
