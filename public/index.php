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
$partDescriptions = [
    'Partie I' => 'Apprenez à contrôler un identifiant reçu dans l’URL, à reproduire une injection numérique et à comparer le résultat avec une requête préparée.',
    'Partie II' => 'Explorez trois scénarios classiques : contourner une connexion, combiner les résultats avec UNION et comprendre les informations révélées par les erreurs SQL.',
    'Partie III' => 'Quand l’application n’affiche pas directement les données, déduisez-les à partir d’une réponse vrai/faux, d’un délai ou d’un changement dans le tri.',
];

$featuredActivities = [];
foreach ($parts as $partName => $items) {
    foreach ($items as $activity) {
        $featuredActivities[] = array_merge($activity, ['part' => $partName]);
    }
}
shuffle($featuredActivities);
$featuredActivities = array_slice($featuredActivities, 0, 3);
?>
<style>
    .part-section { margin-bottom: 26px; }
    .part-title {
        font-family: var(--mono);
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--cyan);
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
        background: linear-gradient(145deg, var(--bg-panel), var(--bg-base));
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .lab-item:hover {
        transform: translateY(-3px);
        border-color: var(--cyan);
    }
    .lab-meta {
        font-family: var(--mono);
        font-size: 11.5px;
        color: var(--cyan);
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

<section class="activity-showcase" aria-label="Activités à découvrir">
    <div class="showcase-heading">
        <div>
            <span class="showcase-kicker">À LA UNE</span>
            <h1>Explorez le laboratoire</h1>
        </div>
        <div class="showcase-controls" aria-label="Commandes du carrousel">
            <button type="button" class="showcase-arrow" data-carousel-prev aria-label="Activité précédente">←</button>
            <button type="button" class="showcase-arrow" data-carousel-next aria-label="Activité suivante">→</button>
        </div>
    </div>
    <div class="showcase-viewport" data-carousel aria-roledescription="carrousel">
        <div class="showcase-track" data-carousel-track>
            <?php foreach ($featuredActivities as $index => $activity): ?>
                <article class="showcase-slide showcase-tone-<?= $index % 4 ?>" data-carousel-slide aria-roledescription="diapositive">
                    <div class="showcase-copy">
                        <div class="showcase-meta">
                            <span><?= htmlspecialchars($activity['part']) ?></span>
                            <span class="showcase-meta-dot" aria-hidden="true"></span>
                            <span>ACTIVITÉ <?= htmlspecialchars($activity['num']) ?></span>
                        </div>
                        <h2><?= htmlspecialchars($activity['title']) ?></h2>
                        <p><?= htmlspecialchars($activity['desc']) ?></p>
                        <div class="showcase-actions">
                            <a class="showcase-primary" href="<?= htmlspecialchars($activity['vuln']) ?>">Découvrir l’activité <span aria-hidden="true">→</span></a>
                            <a class="showcase-secondary" href="<?= htmlspecialchars($activity['sec']) ?>">Version sécurisée</a>
                        </div>
                    </div>
                    <div class="showcase-art" aria-hidden="true">
                        <span class="showcase-orbit showcase-orbit-one"></span>
                        <span class="showcase-orbit showcase-orbit-two"></span>
                        <span class="showcase-art-number"><?= htmlspecialchars($activity['num']) ?></span>
                        <span class="showcase-art-label">SQL LAB</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="showcase-footer">
        <div class="showcase-dots" role="group" aria-label="Choisir une activité">
            <?php foreach ($featuredActivities as $index => $activity): ?>
                <button type="button" class="showcase-dot<?= $index === 0 ? ' is-active' : '' ?>" data-carousel-dot="<?= $index ?>" aria-label="Afficher cette activité" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
            <?php endforeach; ?>
        </div>
        <span data-carousel-count>01 / <?= str_pad((string) count($featuredActivities), 2, '0', STR_PAD_LEFT) ?></span>
    </div>
</section>

<?php foreach ($parts as $partName => $items): ?>
    <section class="part-section" data-reveal-section>
        <div class="part-title"><?= htmlspecialchars($partName) ?></div>
        <p class="part-intro"><?= htmlspecialchars($partDescriptions[$partName]) ?></p>
        <div class="lab-row">
            <?php foreach ($items as $s): ?>
                <div class="lab-item" data-reveal-item>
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

<section class="part-section" data-reveal-section>
    <div class="part-title">Réponse des questions</div>
    <p class="part-intro">Le corrigé rassemble les réponses aux 30 questions, avec des explications sur les mécanismes SQL et les protections à appliquer.</p>
    <div class="lab-row">
        <div class="lab-item" data-reveal-item>
            <div>
                <div class="lab-meta">Q1–Q30 · Corrigé</div>
                <h2>Réponse des questions</h2>
                <p>Espace dédié aux réponses théoriques et d’analyse du TP.</p>
            </div>
            <div class="lab-btns">
                <a class="btn" href="reponses.php">Ouvrir</a>
            </div>
        </div>
    </div>
</section>

<script src="js/activity-carousel.js?v=1"></script>
<script src="js/scroll-reveal.js?v=1"></script>
<?php Layout::renderFooter(); ?>
