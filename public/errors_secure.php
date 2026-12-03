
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
$message = '';

if (isset($_GET['name'])) {
    try {
        $stmt = $pdo->prepare(
            "SELECT id, name, price FROM products WHERE name = :name"
        );

        $stmt->execute(['name' => $search]);
        $products = $stmt->fetchAll();

    } catch (PDOException $e) {
        // Détails techniques conservés dans les logs du serveur
        error_log($e->getMessage());

        // Message générique pour l'utilisateur
        $message = "Une erreur est survenue. Veuillez réessayer.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 6 - Erreurs SQL sécurisées</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie II — Activité 6 : Injection SQL basée sur les erreurs</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche de produits — Version sécurisée</h2>

        <form method="GET">
            <label for="name">Nom du produit</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Exemple : Clavier">
            <button type="submit">Rechercher</button>
        </form>

        <?php if ($message !== ''): ?>
            <div class="message error">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['name']) && count($products) === 0 && $message === ''): ?>
            <p class="message">Aucun produit trouvé.</p>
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
