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
        'Umzugsservice Flörsheim – Ihr zuverlässiger Partner für sorgenfreie Umzüge',
        'Sie planen einen Umzug in Flörsheim oder Umgebung? Mit dem <strong>Umzugsservice Flörsheim</strong> von <strong>MUT Umzüge & Transport</strong> sind Sie bestens beraten – ob privat oder gewerblich. Wir bieten Ihnen individuelle Lösungen für jeden Umzugswunsch – professionell, flexibel und zum fairen Preis.',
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
        'Rundum-Service für Ihren Umzug in Flörsheim',
        [
            'Mit unserem erfahrenen Team begleiten wir Sie durch alle Phasen Ihres Umzugs: von der ersten Planung über die Organisation bis hin zum sicheren Transport Ihres Inventars. Dabei spielt es keine Rolle, ob Sie als Privatperson, Unternehmen oder Senior umziehen – wir passen unseren Service an Ihre Anforderungen an.',
            'Auch bei Seniorenumzügen stehen wir Ihnen mit viel Einfühlungsvermögen und Geduld zur Seite. Für Gewerbekunden entwickeln wir maßgeschneiderte Konzepte, damit Ihr Geschäftsbetrieb möglichst unterbrechungsfrei weiterlaufen kann.',
            'Ein besonderes Plus: Wir helfen Ihnen dabei, Umzugskosten transparent zu vergleichen, damit Sie von Anfang an Klarheit über Ihre Investition haben – ganz ohne versteckte Gebühren.'
        ],
        '/assets/images/einzugsgebiete/florsheim/most-florsheim.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Umzugslösungen – für Privatpersonen, Senioren, Firmen und internationale Umzüge',
                'Sicherer Transport von Möbeln, Technik, Akten & sensiblen Gegenständen',
                'Flexibilität & kurzfristige Einsatzbereitschaft, auch bei speziellen Anforderungen',
                'Kompetente Beratung & professionelle Durchführung durch erfahrene Umzugshelfer'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So läuft Ihr Umzug mit MUT Umzüge & Transport in Flörsheim ab',
        [
            'Bereits bei der ersten Kontaktaufnahme nehmen wir uns Zeit für Ihre Wünsche. Gemeinsam erstellen wir einen Umzugsplan, der exakt auf Ihren Zeitrahmen, das Umzugsvolumen und den Materialbedarf abgestimmt ist.',
            'Ob <strong>Firmenumzug</strong>, bei dem Termintreue und Effizienz entscheidend sind, oder ein <strong>einfühlsamer Seniorenumzug</strong> – unser Team arbeitet zuverlässig und mit höchstem Respekt gegenüber Ihren persönlichen Anliegen.',
            'Am Umzugstag kümmern wir uns um den kompletten Ablauf: sorgfältiges Verpacken, sicherer Transport, pünktliche Ankunft. Durch die Möglichkeit, <strong>Umzugspreise im Vorfeld zu vergleichen</strong>, haben Sie Ihre Kosten stets im Blick.'
        ],
        '/assets/images/einzugsgebiete/florsheim/function-florsheim.png',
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
        'Für Privat- und Gewerbeumzüge in Flörsheim optimal aufgestellt',
        [
            'Unsere Umzugsservices sind speziell darauf ausgelegt, <strong>den Bedürfnissen von privaten Haushalten und Unternehmen in Flörsheim gerecht zu werden</strong>. Ob Sie eine kleine Wohnung oder ein ganzes Bürogebäude umziehen möchten – wir finden die passende Lösung.',
            'Für Senioren übernehmen wir auf Wunsch auch Zusatzleistungen wie das Ein- und Auspacken sowie das Möbelstellen am neuen Wohnort – mit größter Sorgfalt und Rücksichtnahme.',
            'Gewerbekunden profitieren von strukturierter Planung und einer <strong>reibungslosen Umsetzung</strong>, damit Ihr Team schnell am neuen Standort arbeitsfähig ist.'
        ],
        '/assets/images/einzugsgebiete/florsheim/box-florsheim.png',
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
        <div class="container">
            <h2 class="advantages-title">Ihre Vorteile mit dem Umzugsservice Flörsheim</h2>
            
            <!-- First Row - 3 blocks -->
            <div class="process-steps">
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                    </div>
                    <h3 class="process-title">Detaillierte Umzugsplanung</h3>
                    <p class="process-description">exakt zugeschnitten auf Ihre Bedürfnisse</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/contact.svg'); ?>
                    </div>
                    <h3 class="process-title">Faire und transparente Preise</h3>
                    <p class="process-description">keine versteckten Kosten</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                    </div>
                    <h3 class="process-title">Zuverlässiges</h3>
                    <p class="process-description">Team mit langjähriger Erfahrung</p>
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
                                <h3 class="advantages-bottom-title">Sicherer Transport</h3>
                                <p class="advantages-bottom-description">inklusive Verpackungsmaterial und Versicherung</p>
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
                                <h3 class="advantages-bottom-title">VAT-Form-Unterstützung für US- und NATO-Angehörige –</h3>
                                <p class="advantages-bottom-description">steuerfrei umziehen</p>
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
        'Jetzt kostenloses Angebot für Ihren Umzug in Flörsheim anfordern!',
        [
            'Nutzen Sie den umfassenden Umzugsservice Flörsheim von MUT Umzüge & Transport, um Ihren Umzug professionell und entspannt zu gestalten. Wir begleiten Sie bei jedem Schritt – ob bei einem Privatumzug, einem Seniorenumzug oder einem Gewerbeumzug.',
            'Jetzt unverbindlich Kontakt aufnehmen • Persönliches Angebot erhalten • Sorgenfrei umziehen – mit MUT Umzüge & Transport'
        ],
        [
            'text' => 'Jetzt Rückruf anfordern',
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

