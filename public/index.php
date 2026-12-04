<?php
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader('sqli-lab', 'Sélectionnez un scénario pour tester la faille ou sa correction.', 'neutral');

$scenarios = [
    ['num' => '01–03', 'part' => 'Partie I', 'title' => 'Injection numérique', 'desc' => 'Manipulation d’un identifiant entier dans la clause WHERE.', 'vuln' => 'student_vuln.php', 'sec' => 'student.php'],
    ['num' => '04', 'part' => 'Partie II', 'title' => 'Contournement d’authentification', 'desc' => 'Connexion sans mot de passe valide via commentaire SQL.', 'vuln' => 'login_vuln.php', 'sec' => 'login_secure.php'],
    ['num' => '05', 'part' => 'Partie II', 'title' => 'Injection UNION', 'desc' => 'Extraction de données depuis d’autres tables.', 'vuln' => 'products_vulnerable.php', 'sec' => 'products_secure.php'],
    ['num' => '06', 'part' => 'Partie II', 'title' => 'Injection par erreurs', 'desc' => 'Divulgation d’informations internes via les exceptions SQL.', 'vuln' => 'errors_vulnerable.php', 'sec' => 'errors_secure.php'],
    ['num' => '07', 'part' => 'Partie III', 'title' => 'Blind SQLi booléenne', 'desc' => 'Inférence de données par réponse binaire (vrai / faux).', 'vuln' => 'blind_bool_vuln.php', 'sec' => 'blind_bool_secure.php'],
    ['num' => '08', 'part' => 'Partie III', 'title' => 'Blind SQLi temporelle', 'desc' => 'Déduction d’informations par délai d’exécution (SLEEP).', 'vuln' => 'blind_time_vuln.php', 'sec' => 'blind_time_secure.php'],
    ['num' => '09', 'part' => 'Partie III', 'title' => 'Injection ORDER BY', 'desc' => 'Manipulation de la clause de tri et protection par liste blanche.', 'vuln' => 'order_by_vuln.php', 'sec' => 'order_by_secure.php']
];
?>
<style>
    .lab-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 16px;
    }
    .lab-item {
        background: linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(11, 18, 33, 0.98));
        border: 1px solid #1e293b;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .lab-item:hover {
        transform: translateY(-3px);
        border-color: #38bdf8;
    }
    .lab-meta {
        font-family: var(--mono);
        font-size: 11.5px;
        color: #818cf8;
        margin-bottom: 6px;
    }
    .lab-item h2 {
        font-size: 16px;
        color: #f8fafc;
        margin-bottom: 6px;
    }
    .lab-item p {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .lab-btns {
        display: flex;
        gap: 8px;
    }
</style>

<div class="lab-grid">
    <?php foreach ($scenarios as $s): ?>
        <div class="lab-item">
            <div>
                <div class="lab-meta"><?= htmlspecialchars($s['part']) ?> // #<?= htmlspecialchars($s['num']) ?></div>
                <h2><?= htmlspecialchars($s['title']) ?></h2>
                <p><?= htmlspecialchars($s['desc']) ?></p>
            </div>
            <div class="lab-btns">
                <a class="link-vuln" href="<?= htmlspecialchars($s['vuln']) ?>">Vulnérable</a>
                <a class="link-sec" href="<?= htmlspecialchars($s['sec']) ?>">Sécurisé</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php Layout::renderFooter(); ?>
