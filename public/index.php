<?php
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader('sqli-lab', 'Sélectionnez un scénario pour tester la faille ou sa correction.', 'neutral');

$parts = [
    'Partie I' => [
        ['num' => '01–03', 'title' => 'Injection numérique', 'desc' => 'Manipulation d’un identifiant entier dans la clause WHERE.', 'vuln' => 'student_vuln.php', 'sec' => 'student.php'],
    ],
    'Partie II' => [
        ['num' => '04', 'title' => 'Contournement d’authentification', 'desc' => 'Connexion sans mot de passe valide via commentaire SQL.', 'vuln' => 'login_vuln.php', 'sec' => 'login_secure.php'],
        ['num' => '05', 'title' => 'Injection UNION', 'desc' => 'Extraction de données depuis d’autres tables.', 'vuln' => 'products_vulnerable.php', 'sec' => 'products_secure.php'],
        ['num' => '06', 'title' => 'Injection par erreurs', 'desc' => 'Divulgation d’informations internes via les exceptions SQL.', 'vuln' => 'errors_vulnerable.php', 'sec' => 'errors_secure.php'],
    ],
    'Partie III' => [
        ['num' => '07', 'title' => 'Blind SQLi booléenne', 'desc' => 'Inférence de données par réponse binaire (vrai / faux).', 'vuln' => 'blind_bool_vuln.php', 'sec' => 'blind_bool_secure.php'],
        ['num' => '08', 'title' => 'Blind SQLi temporelle', 'desc' => 'Déduction d’informations par délai d’exécution (SLEEP).', 'vuln' => 'blind_time_vuln.php', 'sec' => 'blind_time_secure.php'],
        ['num' => '09', 'title' => 'Injection ORDER BY', 'desc' => 'Manipulation de la clause de tri et protection par liste blanche.', 'vuln' => 'order_by_vuln.php', 'sec' => 'order_by_secure.php'],
    ],
];
?>
<style>
    .part-section {
        margin-bottom: 26px;
    }
    .part-title {
        font-family: var(--mono);
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #818cf8;
        margin-bottom: 12px;
        padding-bottom: 6px;
        border-bottom: 1px solid #1e293b;
    }
    .lab-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }
    @media (max-width: 860px) {
        .lab-row {
            grid-template-columns: 1fr;
        }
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

<?php foreach ($parts as $partName => $items): ?>
    <section class="part-section">
        <div class="part-title"><?= htmlspecialchars($partName) ?></div>
        <div class="lab-row">
            <?php foreach ($items as $s): ?>
                <div class="lab-item">
                    <div>
                        <div class="lab-meta"><?= htmlspecialchars($partName) ?> // #<?= htmlspecialchars($s['num']) ?></div>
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
    </section>
<?php endforeach; ?>

<section class="part-section">
    <div class="part-title">Réponse des questions</div>
    <div class="lab-row">
        <div class="lab-item">
            <div>
                <div class="lab-meta">Partie IV // #10</div>
                <h2>Réponse des questions</h2>
                <p>Espace dédié aux réponses théoriques et d’analyse du TP.</p>
            </div>
            <div class="lab-btns">
                <a class="btn" href="reponses.php">Ouvrir</a>
            </div>
        </div>
    </div>
</section>

<?php Layout::renderFooter(); ?>
