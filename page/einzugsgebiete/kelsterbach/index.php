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
        'Umzugsservice Kelsterbach – Ihr Partner für Umzüge in Kelsterbach',
        'Mit unserem <strong>Umzugsservice Kelsterbach</strong> bieten wir Ihnen als Privatperson oder Unternehmen individuelle Umzugslösungen. Ob <strong>Seniorenumzug</strong>, <strong>Umzugsplanung</strong> oder <strong>Vergleich von Umzugspreisen</strong> – <strong>MUT Umzüge & Transport</strong> aus Wiesbaden steht Ihnen mit Erfahrung und Zuverlässigkeit zur Seite.',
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
        'Alles über den Umzugsservice Kelsterbach',
        [
            'Der Umzugsservice Kelsterbach von MUT Umzüge & Transport bietet Ihnen alle Leistungen aus einer Hand – von der ersten Beratung über das Verpacken bis hin zum sicheren Transport. Ganz gleich, ob Sie als Privatperson in einen neuen Wohnraum ziehen oder als Unternehmen einen Standortwechsel planen, wir begleiten Sie Schritt für Schritt.',
            'Für Unternehmen entwickeln wir maßgeschneiderte Konzepte, um Geschäftsunterbrechungen beim Gewerbeumzug zu minimieren. Bei einem Seniorenumzug legen wir besonderen Wert auf Sensibilität und Vertrauen. Sie profitieren zudem davon, dass wir Ihnen helfen, Umzugspreise zu vergleichen – für maximale Transparenz ohne versteckte Kosten.',
            'Unser Umzugsservice ist nicht nur in Kelsterbach, sondern auch in umliegenden Ortschaften wie Geisenheim, Eltville, Oestrich-Winkel und dem Rheingau aktiv. Verlassen Sie sich auf Erfahrung, Verlässlichkeit und faire Preise – mit MUT Umzüge & Transport an Ihrer Seite.'
        ],
        '/assets/images/einzugsgebiete/kelsterbach/most-kelsterbach.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Umzugslösungen – lokal & deutschlandweit',
                'Fachgerechter Transport empfindlicher Güter',
                'Erfahrenes Team für Planung & Durchführung',
                'Kurzfristige Termine & flexible Organisation'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So funktioniert unser Umzugsservice Kelsterbach',
        [
            'Mit MUT Umzüge & Transport starten Sie stressfrei in Ihr neues Zuhause oder Büro. Unser Umzugsservice Kelsterbach beginnt mit einer persönlichen Beratung und einer präzisen Planung. Wir erstellen mit Ihnen einen individuellen Umzugsplan: von Umzugsdatum über Materialeinsatz bis zur Anzahl der Helfer.',
            'Für Seniorenumzüge nehmen wir uns besonders viel Zeit und sorgen für einen ruhigen, sicheren Ablauf. Gewerbekunden profitieren von schneller Durchführung bei minimalen Ausfallzeiten. Nach der Planung folgt die fachgerechte Verpackung, Verladung und der sichere Transport Ihres Inventars. Natürlich helfen wir Ihnen auch dabei, Angebote und Umzugspreise zu vergleichen, damit Sie volle Kostentransparenz haben.'
        ],
        '/assets/images/einzugsgebiete/kelsterbach/function-kelsterbach.png',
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
        'Umzugsservice Kelsterbach: Für Privatkunden und Unternehmen ideal',
        [
            'Ob Eigenheim, Mietwohnung, Büro oder Ladenlokal – unser Umzugsservice in Kelsterbach ist auf verschiedenste Anforderungen vorbereitet.',
            'Für Privatkunden bieten wir besonders beim Seniorenumzug einen sensiblen, persönlichen Service, der auf Ihre Bedürfnisse eingeht.',
            'Gewerbliche Umzüge realisieren wir so, dass der laufende Betrieb möglichst nicht gestört wird – mit durchdachter Planung, starker Logistik und termintreuer Ausführung.',
            'Zusätzlich erhalten Sie transparente Preisangebote, damit Sie gut informiert Ihre Entscheidung treffen können.'
        ],
        '/assets/images/einzugsgebiete/kelsterbach/box-kelsterbach.png',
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
        'Entdecken Sie die Vorteile unseres Umzugsservice Kelsterbach',
        [
            'Mit MUT Umzüge & Transport genießen Sie zahlreiche Vorteile, die Ihren Umzug in Kelsterbach besonders angenehm und effizient gestalten. Unsere detaillierte Planung orientiert sich exakt an Ihren individuellen Wünschen – ganz gleich, ob es sich um einen privaten oder gewerblichen Umzug handelt. Dank des transparenten Preisvergleichs behalten Sie stets den Überblick über die Kosten und treffen fundierte Entscheidungen ohne böse Überraschungen.',
            'Wir bieten Ihnen alle Leistungen aus einer Hand – vom Verpacken über den sicheren Transport bis hin zur Möbelmontage. Dabei arbeiten wir stets pünktlich, diskret und professionell, auch bei sensiblen Umzügen wie Seniorenumzügen oder Betriebsverlagerungen. Als regional verwurzeltes Unternehmen mit Sitz in Wiesbaden kennen wir die Gegebenheiten in Kelsterbach und dem gesamten Rheingau bestens – das spart Zeit, Wege und Nerven.',
            'Vertrauen Sie auf Erfahrung, Qualität und echte Kundennähe – für einen sorgenfreien Umzug mit persönlichem Service.'
        ],
        '/assets/images/einzugsgebiete/kelsterbach/relocare-box-kelsterbach.png',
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

    <!-- Advantages Cards Section -->
    <?= AdvantagesCards::render(
        'Entdecken Sie die Vorteile unseres Umzugsservice Kelsterbach',
        'Der Umzugsservice Kelsterbach bietet zahlreiche Vorteile, die Ihnen Zeit, Geld und Nerven sparen:',
        [
            [
                'title' => 'Detaillierte Umzugsplanung',
                'description' => 'für volle Kontrolle über Ablauf und Kosten'
            ],
            [
                'title' => 'Transparente Preisgestaltung',
                'description' => 'Umzugspreise vergleichen & Angebote abstimmen'
            ],
            [
                'title' => 'Erfahrene Teams',
                'description' => 'sorgfältige Behandlung von Möbeln und Eigentum'
            ],
            [
                'title' => 'Schnelle Abwicklung',
                'description' => 'damit Sie sich rasch in Ihrem neuen Zuhause oder Büro einleben können'
            ]
        ]
    ); ?>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Vorteile unserer Leistungen',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Fachgerechter Transport',
                'text' => 'Sicherer und sorgfältiger Transport Ihrer Möbel, Elektrogeräte & Wertgegenstände durch erfahrene Profis.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Ihre Möbel und Habseligkeiten sind während des gesamten Umzugs versichert – für Ihre Sicherheit.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfrei Umziehen',
                'text' => 'NATO- und US-Soldaten profitieren von steuerfreien Umzügen durch VAT-Formular-Unterstützung.'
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
        'Jetzt Ihren Umzug mit MUT Umzüge & Transport in Kelsterbach planen!',
        [
            'Nutzen Sie unseren professionellen Umzugsservice Kelsterbach, um stressfrei, organisiert und zum fairen Preis umzuziehen – egal ob privat oder gewerblich.',
            'Kontaktieren Sie uns noch heute für ein kostenloses Beratungsgespräch oder fordern Sie direkt Ihr unverbindliches Angebot an!'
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

