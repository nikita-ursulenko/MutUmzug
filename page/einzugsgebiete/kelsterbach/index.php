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
            'Der Umzugsservice Kelsterbach von MUT Umzüge & Transport deckt alle Leistungen ab, die Sie für einen erfolgreichen Umzug benötigen. Egal, ob Sie als Privatkunde Ihr neues Zuhause beziehen oder als Unternehmen einen Standortwechsel planen – wir übernehmen die vollständige Organisation, Planung und Durchführung Ihres Umzugs.',
            'Unsere erfahrenen Umzugsprofis sorgen für einen reibungslosen Ablauf – effizient, sicher und stressfrei. Speziell für <strong>Gewerbeumzüge</strong> bieten wir flexible Konzepte, die Ihre betrieblichen Abläufe kaum beeinträchtigen. Bei <strong>Seniorenumzügen</strong> gehen wir besonders einfühlsam vor und stehen mit Respekt und Geduld zur Seite.',
            'Zudem helfen wir Ihnen, <strong>Umzugspreise zu vergleichen</strong>, damit Sie volle Kostenkontrolle behalten und keine unerwarteten Ausgaben entstehen. Vertrauen Sie dem erfahrenen Team von MUT Umzüge & Transport – Ihrem Umzugsservice für Kelsterbach und Umgebung.'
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
                'Individuelle Umzugslösungen – lokal, regional und international',
                'Sicherer Transport von Möbeln, Technik und empfindlichen Gegenständen',
                'Zuverlässige Umzugsteams mit langjähriger Erfahrung',
                'Flexible Planung bei kurzfristigen Anfragen oder Sonderwünschen'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So funktioniert unser Umzugsservice Kelsterbach',
        [
            'Mit unserem <strong>Umzugsservice Kelsterbach</strong> genießen Sie eine umfassende Betreuung von Anfang an. Bereits bei der <strong>Umzugsplanung</strong> nehmen wir uns Zeit, um Ihre Anforderungen und Wünsche genau zu verstehen. Gemeinsam erstellen wir ein detailliertes Konzept inklusive Zeitplan, benötigter Helfer und geeignetem Transportmaterial.',
            'Für <strong>Gewerbeumzüge</strong> bieten wir eine strukturierte Vorgehensweise, damit Ihre Arbeit schnell am neuen Standort weitergehen kann. Bei <strong>Seniorenumzügen</strong> legen wir besonderen Wert auf Vertrauen, Sicherheit und persönliche Betreuung.',
            'Sobald alle Details geklärt sind, übernehmen wir den Transport: fachgerechtes Verpacken, sorgfältiges Verladen und sicherer Transport bis an den Zielort. Sie erhalten die Möglichkeit, <strong>Umzugspreise zu vergleichen</strong> – so bleiben Sie finanziell flexibel und gut informiert.'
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
            'Unser Umzugsservice in Kelsterbach richtet sich gezielt an die Bedürfnisse von <strong>Privatpersonen</strong> und <strong>Unternehmen</strong>.',
            '<strong>Privatkunden</strong> unterstützen wir bei Familienumzügen oder sensiblen <strong>Seniorenumzügen</strong> – mit Herz, Verstand und Fingerspitzengefühl.',
            '<strong>Unternehmen</strong> bieten wir professionelle und termingenaue Lösungen für den <strong>Gewerbeumzug</strong>, sodass die Geschäftstätigkeit möglichst reibungslos weiterlaufen kann.',
            'Zusätzlich ermöglichen wir Ihnen, <strong>Umzugspreise transparent zu vergleichen</strong>, um eine fundierte Entscheidung treffen zu können. MUT Umzüge & Transport passt sich dabei individuell Ihrer Situation an – ob privat oder geschäftlich.'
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

    <!-- Benefits Header Section -->
    <section class="advantages-header-section">
        <div class="container">
            <div class="advantages-header-wrapper">
                <div class="advantages-header-spacer"></div>
                <div class="advantages-header-content">
                    <h2 class="advantages-header-title">Entdecken Sie die Vorteile unseres Umzugsservice Kelsterbach</h2>
                    <div class="advantages-header-subtitle-wrapper">
                        <p class="advantages-header-subtitle">Der Umzugsservice Kelsterbach bietet zahlreiche Vorteile, die Ihnen Zeit, Geld und Nerven sparen:</p>
                    </div>
                </div>
                <div class="advantages-header-spacer"></div>
            </div>
        </div>
    </section>

    <!-- Benefits Cards Section -->
    <section class="advantages-cards-section">
        <div class="container">
            <div class="advantages-cards-wrapper">
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Detaillierte Umzugsplanung</h3>
                            <p class="advantages-card-description">für volle Kontrolle über Ablauf und Kosten</p>
                        </div>
                    </div>
                </div>
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Transparente Preisgestaltung</h3>
                            <p class="advantages-card-description">Umzugspreise vergleichen & Angebote abstimmen</p>
                        </div>
                    </div>
                </div>
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Erfahrene Teams</h3>
                            <p class="advantages-card-description">sorgfältige Behandlung von Möbeln und Eigentum</p>
                        </div>
                    </div>
                </div>
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Schnelle Abwicklung</h3>
                            <p class="advantages-card-description">damit Sie sich rasch in Ihrem neuen Zuhause oder Büro einleben können</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Vorteile unserer Leistungen',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Fachgerechter Transport',
                'text' => 'Ihre Möbel und Gegenstände kommen sicher und unbeschädigt an – dank geschultem Personal und moderner Ausstattung.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherung inklusive',
                'text' => 'Ihr Hab und Gut ist während des Umzugs versichert. Für Ihre Sicherheit – ohne zusätzliche Kosten.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfrei Umziehen für NATO- und US-Soldaten',
                'text' => 'Dank VAT Forms können Angehörige der US-Streitkräfte und NATO-Mitglieder steuerfrei umziehen und bares Geld sparen.'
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
        'FAQ zum Umzugsservice Kelsterbach von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was beinhaltet der Umzugsservice Kelsterbach von MUT Umzüge & Transport?',
                'answer' => 'Unser Umzugsservice Kelsterbach umfasst alles, was Sie für einen reibungslosen Umzug benötigen. Von der Umzugsplanung bis zum sicheren Transport Ihrer Möbel und Kisten – wir kümmern uns um jeden Schritt, egal ob es sich um einen Gewerbeumzug oder einen Seniorenumzug handelt.'
            ],
            [
                'question' => 'Wie kann ich die Umzugspreise vergleichen?',
                'answer' => 'Mit MUT Umzüge & Transport können Sie ganz einfach Umzugspreise vergleichen. Wir bieten transparente Angebote, die es Ihnen ermöglichen, die besten Preise für den gewünschten Service zu finden, ohne versteckte Kosten.'
            ],
            [
                'question' => 'Was muss ich bei einem Gewerbeumzug beachten?',
                'answer' => 'Bei einem Gewerbeumzug ist es besonders wichtig, dass der Umzug schnell und effizient durchgeführt wird, um die Geschäftsabläufe nicht unnötig zu stören. MUT Umzüge & Transport hilft Ihnen bei der Umzugsplanung und sorgt für einen reibungslosen Übergang.'
            ],
            [
                'question' => 'Wie läuft ein Seniorenumzug mit MUT Umzüge & Transport ab?',
                'answer' => 'Ein Seniorenumzug erfordert besondere Sorgfalt. Wir kümmern uns um alles – vom sicheren Verpacken bis hin zum Transport. Unser Team ist auf den behutsamen Umgang mit den Habseligkeiten älterer Menschen spezialisiert.'
            ],
            [
                'question' => 'Was ist in der Umzugsplanung enthalten?',
                'answer' => 'Die Umzugsplanung bei MUT Umzüge & Transport umfasst die genaue Planung des Umzugsablaufs. Wir besprechen Ihre Wünsche, den Zeitrahmen und alles, was für einen erfolgreichen Umzug notwendig ist, damit keine Details übersehen werden.'
            ],
            [
                'question' => 'Bieten Sie auch eine Umzugsberatung an?',
                'answer' => 'Ja, wir bieten Ihnen eine umfassende Umzugsberatung. Dabei helfen wir Ihnen, die besten Entscheidungen für Ihren Umzugsservice Kelsterbach zu treffen, sei es bei der Auswahl des richtigen Datums oder bei der Umzugsplanung.'
            ],
            [
                'question' => 'Kann ich den Umzug auch kurzfristig buchen?',
                'answer' => 'Ja, wir bieten auch kurzfristige Termine für Ihren Umzugsservice Kelsterbach an. Kontaktieren Sie uns einfach, und wir finden eine Lösung, die zu Ihrem Zeitplan passt, auch wenn der Umzug dringend ansteht.'
            ],
            [
                'question' => 'Wie viele Umzugshelfer benötige ich?',
                'answer' => 'Die Anzahl der Umzugshelfer hängt vom Umfang des Umzugs ab. Bei einem Gewerbeumzug oder einem größeren Umzug planen wir die optimale Anzahl an Helfern in der Umzugsplanung, um den Umzug schnell und effizient durchzuführen.'
            ],
            [
                'question' => 'Gibt es eine Mindestbuchungsdauer für den Umzugsservice Kelsterbach?',
                'answer' => 'Es gibt keine Mindestbuchungsdauer für unseren Umzugsservice Kelsterbach, aber je früher Sie uns buchen, desto besser können wir Ihnen bei der Planung und den Preisen entgegenkommen. Wir bieten flexible Zeitrahmen, die Ihren Anforderungen entsprechen.'
            ],
            [
                'question' => 'Was passiert, wenn während des Umzugs Schäden auftreten?',
                'answer' => 'Unsere erfahrenen Mitarbeiter sorgen dafür, dass während des Umzugsservice Kelsterbach keine Schäden entstehen. Sollte dennoch etwas zu Bruch gehen, ist unser Unternehmen versichert, sodass Sie sich keine Sorgen machen müssen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Umzug in Kelsterbach mit MUT Umzüge & Transport planen!',
        [
            'Nutzen Sie unseren Umzugsservice Kelsterbach, um Ihren Umzug effizient und entspannt zu gestalten – egal ob privat oder gewerblich.',
            'Kontaktieren Sie uns noch heute, um ein unverbindliches, maßgeschneidertes Angebot zu erhalten. Unser freundliches Team steht Ihnen mit Rat und Tat zur Seite – schnell, professionell und zuverlässig.'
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

