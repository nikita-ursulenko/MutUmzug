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
        'Umzugsservice Mörfelden-Waldorf – Professionelle Unterstützung für Ihren Umzug',
        'Unser Umzugsservice in Mörfelden-Waldorf steht Ihnen sowohl für private als auch gewerbliche Umzüge zur Seite. Ob Sie eine umfassende Umzugsplanung benötigen, einen Seniorenumzug organisieren oder die Preise verschiedener Umzugsanbieter vergleichen möchten – <strong>MUT Umzüge & Transport</strong> aus Wiesbaden ist Ihr zuverlässiger Partner für einen reibungslosen Ablauf.',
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
        'Ihr Umzugsservice in Mörfelden-Waldorf im Überblick',
        [
            'Bei <strong>MUT Umzüge & Transport</strong> erhalten Sie einen Umzugsservice, der genau auf Ihre individuellen Bedürfnisse abgestimmt ist. Vom ersten Gespräch bis zur Ankunft am neuen Standort begleiten wir Sie mit Erfahrung, Engagement und professioneller Planung.',
            'Ganz gleich, ob Sie als Privatperson den Wohnort wechseln oder als Unternehmen in neue Geschäftsräume umziehen – wir übernehmen alle organisatorischen und praktischen Aufgaben rund um Ihren Umzug. Mit besonderer Sorgfalt unterstützen wir auch Seniorinnen und Senioren beim Wohnungswechsel, um diesen so angenehm wie möglich zu gestalten.',
            'Zudem helfen wir Ihnen dabei, Umzugskosten transparent zu vergleichen, sodass Sie Ihre Entscheidung fundiert und kostenbewusst treffen können. Mit unserem Umzugsservice in Mörfelden-Waldorf stellen wir sicher, dass Ihr Umzug effizient, planbar und stressfrei abläuft.'
        ],
        '/assets/images/einzugsgebiete/morfelden-waldorf/most-morfelden-waldorf.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Maßgeschneiderte Umzugslösungen – lokal oder international',
                'Sicherer Transport für empfindliche und sperrige Gegenstände',
                'Kurzfristige Termine und flexible Umsetzung möglich',
                'Fachkundige Umzugshelfer mit langjähriger Erfahrung'
            ],
            'list_class' => 'europa-umzug-features-list',
            'allow_html' => true
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So begleiten wir Ihren Umzug in Mörfelden-Waldorf',
        [
            'Unsere Umzugsplanung beginnt mit einer ausführlichen Beratung. Wir nehmen uns Zeit für Ihre Anliegen, um ein passgenaues Konzept für Ihren Umzug zu entwickeln – inklusive Zeitplan, Transportvolumen, Verpackungsmaterial und Personalbedarf.',
            'Bei Firmenumzügen achten wir darauf, den Betriebsablauf so wenig wie möglich zu stören. Sollte es sich um einen Seniorenumzug handeln, legen wir besonderen Wert auf einfühlsame Betreuung und ein strukturiertes Vorgehen.',
            'Nach der Planung folgt die sorgfältige Umsetzung: Unsere Umzugsteams verpacken Ihre Möbel und Gegenstände fachgerecht, übernehmen den sicheren Transport und kümmern sich um die ordnungsgemäße Übergabe am neuen Wohn- oder Unternehmenssitz.',
            'Wir bieten Ihnen zudem die Möglichkeit, unterschiedliche Umzugspreise gegenüberzustellen, damit Sie die volle Kostenkontrolle behalten und das passende Angebot auswählen können.'
        ],
        '/assets/images/einzugsgebiete/morfelden-waldorf/function-morfelden-waldorf.png',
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
        'Individuelle Lösungen für Privat- und Geschäftskunden in Mörfelden-Waldorf',
        [
            'Unsere Leistungen richten sich gleichermaßen an Privatpersonen und Unternehmen. Wenn Sie als Familie oder Einzelperson einen neuen Lebensabschnitt beginnen, begleiten wir Sie bei jedem Schritt mit Engagement und Know-how. Auch beim Umzug älterer Menschen bieten wir eine besonders rücksichtvolle und strukturierte Unterstützung.',
            'Für Firmenkunden gestalten wir Umzüge so effizient wie möglich, um Ausfallzeiten zu minimieren. Dank präziser Ablaufplanung stellen wir sicher, dass Ihre Geschäftstätigkeit zeitnah am neuen Standort fortgesetzt werden kann.',
            'Zusätzlich ermöglichen wir Ihnen einen einfachen Vergleich der Umzugskosten – damit Sie transparent und wirtschaftlich planen können. Unser Umzugsservice in Mörfelden-Waldorf passt sich flexibel an Ihre Anforderungen an – unabhängig vom Umfang Ihres Umzugs.'
        ],
        '/assets/images/einzugsgebiete/morfelden-waldorf/box-morfelden-waldorf.png',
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
        'Die wichtigsten Vorteile unseres Umzugsservice Mörfelden-Waldorf',
        'Mit MUT Umzüge & Transport profitieren Sie von zahlreichen Vorteilen',
        [
            [
                'title' => 'Strukturierte Umzugsplanung',
                'description' => 'Wir analysieren Ihre Anforderungen im Vorfeld und entwickeln eine individuelle Strategie.'
            ],
            [
                'title' => 'Faire Preistransparenz',
                'description' => 'Durch die Möglichkeit zum Preisvergleich behalten Sie stets den Überblick über Ihre Kosten.'
            ],
            [
                'title' => 'Erfahrene Umzugshelfer',
                'description' => 'Unser Team besteht aus geschultem Fachpersonal, das Ihren Umzug effizient und sicher abwickelt.'
            ],
            [
                'title' => 'Komplettservice',
                'description' => 'Von der Verpackung bis zur Montage – alles aus einer Hand.'
            ]
        ]
    ); ?>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Unsere Leistungen – Ihre Sicherheit',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Transportschutz garantiert',
                'text' => 'Ihre Möbel und persönlichen Gegenstände werden mit größter Sorgfalt behandelt – und sind während des Transports selbstverständlich versichert.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Steuerfreier Umzug für NATO- und US-Angehörige',
                'text' => 'Dank VAT-Formularen ermöglichen wir steuerfreie Umzüge für internationale Kunden, insbesondere für NATO- und US-Soldaten.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Versicherte Leistungen inklusive',
                'text' => 'Sie genießen umfassenden Versicherungsschutz während des gesamten Umzugs – für maximale Sicherheit.'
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
        'Jetzt den Umzug mit MUT Umzüge & Transport planen',
        [
            'Verlassen Sie sich auf den Umzugsservice Mörfelden-Waldorf von <strong>MUT Umzüge & Transport</strong>, wenn Sie einen Partner suchen, der Ihren Umzug sorgfältig, flexibel und professionell durchführt. Ob privat oder geschäftlich – wir bieten Ihnen individuell abgestimmte Lösungen zu fairen Preisen.',
            'Starten Sie noch heute Ihre unverbindliche Anfrage und lassen Sie uns gemeinsam den Grundstein für einen stressfreien Umzug legen. Unser Team berät Sie gern – persönlich, kompetent und engagiert.',
            '<strong>Jetzt kostenloses Angebot anfordern und mit dem Umzug loslegen!</strong>'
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

