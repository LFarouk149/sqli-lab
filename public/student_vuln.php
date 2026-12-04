<?php
require_once __DIR__ . '/../src/Database.php';
$pdo = Database::getConnection();

$id = $_GET['id'] ?? '';
$students = [];
$sql = '';
$error = '';

if (isset($_GET['id']) && $id !== '') {
    try {
        $sql = "SELECT * FROM students WHERE id = $id";
        $students = $pdo->query($sql)->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader("Activité 02 — SQLi numérique", "Recherche d'un étudiant par identifiant", "vuln", "GET ?id=", "student.php");
?>
<section class="card vuln-card">
        <h2>Recherche d'un étudiant — Version vulnérable</h2>
        <button class="hint-button" type="button"
                data-hint-title="Indice — Injection numérique"
                data-hint="Le paramètre id est concaténé directement sans guillemets. Essayez : 1 OR 1=1">
            Indice
        </button>
        <form method="GET">
            <label for="id">Identifiant de l'étudiant</label>
            <input type="text" id="id" name="id" value="<?= htmlspecialchars($id) ?>" placeholder="Exemple : 1 ou 1 OR 1=1">
            <button type="submit">Rechercher</button>
        </form>
        <?php if ($sql !== ''): ?>
            <h3>Requête SQL exécutée</h3>
            <pre><?= htmlspecialchars($sql) ?></pre>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['id']) && $id !== '' && $error === ''): ?>
            <h3>Résultats (<?= count($students) ?>)</h3>
            <?php foreach ($students as $student): ?>
                <div class="student-result">
                    <h3><?= htmlspecialchars($student['name']) ?></h3>
                    <p>Email : <?= htmlspecialchars($student['email']) ?></p>
                    <p>Département : <?= htmlspecialchars($student['department']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <div class="message">
            <strong>Pourquoi c'est vulnérable :</strong> La variable <code>$id</code> est injectée directement dans la chaîne SQL via <code>$pdo->query()</code>. Une entrée comme <code>1 OR 1=1</code> modifie la logique de la clause <code>WHERE</code>.
        </div>
        <?php Layout::renderFooter(true); ?>


