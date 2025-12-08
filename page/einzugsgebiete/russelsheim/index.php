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
        'Umzugsservice Rüsselsheim – Ihre Experten für stressfreie Umzüge',
        'Sie planen einen Umzug in Rüsselsheim oder Umgebung? MUT Umzüge & Transport aus Wiesbaden ist Ihr erfahrener Partner für individuelle Umzugslösungen – ob privat oder gewerblich. Von der detaillierten Planung bis zur sicheren Durchführung kümmern wir uns um jedes Detail und begleiten Sie zuverlässig durch den gesamten Prozess.',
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
        'Professioneller Umzugsservice in Rüsselsheim – für Privatpersonen und Firmenkunden',
        [
            'Unser Umzugsservice für Rüsselsheim richtet sich sowohl an Privatkunden als auch an Unternehmen, die auf einen reibungslosen Ablauf setzen. Wir stehen Ihnen mit einem eingespielten Team und umfassender Erfahrung zur Seite – ganz gleich, ob es um einen klassischen Wohnungswechsel, einen Seniorenumzug oder eine komplexe Firmenverlagerung geht.',
            'Bei MUT Umzüge & Transport legen wir großen Wert darauf, Ihre Anforderungen individuell zu berücksichtigen. Besonders bei sensiblen Umzugsprojekten, wie dem Umzug älterer Menschen, agieren wir mit größtem Respekt und Einfühlungsvermögen. Auch Unternehmen profitieren von unserem strukturierten Vorgehen, das Betriebsunterbrechungen minimiert und eine zügige Wiederaufnahme der Geschäftstätigkeit am neuen Standort sicherstellt.',
            'Wir bieten Ihnen zusätzlich die Möglichkeit, Umzugskosten transparent zu vergleichen – damit Sie jederzeit den Überblick behalten und keine unerwarteten Ausgaben auf Sie zukommen.'
        ],
        '/assets/images/einzugsgebiete/russelsheim/most-russelsheim.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'Leistungsstarke Umzugslösungen für Rüsselsheim und darüber hinaus',
        [
            'Der Umzugsservice Rüsselsheim von MUT Umzüge & Transport umfasst alle Schritte eines gut organisierten Umzugs. Angefangen bei der Bedarfsermittlung und Umzugsplanung über das Verpacken und den sicheren Transport bis hin zur Übergabe am neuen Standort – wir übernehmen die Arbeit, damit Sie sich entspannen können.',
            'Für gewerbliche Umzüge entwickeln wir abgestimmte Zeitpläne, die auf Ihre Geschäftsprozesse Rücksicht nehmen. So gewährleisten wir, dass Ihre Firma ohne große Unterbrechungen in die neuen Räumlichkeiten umzieht. Bei Seniorenumzügen gehen wir besonders behutsam vor und unterstützen auch bei der Vorbereitung und Organisation rund um den Umzug.'
        ],
        '/assets/images/einzugsgebiete/russelsheim/function-russelsheim.png',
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
    <?php
    // Специальная секция со списком между параграфами
    ob_start();
    ?>
    <section class="europa-umzug-perfect-section">
        <div class="container">
            <div class="europa-umzug-perfect-wrapper">
                <div class="europa-umzug-perfect-image-column">
                    <?= Image::render('/assets/images/einzugsgebiete/russelsheim/box-russelsheim.png'); ?>
                </div>
                <div class="europa-umzug-perfect-text-column">
                    <h2 class="europa-umzug-section-title">Was MUT Umzüge & Transport in Rüsselsheim auszeichnet</h2>
                    <div class="europa-umzug-perfect-text">
                        <p>Unsere Kunden aus Rüsselsheim und Umgebung schätzen vor allem die persönliche Betreuung, den professionellen Umgang mit ihrem Eigentum und die faire Preisgestaltung. Wir setzen auf:</p>
                        <ul class="europa-umzug-features-list">
                            <li><strong>Individuelle Lösungen für jeden Umzug</strong> – innerhalb Deutschlands und darüber hinaus</li>
                            <li><strong>Sicherer Transport empfindlicher Möbel und Gegenstände</strong></li>
                            <li><strong>Flexibilität bei kurzfristigen Umzugsanfragen</strong></li>
                            <li><strong>Kompetente Umzugshelfer mit jahrelanger Erfahrung</strong></li>
                        </ul>
                        <p>Darüber hinaus sorgen wir für Kostentransparenz durch Vergleichsmöglichkeiten bei den Umzugspreisen – damit Sie genau wissen, was auf Sie zukommt.</p>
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
        ],
        [
            'section_class' => 'advantages-section',
            'background_color' => '#f2f5f7'
        ]
    );
    ?>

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
        'Jetzt den Umzug in Rüsselsheim professionell planen',
        [
            'Sparen Sie Zeit, Nerven und unnötige Kosten – mit MUT Umzüge & Transport an Ihrer Seite. Egal ob Privatumzug, Seniorenumzug oder Unternehmensverlagerung: Wir erstellen ein individuelles Angebot, das genau auf Ihre Anforderungen in Rüsselsheim zugeschnitten ist.',
            'Zögern Sie nicht! Nehmen Sie noch heute Kontakt zu uns auf und lassen Sie uns gemeinsam Ihren Umzug planen – schnell, effizient und sorgenfrei.',
            '<strong>Fordern Sie jetzt Ihr persönliches Umzugsangebot an – wir freuen uns auf Ihre Anfrage!</strong>'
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

