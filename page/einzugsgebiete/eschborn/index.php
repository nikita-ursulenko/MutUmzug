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
        'Umzugsservice Eschborn – Ihr Partner für Umzüge in Eschborn und Umgebung',
        'Mit unserem <strong>Umzugsservice Eschborn</strong> bieten wir Ihnen individuelle Lösungen für Privat- und Firmenumzüge. Ob Seniorenumzug, detaillierte Umzugsplanung oder das Vergleichen von Umzugspreisen – <strong>MUT Umzüge & Transport aus Wiesbaden</strong> ist Ihr professioneller Partner für reibungslose Umzüge in Eschborn und der Region.',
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
        'Alles über den Umzugsservice Eschborn',
        [
            'Der Umzugsservice Eschborn von MUT Umzüge & Transport bietet Ihnen alle Leistungen aus einer Hand – von der ersten Beratung über das Verpacken bis hin zum sicheren Transport. Ganz gleich, ob Sie als Privatperson in einen neuen Wohnraum ziehen oder als Unternehmen einen Standortwechsel planen, wir begleiten Sie Schritt für Schritt.',
            'Für Unternehmen entwickeln wir maßgeschneiderte Konzepte, um Geschäftsunterbrechungen beim Gewerbeumzug zu minimieren. Bei einem Seniorenumzug legen wir besonderen Wert auf Sensibilität und Vertrauen. Sie profitieren zudem davon, dass wir Ihnen helfen, Umzugspreise zu vergleichen – für maximale Transparenz ohne versteckte Kosten.',
            'Unser Umzugsservice ist nicht nur in Eschborn, sondern auch in umliegenden Ortschaften wie Geisenheim, Eltville, Oestrich-Winkel und dem Rheingau aktiv. Verlassen Sie sich auf Erfahrung, Verlässlichkeit und faire Preise – mit MUT Umzüge & Transport an Ihrer Seite.'
        ],
        '/assets/images/einzugsgebiete/eschborn/most-eschborn.png',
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
        'So funktioniert unser Umzugsservice in Eschborn',
        [
            'Mit MUT Umzüge & Transport starten Sie stressfrei in Ihr neues Zuhause oder Büro. Unser Umzugsservice Eschborn beginnt mit einer persönlichen Beratung und einer präzisen Planung. Wir erstellen mit Ihnen einen individuellen Umzugsplan: von Umzugsdatum über Materialeinsatz bis zur Anzahl der Helfer.',
            'Für Seniorenumzüge nehmen wir uns besonders viel Zeit und sorgen für einen ruhigen, sicheren Ablauf. Gewerbekunden profitieren von schneller Durchführung bei minimalen Ausfallzeiten. Nach der Planung folgt die fachgerechte Verpackung, Verladung und der sichere Transport Ihres Inventars. Natürlich helfen wir Ihnen auch dabei, Angebote und Umzugspreise zu vergleichen, damit Sie volle Kostentransparenz haben.'
        ],
        '/assets/images/einzugsgebiete/eschborn/function-eschborn.png',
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
        'Umzugsservice Eschborn: Für Privatpersonen & Firmen',
        [
            'Ob Eigenheim, Mietwohnung, Büro oder Ladenlokal – unser Umzugsservice in Eschborn ist auf verschiedenste Anforderungen vorbereitet.',
            'Für Privatkunden bieten wir besonders beim Seniorenumzug einen sensiblen, persönlichen Service, der auf Ihre Bedürfnisse eingeht.',
            'Gewerbliche Umzüge realisieren wir so, dass der laufende Betrieb möglichst nicht gestört wird – mit durchdachter Planung, starker Logistik und termintreuer Ausführung.',
            'Zusätzlich erhalten Sie transparente Preisangebote, damit Sie gut informiert Ihre Entscheidung treffen können.'
        ],
        '/assets/images/einzugsgebiete/eschborn/box-eschborn.png',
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
        'Ihre Vorteile mit MUT Umzüge & Transport in Eschborn',
        [
            'Mit MUT Umzüge & Transport genießen Sie zahlreiche Vorteile, die Ihren Umzug in Eschborn besonders angenehm und effizient gestalten. Unsere detaillierte Planung orientiert sich exakt an Ihren individuellen Wünschen – ganz gleich, ob es sich um einen privaten oder gewerblichen Umzug handelt. Dank des transparenten Preisvergleichs behalten Sie stets den Überblick über die Kosten und treffen fundierte Entscheidungen ohne böse Überraschungen.',
            'Wir bieten Ihnen alle Leistungen aus einer Hand – vom Verpacken über den sicheren Transport bis hin zur Möbelmontage. Dabei arbeiten wir stets pünktlich, diskret und professionell, auch bei sensiblen Umzügen wie Seniorenumzügen oder Betriebsverlagerungen. Als regional verwurzeltes Unternehmen mit Sitz in Wiesbaden kennen wir die Gegebenheiten in Eschborn und dem gesamten Rheingau bestens – das spart Zeit, Wege und Nerven.',
            'Vertrauen Sie auf Erfahrung, Qualität und echte Kundennähe – für einen sorgenfreien Umzug mit persönlichem Service.'
        ],
        '/assets/images/einzugsgebiete/eschborn/relocare-box-eschborn.png',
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



    <!-- Advantages Section - All 5 blocks -->
    <section class="advantages-section advantages-full-section">
        <div class="container" style="text-align: center;">
            <div style="max-width: 70%; margin: 0 auto;">

                <h2 class="">Ihre Vorteile mit dem Umzugsservice Eschborn von MUT Umzüge & Transport</h2>
                <br>
                <p>Unser Team steht für Qualität, Zuverlässigkeit und einen serviceorientierten Ablauf. Die wichtigsten Pluspunkte im Überblick:</p>
                <br>
            </div>
            <!-- First Row - 3 blocks -->
            <div class="process-steps">
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                    </div>
                    <h3 class="process-title">Detaillierte Umzugsplanung</h3>
                    <p class="process-description">exakt zugeschnitten auf Ihre Bedürfnisse</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/contact.svg'); ?>
                    </div>
                    <h3 class="process-title">Faire und transparente Preise</h3>
                    <p class="process-description">keine versteckten Kosten</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                    </div>
                    <h3 class="process-title">Zuverlässiges</h3>
                    <p class="process-description">Team mit langjähriger Erfahrung</p>
                </div>
            </div>

            <!-- Second Row - 2 blocks -->
            <div class="advantages-bottom-wrapper">
                <div class="advantages-bottom-margin">
                    <div class="advantages-bottom-card">
                        <div class="advantages-bottom-content">
                            <div class="advantages-bottom-icon-wrapper">
                                <div class="advantages-bottom-icon">
                                    <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                                </div>
                            </div>
                            <div class="advantages-bottom-text-wrapper">
                                <h3 class="advantages-bottom-title">Sicherer Transport</h3>
                                <p class="advantages-bottom-description">inklusive Verpackungsmaterial und Versicherung</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="advantages-bottom-margin">
                    <div class="advantages-bottom-card">
                        <div class="advantages-bottom-content">
                            <div class="advantages-bottom-icon-wrapper">
                                <div class="advantages-bottom-icon">
                                    <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                                </div>
                            </div>
                            <div class="advantages-bottom-text-wrapper">
                                <h3 class="advantages-bottom-title">VAT-Form-Unterstützung für US- und NATO-Angehörige –</h3>
                                <p class="advantages-bottom-description">steuerfrei umziehen</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Button at the bottom -->
            <div class="process-cta">
                <?= Button::render('Angebot anfragen', '/kontakt/', 'primary'); ?>
            </div>
        </div>
    </section>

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
        [
            [
                'question' => 'Wie lange im Voraus sollte ich meinen Umzug planen?',
                'answer' => 'Idealerweise sollten Sie Ihren Umzug 4–6 Wochen im Voraus planen, damit ausreichend Zeit für die Organisation, Terminabsprachen und mögliche Behördengänge bleibt. Kurzfristige Umzüge sind aber auch möglich – sprechen Sie uns einfach an.'
            ],
            [
                'question' => 'Können kurzfristige Umzüge organisiert werden?',
                'answer' => 'Ja, wir bieten auch kurzfristige Umzugslösungen an. Dank unseres flexiblen Teams und klarer Strukturen können wir in vielen Fällen auch sehr kurzfristige Umzüge realisieren – je nach Kapazität.'
            ],
            [
                'question' => 'Wie läuft ein Seniorenumzug ab?',
                'answer' => 'Ein Seniorenumzug erfolgt bei uns besonders rücksichtsvoll und mit viel Feingefühl. Wir übernehmen auf Wunsch die komplette Organisation, den Abbau, Verpackungsarbeiten, Transport und Aufbau – damit sich Senioren sicher und begleitet fühlen.'
            ],
            [
                'question' => 'Welche Leistungen sind im Preis enthalten?',
                'answer' => 'In unseren Angeboten sind Beratung, Umzugsplanung, Transport, Be- und Entladen sowie die gesetzliche Versicherung enthalten. Zusätzliche Leistungen wie Verpackungsmaterial oder Montageservice können individuell ergänzt werden.'
            ],
            [
                'question' => 'Was kostet ein Umzug in Eschborn?',
                'answer' => 'Die Kosten hängen von Umfang, Entfernung, Stockwerk, Sonderwünschen und Aufwand ab. Nach einem kurzen Beratungsgespräch erstellen wir Ihnen ein transparentes, unverbindliches Angebot – zugeschnitten auf Ihre Anforderungen.'
            ],
            [
                'question' => 'Wie funktioniert der Preisvergleich?',
                'answer' => 'Wir helfen Ihnen, verschiedene Leistungsangebote und Umzugspreise transparent zu vergleichen. Dabei beraten wir Sie, welche Leistungen Sie wirklich benötigen – ohne versteckte Kosten oder unnötige Zusatzposten.'
            ],
            [
                'question' => 'Kann ich Umzugskartons über Sie beziehen?',
                'answer' => 'Ja, wir bieten stabile Umzugskartons, Kleiderboxen und Verpackungsmaterialien zur Miete oder zum Kauf an. Auf Wunsch liefern wir sie rechtzeitig vor dem Umzug zu Ihnen nach Hause.'
            ],
            [
                'question' => 'Gibt es einen Ein- und Auspackservice?',
                'answer' => 'Gerne übernehmen wir das Ein- und Auspacken Ihrer Möbel, Kleidung und Haushaltsgegenstände – sorgfältig, strukturiert und sicher. Dieser Service ist besonders bei Seniorenumzügen oder beruflich stark eingebundenen Personen beliebt.'
            ],
            [
                'question' => 'Ist mein Hab und Gut versichert?',
                'answer' => 'Ja, Ihre Umzugsgüter sind bei uns während Transport und Handling gesetzlich versichert. Auf Wunsch bieten wir zusätzliche Versicherungen für besonders wertvolle oder empfindliche Gegenstände an.'
            ],
            [
                'question' => 'Gibt es spezielle Angebote für Firmenumzüge?',
                'answer' => 'Ja, wir bieten individuelle Konzepte für Gewerbeumzüge, inklusive Abend- oder Wochenendumzügen, um Ausfallzeiten zu minimieren. Unsere Lösungen sind flexibel, effizient und auf Ihr Geschäft abgestimmt.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Ihren Umzug mit MUT Umzüge & Transport in Eschborn planen!',
        [
            'Nutzen Sie unseren professionellen Umzugsservice Eschborn, um stressfrei, organisiert und zum fairen Preis umzuziehen – egal ob privat oder gewerblich.',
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

