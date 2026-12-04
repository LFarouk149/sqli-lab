<?php
class Layout {
    public static function renderHeader(string $title, string $subtitle, string $mode = 'neutral', string $entryPoint = '', string $switchUrl = ''): void {
        $current = basename($_SERVER['PHP_SELF']);
        $quickLinks = [
            ['label' => '00. Index', 'file' => 'index.php'],
            ['label' => '02-03. Numérique', 'file' => 'student_vuln.php'],
            ['label' => '04. Login', 'file' => 'login_vuln.php'],
            ['label' => '05. UNION', 'file' => 'products_vulnerable.php'],
            ['label' => '06. Erreurs', 'file' => 'errors_vulnerable.php'],
            ['label' => '07. Blind Bool', 'file' => 'blind_bool_vuln.php'],
            ['label' => '08. Blind Time', 'file' => 'blind_time_vuln.php'],
            ['label' => '09. ORDER BY', 'file' => 'order_by_vuln.php'],
        ];

        $heroClass = $mode === 'vuln' ? 'hero-bar mode-vuln' : ($mode === 'sec' ? 'hero-bar mode-sec' : 'hero-bar');
        ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="SUEgRG9uZQ==">
    <title><?= htmlspecialchars($title) ?> | sqli-lab</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
    <div class="navbar-inner">
        <a class="brand" href="index.php">sqli-lab <span class="brand-sub">USTO-MB // CYBER-RANGE</span></a>
        <nav class="nav-links">
            <?php foreach ($quickLinks as $link): ?>
                <a class="<?= $current === $link['file'] ? 'active' : '' ?>" href="<?= htmlspecialchars($link['file']) ?>">
                    <?= htmlspecialchars($link['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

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

<main class="container">
        <?php
    }

    public static function renderFooter(bool $withHints = false): void {
        ?>
</main>
<footer>sqli-lab // Environnement local isolé (127.0.0.1:8080) // USTO-MB</footer>
<script src="js/transitions.js"></script>
<?php if ($withHints): ?>
    <script src="js/hints.js"></script>
<?php endif; ?>
</body>
</html>
        <?php
    }
}

