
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

$id = $_GET['id'] ?? '';

$sql = "SELECT * FROM students WHERE id = $id";
$result = $pdo->query($sql);
$students = $result->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activité 2 - SQLi vulnérable</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>SQL Injection Lab</h1>
    <p>Partie I — Activité 2 : Découverte de la vulnérabilité SQLi</p>
</header>

<main class="container">
    <section class="card">
        <h2>Recherche d'un étudiant — Version vulnérable</h2>

        <form method="GET">
            <label for="id">Identifiant de l'étudiant</label>
            <input type="text" id="id" name="id"
                   value="<?= htmlspecialchars($id) ?>"
                   placeholder="Exemple : 1">
            <button type="submit">Rechercher</button>
        </form>

        <h3>Résultats</h3>

        <?php foreach ($students as $student): ?>
            <div class="student-result">
                <h3><?= htmlspecialchars($student['name']) ?></h3>
                <p>Email : <?= htmlspecialchars($student['email']) ?></p>
                <p>Département : <?= htmlspecialchars($student['department']) ?></p>
            </div>
        <?php endforeach; ?>

        <a class="back-link" href="index.php">← Retour à l'accueil</a>
    </section>
</main>

<footer>SQL Injection Lab — Environnement pédagogique local</footer>
</body>
</html>
