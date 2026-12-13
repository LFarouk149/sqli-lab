<?php
require_once __DIR__ . '/../src/Layout.php';
Layout::renderHeader('Réponses aux questions', 'Corrigé commenté du TP sur les injections SQL.', 'neutral');

$sections = [
    'Partie I — Fondamentaux et protection avec PDO' => [
        ['Q1. Quel rôle joue PDO ?', 'PDO fournit une interface commune pour se connecter à une base de données et exécuter des requêtes depuis PHP. Avec les requêtes préparées et les paramètres liés, il sépare les valeurs saisies de la syntaxe SQL.'],
        ['Q2. La valeur de id reçue dans l’URL est-elle fiable ?', 'Non. Un paramètre GET est contrôlé par le visiteur et peut être modifié, omis ou remplacé par du texte inattendu. Il faut le valider côté serveur et ne jamais lui faire confiance parce que le formulaire ou le lien semble légitime.'],
        ['Q3. Quelle différence entre structure SQL et valeurs des paramètres ?', 'La structure SQL décrit les instructions, tables, colonnes et opérateurs. Les paramètres sont les données traitées par cette structure. Une requête préparée garde le code SQL fixe et transmet séparément les valeurs.'],
        ['Q4. Quelles erreurs de programmation permettraient de modifier le comportement SQL ?', 'Construire la requête par concaténation avec une entrée non fiable, ne pas valider le type attendu, ou transmettre directement cette entrée à une requête dynamique permet à celle-ci d’être interprétée comme une partie du SQL.'],
        ['Q5. Pourquoi OR 1=1 change-t-il le résultat ?', 'Dans une condition de la forme « id = valeur OR 1=1 », la seconde expression est toujours vraie. L’opérateur OR rend alors vraie la condition pour toutes les lignes, si l’entrée a été incorporée au SQL comme du code.'],
        ['Q6. Quelle est la cause racine ?', 'La cause est la confusion entre données et instructions SQL provoquée par la construction dynamique de la requête avec une entrée non fiable. La validation seule ne remplace pas la séparation obtenue par les paramètres liés.'],
        ['Q7. Quels impacts sur la confidentialité ?', 'Selon les droits du compte et la requête, un attaquant peut lire des lignes qui devraient rester privées, consulter d’autres données accessibles à l’application et parfois extraire des informations sensibles.'],
        ['Q8. Masquer le champ côté HTML corrigerait-il le problème ?', 'Non. Un champ masqué reste modifiable dans le navigateur et peut être remplacé par une requête HTTP construite manuellement. La validation et les protections doivent être appliquées côté serveur.'],
        ['Q9. Différence entre validation et requête préparée ?', 'La validation vérifie que la valeur respecte les règles métier et le type attendu (par exemple un identifiant entier positif). La requête préparée empêche cette valeur d’être interprétée comme du code SQL. Les deux sont nécessaires et complémentaires.'],
        ['Q10. Pourquoi la validation seule ne suffit-elle pas ?', 'Une validation peut comporter des erreurs, être contournée ou laisser passer une valeur qui reste dangereuse dans une concaténation. Une requête préparée protège la frontière code/donnée même lorsque la valeur contient des caractères spéciaux.'],
        ['Q11. Comment sécuriser les noms de colonnes ou les directions de tri ?', 'Les identifiants SQL ne se lient généralement pas comme des valeurs. Il faut choisir parmi une liste blanche côté serveur (par exemple name ou price) et utiliser des directions codées en dur parmi ASC et DESC.'],
    ],
    'Partie II — Techniques classiques de SQLi' => [
        ['Q12. Comment l’injection modifie-t-elle la condition d’authentification ?', 'Dans une requête vulnérable, l’entrée peut ajouter une condition toujours vraie et modifier la logique de la clause WHERE. La vérification du mot de passe peut alors être neutralisée et la requête peut sélectionner un compte sans authentification correcte.'],
        ['Q13. Quel est le rôle du commentaire -- suivi d’un espace en MySQL ?', 'Il indique au parseur SQL que le reste de la ligne est un commentaire. Dans une requête vulnérable, cela peut neutraliser la fin de la condition, par exemple la vérification du mot de passe. L’espace après -- est requis dans cette syntaxe MySQL.'],
        ['Q14. Pourquoi ne pas stocker les mots de passe en clair ?', 'Une fuite de base exposerait immédiatement les mots de passe réutilisables. Il faut stocker des empreintes adaptées aux mots de passe, produites avec password_hash, puis les vérifier avec password_verify.'],
        ['Q15. Pourquoi le hachage et les requêtes préparées sont-ils complémentaires ?', 'Le hachage protège les mots de passe stockés en cas de fuite. Les requêtes préparées empêchent les entrées de modifier les instructions SQL. Chacune traite un risque distinct.'],
        ['Q16. Pourquoi le même nombre de colonnes est-il nécessaire pour UNION ?', 'Les deux SELECT combinés par UNION doivent renvoyer le même nombre de colonnes, dans des positions compatibles de types de données. Sinon, le moteur SQL ne peut pas assembler leurs résultats et renvoie une erreur.'],
        ['Q17. Comment UNION peut-il divulguer des données ?', 'Si une application incorpore une entrée non fiable dans une requête UNION, un SELECT ajouté peut tenter de joindre au résultat les valeurs d’autres tables. Des données ainsi retournées par l’application pourraient devenir visibles.'],
        ['Q18. Comment le moindre privilège MySQL réduit-il l’impact ?', 'Le compte utilisé par l’application ne doit disposer que des droits nécessaires. S’il ne peut lire que certaines tables et ne peut ni modifier les schémas ni administrer le serveur, une injection réussie expose ou altère moins de ressources.'],
        ['Q19. Quelles informations peuvent révéler les erreurs ?', 'Les erreurs détaillées peuvent exposer le dialecte ou la version du moteur, les noms de tables ou colonnes, des fragments de requêtes, des chemins de fichiers et parfois des données.'],
        ['Q20. Pourquoi supprimer les messages visibles ne supprime-t-il pas la SQLi ?', 'Cacher l’erreur réduit une fuite d’information, mais ne change pas la manière dont la requête est construite. Si l’entrée est encore concaténée au SQL, la vulnérabilité demeure.'],
        ['Q21. Différence entre message public et journal technique ?', 'Le message public doit rester générique et ne pas exposer de détails internes. Le journal technique, accessible uniquement aux personnes autorisées, peut conserver les informations utiles au diagnostic, sans enregistrer inutilement des secrets.'],
    ],
    'Partie III — Techniques avancées et protections' => [
        ['Q22. Pourquoi dit-on injection aveugle ?', 'L’application ne renvoie pas directement les données interrogées ni un résultat SQL détaillé. L’attaquant ne dispose que d’un signal indirect, comme une différence de réponse ou de durée.'],
        ['Q23. Comment un simple oui/non révèle-t-il une information ?', 'Une condition choisie produit une réponse observable différente selon qu’elle est vraie ou fausse. En répétant des questions ciblées, il devient possible de déduire progressivement des propriétés de la base.'],
        ['Q24. Une page sans erreurs visibles est-elle nécessairement sûre ?', 'Non. Une injection peut être exploitée par des différences de contenu, de statut ou de temps sans afficher d’erreur. L’absence de message d’erreur ne prouve pas que les entrées sont correctement traitées.'],
        ['Q25. Comment un délai peut-il révéler une condition ?', 'Une expression conditionnelle peut provoquer un délai lorsque la condition est vraie et répondre normalement lorsqu’elle est fausse. La comparaison répétée des durées fournit alors un signal indirect.'],
        ['Q26. Pourquoi répéter les mesures ?', 'Les temps de réponse fluctuent naturellement. Plusieurs mesures permettent de comparer des tendances et de réduire le risque de prendre une variation isolée pour un signal lié à la condition SQL.'],
        ['Q27. Quelles autres causes peuvent expliquer les variations de durée ?', 'La latence réseau, la charge du serveur ou de la base, l’ordonnancement des requêtes, le cache, les pauses du système et d’autres traitements concurrents peuvent tous modifier le temps observé.'],
        ['Q28. Pourquoi PDO ne peut-il pas lier directement un identifiant SQL ?', 'Un paramètre lié représente une valeur, pas un morceau de syntaxe SQL. Les noms de colonnes, tables et mots-clés sont interprétés lors de l’analyse de la requête; ils doivent donc être choisis depuis des options autorisées plutôt que fournis comme paramètres.'],
        ['Q29. Qu’est-ce qu’une liste blanche ?', 'C’est une liste explicite des valeurs permises. L’application compare le choix reçu à cette liste, puis utilise la valeur SQL correspondante prédéfinie; tout choix inconnu est rejeté ou remplacé par une valeur sûre.'],
        ['Q30. Comment sécuriser le choix entre ASC et DESC ?', 'Valider le choix côté serveur et le convertir en l’une des deux chaînes constantes ASC ou DESC. Ne jamais insérer directement dans la requête une direction fournie par le visiteur.'],
    ],
];
?>
<style>
    .answers-intro { color: var(--text-muted); margin-bottom: 20px; }
    .answer-section { margin-bottom: 24px; }
    .answer-section h2 { margin-bottom: 4px; }
    .answer-list { display: grid; gap: 12px; }
    .answer-item { background: rgba(7, 11, 20, .52); border: 1px solid var(--border); border-left: 3px solid var(--indigo); border-radius: 7px; padding: 14px 16px; }
    .answer-item h3 { margin: 0 0 5px; color: #f8fafc; font-family: var(--sans); font-size: 14px; text-transform: none; letter-spacing: normal; }
    .answer-item p { color: #cbd5e1; font-size: 13.5px; margin: 0; }
    .pdf-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin: 0 0 14px; }
    .pdf-viewer { display: block; width: 100%; height: min(78vh, 900px); min-height: 520px; border: 1px solid var(--border-bright); border-radius: 7px; background: #fff; }
    @media (max-width: 640px) { .card { padding: 18px; } .pdf-viewer { min-height: 420px; height: 65vh; } }
</style>

<section class="card">
    <h2>Corrigé du TP — injections SQL</h2>
    <p class="answers-intro">Réponses aux questions Q1 à Q30 de la fiche. Les exemples et explications sont destinés au laboratoire pédagogique local.</p>
</section>

<?php $sectionNumber = 0; foreach ($sections as $sectionTitle => $answers): $sectionNumber++; ?>
    <section class="card answer-section" id="partie-<?= $sectionNumber ?>">
        <h2><?= htmlspecialchars($sectionTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <div class="answer-list">
            <?php foreach ($answers as [$question, $answer]): ?>
                <article class="answer-item">
                    <h3><?= htmlspecialchars($question, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($answer, ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<section class="card">
    <h2>Fiche du TP</h2>
    <div class="pdf-actions">
        <a class="btn" href="docs/fiche_TP_3.pdf" target="_blank" rel="noopener">Ouvrir le PDF dans un nouvel onglet</a>
        <a class="link-sec" href="docs/fiche_TP_3.pdf" download="fiche_TP_3.pdf">Télécharger la fiche</a>
    </div>
    <iframe class="pdf-viewer" src="docs/fiche_TP_3.pdf" title="Fiche du TP sur les injections SQL">
        <p>Votre navigateur ne peut pas afficher le PDF intégré. Utilisez le lien ci-dessus pour l’ouvrir.</p>
    </iframe>
</section>

<?php Layout::renderFooter(); ?>
