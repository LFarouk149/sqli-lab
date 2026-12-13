<?php
class Layout {
    public static function renderHeader(string $title, string $subtitle, string $mode = 'neutral', string $entryPoint = '', string $switchUrl = ''): void {
        $current = basename($_SERVER['PHP_SELF']);
        $activityPath = [
            'student_vuln.php' => ['Partie I', 'Activité 02', 'Vulnérable'],
            'student.php' => ['Partie I', 'Activité 03', 'Sécurisé'],
            'login_vuln.php' => ['Partie II', 'Activité 04', 'Vulnérable'],
            'login_secure.php' => ['Partie II', 'Activité 04', 'Sécurisé'],
            'products_vulnerable.php' => ['Partie II', 'Activité 05', 'Vulnérable'],
            'products_secure.php' => ['Partie II', 'Activité 05', 'Sécurisé'],
            'errors_vulnerable.php' => ['Partie II', 'Activité 06', 'Vulnérable'],
            'errors_secure.php' => ['Partie II', 'Activité 06', 'Sécurisé'],
            'blind_bool_vuln.php' => ['Partie III', 'Activité 07', 'Vulnérable'],
            'blind_bool_secure.php' => ['Partie III', 'Activité 07', 'Sécurisé'],
            'blind_time_vuln.php' => ['Partie III', 'Activité 08', 'Vulnérable'],
            'blind_time_secure.php' => ['Partie III', 'Activité 08', 'Sécurisé'],
            'order_by_vuln.php' => ['Partie III', 'Activité 09', 'Vulnérable'],
            'order_by_secure.php' => ['Partie III', 'Activité 09', 'Sécurisé'],
        ];
        $pageTrail = $activityPath[$current] ?? match ($current) {
            'about.php' => ['À propos'],
            'fiche.php' => ['Fiche du TP'],
            'reponses.php' => ['Réponses'],
            default => [],
        };
        $megaSections = [
            'partie-1' => [
                'label' => 'Partie I',
                'description' => 'Fondamentaux des injections SQL',
                'items' => [
                    ['number' => '01–03', 'title' => 'Injection numérique', 'description' => 'Comprendre le paramètre URL et comparer le comportement vulnérable et corrigé.', 'file' => 'student_vuln.php'],
                ],
            ],
            'partie-2' => [
                'label' => 'Partie II',
                'description' => 'Techniques classiques de SQLi',
                'items' => [
                    ['number' => '04', 'title' => 'Authentification', 'description' => 'Étudier le contournement d’une connexion mal protégée.', 'file' => 'login_vuln.php'],
                    ['number' => '05', 'title' => 'Injection UNION', 'description' => 'Comprendre la combinaison des résultats de requêtes.', 'file' => 'products_vulnerable.php'],
                    ['number' => '06', 'title' => 'Injection par erreurs', 'description' => 'Observer les informations exposées par des erreurs SQL.', 'file' => 'errors_vulnerable.php'],
                ],
            ],
            'partie-3' => [
                'label' => 'Partie III',
                'description' => 'Techniques avancées et protections',
                'items' => [
                    ['number' => '07', 'title' => 'Blind booléenne', 'description' => 'Déduire une information à partir d’une réponse vrai ou faux.', 'file' => 'blind_bool_vuln.php'],
                    ['number' => '08', 'title' => 'Blind temporelle', 'description' => 'Comparer les délais de réponse à une condition SQL.', 'file' => 'blind_time_vuln.php'],
                    ['number' => '09', 'title' => 'Tri ORDER BY', 'description' => 'Comprendre pourquoi les identifiants SQL exigent une liste blanche.', 'file' => 'order_by_vuln.php'],
                ],
            ],
        ];

        $answerLinks = [
            ['label' => 'Partie I', 'description' => 'Fondamentaux et protection avec PDO', 'href' => 'reponses.php#partie-1'],
            ['label' => 'Partie II', 'description' => 'Authentification, UNION et erreurs', 'href' => 'reponses.php#partie-2'],
            ['label' => 'Partie III', 'description' => 'Blind SQLi et ORDER BY', 'href' => 'reponses.php#partie-3'],
        ];

        $heroClass = $mode === 'vuln' ? 'hero-bar mode-vuln' : ($mode === 'sec' ? 'hero-bar mode-sec' : 'hero-bar');
        ?>
<!DOCTYPE html>
<html lang="fr" class="<?= $current === 'index.php' ? 'home-page' : '' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="SUEgRG9uZQ==">
    <title><?= htmlspecialchars($title) ?> | sqli-lab</title>
    <link rel="stylesheet" href="css/style.css?v=18">
</head>
<body class="<?= $current === 'index.php' ? 'home-page' : '' ?>">
<header class="navbar">
    <div class="navbar-inner">
        <a class="brand" href="index.php">sqli-lab</a>
        <?php if ($pageTrail !== []): ?>
            <nav class="breadcrumb" aria-label="Chemin de navigation">
                <?php foreach ($pageTrail as $crumbIndex => $crumb): ?>
                    <?php if ($crumbIndex > 0): ?><span class="breadcrumb-separator" aria-hidden="true">/</span><?php endif; ?>
                    <span><?= htmlspecialchars($crumb) ?></span>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <nav class="nav-links">
            <?php foreach ($megaSections as $menuId => $menu): ?>
                <button class="nav-trigger" type="button" data-menu-trigger="<?= htmlspecialchars($menuId) ?>" aria-expanded="false" aria-controls="menu-<?= htmlspecialchars($menuId) ?>">
                    <?= htmlspecialchars($menu['label']) ?><span class="nav-chevron" aria-hidden="true"></span>
                </button>
            <?php endforeach; ?>
            <button class="nav-trigger <?= $current === 'reponses.php' ? 'active' : '' ?>" type="button" data-menu-trigger="reponses" aria-expanded="false" aria-controls="reponses">
                Réponses<span class="nav-chevron" aria-hidden="true"></span>
            </button>
            <a class="nav-link <?= $current === 'fiche.php' ? 'active' : '' ?>" href="fiche.php">Fiche du TP</a>
            <div class="settings-wrap">
                <button class="settings-trigger" type="button" aria-label="Ouvrir les paramètres" aria-expanded="false" aria-controls="settings-panel" data-settings-trigger>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8.1a3.9 3.9 0 1 0 0 7.8 3.9 3.9 0 0 0 0-7.8Zm9 4.9-2.1.8a7.3 7.3 0 0 1-.7 1.7l.9 2.1-2 2-2.1-.9a7.3 7.3 0 0 1-1.7.7l-.8 2.1h-2.9l-.8-2.1a7.3 7.3 0 0 1-1.7-.7L5 19.6l-2-2 .9-2.1a7.3 7.3 0 0 1-.7-1.7L1.1 13v-2.9l2.1-.8a7.3 7.3 0 0 1 .7-1.7L3 5.5l2-2 2.1.9a7.3 7.3 0 0 1 1.7-.7l.8-2.1h2.9l.8 2.1a7.3 7.3 0 0 1 1.7.7l2.1-.9 2 2-.9 2.1a7.3 7.3 0 0 1 .7 1.7l2.1.8V13Z"/></svg>
                    <span class="sr-only">Paramètres</span>
                </button>
                <div class="settings-panel" id="settings-panel" data-settings-panel hidden>
                    <div class="settings-heading">Paramètres</div>
                    <div class="settings-group">
                        <span class="settings-label">Apparence</span>
                        <div class="settings-options" role="group" aria-label="Apparence">
                            <button type="button" data-theme-choice="dark">Sombre</button>
                            <button type="button" data-theme-choice="light">Clair</button>
                        </div>
                    </div>
                    <div class="settings-group">
                        <span class="settings-label">Langue</span>
                        <div class="settings-options" role="group" aria-label="Langue">
                            <button type="button" data-language-choice="fr">Français</button>
                            <button type="button" data-language-choice="en">English</button>
                        </div>
                    </div>
                    <a class="settings-about" href="about.php">À propos <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </nav>
    </div>
    <?php foreach ($megaSections as $menuId => $menu): ?>
        <section class="mega-panel" id="menu-<?= htmlspecialchars($menuId) ?>" data-menu-panel="<?= htmlspecialchars($menuId) ?>" aria-label="<?= htmlspecialchars($menu['label']) ?>" hidden>
            <div class="mega-panel-inner">
                <div class="mega-heading">
                    <span class="mega-kicker">PARCOURS DU TP</span>
                    <h2><?= htmlspecialchars($menu['label']) ?></h2>
                    <p><?= htmlspecialchars($menu['description']) ?></p>
                </div>
                <div class="mega-cards">
                    <?php foreach ($menu['items'] as $item): ?>
                        <a class="mega-card" href="<?= htmlspecialchars($item['file']) ?>">
                            <span class="mega-card-number">#<?= htmlspecialchars($item['number']) ?></span>
                            <span class="mega-card-title"><?= htmlspecialchars($item['title']) ?></span>
                            <span class="mega-card-description"><?= htmlspecialchars($item['description']) ?></span>
                            <span class="mega-card-action">Ouvrir l’activité <span aria-hidden="true">↗</span></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
    <section class="mega-panel answers-panel" id="reponses" data-menu-panel="reponses" aria-label="Réponses aux questions" hidden>
        <div class="mega-panel-inner">
            <div class="mega-heading">
                <span class="mega-kicker">CORRIGÉ COMMENTÉ</span>
                <h2>Réponses aux questions</h2>
                <p>Accédez directement aux réponses de la partie qui vous intéresse.</p>
            </div>
            <div class="mega-cards">
                <?php foreach ($answerLinks as $answerLink): ?>
                    <a class="mega-card answer-card" href="<?= htmlspecialchars($answerLink['href']) ?>">
                        <span class="mega-card-number">CORRIGÉ</span>
                        <span class="mega-card-title"><?= htmlspecialchars($answerLink['label']) ?></span>
                        <span class="mega-card-description"><?= htmlspecialchars($answerLink['description']) ?></span>
                        <span class="mega-card-action">Lire les réponses <span aria-hidden="true">↗</span></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</header>

<?php if ($current !== 'index.php'): ?>
<div class="<?= $heroClass ?>">
    <div class="hero-inner">
        <div class="hero-title">
            <h1><?= htmlspecialchars($title) ?></h1>
            <p><?= htmlspecialchars($subtitle) ?></p>
        </div>
        <div class="hero-controls">
            <?php if ($entryPoint !== ''): ?>
                <span class="status-pill pill-entry"><?= htmlspecialchars($entryPoint) ?></span>
            <?php endif; ?>
            <?php if ($mode === 'vuln'): ?>
                <span class="status-pill pill-vuln"><span class="status-dot"></span>TARGET VULNÉRABLE</span>
                <?php if ($switchUrl !== ''): ?>
                    <a class="switch-btn" href="<?= htmlspecialchars($switchUrl) ?>">Basculer Sécurisé →</a>
                <?php endif; ?>
            <?php elseif ($mode === 'sec'): ?>
                <span class="status-pill pill-sec"><span class="status-dot"></span>TARGET SÉCURISÉ</span>
                <?php if ($switchUrl !== ''): ?>
                    <a class="switch-btn" href="<?= htmlspecialchars($switchUrl) ?>">← Basculer Vulnérable</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<main class="container">
        <?php
    }

    public static function renderFooter(bool $withHints = false): void {
        ?>
</main>
<script src="js/transitions.js?v=2"></script>
<script src="js/i18n.js?v=5"></script>
<script src="js/mega-menu.js"></script>
<script src="js/settings.js?v=2"></script>
<?php if ($withHints): ?>
    <script src="js/hints.js?v=4"></script>
<?php endif; ?>
</body>
</html>
        <?php
    }
}

