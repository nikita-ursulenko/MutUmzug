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
        'Umzugsservice Raunheim – Ihr Partner für Umzüge in Raunheim und Umgebung',
        'Mit unserem <strong>Umzugsservice Raunheim</strong> bieten wir Ihnen sowohl für private als auch gewerbliche Umzüge individuelle Lösungen. Ob <strong>Seniorenumzug</strong>, <strong>detaillierte Umzugsplanung</strong> oder der <strong>Vergleich von Umzugspreisen</strong> – <strong>MUT Umzüge & Transport</strong> aus Wiesbaden ist Ihr zuverlässiger Partner für stressfreie Umzüge in Raunheim und Umgebung.',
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
        'Alles über den Umzugsservice Raunheim',
        [
            'Der Umzugsservice Raunheim von MUT Umzüge & Transport deckt alle Leistungen ab, die Sie für einen stressfreien und gut organisierten Umzug benötigen – ganz gleich, ob Sie als Privatperson oder Unternehmen umziehen. Unser erfahrenes Team begleitet Sie von der ersten Planung bis hin zum sicheren Transport an Ihren neuen Wohn- oder Geschäftsort und sorgt dafür, dass Sie sich während des gesamten Prozesses gut betreut fühlen.',
            'Für Privatkunden bieten wir individuelle Umzugslösungen, die sich flexibel an Ihre Lebenssituation anpassen. Wenn Sie mit Ihrer Familie, als Single, Paar oder WG umziehen, übernehmen wir die komplette Organisation – vom Verpacken Ihres Hausrats über den sicheren Transport bis zur Montage Ihrer Möbel. Bei einem Wohnungswechsel innerhalb Raunheims oder ins nahegelegene Umland profitieren Sie von unserer lokalen Verankerung und termintreuen Durchführung. Seniorenumzüge gestalten wir besonders einfühlsam, mit Diskretion, Geduld und klarer Kommunikation – damit sich auch ältere Menschen jederzeit gut aufgehoben fühlen. Für Fernumzüge oder internationale Umzüge bringen wir die nötige Erfahrung und logistische Präzision mit, um Ihr Hab und Gut sicher und pünktlich ans Ziel zu bringen. Ganz gleich, ob Sie aus einer kleinen Stadtwohnung oder einem großen Haus umziehen – wir gehen auf Ihre persönlichen Wünsche ein und machen den Umzug so angenehm wie möglich.',
            'Für Unternehmen entwickeln wir durchdachte Konzepte für reibungslose Gewerbeumzüge, bei denen Ihre Betriebsabläufe nicht unterbrochen werden müssen. Wir stimmen Zeitfenster, Transportlogistik und Aufbauarbeiten sorgfältig auf Ihren Geschäftsalltag ab und sorgen dafür, dass Sie schnellstmöglich wieder arbeitsfähig sind. Auch beim Vergleich von Umzugspreisen stehen wir Ihnen beratend zur Seite, damit Sie von Anfang an volle Transparenz über die Kosten haben und sicher kalkulieren können – ganz ohne unerwartete Überraschungen.'
        ],
        '/assets/images/einzugsgebiete/raunheim/most-raunheim.png',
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
    <?php
    // Специальная секция с встроенными списками
    ob_start();
    ?>
    <section class="europa-umzug-how-section">
        <div class="container">
            <div class="europa-umzug-how-wrapper">
                <div class="europa-umzug-how-text-column">
                    <h2 class="europa-umzug-section-title">Umzugsservice Raunheim: So funktioniert unser Umzugsservice</h2>
                    <div class="europa-umzug-how-text">
                        <p>Wir starten immer mit einer <strong>persönlichen Beratung</strong> – ganz gleich, ob es sich um einen <strong>Privat- oder Gewerbeumzug</strong> handelt. Gemeinsam erstellen wir einen individuellen Umzugsplan, der exakt auf Ihre Anforderungen abgestimmt ist: vom passenden Transportfahrzeug über den Personalbedarf bis hin zu Verpackungsmaterialien und Zeitmanagement.</p>
                        <p><strong>Für Privatkunden:</strong></p>
                        <p>Unsere Umzüge fügen sich flexibel in Ihren Alltag ein und berücksichtigen Ihre persönlichen Lebensumstände – etwa durch:</p>
                        <ul class="europa-umzug-features-list">
                            <li><strong>Wochenendumzüge</strong>, um berufliche Ausfallzeiten zu vermeiden</li>
                            <li><strong>Zeitkritische Wohnungswechsel</strong> mit enger und zuverlässiger Terminplanung</li>
                            <li><strong>Familienumzüge</strong> mit besonderem Augenmerk auf Kinder, Haustiere oder schulische Übergänge</li>
                            <li><strong>Seniorenumzüge</strong>, die wir einfühlsam, diskret und mit viel Rücksichtnahme umsetzen</li>
                        </ul>
                        <p>Ob kleine Stadtwohnung oder großes Eigenheim – wir sorgen dafür, dass Sie entspannt in Ihr neues Zuhause starten können.</p>
                        <p><strong>Für Unternehmen:</strong></p>
                        <p>Unser Umzugsservice für Geschäftskunden ist auf Effizienz und minimale Unterbrechung Ihrer Betriebsabläufe ausgerichtet. Wir bieten:</p>
                        <ul class="europa-umzug-features-list">
                            <li><strong>Gewerbeumzüge und Bürowechsel</strong> mit präzise geplanter Logistik</li>
                            <li><strong>Sicheren Transport technischer Ausstattung</strong>, IT-Systeme und sensibler Unterlagen</li>
                            <li><strong>Zeitfenster-gesteuerte Abläufe</strong>, um Ausfallzeiten auf ein Minimum zu reduzieren</li>
                            <li><strong>Aufbau und Einrichtung am neuen Standort</strong>, damit Sie schnell wieder arbeitsfähig sind</li>
                        </ul>
                        <p>Egal ob kleiner Standortwechsel oder komplexer Firmenumzug – wir planen und führen professionell durch.</p>
                        <p><strong>Vom Plan zur Umsetzung:</strong></p>
                        <p>Sobald der Ablauf steht, übernehmen wir die komplette Durchführung: <strong>fachgerechte Verpackung</strong>, sicherer Transport, Aufbau am Zielort. Sie behalten dabei stets die volle Kostenkontrolle – dank <strong>transparenter Preise</strong>, <strong>klarer Angebote</strong> und <strong>verlässlicher Kommunikation</strong>.</p>
                        <p>Mit einem eingespielten Team und viel Erfahrung sorgen wir dafür, dass Ihr Umzug in <strong>Raunheim und Umgebung</strong> reibungslos und stressfrei verläuft – für <strong>Privatpersonen genauso wie für Unternehmen</strong>.</p>
                    </div>
                </div>
                <div class="europa-umzug-how-image-column">
                    <?= Image::render('/assets/images/einzugsgebiete/raunheim/function-raunheim.png'); ?>
                </div>
            </div>
        </div>
    </section>
    <?php
    echo ob_get_clean();
    ?>

    <!-- Perfect For Section -->
    <?= AlternatingSection::render(
        'Umzugsservice Raunheim: Perfekt für Privat- & Geschäftskunden',
        [
            '<strong>Für Privatkunden bieten wir:</strong>',
            '<strong>Für Unternehmen bieten wir:</strong>'
        ],
        '/assets/images/einzugsgebiete/raunheim/box-raunheim.png',
        'left',
        [
            'section_class' => 'europa-umzug-perfect-section',
            'wrapper_class' => 'europa-umzug-perfect-wrapper',
            'image_column_class' => 'europa-umzug-perfect-image-column',
            'text_column_class' => 'europa-umzug-perfect-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-perfect-text',
            'list' => [
                'Komplette Umzüge – von der Planung bis zum Einräumen',
                'Einfühlsame Betreuung bei <strong>Seniorenumzügen</strong>',
                'Unterstützung bei <strong>Familienumzügen</strong>, Wohnungswechseln oder Erstbezug',
                'Fachgerechte <strong>Montage und Demontage</strong> von Möbeln und Küchen',
                'Individuelle Beratung & <strong>zeitliche Flexibilität</strong> – auch bei kurzfristigen Terminen',
                'Effiziente <strong>Büro- und Standortwechsel</strong>',
                'Detaillierte <strong>Logistikplanung</strong> für Maschinen, IT und Akten',
                'Minimierung von <strong>Stillstandszeiten</strong> durch abgestimmte Abläufe',
                '<strong>Fachpersonal für Spezialtransporte</strong> und technische Herausforderungen.'
            ],
            'list_class' => 'europa-umzug-features-list',
            'allow_html' => true
        ]
    ); ?>

    <!-- Advantages Cards Section -->
    <?= AdvantagesCards::render(
        'Top-Vorteile von MUT Umzüge & Transport – Umzugsservice Raunheim',
        'Mit dem Umzugsservice Raunheim von MUT Umzüge & Transport entscheiden Sie sich für einen Partner, der weiß, worauf es ankommt:',
        [
            [
                'title' => 'Detaillierte Planung',
                'description' => 'Individuell auf Ihre Bedürfnisse abgestimmt'
            ],
            [
                'title' => 'Transparente Preise',
                'description' => 'Keine versteckten Kosten – volle Kontrolle durch Preisvergleich'
            ],
            [
                'title' => 'Erfahrenes Team',
                'description' => 'Zuverlässig, effizient, professionell'
            ],
            [
                'title' => 'Sorgfältiger Umgang mit Ihrem Eigentum',
                'description' => 'Fachgerechtes Verpacken und Transportieren'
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
                'text' => 'Ihr Hab und Gut ist bei uns in sicheren Händen. Unsere geschulten Mitarbeiter sorgen für einen sorgfältigen und unbeschädigten Transport.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Sie sind abgesichert – Ihre Gegenstände sind während des gesamten Umzugs gesetzlich versichert.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfrei umziehen (für NATO- und US-Soldaten)',
                'text' => 'Dank VAT-Forms können Angehörige der Streitkräfte steuerfreie Umzüge durchführen und bares Geld sparen.'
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
        'Jetzt Umzug in Raunheim planen – mit MUT Umzüge & Transport!',
        [
            'Nutzen Sie unseren professionellen <strong>Umzugsservice Raunheim</strong>, um Ihren Umzug stressfrei, organisiert und effizient zu gestalten – egal ob <strong>Privat-, oder Gewerbeumzug</strong>.',
            'Kontaktieren Sie uns jetzt, um Ihr persönliches Angebot zu erhalten. Unser Team steht bereit, um mit Ihnen gemeinsam alle Details abzustimmen und den Umzug reibungslos durchzuführen.',
            '<strong>Jetzt individuelles Angebot anfordern und sorgenfrei umziehen mit MUT Umzüge & Transport!</strong>'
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

