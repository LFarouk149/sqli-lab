<?php
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader('À propos du TP', 'Pourquoi ce laboratoire existe et ce que vous allez apprendre.', 'neutral');
?>

<section class="card">
    <h2>But du TP</h2>
    <p>Ce laboratoire pédagogique aide à comprendre les injections SQL en observant comment une application PHP échange avec MySQL. Il permet de repérer les erreurs qui rendent une requête vulnérable, puis de comparer ce comportement à une version corrigée.</p>
</section>

<section class="card">
    <h2>Ce que vous allez explorer</h2>
    <p>Les exercices couvrent plusieurs scénarios : injection numérique, contournement d’authentification, UNION, divulgation par erreurs, SQLi aveugle booléenne ou temporelle et manipulation du tri ORDER BY.</p>
</section>

<section class="card">
    <h2>Ce que vous allez apprendre</h2>
    <ul class="about-list">
        <li>Comprendre comment une entrée non fiable peut changer la logique d’une requête SQL.</li>
        <li>Observer les différences entre une implémentation vulnérable et une implémentation corrigée.</li>
        <li>Protéger les requêtes avec des paramètres préparés et valider les entrées côté serveur.</li>
        <li>Utiliser une liste blanche pour les éléments SQL qui ne peuvent pas être liés comme des valeurs.</li>
        <li>Réduire l’impact d’une faille avec des erreurs publiques génériques et le principe du moindre privilège.</li>
    </ul>
</section>

<section class="card">
    <h2>Cadre d’utilisation</h2>
    <p>Les scénarios vulnérables sont prévus pour l’expérimentation dans ce laboratoire local et contrôlé. Ils servent à comprendre le mécanisme et à vérifier les protections; ils ne doivent pas être testés sur des systèmes sans autorisation.</p>
</section>

<section class="card">
    <h2>Contact et dépôt du projet</h2>
    <p>Pour contacter l’équipe ou consulter le code source :</p>
    <ul class="about-list about-contacts">
        <li><a href="mailto:farouk.laaz10@gmail.com">farouk.laaz10@gmail.com</a></li>
        <li><a href="mailto:yzdmrd@gmail.com">yzdmrd@gmail.com</a></li>
        <li><a href="https://github.com/LFarouk149/sqli-lab" target="_blank" rel="noopener noreferrer">Dépôt GitHub du projet</a></li>
    </ul>
</section>

<style>
    .about-list { margin: 8px 0 0 20px; color: #cbd5e1; }
    .about-list li { padding: 4px 0; }
    .about-contacts a { color: var(--cyan); text-decoration: none; }
    .about-contacts a:hover { text-decoration: underline; }
</style>

<?php Layout::renderFooter(); ?>
