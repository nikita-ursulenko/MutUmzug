<?php
// Определяем корень проекта
// Файл находится в: /page/lagerhaus/umzug/index.php
// __DIR__ = /page/lagerhaus/umzug
// dirname(dirname(dirname(__DIR__))) = корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/umzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Mutări pe distanțe lungi</h1>
                <div class="umzug-hero-description">
                    <p>Indiferent dacă vă mutați pentru muncă, familie sau un nou început — ne ocupăm de toate treburile grele de la început până la sfârșit.</p>
                </div>
            </div>
            <div class="umzug-hero-image-wrapper">
                <?= Image::render('/assets/images/lagerhouse/umzug.jpg', 'Umzug auf lange Distanz - MUT Umzüge & Transport', ['class' => 'umzug-hero-image']); ?>
            </div>
        </div>
    </section>

    <?= UmzugContentSection::render(
        [
            'overview' => [
                'title' => 'Prezentare generală',
                'paragraphs' => [
                    'Mutările pe distanțe lungi vin cu provocări unice - de la planificarea atentă și sincronizarea precisă până la transportul sigur între orașe sau chiar în întreaga țară. Ne specializăm în a face ca aceste mutări mari să pară mici, gestionând fiecare detaliu cu profesionalism și grijă.',
                    'Serviciile noastre de mutare pe distanțe lungi sunt adaptate nevoilor dumneavoastră, indiferent dacă vă mutați pentru muncă, familie sau un nou început. Cu echipa noastră experimentată, prețuri transparente și acoperire națională, ne asigurăm că bunurile dumneavoastră călătoresc în siguranță și ajung la timp - indiferent de cât de departe mergeți.'
                ]
            ],
            'why_choose' => [
                'title' => 'De ce să ne alegeți pe noi',
                'intro' => 'Înțelegem că mutarea pe distanțe lungi este mai mult decât o simplă călătorie - este o tranziție majoră în viață. De aceea, ne concentrăm pe fiabilitate, siguranță și comunicare clară la fiecare pas.',
                'features' => [
                    [
                        'title' => 'Acoperire națională:',
                        'text' => 'Indiferent unde vă îndreptați, oferim servicii în oraşele și statele importante din SUA'
                    ],
                    [
                        'title' => 'Servicii complete:',
                        'text' => 'De la ambalarea profesională până la descărcarea la noua locație, ne ocupăm de tot - astfel încât să nu fie nevoie să miști niciun deget.'
                    ],
                    [
                        'title' => 'Coordonator de mutare dedicat:',
                        'text' => 'Veți avea un singur punct de contact pentru a vă organiza mutarea și a o menține fără stres de la început până la sfârșit.'
                    ],
                    [
                        'title' => 'Prețuri transparente:',
                        'text' => 'Fără taxe ascunse sau costuri surpriză - doar estimări clare și oneste, bazate pe distanță și greutate.'
                    ]
                ]
            ],
            'how_it_works' => [
                'title' => 'Cum funcționează',
                'intro' => 'Am simplificat experiența mutării într-un proces simplu în 3 pași, care asigură rapiditate, siguranță și liniște sufletească. Iată cum se desfășoară călătoria dumneavoastră alături de noi:',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Obțineți o ofertă gratuită'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Programare și pregătire'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Mută și livrează'
                    ]
                ]
            ]
        ],
        [
            'section_class' => 'umzug-content-section'
        ]
    ); ?>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

