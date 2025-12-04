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

    <!-- Advantages Header Section -->
    <section class="advantages-header-section">
        <div class="container">
            <div class="advantages-header-wrapper">
                <div class="advantages-header-spacer"></div>
                <div class="advantages-header-content">
                    <h2 class="advantages-header-title">Ihre Vorteile mit MUT Umzüge & Transport in Kelkheim</h2>
                    <div class="advantages-header-subtitle-wrapper">
                        <p class="advantages-header-subtitle">Ein Umzug mit MUT Umzüge & Transport bringt Ihnen zahlreiche Vorteile:</p>
                    </div>
                </div>
                <div class="advantages-header-spacer"></div>
            </div>
        </div>
    </section>

    <!-- Advantages Cards Section -->
    <section class="advantages-cards-section">
        <div class="container">
            <div class="advantages-cards-wrapper">
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Detaillierte Planung</h3>
                            <p class="advantages-card-description">Jeder Umzug wird auf Ihre Situation abgestimmt</p>
                        </div>
                    </div>
                </div>
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Kostenkontrolle</h3>
                            <p class="advantages-card-description">Transparente Preisstruktur und Möglichkeit zum Preisvergleich</p>
                        </div>
                    </div>
                </div>
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Kompetentes Team</h3>
                            <p class="advantages-card-description">Professionelle Hilfe vom Verpacken bis zur Ankunft</p>
                        </div>
                    </div>
                </div>
                <div class="advantages-card-margin">
                    <div class="advantages-card">
                        <div class="advantages-card-content">
                            <h3 class="advantages-card-title">Rundum-Service</h3>
                            <p class="advantages-card-description">Alles aus einer Hand – für Ihren sorgenfreien Umzug</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Das bieten wir zusätzlich',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Fachgerechter Transport',
                'text' => 'Sicherer und sorgfältiger Transport Ihrer Möbel, Elektrogeräte & Wertgegenstände durch erfahrene Profis.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Ihre Möbel und Habseligkeiten sind während des gesamten Umzugs versichert – für Ihre Sicherheit.'
            ],
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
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
        'FAQ zum Umzugsservice Kelkheim von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was beinhaltet der Umzugsservice Kelkheim von MUT Umzüge & Transport?',
                'answer' => 'Unser Umzugsservice Kelkheim umfasst alles, was Sie für einen reibungslosen Umzug benötigen. Von der Umzugsplanung bis zum sicheren Transport Ihrer Möbel und Kisten – wir kümmern uns um jeden Schritt, egal ob es sich um einen Gewerbeumzug oder einen Seniorenumzug handelt.'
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
                'answer' => 'Ja, wir bieten Ihnen eine umfassende Umzugsberatung. Dabei helfen wir Ihnen, die besten Entscheidungen für Ihren Umzugsservice Kelkheim zu treffen, sei es bei der Auswahl des richtigen Datums oder bei der Umzugsplanung.'
            ],
            [
                'question' => 'Kann ich den Umzug auch kurzfristig buchen?',
                'answer' => 'Ja, wir bieten auch kurzfristige Termine für Ihren Umzugsservice Kelkheim an. Kontaktieren Sie uns einfach, und wir finden eine Lösung, die zu Ihrem Zeitplan passt, auch wenn der Umzug dringend ansteht.'
            ],
            [
                'question' => 'Wie viele Umzugshelfer benötige ich?',
                'answer' => 'Die Anzahl der Umzugshelfer hängt vom Umfang des Umzugs ab. Bei einem Gewerbeumzug oder einem größeren Umzug planen wir die optimale Anzahl an Helfern in der Umzugsplanung, um den Umzug schnell und effizient durchzuführen.'
            ],
            [
                'question' => 'Gibt es eine Mindestbuchungsdauer für den Umzugsservice Kelkheim?',
                'answer' => 'Es gibt keine Mindestbuchungsdauer für unseren Umzugsservice Kelkheim, aber je früher Sie uns buchen, desto besser können wir Ihnen bei der Planung und den Preisen entgegenkommen. Wir bieten flexible Zeitrahmen, die Ihren Anforderungen entsprechen.'
            ],
            [
                'question' => 'Was passiert, wenn während des Umzugs Schäden auftreten?',
                'answer' => 'Unsere erfahrenen Mitarbeiter sorgen dafür, dass während des Umzugsservice Kelkheim keine Schäden entstehen. Sollte dennoch etwas zu Bruch gehen, ist unser Unternehmen versichert, sodass Sie sich keine Sorgen machen müssen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Ihren Umzug mit MUT Umzüge & Transport in Kelkheim planen!',
        [
            'Nutzen Sie unseren professionellen Umzugsservice Kelkheim, um stressfrei, organisiert und zum fairen Preis umzuziehen – egal ob privat oder gewerblich.',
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

