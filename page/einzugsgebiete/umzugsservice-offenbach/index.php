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
        'Umzugsservice Offenbach – Ihr Partner für Umzüge in Offenbach',
        'Mit unserem Umzugsservice Offenbach bieten wir Ihnen maßgeschneiderte Lösungen sowohl für private als auch gewerbliche Umzüge. Ob Seniorenumzug, Umzugsplanung oder Umzugspreise vergleichen – <a href="https://mut-umzug.de/">MUT Umzüge & Transport</a> aus <a href="https://de.wikipedia.org/wiki/Wiesbaden" target="_blank" rel="noopener">Wiesbaden</a> unterstützt Sie professionell und zuverlässig.',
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
        'Alles rund um den Umzugsservice Offenbach',
        [
            'The moving service Offenbach from MUT Umzüge & Transport offers you everything you need for a successful move. No matter whether you move as a private customer or company – we take care of every phase, from moving planning to final transport. Our experienced moving experts ensure that your move runs quickly and stress-free.
                For companies, we offer tailor-made solutions for a commercial move, so that your business processes are disturbed as little as possible. Even when it comes to a senior move, we are your trustworthy partner who stands by your side with sensitivity and respect. We help you implement your personal wishes and offer you fair moving prices.
                We also support you in comparing moving prices so that you know exactly what to expect – without financial surprises. Trust the professional moving service Offenbach from MUT Umzüge & Transport to make your move in Offenbach, Wiesbaden, and the surrounding area stress-free.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/most-offenbach.jpg',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Lösungen für jeden Umzug – lokal und international',
                'Sicherer Transport von Möbeln, Elektronik und empfindlichen Gegenständen',
                'Erfahrene Umzugsprofis, die ihr Handwerk beherrschen',
                'Flexibilität für kurzfristige Anfragen und Sonderwünsche'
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
                        <?= Image::render('/assets/images/einzugsgebiete/umzugsservice-offenbach/function-offenbach.webp'); ?>
                    </div>
                    <div class="mission-text">
                        <h2 class="mission-title">So funktioniert unser Umzugsservice Offenbach</h2>
                        <div class="mission-description">
                            <p>Unser Umzugsservice Offenbach von MUT Umzüge & Transport bietet Ihnen professionelle Rundum-Betreuung, damit Ihr Umzug so reibungslos wie möglich verläuft. Die Umzugsplanung ist der erste Schritt, den wir gemeinsam mit Ihnen durchführen. Wir nehmen uns Zeit, Ihre Bedürfnisse zu verstehen und erstellen einen individuellen Plan, der Ihren Umzugstermin, die Anzahl der benötigten Helfer und das passende Transportmaterial berücksichtigt.</p>
                            <p>Für Gewerbeumzüge bieten wir maßgeschneiderte Lösungen, die einen schnellen und effizienten Umzug Ihres Unternehmens ohne lange Wartezeiten gewährleisten. Bei Seniorenumzügen gehen wir besonders einfühlsam vor, damit sich auch ältere Menschen während des Umzugs wohl und sicher fühlen.</p>
                            <p>Sobald der Plan steht, kümmern wir uns um den Transport, verpacken Ihre Habseligkeiten fachgerecht und sorgen dafür, dass alles sicher am neuen Zielort ankommt. Zusätzlich bieten wir Ihnen die Möglichkeit, Umzugspreise zu vergleichen, damit Sie Ihre Umzugskosten stets im Blick behalten. Vertrauen Sie dem kompetenten Umzugsservice Offenbach von MUT Umzüge & Transport!</p>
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
        'Umzugsservice Offenbach: Perfekt auf die Bedürfnisse von Privatkunden und Firmen zugeschnitten',
        [
            'Der Umzugsservice Offenbach von MUT Umzüge & Transport ist genau auf die Bedürfnisse von Privatkunden und Unternehmen zugeschnitten. Egal, ob Sie als Privatperson in ein neues Zuhause ziehen oder als Firma einen Gewerbeumzug durchführen möchten – wir bieten Ihnen maßgeschneiderte Lösungen.',
            'Für Privatkunden sorgen wir für einen stressfreien Seniorenumzug, bei dem wir alles mit größter Sorgfalt und Rücksichtnahme durchführen. Es ist uns besonders wichtig, dass Sie sich während des gesamten Umzugsprozesses wohl und sicher fühlen.',
            'Für Unternehmen bieten wir einen schnellen und effizienten Gewerbeumzug, der Ihren Betriebsablauf so wenig wie möglich stört. Wir sorgen dafür, dass Ihre Büros oder Geschäftsräume pünktlich und sicher am neuen Standort in Offenbach bereitstehen. Mit unserer detaillierten Umzugsplanung sorgen wir für einen reibungslosen Ablauf.',
            'Zusätzlich bieten wir Ihnen die Möglichkeit, Umzugspreise zu vergleichen, damit Sie einen transparenten Kostenüberblick haben und die bestmögliche Entscheidung für Ihren Umzug treffen können. Der Umzugsservice Offenbach von MUT Umzüge & Transport passt sich individuell Ihren Bedürfnissen an – egal ob für Privat- oder Firmenumzüge.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/box-offenbach.jpeg',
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
        'Entdecken Sie die Top-Vorteile des Umzugsservice Offenbach von MUT Umzüge & Transport',
        [
            'Der Umzugsservice Offenbach von MUT Umzüge & Transport bietet Ihnen zahlreiche Vorteile, die Ihren Umzug zu einem stressfreien Erlebnis machen. Ein großer Vorteil ist unsere detaillierte Umzugsplanung, die es uns ermöglicht, den gesamten Umzug genau auf Ihre Bedürfnisse abzustimmen – egal ob Firmenumzug oder Seniorenumzug, wir passen unsere Leistungen individuell an.',
            'Ein weiterer Vorteil ist unsere Transparenz bei den Umzugspreisen. Sie können die Preise vorab vergleichen und sich auf faire, übersichtliche Angebote verlassen – ohne unerwartete Kosten und mit voller Kontrolle über Ihr Budget.',
            'Mit unserem erfahrenen Team profitieren Sie zudem von einem zuverlässigen und effizienten Service. Wir kümmern uns um den gesamten Transport, das Verpacken und den sicheren Transport Ihrer Möbel. Dank unserer langjährigen Erfahrung verläuft Ihr Umzug schnell, sicher und reibungslos. Vertrauen Sie MUT Umzüge & Transport – so einfach kann Umziehen in Offenbach sein!'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/relocare-box-offenbach.jpg',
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
        'Vorteile unserer Dienstleistungen',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Professioneller Transport',
                'text' => 'Unser Team sorgt dafür, dass Ihre Möbel sicher und unbeschädigt bei Ihnen ankommen. Mit unserer langjährigen Erfahrung garantieren wir höchste Sorgfalt.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Sie können beruhigt sein – wir versichern Ihr Hab und Gut während des gesamten Umzugs. Sollte etwas passieren, sind Sie rechtlich abgesichert.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Steuerfreier Umzug',
                'text' => 'NATO- und US-Soldaten profitieren von steuerfreien Umzugsdiensten durch Mehrwertsteuerformulare – für geringere Umzugskosten.'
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
        'Was Unsere Kunden über Uns sagen',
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
        'FAQ – Umzugsservice Offenbach von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Welche Leistungen umfasst der Umzugsservice Offenbach?',
                'answer' => 'Unser Umzugsservice beinhaltet die vollständige Umzugsplanung, Verpackung, Transport, Möbelmontage und auf Wunsch auch Einlagerung. Wir bieten Lösungen für Privat- und Gewerbeumzüge sowie Seniorenumzüge.'
            ],
            [
                'question' => 'Wie früh sollte ich meinen Umzug in Offenbach planen?',
                'answer' => 'Idealerweise mindestens 4–6 Wochen im Voraus, damit wir gemeinsam einen optimalen Zeitplan erstellen und Ihre Wünsche berücksichtigen können – bei kurzfristigen Anfragen sind wir aber auch flexibel.'
            ],
            [
                'question' => 'Kann ich Umzugspreise vorab vergleichen?',
                'answer' => 'Ja, wir erstellen Ihnen ein transparentes, unverbindliches Angebot. Auf Wunsch helfen wir Ihnen auch beim Vergleich mit anderen Anbietern, um die für Sie beste Lösung zu finden.'
            ],
            [
                'question' => 'Was kostet ein Umzug mit MUT Umzüge & Transport in Offenbach?',
                'answer' => 'Die Kosten hängen von Umfang, Entfernung und Zusatzleistungen ab. Ein kleines Apartment kostet meist weniger als ein kompletter Haushalt mit Möbelmontage und Verpackungsservice. Wir beraten Sie gerne individuell.'
            ],
            [
                'question' => 'Gibt es eine Versicherung für Schäden während des Umzugs?',
                'answer' => 'Ja, Ihr Umzugsgut ist gesetzlich versichert. Auf Wunsch bieten wir zusätzliche Transportversicherungen für besonders wertvolle Gegenstände an.'
            ],
            [
                'question' => 'Führt MUT auch Seniorenumzüge durch?',
                'answer' => 'Absolut. Seniorenumzüge führen wir besonders einfühlsam und mit Rücksicht auf persönliche Bedürfnisse durch. Unsere Mitarbeiter unterstützen auf Wunsch auch beim Aus- und Einpacken.'
            ],
            [
                'question' => 'Sind auch Umzüge außerhalb von Offenbach möglich?',
                'answer' => 'Ja, wir führen Umzüge regional, deutschlandweit und international durch – sowohl für Privatpersonen als auch Unternehmen.'
            ],
            [
                'question' => 'Welche Vorbereitungen sollte ich selbst treffen?',
                'answer' => 'Wir beraten Sie gerne bei der Vorbereitung. Falls Sie den Verpackungsservice nicht nutzen möchten, sollten Sie Kartons beschriften und zerbrechliche Dinge gut sichern.'
            ],
            [
                'question' => 'Wie lange dauert ein durchschnittlicher Umzug in Offenbach?',
                'answer' => 'Das hängt vom Umfang ab. Ein Standardumzug innerhalb Offenbachs ist in der Regel an einem Tag machbar. Größere oder weiter entfernte Umzüge können entsprechend mehr Zeit benötigen.'
            ],
            [
                'question' => 'Wie kann ich ein Angebot für meinen Umzug anfordern?',
                'answer' => 'Ganz einfach über unser Kontaktformular, telefonisch oder per E-Mail. Wir beraten Sie unverbindlich und erstellen ein Angebot, das genau auf Ihre Bedürfnisse zugeschnitten ist.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Planen Sie jetzt Ihren Umzug mit MUT Umzüge & Transport!',
        [
            'Nutzen Sie den Umzugsservice Offenbach von MUT Umzüge & Transport, um Ihren Umzug stressfrei und effizient zu gestalten! Ob Gewerbeumzug, Seniorenumzug oder umfassende Umzugsplanung – wir bieten Ihnen maßgeschneiderte Lösungen zu fairen Umzugspreisen.',
            'Zögern Sie nicht länger und lassen Sie uns Ihren Umzug gemeinsam perfekt organisieren. Kontaktieren Sie uns noch heute, um Ihre individuellen Bedürfnisse zu besprechen und die besten Angebote für Ihren Umzug in Offenbach und Umgebung zu erhalten. Unser Team ist bereit, Ihnen zu helfen – schnell, zuverlässig und professionell.',
            'Fordern Sie jetzt Ihr persönliches Angebot an und starten Sie Ihren Umzug mit uns!'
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

