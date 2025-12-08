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
        'Umzugsservice Ginsheim-Gustavsburg – Ihr verlässlicher Partner vor Ort',
        'Sie planen einen Umzug innerhalb von Ginsheim-Gustavsburg oder in die Umgebung? Ob privat oder geschäftlich – mit dem <strong>Umzugsservice Ginsheim-Gustavsburg</strong> von <strong>MUT Umzüge & Transport</strong> sind Sie bestens beraten. Von der ersten Planung über das sichere Verpacken bis hin zum pünktlichen Transport Ihrer Möbel begleiten wir Sie zuverlässig und professionell. Auch für Seniorenumzüge oder spezielle Anforderungen finden wir individuelle Lösungen – stets fair kalkuliert und persönlich betreut.',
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
        'Rundum-Service für Ihren Umzug in Ginsheim-Gustavsburg',
        [
            'Unser Umzugsservice in Ginsheim-Gustavsburg steht Ihnen mit umfassender Betreuung zur Seite. Egal, ob Sie als Familie umziehen, als Senior Unterstützung benötigen oder Ihr Unternehmen einen Standortwechsel plant – wir entwickeln passgenaue Konzepte für jede Situation. Unser Ziel: ein entspannter, strukturierter und sicherer Umzug.',
            'Für Geschäftskunden bieten wir professionelle Unterstützung bei Büroumzügen oder Standortverlagerungen – mit möglichst minimalen Ausfallzeiten. Privatkunden profitieren von unserem persönlichen Engagement, das besonders bei sensiblen Umzügen wie einem Seniorenumzug geschätzt wird.',
            'Zudem unterstützen wir Sie dabei, <strong>die Umzugskosten transparent zu vergleichen</strong>, damit Sie Ihre Entscheidung auf einer soliden Grundlage treffen können – ganz ohne versteckte Kosten.'
        ],
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/most-ginsheim-gustavsburg.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Umzugskonzepte – regional & europaweit',
                'Transportsicherheit für Möbel, Technik & empfindliches Inventar',
                'Eingespieltes Team mit Erfahrung und Fachkenntnis',
                'Flexibilität bei kurzfristigen Terminen oder Sonderwünschen'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'Der Ablauf Ihres Umzugs – Schritt für Schritt geplant',
        [
            'Ein Umzug kann schnell stressig werden – muss er aber nicht. Mit dem Umzugsservice Ginsheim-Gustavsburg von <strong>MUT Umzüge & Transport</strong> gestalten wir den Prozess effizient und kundenorientiert. Am Anfang steht eine sorgfältige Planung, die alle wesentlichen Faktoren berücksichtigt: Termin, Umfang, Materialbedarf und Transportanforderungen.',
            'Je nach Bedarf stellen wir erfahrene Umzugshelfer, geeignete Fahrzeuge und Verpackungsmaterial bereit. Besonders bei gewerblichen Umzügen legen wir Wert auf reibungslose Abläufe, damit Ihr Unternehmen schnell wieder einsatzbereit ist. Bei Seniorenumzügen handeln wir mit viel Geduld und Respekt – stets mit dem Fokus auf Komfort und Vertrauen.',
            'Nach der Planung folgt die fachgerechte Durchführung: Verpackung, Transport, Entladung – alles aus einer Hand. Dabei behalten Sie die Kosten im Blick, denn wir bieten Ihnen die Möglichkeit, <strong>Umzugspreise vorab zu vergleichen</strong>.'
        ],
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/function-ginsheim-gustavsburg.png',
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
        'Ginsheim-Gustavsburg: Unser Service für Privat- und Geschäftskunden',
        [
            'In Ginsheim-Gustavsburg betreuen wir Kunden mit ganz unterschiedlichen Bedürfnissen. Ob Sie als Privatperson in eine neue Wohnung ziehen oder mit Ihrem Unternehmen die Bürofläche wechseln möchten – wir liefern durchdachte Umzugslösungen.',
            'Für Privatkunden bieten wir einen Rundum-Service, der auch auf spezielle Lebenslagen wie altersgerechtes Wohnen eingeht. Bei Seniorenumzügen übernehmen wir nicht nur den Transport, sondern kümmern uns auch um viele Kleinigkeiten, die sonst oft übersehen werden.',
            'Firmen profitieren von effizienten Abläufen: strukturierte Zeitpläne, erfahrenes Personal und der reibungslose Umzug Ihrer Betriebseinrichtung stehen bei uns im Fokus. Natürlich behalten Sie dabei stets die Kostenkontrolle – dank <strong>klarer Preisvergleiche</strong> und transparenter Angebote.'
        ],
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/box-ginsheim-gustavsburg.png',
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
    <?= AlternatingSection::render(
        'Warum MUT Umzüge & Transport in Ginsheim-Gustavsburg?',
        [
            'Unser Umzugsservice bietet zahlreiche Vorteile, die den Unterschied machen. Dazu gehören eine detaillierte Planung, erfahrene Teams, transparente Preisgestaltung und ein hohes Maß an Kundenorientierung.',
            'Besonders wichtig ist uns der persönliche Kontakt – wir nehmen uns Zeit für Ihre Wünsche und Anliegen. Mit uns wissen Sie jederzeit, woran Sie sind: keine versteckten Kosten, keine Überraschungen.'
        ],
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/relocare-box-ginsheim-gustavsburg.png',
        'right',
        [
            'section_class' => 'europa-umzug-benefits-section',
            'wrapper_class' => 'europa-umzug-benefits-wrapper',
            'image_column_class' => 'europa-umzug-benefits-image-column',
            'text_column_class' => 'europa-umzug-benefits-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-benefits-text'
        ]
    ); ?>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Vorteile unserer Leistungen',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Sicherer Transport',
                'text' => 'Unsere Fachkräfte sorgen dafür, dass Ihre Einrichtung unversehrt am Ziel ankommt – mit professioneller Sicherung und sorgfältiger Handhabung.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Ihre Güter sind bei uns automatisch versichert. Sollte doch etwas passieren, greift der gesetzliche Schutz.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfreier Umzug für NATO- & US-Soldaten',
                'text' => 'Dank VAT Forms ermöglichen wir steuerfreie Umzüge für Soldaten – zuverlässig, sicher und günstiger.'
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
        'Starten Sie jetzt Ihren Umzug mit uns!',
        [
            'Nutzen Sie den <strong>Umzugsservice Ginsheim-Gustavsburg</strong> von MUT Umzüge & Transport, um Ihren Umzug stressfrei, effizient und sorgenfrei zu gestalten. Wir beraten Sie individuell, erstellen ein faires Angebot und begleiten Sie vom ersten Gespräch bis zur letzten Kiste.',
            '<strong>Jetzt Angebot anfordern und entspannt umziehen – mit MUT Umzüge & Transport!</strong>'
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

