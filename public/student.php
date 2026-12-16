<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/SecurityTests.php';
$pdo = Database::getConnection();

$rawId = $_GET['id'] ?? '';
$students = [];
$error = '';
$searched = isset($_GET['id']) && $rawId !== '';

if ($searched) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id < 1) {
        http_response_code(400);
        $error = 'Identifiant invalide : seul un entier positif est accepté.';
    } else {
        $stmt = $pdo->prepare('SELECT DISTINCT * FROM students WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $students = $stmt->fetchAll();
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 03 — SQLi numérique", "Recherche d'un étudiant par identifiant", "sec", "GET ?id=", "student_vuln.php");
?>
<section class="card sec-card">
        <h2>Recherche d'un étudiant — Version sécurisée</h2>
        <form method="GET">
            <label for="id">Identifiant de l'étudiant</label>
            <input type="text" id="id" name="id" value="<?= htmlspecialchars($rawId) ?>" placeholder="Exemple : 1">
            <button type="submit">Rechercher</button>
        </form>
        <?php SecurityTests::renderButton('Test — Injection numérique', '#id', 'Ces exemples vérifient si une entrée peut modifier la requête ou extraire des données. Remplissez le champ puis envoyez le formulaire.', [
            ['title' => 'Élargir la recherche avec OR', 'payload' => '1 OR 1=1', 'fields' => ['id' => '1 OR 1=1'], 'expected' => 'Le texte est rejeté comme identifiant invalide; aucun étudiant supplémentaire ne doit apparaître.'],
            ['title' => 'Tenter une injection UNION', 'payload' => "-1 UNION SELECT 1, 'Test', 'test@example.test', 'Test'", 'fields' => ['id' => "-1 UNION SELECT 1, 'Test', 'test@example.test', 'Test'"], 'expected' => 'La validation refuse la valeur avant la requête SQL.'],
        ]); ?>
        <h3>Requête préparée</h3>
        <pre>SELECT * FROM students WHERE id = :id</pre>
        <?php if ($error !== ''): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($searched): ?>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <div class="student-result">
                        <h3><?= htmlspecialchars($student['name']) ?></h3>
                        <p><strong>Email :</strong> <?= htmlspecialchars($student['email']) ?></p>
                        <p><strong>Département :</strong> <?= htmlspecialchars($student['department']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="message">Aucun étudiant trouvé.</p>
            <?php endif; ?>
        <?php endif; ?>
        <?php
        $explainItems = json_encode([
            [
                'title' => '1) Validation stricte côté PHP',
                'code' => "\$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);\nif (\$id === false || \$id === null || \$id < 1) { http_response_code(400); ... }",
                'detail' => "• Avant même d'interroger MySQL, on vérifie que ?id= est bien un entier positif.\n• Des entrées comme « 1 OR 1=1 » ou « -1 UNION SELECT ... » sont immédiatement rejetées avec un code HTTP 400."
            ],
            [
                'title' => '2) Requête préparée PDO typée',
                'code' => "\$stmt = \$pdo->prepare('SELECT * FROM students WHERE id = :id');\n\$stmt->bindValue(':id', \$id, PDO::PARAM_INT);\n\$stmt->execute();",
                'detail' => "• On remplace \$pdo->query(\"SELECT ... WHERE id = \$id\") par prepare() + bindValue(..., PDO::PARAM_INT).\n• Le plan SQL est compilé séparément du paramètre :id : aucune donnée utilisateur ne peut devenir du code SQL."
            ],
        ], JSON_UNESCAPED_UNICODE);
        ?>
        <div class="explain-actions">
            <button class="explain-button sec" type="button"
                    data-explain-mode="sec"
                    data-explain-title="Explication — Correction SQLi numérique"
                    data-explain-heading="Ce qui a été résolu et modifié"
                    data-explain-summary="Problème résolu :&#10;L'injection numérique (OR 1=1, UNION SELECT) dans la clause WHERE n'est plus possible.&#10;&#10;Modifications appliquées dans student.php :&#10;Suppression de la concaténation directe dans $pdo->query(), remplacée par une validation entière stricte suivie d'une requête préparée PDO."
                    data-explain-items="<?= htmlspecialchars($explainItems, ENT_QUOTES, 'UTF-8') ?>">
                Explication
            </button>
        </div>
        <?php Layout::renderFooter(true); ?>

