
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

// 1. Validation de l'identifiant reçu
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// 2. Vérification de la valeur
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit('Identifiant invalide');
}

// 3. Préparation de la requête SQL
$stmt = $pdo->prepare(
    'SELECT * FROM students WHERE id = :id'
);

// 4. Association du paramètre comme entier
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

// 5. Exécution de la requête
$stmt->execute();

// 6. Récupération des résultats
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche étudiant</title>

    <!-- CSS global -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>SQL Injection Lab</h1>
        <p>Activité 3 — Correction de la vulnérabilité SQLi</p>
    </header>

    <main class="container">

        <section class="card">

            <h2>Résultats de la recherche</h2>

            <?php if (count($students) > 0): ?>

                <?php foreach ($students as $student): ?>

                    <div class="student-result">
                        <h3>
                            <?= htmlspecialchars($student['name']) ?>
                        </h3>

                        <p>
                            <strong>Email :</strong>
                            <?= htmlspecialchars($student['email']) ?>
                        </p>

                        <p>
                            <strong>Département :</strong>
                            <?= htmlspecialchars($student['department']) ?>
                        </p>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="message">Aucun étudiant trouvé.</p>

            <?php endif; ?>

            <a href="index.php">← Retour à l'accueil</a>

        </section>

    </main>

    <footer>
        SQL Injection Lab — Environnement pédagogique local
    </footer>

</body>
</html>
