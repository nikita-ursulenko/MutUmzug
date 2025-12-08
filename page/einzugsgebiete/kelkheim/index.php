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
        'Umzugsservice Kelkheim – Ihr zuverlässiger Partner für Umzüge in Kelkheim und Umgebung',
        'Sie planen einen Umzug in Kelkheim? <strong>MUT Umzüge & Transport</strong> aus Wiesbaden bietet Ihnen maßgeschneiderte Unterstützung – sowohl für private als auch gewerbliche Umzüge. Ganz gleich, ob es um den Umzug im Alter, eine durchdachte Umzugsplanung oder den Vergleich von Umzugspreisen geht – bei uns sind Sie in besten Händen.',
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
        'Alles rund um den Umzugsservice Kelkheim',
        [
            'Unser Umzugsservice in Kelkheim umfasst sämtliche Leistungen, die für einen reibungslosen Wohn- oder Standortwechsel notwendig sind. Privatpersonen und Unternehmen profitieren gleichermaßen von unserem umfassenden Know-how. Von der ersten Planung bis zur letzten Kiste übernehmen wir alle Aufgaben rund um Ihren Umzug.',
            'Für Firmen stellen wir individuelle Konzepte bereit, die speziell auf betriebliche Anforderungen zugeschnitten sind – so bleiben Ihre Arbeitsabläufe möglichst ungestört. Senioren unterstützen wir mit besonderer Rücksicht und Einfühlungsvermögen. Faire Preise, transparente Abläufe und eine persönliche Beratung sind für uns selbstverständlich.',
            'Auch beim Vergleich der Umzugskosten stehen wir Ihnen beratend zur Seite, damit Sie stets den Überblick behalten und keine unerwarteten Ausgaben fürchten müssen. Mit dem professionellen Umzugsservice Kelkheim von MUT Umzüge & Transport gelingt Ihr Umzug stressfrei und sicher – nicht nur in Kelkheim, sondern auch in der gesamten Region.'
        ],
        '/assets/images/einzugsgebiete/kelkheim/most-kelkheim.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Konzepte für private und geschäftliche Umzüge – regional und international',
                'Fachgerechter Transport empfindlicher Möbelstücke und Technik',
                'Kompetente und freundliche Umzugshelfer mit langjähriger Erfahrung',
                'Flexible Umsetzung auch bei kurzfristigen Terminen und Sonderwünschen'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So läuft Ihr Umzug mit dem Umzugsservice Kelkheim ab',
        [
            'Ein strukturierter Ablauf beginnt bei uns mit einer gründlichen Planung: In einem persönlichen Gespräch erfassen wir Ihre Wünsche, legen den zeitlichen Rahmen fest und bestimmen die optimale Anzahl an Helfern sowie Verpackungsmaterialien. So garantieren wir eine effiziente Umsetzung Ihres Umzugs in Kelkheim.',
            'Firmenumzüge realisieren wir so, dass Ihre Betriebsunterbrechung auf ein Minimum reduziert wird. Beim Seniorenumzug gehen wir besonders behutsam vor – mit Rücksicht, Geduld und professioneller Unterstützung.',
            'Wenn alle Details geklärt sind, startet unser Team mit dem Verpacken und Transportieren Ihres Eigentums. Natürlich geschieht alles fachgerecht und sicher. Zusätzlich bieten wir Ihnen die Möglichkeit, Preise zu vergleichen – für maximale Transparenz bei den Umzugskosten.'
        ],
        '/assets/images/einzugsgebiete/kelkheim/function-kelkheim.png',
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
        'Umzugsservice Kelkheim – Für Privatpersonen und Unternehmen individuell angepasst',
        [
            'Ob ein neuer Lebensabschnitt in einer anderen Wohnung oder die Verlegung eines Firmensitzes: Unser Umzugsservice in Kelkheim ist genau auf Ihre Bedürfnisse zugeschnitten. Bei privaten Umzügen sorgen wir für einen reibungslosen Ablauf – besonders beim Seniorenumzug legen wir Wert auf Sensibilität und Zuverlässigkeit.',
            'Für Unternehmen bedeutet unser Service: planbar, schnell, effizient. Wir sorgen dafür, dass Büros und Geschäftsflächen pünktlich bezugsbereit sind und die Arbeitsfähigkeit Ihres Teams schnell wiederhergestellt ist. Jeder Schritt wird professionell koordiniert – von der Vorbereitung bis zur Übergabe.',
            'Gerne unterstützen wir Sie auch beim Preisvergleich und helfen Ihnen dabei, die wirtschaftlich beste Lösung für Ihren Umzug zu finden.'
        ],
        '/assets/images/einzugsgebiete/kelkheim/box-kelkheim.png',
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

    <!-- Advantages Cards Section -->
    <?= AdvantagesCards::render(
        'Ihre Vorteile mit MUT Umzüge & Transport in Kelkheim',
        'Ein Umzug mit MUT Umzüge & Transport bringt Ihnen zahlreiche Vorteile:',
        [
            [
                'title' => 'Detaillierte Planung',
                'description' => 'Jeder Umzug wird auf Ihre Situation abgestimmt'
            ],
            [
                'title' => 'Kostenkontrolle',
                'description' => 'Transparente Preisstruktur und Möglichkeit zum Preisvergleich'
            ],
            [
                'title' => 'Kompetentes Team',
                'description' => 'Professionelle Hilfe vom Verpacken bis zur Ankunft'
            ],
            [
                'title' => 'Rundum-Service',
                'description' => 'Alles aus einer Hand – für Ihren sorgenfreien Umzug'
            ]
        ]
    ); ?>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Das bieten wir zusätzlich',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Sicherer Transport',
                'text' => 'Wir garantieren, dass Ihre Möbel unversehrt am Zielort ankommen – mit Sorgfalt und Expertise.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Im unwahrscheinlichen Fall eines Schadens sind Ihre Gegenstände versichert – ganz ohne Aufpreis.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfreie Umzüge',
                'text' => 'NATO- und US-Militärangehörige profitieren von steuerfreien Umzügen durch VAT-Formularregelungen.'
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
        'Jetzt den Umzug in Kelkheim mit MUT Umzüge & Transport planen!',
        [
            'Lassen Sie Ihren Umzug in Kelkheim professionell begleiten! Ob Sie als Privatperson oder Unternehmer umziehen – MUT Umzüge & Transport ist Ihr Partner für effiziente und stressfreie Umzüge. Seniorenumzug, Firmenumzug oder individuelle Planung – wir stehen Ihnen mit Erfahrung und Engagement zur Seite.',
            'Vereinbaren Sie jetzt einen Termin zur Beratung und lassen Sie sich ein unverbindliches Angebot erstellen. Unser Team freut sich darauf, Sie bei Ihrem Umzug in Kelkheim zu unterstützen – schnell, flexibel und persönlich.',
            '<strong>Starten Sie jetzt – mit MUT Umzüge & Transport an Ihrer Seite!</strong>'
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

