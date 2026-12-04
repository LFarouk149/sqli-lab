<?php
require_once __DIR__ . '/../src/Database.php';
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
        $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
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
        <div class="message success">
            <strong>Correction appliquée :</strong> Validation stricte avec <code>FILTER_VALIDATE_INT</code> suivie d'une requête préparée PDO (<code>bindValue</code>).
        </div>
        <?php Layout::renderFooter(false); ?>

