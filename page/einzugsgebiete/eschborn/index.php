<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSectionWhite.php';
require_once $rootDir . '/components/AlternatingSection.php';
require_once $rootDir . '/components/Advantages.php';
require_once $rootDir . '/components/Reviews.php';
require_once $rootDir . '/components/FAQ.php';
require_once $rootDir . '/components/FinalCTA.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSectionWhite::render(
        'Umzugsservice Eschborn – Ihr verlässlicher Partner für stressfreie Umzüge',
        'Ob privater Wohnungswechsel oder betrieblicher Standortwechsel – mit unserem <strong>Umzugsservice Eschborn</strong> von MUT Umzüge & Transport erhalten Sie individuell zugeschnittene Umzugslösungen. Wir stehen Ihnen von der ersten Planung bis zur letzten Kiste zuverlässig zur Seite – ganz gleich, ob es sich um einen Seniorenumzug handelt, Sie verschiedene Umzugspreise vergleichen möchten oder eine maßgeschneiderte Lösung für Ihr Unternehmen suchen. Ausgehend von Wiesbaden betreuen wir auch Kunden in Eschborn und Umgebung mit höchster Professionalität.',
        [
            'ratings' => [
                '/assets/images/main/svg/myhammer-bewertung.svg',
                '/assets/images/main/svg/google-bewertung.svg'
            ],
            'buttons' => [
                ['text' => 'Angebot anfragen', 'href' => '/kontakt/', 'color' => 'primary'],
                ['text' => 'Rückruf anfordern', 'href' => '/kontakt/', 'color' => 'primary']
            ],
            'allow_html' => true
        ]
    ); ?>

    <!-- Content Section -->
    <?= AlternatingSection::render(
        'Alles Wissenswerte zum Umzugsservice Eschborn',
        [
            'Unser Umzugsservice in Eschborn richtet sich sowohl an Privatpersonen als auch an Firmenkunden. Von der detaillierten Umzugsplanung über die Bereitstellung qualifizierter Umzugshelfer bis hin zur sicheren Lieferung Ihrer Einrichtung – wir übernehmen alle Schritte für Sie.',
            'Für Unternehmen bieten wir strukturierte und zügige Umzüge, bei denen Ihr Geschäftsbetrieb möglichst ungestört weiterläuft. Auch bei sensiblen Seniorenumzügen agieren wir mit großem Einfühlungsvermögen und unterstützen ältere Menschen mit Respekt und Sorgfalt.',
            'Dank unserer transparenten Preisgestaltung behalten Sie stets den Überblick über Ihre Umzugskosten. Wir helfen Ihnen dabei, verschiedene Angebote zu vergleichen und bieten faire Konditionen – ohne versteckte Gebühren. MUT Umzüge & Transport ist Ihr kompetenter Partner für einen entspannten Umzug in Eschborn und der Region.'
        ],
        '/assets/images/einzugsgebiete/eschborn/most-eschborn.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Persönliche Beratung und individuelle Umzugsplanung',
                'Fachgerechter Möbel- und Spezialtransport',
                'Erfahrene Teams mit professioneller Ausstattung',
                'Flexible Terminvergabe – auch kurzfristig möglich'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So läuft Ihr Umzug mit dem Umzugsservice Eschborn ab',
        [
            'Zu Beginn nehmen wir uns Zeit für eine umfassende Besichtigung und persönliche Beratung. Gemeinsam erstellen wir ein auf Sie abgestimmtes Konzept, das alle relevanten Aspekte berücksichtigt – vom Zeitplan über die Personalplanung bis zum passenden Verpackungsmaterial.',
            'Besonders bei gewerblichen Umzügen ist eine effiziente Planung entscheidend, um Betriebsunterbrechungen zu vermeiden. Auch bei einem Seniorenumzug stehen wir Ihnen empathisch zur Seite und achten darauf, dass der Übergang in ein neues Zuhause so angenehm wie möglich verläuft.',
            'Sobald alle Details geklärt sind, sorgen wir für den sicheren Transport – vom Einpacken bis zum Entladen am Zielort. Und das alles mit maximaler Sorgfalt und professionellem Equipment. Selbstverständlich unterstützen wir Sie beim Vergleich der Umzugspreise, um die für Sie passende Lösung zu finden.'
        ],
        '/assets/images/einzugsgebiete/eschborn/function-eschborn.png',
        'right',
        [
            'section_class' => 'europa-umzug-how-section',
            'wrapper_class' => 'europa-umzug-how-wrapper',
            'image_column_class' => 'europa-umzug-how-image-column',
            'text_column_class' => 'europa-umzug-how-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-how-text'
        ]
    ); ?>

    <!-- Perfect For Section -->
    <?= AlternatingSection::render(
        'Umzugsservice Eschborn – individuell für Privatpersonen und Unternehmen',
        [
            'Egal, ob Sie innerhalb Eschborns umziehen oder einen internationalen Firmenstandortwechsel planen – MUT Umzüge & Transport bietet passgenaue Lösungen.',
            'Privatkunden können sich auf einen reibungslosen Ablauf und individuelle Betreuung verlassen. Insbesondere bei einem Seniorenumzug legen wir großen Wert auf eine vertrauensvolle und rücksichtsvoll Herangehensweise.',
            'Für Unternehmen garantieren wir eine zügige Umsetzung und optimale Koordination, damit Sie schnell wieder arbeitsfähig sind. Dabei spielt es keine Rolle, ob es sich um ein kleines Büro oder einen großen Standort handelt – wir haben für jede Unternehmensgröße die passende Lösung.',
            'Transparenz bei den Kosten ist uns besonders wichtig: Sie können unsere Umzugspreise vergleichen und haben jederzeit die volle Kontrolle über Ihr Budget.'
        ],
        '/assets/images/einzugsgebiete/eschborn/box-eschborn.png',
        'left',
        [
            'section_class' => 'europa-umzug-perfect-section',
            'wrapper_class' => 'europa-umzug-perfect-wrapper',
            'image_column_class' => 'europa-umzug-perfect-image-column',
            'text_column_class' => 'europa-umzug-perfect-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-perfect-text'
        ]
    ); ?>




    <!-- Advantages Section - All 5 blocks -->
    <section class="advantages-section advantages-full-section">
        <div class="container" style="text-align: center;">
            <div style="max-width: 70%; margin: 0 auto;">

                <h2 class="">Ihre Vorteile mit dem Umzugsservice Eschborn von MUT Umzüge & Transport</h2>
                <br>
                <p>Unser Team steht für Qualität, Zuverlässigkeit und einen serviceorientierten Ablauf. Die wichtigsten Pluspunkte im Überblick:</p>
                <br>
            </div>
            <!-- First Row - 3 blocks -->
            <div class="process-steps">
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                    </div>
                    <h3 class="process-title">Individuelle Planung</h3>
                    <p class="process-description">Maßgeschneiderte Konzepte für jeden Bedarf</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/contact.svg'); ?>
                    </div>
                    <h3 class="process-title">Faire Preise</h3>
                    <p class="process-description">Klare Angebote ohne versteckte Zusatzkosten</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                    </div>
                    <h3 class="process-title">Rundum-Schutz</h3>
                    <p class="process-description">Inklusive Versicherung für Ihr Umzugsgut</p>
                </div>
            </div>

            <!-- Second Row - 2 blocks -->
            <div class="advantages-bottom-wrapper">
                <div class="advantages-bottom-margin">
                    <div class="advantages-bottom-card">
                        <div class="advantages-bottom-content">
                            <div class="advantages-bottom-icon-wrapper">
                                <div class="advantages-bottom-icon">
                                    <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                                </div>
                            </div>
                            <div class="advantages-bottom-text-wrapper">
                                <h3 class="advantages-bottom-title">Internationale Expertise</h3>
                                <p class="advantages-bottom-description">Auch bei internationalen Umzügen sind wir Ihr Ansprechpartner</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="advantages-bottom-margin">
                    <div class="advantages-bottom-card">
                        <div class="advantages-bottom-content">
                            <div class="advantages-bottom-icon-wrapper">
                                <div class="advantages-bottom-icon">
                                    <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                                </div>
                            </div>
                            <div class="advantages-bottom-text-wrapper">
                                <h3 class="advantages-bottom-title">Steuerfreier Umzug</h3>
                                <p class="advantages-bottom-description">Für NATO- und US-Militärangehörige durch VAT Forms</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Button at the bottom -->
            <div class="process-cta">
                <?= Button::render('Angebot anfragen', '/kontakt/', 'primary'); ?>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <?= Reviews::render(
        '',
        null,
        [
            [
                'text' => 'Absolut zuverlässig und professionell! Mein Umzug war stressfrei und perfekt organisiert. Das Team war pünktlich, freundlich und effizient. Ich bin begeistert von diesem Service!',
                'author' => 'Urbs',
            ],
            [
                'text' => 'Hervorragender Service von Anfang bis Ende! Alle meine Möbel wurden sicher und ohne Schäden transportiert. Die Mitarbeiter waren äußerst hilfsbereit und kompetent. Ich empfehle MUT Umzüge jedem weiter!',
                'author' => 'Fam. Adams'
            ],
            [
                'text' => 'Von der Planung bis zur Umsetzung einfach perfekt! Das Team war stets pünktlich und sorgfältig im Umgang mit meinen Sachen. Ich hatte keinen Grund zur Sorge.',
                'author' => 'Inka'
            ]
        ],
        [
            'background_color' => '#f2f5f7',
            'section_style' => 'padding-top: 0;'
        ]
    );
    ?>

    <!-- FAQ Section -->
    <?= FAQ::render(
        'FAQ zum Umzugsservice Eschborn von MUT Umzüge & Transport',
        null,
        null,
        [
            'section_class' => 'faq-section',
            'use_einzugsgebiete_template' => true,
            'einzugsgebiete_location' => 'Eschborn'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt den Umzug in Eschborn mit MUT Umzüge & Transport planen',
        [
            'Sparen Sie Zeit, Nerven und unnötige Kosten – mit einem Umzugspartner, der weiß, worauf es ankommt. <strong>Der Umzugsservice Eschborn von MUT Umzüge & Transport</strong> bietet Ihnen alles aus einer Hand. Lassen Sie sich unverbindlich beraten, vergleichen Sie Umzugspreise und sichern Sie sich Ihr persönliches Angebot.',
            'Kontaktieren Sie uns noch heute – wir kümmern uns um Ihren Umzug, als wäre es unser eigener!'
        ],
        [
            'text' => 'JETZT RÜCKRUF ANFORDERN',
            'href' => '/kontakt/',
            'color' => 'primary'
        ],
        [
            'section_class' => 'final-cta-section',
            'background_color' => '#f2f5f7'
        ]
    );
    ?>
</main>

<?php
require_once $rootDir . '/Layout/footer.php';
?>

