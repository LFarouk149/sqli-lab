<?php
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader('Fiche du TP', 'Consultez la fiche complète sur les injections SQL.', 'neutral');
?>
<style>
    .tp-pdf-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
    .tp-pdf-viewer { display: block; width: 100%; height: min(78vh, 900px); min-height: 520px; border: 1px solid var(--border-bright); border-radius: 7px; background: #fff; }
    @media (max-width: 640px) { .tp-pdf-viewer { min-height: 420px; height: 65vh; } }
</style>

<section class="card">
    <h2>Fiche du TP</h2>
    <div class="tp-pdf-actions">
        <a class="btn" href="docs/fiche_TP_3.pdf" target="_blank" rel="noopener">Ouvrir le PDF dans un nouvel onglet</a>
        <a class="link-sec" href="docs/fiche_TP_3.pdf" download="fiche_TP_3.pdf">Télécharger la fiche</a>
    </div>
    <iframe class="tp-pdf-viewer" src="docs/fiche_TP_3.pdf" title="Fiche du TP sur les injections SQL">
        <p>Votre navigateur ne peut pas afficher le PDF intégré. Utilisez le lien ci-dessus pour l’ouvrir.</p>
    </iframe>
</section>

<?php Layout::renderFooter(); ?>
