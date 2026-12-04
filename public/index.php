
<?php
$parts = [
    [
        'title' => 'Partie I',
        'subtitle' => 'Introduction et prévention des injections SQL',
        'activities' => [
            [
                'number' => '01',
                'title' => 'Connexion à la base de données',
                'description' => 'Connexion PDO et consultation des étudiants.',
                'pages' => [
                    ['name' => 'Consulter les étudiants', 'file' => 'student.php']
                ]
            ],
            [
                'number' => '02',
                'title' => 'Découverte de la vulnérabilité SQLi',
                'description' => 'Tester une requête SQL vulnérable.',
                'pages' => [
                    ['name' => 'Page vulnérable', 'file' => 'student_vuln.php']
                ]
            ],
            [
                'number' => '03',
                'title' => 'Correction de la vulnérabilité',
                'description' => 'Validation des entrées et requêtes préparées.',
                'pages' => [
                    ['name' => 'Page sécurisée', 'file' => 'student.php']
                ]
            ]
        ]
    ],
    [
        'title' => 'Partie II',
        'subtitle' => 'Techniques classiques d’injection SQL',
        'activities' => [
            [
                'number' => '04',
                'title' => 'Contournement d’authentification',
                'description' => 'Comparaison entre authentification vulnérable et sécurisée.',
                'pages' => [
                    ['name' => 'Login vulnérable', 'file' => 'login_vuln.php'],
                    ['name' => 'Login sécurisé', 'file' => 'login_secure.php']
                ]
            ],
            [
                'number' => '05',
                'title' => 'Injection SQL avec UNION',
                'description' => 'Manipulation des résultats d’une requête avec UNION.',
                'pages' => [
                    ['name' => 'Produits vulnérables', 'file' => 'products_vulnerable.php'],
                    ['name' => 'Produits sécurisés', 'file' => 'products_secure.php']
                ]
            ],
            [
                'number' => '06',
                'title' => 'Injection SQL basée sur les erreurs',
                'description' => 'Étude des erreurs SQL et de leur divulgation.',
                'pages' => [
                    ['name' => 'Erreurs vulnérables', 'file' => 'errors_vulnerable.php'],
                    ['name' => 'Erreurs sécurisées', 'file' => 'errors_secure.php']
                ]
            ]
        ]
    ],
    [
    'title' => 'Partie III',
    'subtitle' => 'Techniques avancées et protections',
    'activities' => [
        [
            'number' => '07',
            'title' => 'Blind SQLi booléenne',
            'description' => 'Étude des réponses conditionnelles.',
            'pages' => [
                ['name' => 'Version vulnérable', 'file' => 'blind_bool_vuln.php'],
                ['name' => 'Version sécurisée', 'file' => 'blind_bool_secure.php']
            ]
        ],
        [
            'number' => '08',
            'title' => 'Blind SQLi temporelle',
            'description' => 'Étude des délais de réponse SQL.',
            'pages' => [
                ['name' => 'Version vulnérable', 'file' => 'blind_time_vuln.php'],
                ['name' => 'Version sécurisée', 'file' => 'blind_time_secure.php']
            ]
        ],
        [
            'number' => '09',
            'title' => 'Injection dans ORDER BY',
            'description' => 'Sécurisation du choix de tri avec une liste blanche.',
            'pages' => [
                ['name' => 'Version vulnérable', 'file' => 'order_by_vuln.php'],
                ['name' => 'Version sécurisée', 'file' => 'order_by_secure.php']
            ]
        ]
    ]
],];



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Lab | Accueil</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f5f9;
            color: #1e293b;
            min-height: 100vh;
        }

        header {
            background: #111827;
            color: white;
            padding: 35px 8%;
        }

        header h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        header p {
            color: #cbd5e1;
            font-size: 15px;
        }

        .container {
            width: 84%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .part {
            margin-bottom: 45px;
        }

        .part-header {
            border-left: 5px solid #2563eb;
            padding-left: 15px;
            margin-bottom: 22px;
        }

        .part-header h2 {
            font-size: 23px;
            margin-bottom: 6px;
        }

        .part-header p {
            color: #64748b;
            font-size: 14px;
        }

        .activities {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .activity {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .activity:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .activity-number {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: bold;
            font-size: 13px;
            padding: 6px 10px;
            border-radius: 6px;
            margin-bottom: 14px;
        }

        .activity h3 {
            font-size: 18px;
            margin-bottom: 9px;
        }

        .activity p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .pages {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .pages a {
            display: inline-block;
            text-decoration: none;
            background: #2563eb;
            color: white;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 13px;
            transition: background 0.2s;
        }

        .pages a:hover {
            background: #1d4ed8;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 13px;
            border-top: 1px solid #e2e8f0;
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            header {
                padding: 28px 6%;
            }

            header h1 {
                font-size: 24px;
            }

            .container {
                width: 90%;
                margin-top: 28px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>SQL Injection Lab</h1>
    <p>Travaux pratiques — Sécurité des applications Web</p>
</header>

<main class="container">

    <?php foreach ($parts as $part): ?>
        <section class="part">

            <div class="part-header">
                <h2><?= htmlspecialchars($part['title']) ?></h2>
                <p><?= htmlspecialchars($part['subtitle']) ?></p>
            </div>

            <div class="activities">

                <?php foreach ($part['activities'] as $activity): ?>
                    <article class="activity">

                        <span class="activity-number">
                            Activité <?= htmlspecialchars($activity['number']) ?>
                        </span>

                        <h3><?= htmlspecialchars($activity['title']) ?></h3>

                        <p><?= htmlspecialchars($activity['description']) ?></p>

                        <div class="pages">
                            <?php foreach ($activity['pages'] as $page): ?>
                                <a href="<?= htmlspecialchars($page['file']) ?>">
                                    <?= htmlspecialchars($page['name']) ?> →
                                </a>
                            <?php endforeach; ?>
                        </div>

                    </article>
                <?php endforeach; ?>

            </div>
        </section>
    <?php endforeach; ?>

</main>

<footer>
    SQL Injection Lab — Environnement pédagogique local
</footer>

</body>
</html>
