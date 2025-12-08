<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSectionWhite.php';
require_once $rootDir . '/components/AlternatingSection.php';
require_once $rootDir . '/components/Advantages.php';
require_once $rootDir . '/components/AdvantagesCards.php';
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
        'Umzugsservice Trebur – Zuverlässige Umzugshilfe für Privat und Gewerbe',
        'Wenn Sie einen Umzug in Trebur planen, ist MUT Umzüge & Transport aus Wiesbaden Ihr idealer Ansprechpartner. Unser Umzugsservice für Trebur bietet Ihnen passgenaue Lösungen – ob für Familien, Senioren oder Unternehmen. Von der strukturierten Planung bis zum sicheren Transport stehen wir Ihnen kompetent zur Seite.',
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
        'Ihr Partner für Umzüge in Trebur – flexibel, professionell, fair',
        [
            'Unser Umzugsservice in Trebur richtet sich an Privatpersonen und Firmen gleichermaßen. Ganz gleich, ob ein kleiner Wohnungswechsel oder ein umfassender Standortwechsel ansteht – unser erfahrenes Team übernimmt die Organisation und Durchführung Ihres Umzugs mit maximaler Sorgfalt. Für Firmen bieten wir zeitsparende Konzepte, damit Ihre Arbeitsabläufe möglichst wenig gestört werden. Bei einem Seniorenumzug legen wir besonderen Wert auf persönliche Betreuung und einfühlsames Vorgehen.',
            'Ein weiterer Vorteil: Wir unterstützen Sie beim Vergleichen von Umzugspreisen und helfen Ihnen dabei, transparent und kostenbewusst zu planen. So bleibt Ihr Umzug in Trebur nicht nur stressfrei, sondern auch kalkulierbar.',
            '<p><strong>Unser Service für Trebur im Überblick:</strong></p>',
            '<ul class="europa-umzug-features-list">',
            '<li><strong>Individuelle Umzugskonzepte</strong> – lokal, national oder international</li>',
            '<li><strong>Schutzgerechter Transport</strong> empfindlicher Gegenstände</li>',
            '<li><strong>Schnelle Umsetzung</strong> durch erfahrene Umzugshelfer</li>',
            '<li><strong>Flexible Terminvergabe</strong> – auch kurzfristig</li>',
            '</ul>'
        ],
        '/assets/images/einzugsgebiete/trebur/hero-trebur.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'allow_html' => true
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So läuft Ihr Umzug mit dem Umzugsservice Trebur ab',
        [
            'Ein strukturierter Ablauf beginnt bei uns mit einer gründlichen Planung: In einem persönlichen Gespräch erfassen wir Ihre Wünsche, legen den zeitlichen Rahmen fest und bestimmen die optimale Anzahl an Helfern sowie Verpackungsmaterialien. So garantieren wir eine effiziente Umsetzung Ihres Umzugs in Trebur.',
            'Firmenumzüge realisieren wir so, dass Ihre Betriebsunterbrechung auf ein Minimum reduziert wird. Beim Seniorenumzug gehen wir besonders behutsam vor – mit Rücksicht, Geduld und professioneller Unterstützung.',
            'Wenn alle Details geklärt sind, startet unser Team mit dem Verpacken und Transportieren Ihres Eigentums. Natürlich geschieht alles fachgerecht und sicher. Zusätzlich bieten wir Ihnen die Möglichkeit, Preise zu vergleichen – für maximale Transparenz bei den Umzugskosten.'
        ],
        '/assets/images/einzugsgebiete/trebur/function-trebur.png',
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
        'Umzugsservice Trebur – passgenau für Privatkunden und Unternehmen',
        [
            'Ob Einfamilienhaus oder Bürokomplex – wir stellen sicher, dass Ihr Umzug optimal geplant und durchgeführt wird. Für Privathaushalte bieten wir sorgsame Betreuung und praktische Unterstützung – insbesondere bei Seniorenumzügen. Unsere Mitarbeiter nehmen sich Zeit für Ihre Anliegen und handeln stets mit Rücksicht und Engagement.',
            'Auch Unternehmen sind bei MUT Umzüge & Transport in besten Händen. Wir minimieren Ausfallzeiten durch präzise Zeitplanung und garantieren einen strukturierten Ablauf beim Standortwechsel. Klare Preisstrukturen helfen Ihnen, fundierte Entscheidungen zu treffen.'
        ],
        '/assets/images/einzugsgebiete/trebur/box-trebur.png',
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

    <!-- Benefits Section -->
    <?php
    ob_start();
    ?>
    <section class="europa-umzug-perfect-section">
        <div class="container">
            <div class="europa-umzug-perfect-wrapper">
                <div class="europa-umzug-perfect-image-column">
                    <?= Image::render('/assets/images/einzugsgebiete/trebur/benefits-trebur.png'); ?>
                </div>
                <div class="europa-umzug-perfect-text-column">
                    <h2 class="europa-umzug-section-title">Darum lohnt sich der Umzugsservice Trebur von MUT Umzüge & Transport</h2>
                    <div class="europa-umzug-perfect-text">
                        <p>Mit unserem Umzugsservice für Trebur profitieren Sie von einem starken Partner, der Planungssicherheit, Kostentransparenz und umfassende Erfahrung vereint. Durch unsere strukturierte Herangehensweise wird Ihr Umzug nicht nur effizient, sondern auch stressfrei.</p>
                        <p>Wir garantieren faire Preise, die Sie vorab mit uns abstimmen können – ganz ohne versteckte Kosten. Vertrauen Sie auf unsere qualifizierten Mitarbeiter, die mit Sorgfalt und Kompetenz dafür sorgen, dass Ihr Besitz sicher ans Ziel kommt.</p>
                        <p><strong>Unsere Leistungen auf einen Blick:</strong></p>
                        <ul class="europa-umzug-features-list">
                            <li><strong>Fachgerechter Möbeltransport</strong> – schnell und sicher</li>
                            <li><strong>Versicherung inklusive</strong> – Ihre Werte sind geschützt</li>
                            <li><strong>Steuerfrei umziehen</strong> – Vorteile für US- und NATO-Militärpersonal mit VAT-Formularen</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    echo ob_get_clean();
    ?>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Ihre Vorteile im Überblick',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Transportsicherheit auf höchstem Niveau',
                'text' => 'Unser Team behandelt Ihre Möbelstücke mit größter Sorgfalt – für einen sicheren und unversehrten Transport.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherte Leistungen inklusive',
                'text' => 'Sie genießen umfassenden Versicherungsschutz während des gesamten Umzugs – für maximale Sicherheit.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfreie Umzüge für US- und NATO-Angehörige',
                'text' => 'Dank unserer Erfahrung mit VAT-Formularen bieten wir steuerfreie Umzüge für internationale Kunden.'
            ]
        ],
        [
            'text' => 'Angebot anfragen',
            'href' => '/kontakt/',
            'color' => 'primary'
        ]
    ); ?>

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
        'FAQ zum Umzugsservice Trebur von MUT Umzüge & Transport',
        null,
        null,
        [
            'section_class' => 'faq-section',
            'use_einzugsgebiete_template' => true,
            'einzugsgebiete_location' => 'Trebur'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Umzug in Trebur planen mit MUT Umzüge & Transport',
        [
            'Ob Gewerbeumzug, Familienumzug oder Seniorenbetreuung – mit MUT Umzüge & Transport verläuft Ihr Umzug in Trebur professionell, planbar und stressfrei. Lassen Sie uns gemeinsam Ihre Wünsche besprechen und ein individuelles Angebot erstellen.',
            '<strong>Jetzt unverbindlich anfragen und sorgenfrei umziehen!</strong>'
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

