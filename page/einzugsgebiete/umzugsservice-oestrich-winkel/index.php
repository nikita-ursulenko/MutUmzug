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
        'Umzugsservice Oestrich-Winkel – Ihr Partner für Umzüge in Oestrich-Winkel',
        'Mit unserem Umzugsservice Oestrich-Winkel bieten wir Ihnen maßgeschneiderte Lösungen sowohl für private als auch gewerbliche Umzüge. Ob Seniorenumzug, Umzugsplanung oder Umzugspreise vergleichen – <a href="https://mut-umzug.de/">MUT Umzüge & Transport</a> aus <a href="https://de.wikipedia.org/wiki/Wiesbaden" target="_blank" rel="noopener">Wiesbaden</a> unterstützt Sie professionell und zuverlässig bei Ihrem Umzug in Oestrich-Winkel und Umgebung.',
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
        'Alles zum Umzugsservice Oestrich-Winkel',
        [
            'Der Umzugsservice Oestrich-Winkel von MUT Umzüge & Transport bietet Ihnen alles, was Sie für einen erfolgreichen Umzug benötigen. Ob Sie innerhalb Oestrich-Winkels oder standortübergreifend als Privatperson oder Unternehmen umziehen – wir übernehmen jede Phase Ihres Umzugs: von der individuellen Planung bis zum sicheren Transport. Unsere erfahrenen Umzugsprofis sorgen dafür, dass Ihr Umzug schnell, sicher und stressfrei verläuft.',
            'Für Unternehmen entwickeln wir maßgeschneiderte Konzepte für Gewerbeumzüge, um Ausfallzeiten zu minimieren. Bei Seniorenumzügen stehen wir Ihnen mit besonderem Feingefühl zur Seite – mit Respekt, Einfühlungsvermögen und umfassendem Service.',
            'Wir helfen Ihnen außerdem, Umzugspreise transparent zu vergleichen, damit Sie von Anfang an die volle Kostenkontrolle haben. Vertrauen Sie dem professionellen Umzugsservice für Oestrich-Winkel von MUT Umzüge & Transport – für einen stressfreien Umzug im Rheingau.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/most-oestrich-winkel.jpg',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Lösungen für jeden Umzug – lokal und international.',
                'Sicherer Transport von Möbeln, Elektronik und empfindlichen Gegenständen.',
                'Erfahrene Umzugsprofis, die ihre Arbeit beherrschen.',
                'Flexibilität bei kurzfristigen Anfragen und besonderen Anforderungen.'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- CTA Banner Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-wrapper">
                <div class="cta-background-overlay"></div>
                <div class="cta-content">
                    <h2 class="cta-title">NEUES ZUHAUSE, LEICHT GEMACHT! ANGEBOT EINHOLEN!</h2>
                    <div class="cta-button-wrapper">
                        <?= Button::render('UMZUG ANFRAGEN', '/kontakt/', 'accent'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section (Blue Mission Style) -->
    <section class="mission-section">
        <div class="mission-wrapper">
            <div class="container">
                <div class="mission-content">
                    <div class="mission-image">
                        <?= Image::render('/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/function-oestrich-winkel.webp'); ?>
                    </div>
                    <div class="mission-text">
                        <h2 class="mission-title">So funktioniert unser Umzugsservice Oestrich-Winkel</h2>
                        <div class="mission-description">
                            <p>Unser Umzugsservice beginnt mit einer persönlichen Umzugsplanung, bei der wir Ihre individuellen Bedürfnisse berücksichtigen. Gemeinsam mit Ihnen entwickeln wir einen detaillierten Plan, der auf den Umfang Ihres Umzugs, den Einsatz von Umzugshelfern und das benötigte Verpackungsmaterial zugeschnitten ist.</p>
                            <p>Bei Gewerbeumzügen in Oestrich-Winkel sorgen wir für einen reibungslosen Ablauf, sodass Ihr Geschäftsbetrieb kaum beeinträchtigt wird. Bei Seniorenumzügen stehen Komfort und Sicherheit im Mittelpunkt – damit sich auch ältere Menschen während des Umzugs gut aufgehoben fühlen.</p>
                            <p>Nach der Planung übernehmen wir das fachgerechte Verpacken, den Transport und das sichere Entladen an Ihrem neuen Wohn- oder Geschäftsstandort in Oestrich-Winkel oder Umgebung. Durch die Möglichkeit zum Umzugspreisvergleich bieten wir Ihnen volle Kostentransparenz.</p>
                        </div>
                        <div class="mission-button-wrapper">
                            <?= Button::render('MEHR ERFAHREN', '/kontakt/', 'accent'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Perfect For Section -->
    <?= AlternatingSection::render(
        'Umzugsservice Oestrich-Winkel: Perfekt für Privatkunden und Firmen',
        [
            'Ob Sie in Oestrich-Winkel ein neues Zuhause beziehen oder Ihr Unternehmen in neue Geschäftsräume verlegen – MUT Umzüge & Transport bietet individuelle Umzugslösungen für jeden Bedarf.',
            'Privatkunden profitieren von einem sensiblen Seniorenumzug, bei dem wir alle Schritte umsichtig und professionell übernehmen. Unser Ziel: Ein sicherer, entspannter Umzug ohne Stress.',
            'Für Unternehmen ermöglichen wir einen effizienten Firmenumzug – mit durchdachter Logistik, präziser Durchführung und minimalen Betriebsunterbrechungen. Unsere erfahrenen Umzugsplaner sorgen für eine optimale Koordination aller Abläufe.',
            'Durch den Umzugspreisvergleich behalten Sie stets die volle Kostenkontrolle – ohne versteckte Gebühren. Der Umzugsservice Oestrich-Winkel von MUT Umzüge & Transport – genau auf Ihre Bedürfnisse zugeschnitten.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/box-oestrich-winkel.webp',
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
        'Die Vorteile von MUT Umzüge & Transport in Oestrich-Winkel – Ihr Rundum-Sorglos-Umzugspartner',
        [
            'Mit dem Umzugsservice von MUT Umzüge & Transport wird Ihr Umzug in Oestrich-Winkel zu einem entspannten und durchdachten Erlebnis. Einer der größten Vorteile ist unsere individuelle Umzugsplanung: Wir entwickeln maßgeschneiderte Konzepte, die genau auf Ihre Bedürfnisse zugeschnitten sind – egal ob als Privatkunde, für einen Seniorenumzug oder im Rahmen eines Firmenumzugs.',
            'Ein weiterer Pluspunkt ist unsere Transparenz bei den Umzugspreisen. Durch die Möglichkeit zum Preisvergleich behalten Sie Ihre Umzugskosten stets im Blick. Wir bieten Ihnen faire, übersichtliche Angebote – ohne versteckte Gebühren –, damit Sie Ihre Umzugsentscheidung sicher und mit einem guten Gefühl treffen können.',
            'Unser erfahrenes Team arbeitet effizient, sorgfältig und zuverlässig – vom ersten Karton bis zum letzten Möbelstück. Ihnen steht immer ein persönlicher Ansprechpartner zur Seite, der alle Fragen klärt und den gesamten Umzugsprozess begleitet.',
            'Mit unserem umfassenden Rundum-Service erhalten Sie alle Leistungen aus einer Hand: vom Verpackungsmaterial über den sicheren Transport bis hin zum Schutz Ihrer Möbel durch eine gesetzlich vorgeschriebene Versicherung. Damit Sie sich voll und ganz auf Ihr neues Zuhause oder Ihren neuen Standort in Oestrich-Winkel freuen können – um den Rest kümmern wir uns.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/relocare-box-oestrich-winkel.jpg',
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
        'Weitere Vorteile unserer Leistungen',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Professioneller Transport',
                'text' => 'Unsere Profis behandeln Ihr Umzugsgut mit größter Sorgfalt und Erfahrung – für eine sichere Ankunft am Zielort.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Im Schadensfall sind Ihre Gegenstände gesetzlich versichert – für Ihre Sicherheit und Ihr Vertrauen.'
            ],
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Steuerfreier Umzug',
                'text' => 'Dank Umsatzsteuerformular ermöglichen wir steuerfreie Umzüge für Berechtigte – ideal für internationale Haushalte in Oestrich-Winkel und Umgebung.'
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
        'Rezensionen',
        'Lesen Sie, was unsere Kunden über ihren Umzug mit MUT Umzüge berichten, und überzeugen Sie sich von unserem zuverlässigen Service.',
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
        'Häufige Fragen zum Umzugsservice in Oestrich-Winkel',
        'Hier finden Sie Antworten auf die häufigsten Fragen rund um unseren Umzugsservice, damit Ihr Umzug so reibungslos wie möglich verläuft.',
        [
            [
                'question' => 'Bietet MUT Umzüge & Transport auch Umzüge innerhalb von Oestrich-Winkel an?',
                'answer' => 'Ja, wir übernehmen sowohl innerörtliche Umzüge in Oestrich-Winkel als auch Umzüge in umliegende Orte wie Eltville, Geisenheim oder Wiesbaden.'
            ],
            [
                'question' => 'Was kostet ein Umzug in Oestrich-Winkel?',
                'answer' => 'Die Kosten variieren je nach Umfang, Entfernung und gewünschten Zusatzleistungen. Wir bieten Ihnen eine transparente Preisübersicht und die Möglichkeit, verschiedene Umzugspreise zu vergleichen.'
            ],
            [
                'question' => 'Können kurzfristige Umzugstermine realisiert werden?',
                'answer' => 'Ja, in vielen Fällen können wir auch kurzfristige Umzüge organisieren – abhängig von der aktuellen Auslastung. Kontaktieren Sie uns möglichst frühzeitig.'
            ],
            [
                'question' => 'Gibt es spezielle Leistungen für Seniorenumzüge in Oestrich-Winkel?',
                'answer' => 'Absolut. Wir gehen besonders einfühlsam und rücksichtsvoll vor, übernehmen auf Wunsch das Ein- und Auspacken und beraten bei der Umzugsplanung speziell für ältere Menschen.'
            ],
            [
                'question' => 'Unterstützen Sie auch bei Firmen- und Gewerbeumzügen in Oestrich-Winkel?',
                'answer' => 'Ja. Für Unternehmen bieten wir maßgeschneiderte Lösungen mit minimalen Betriebsunterbrechungen und effizientem Ablauf.'
            ],
            [
                'question' => 'Wie läuft die Umzugsplanung ab?',
                'answer' => 'Nach einem ersten Gespräch oder einer Vor-Ort-Besichtigung erstellen wir ein individuelles Konzept mit Zeitplan, Transportmitteln und Personalbedarf – exakt auf Ihre Anforderungen abgestimmt.'
            ],
            [
                'question' => 'Was passiert, wenn beim Umzug etwas beschädigt wird?',
                'answer' => 'Ihr Umzugsgut ist gesetzlich versichert. Sollte es zu einem Schaden kommen, kümmern wir uns um eine unkomplizierte Abwicklung.'
            ],
            [
                'question' => 'Können US- oder NATO-Angehörige in Oestrich-Winkel steuerfrei umziehen?',
                'answer' => 'Ja, mit entsprechenden VAT-Formularen bieten wir steuerfreie Umzugsleistungen für berechtigte Personen an.'
            ],
            [
                'question' => 'Stellen Sie Verpackungsmaterial zur Verfügung?',
                'answer' => 'Gerne. Wir liefern Ihnen auf Wunsch stabile Umzugskartons, Packpapier, Stretchfolie und weiteres Material – vor dem Umzugstermin.'
            ],
            [
                'question' => 'Wie früh sollte man den Umzugstermin buchen?',
                'answer' => 'Je früher, desto besser – idealerweise vier bis sechs Wochen im Voraus. So sichern Sie sich Ihren Wunschtermin und ausreichend Planungszeit.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Ihren Umzug mit MUT Umzüge & Transport in Oestrich-Winkel planen!',
        [
            'Nutzen Sie den professionellen Umzugsservice für Oestrich-Winkel und gestalten Sie Ihren Umzug effizient, zuverlässig und stressfrei. Ob Gewerbeumzug, Seniorenumzug oder eine umfassende Umzugsplanung – wir bieten Ihnen individuelle Lösungen zu fairen Preisen.',
            'Zögern Sie nicht – sprechen Sie mit uns über Ihre Umzugswünsche. Unser freundliches Team steht Ihnen gerne zur Verfügung, um Sie persönlich zu beraten.',
            'Fordern Sie jetzt Ihr unverbindliches Angebot an und starten Sie mit uns in einen erfolgreichen Umzug in Oestrich-Winkel!'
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

