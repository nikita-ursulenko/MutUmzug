<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/nationaler-umzug-wiesbaden/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Nationaler Umzug Wiesbaden mit MUT Umzüge & Transport</h1>
                <div class="umzug-hero-description">
                    <p>Planen Sie einen nationalen Umzug Wiesbaden? Wir bieten Ihnen professionellen Umzugsservice Deutschland für Ihren Inlandsumzug oder Fernumzug. Vertrauen Sie auf die Experten von MUT Umzüge & Transport, Ihrem zuverlässigen Partner für Umzüge innerhalb Deutschlands.</p>
                </div>
            </div>
            <div class="umzug-hero-image-wrapper">
                <?= Image::render('/assets/images/lagerhouse/umzug.jpg', 'Umzug - MUT Umzüge & Transport', ['class' => 'umzug-hero-image']); ?>
            </div>
        </div>
    </section>

    <?= UmzugContentSection::render(
        [
            'overview' => [
                'title' => 'Alles über den Nationalen Umzug Wiesbaden',
                'paragraphs' => [
                    'Ein nationaler Umzug Wiesbaden ist mehr als nur das Verpacken von Möbeln und Kisten – es ist ein gut geplanter Prozess, der Ihre gesamte Umzugserfahrung erleichtern kann. Bei MUT Umzüge & Transport bieten wir Ihnen nicht nur einen Umzugsservice Deutschland, sondern auch maßgeschneiderte Lösungen für Ihren Inlandsumzug oder Fernumzug. Egal, ob Sie innerhalb Deutschlands umziehen oder von einer weit entfernten Stadt in Wiesbaden starten, wir sorgen dafür, dass Ihr Umzug sicher und effizient verläuft.',
                    'Mit unserer jahrelangen Erfahrung wissen wir, dass jeder Umzug individuell ist. Daher bieten wir Ihnen nicht nur Transport, sondern auch einen Rundum-Service: vom Packen der Kartons bis zum sicheren Transport Ihrer wertvollen Möbel. Als Ihr zuverlässiger Partner für einen nationalen Umzug Wiesbaden stellen wir sicher, dass Ihr Umzug stressfrei abläuft, damit Sie sich ganz auf den Start in Ihrem neuen Zuhause konzentrieren können. Vertrauen Sie auf den Umzugsservice von MUT Umzüge & Transport – Ihrem Experten für Umzüge innerhalb Deutschlands.'
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Maßgeschneiderte Umzugslösungen für nationale Umzüge ab Wiesbaden. Wir bieten individuelle Lösungen für jeden Umzug – lokal und international.',
                'features' => [
                    [
                        'title' => 'Individuelle Lösungen',
                        'text' => 'Individuelle Lösungen für jeden Umzug – lokal und international. Wir passen unsere Dienstleistungen an Ihre spezifischen Bedürfnisse an.'
                    ],
                    [
                        'title' => 'Sicherer Transport',
                        'text' => 'Sicherer Transport von Möbeln, Elektronik und empfindlichen Gegenständen. Wir gewährleisten, dass Ihre Habseligkeiten sicher und unbeschädigt ankommen.'
                    ],
                    [
                        'title' => 'Erfahrene Umzugsprofis',
                        'text' => 'Erfahrene Umzugsprofis, die ihre Arbeit beherrschen. Unser Team verfügt über langjährige Erfahrung im Umzugsservice Deutschland.'
                    ],
                    [
                        'title' => 'Flexibilität',
                        'text' => 'Flexibilität bei kurzfristigen Anfragen und besonderen Anforderungen. Wir passen uns Ihren Zeitplänen und Bedürfnissen an.'
                    ],
                    [
                        'title' => 'Perfekt abgestimmt auf Privatkunden und Unternehmen',
                        'text' => 'Ein nationaler Umzug Wiesbaden mit MUT Umzüge & Transport ist genau auf die unterschiedlichen Anforderungen von Privatkunden und Unternehmen abgestimmt. Ob Sie als Privatperson in eine neue Wohnung ziehen oder ein Unternehmen einen Inlandsumzug innerhalb Deutschlands plant, wir bieten für jedes Vorhaben den passenden Service.'
                    ]
                ]
            ],
            'how_it_works' => [
                'title' => 'So funktioniert unser Nationaler Umzug Wiesbaden',
                'intro' => 'Ein nationaler Umzug Wiesbaden mit MUT Umzüge & Transport läuft in mehreren gut abgestimmten Schritten ab, um Ihnen den bestmöglichen Service zu bieten.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Persönliche Beratung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Detaillierte Planung'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Sorgfältige Verpackung'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Sicherer Transport'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Zusatzleistungen'
                    ]
                ]
            ]
        ],
        [
            'section_class' => 'umzug-content-section'
        ]
    ); ?>

    <section class="umzug-gallery-section">
        <div class="umzug-gallery-container container">
            <div class="umzug-gallery-wrapper">
                <div class="umzug-gallery-item umzug-gallery-item-large">
                    <?= Image::render('/assets/images/lagerhouse/umzug/cta1.png', 'Umzugsservice Galerie - MUT Umzüge & Transport', ['class' => 'umzug-gallery-image']); ?>
                </div>
                <div class="umzug-gallery-item umzug-gallery-item-small">
                    <?= Image::render('/assets/images/lagerhouse/umzug/cta2.jpg', 'Umzugsservice Galerie - MUT Umzüge & Transport', ['class' => 'umzug-gallery-image']); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="umzug-info-section">
        <div class="umzug-info-container container">
            <div class="umzug-info-content">
                <!-- What is included -->
                <div class="umzug-info-block">
                    <div class="umzug-info-header">
                        <h5 class="umzug-info-title">Was enthalten ist</h5>
                        <ul class="umzug-included-list">
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Fachgerechter Transport:</strong>
                                <span class="umzug-included-text">Unser Team sorgt dafür, dass Ihre Möbel sicher und unbeschädigt ankommen. Mit unserer langjährigen Erfahrung garantieren wir höchste Sorgfalt.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Versicherungsschutz inklusive:</strong>
                                <span class="umzug-included-text">Sie können beruhigt sein – wir versichern Ihre Habseligkeiten während des gesamten Umzugs. Sollte etwas passieren, sind Sie gesetzlich abgesichert.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Steuerfrei Umziehen:</strong>
                                <span class="umzug-included-text">NATO- und US-Soldaten profitieren von steuerfreien Umzugsservices durch VAT Forms – für weniger Umzugskosten.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Zusatzleistungen:</strong>
                                <span class="umzug-included-text">Wir bieten Ihnen auch Zusatzleistungen wie Möbelmontage und Entsorgung an, damit Ihr Umzug so stressfrei wie möglich verläuft.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Service areas -->
                <div class="umzug-info-block">
                    <div class="umzug-info-header">
                        <h5 class="umzug-info-title">Servicebereiche</h5>
                        <div class="umzug-service-areas">
                            <div class="umzug-service-area-tag">Frankfurt</div>
                            <div class="umzug-service-area-tag">Wiesbaden</div>
                            <div class="umzug-service-area-tag">Mainz</div>
                            <div class="umzug-service-area-tag">Offenbach</div>
                            <div class="umzug-service-area-tag">Oestrich-Winkel</div>
                            <div class="umzug-service-area-tag">Rüdesheim</div>
                            <div class="umzug-service-area-tag">Schlangenbad</div>
                            <div class="umzug-service-area-tag">Idstein</div>
                            <div class="umzug-service-area-tag">Groß-Gerau</div>
                            <div class="umzug-service-area-tag">Eschborn</div>
                            <div class="umzug-service-area-tag">Flörsheim</div>
                            <div class="umzug-service-area-tag">Ginsheim-Gustavsburg</div>
                            <div class="umzug-service-area-tag">Kelkheim</div>
                            <div class="umzug-service-area-tag">Kelsterbach</div>
                            <div class="umzug-service-area-tag">Mörfelden-Waldorf</div>
                            <div class="umzug-service-area-tag">Raunheim</div>
                            <div class="umzug-service-area-tag">Rüsselsheim</div>
                            <div class="umzug-service-area-tag">Trebur</div>
                            <div class="umzug-service-area-tag">Nauheim</div>
                            <div class="umzug-service-area-tag">Hofheim</div>
                        </div>
                    </div>
                </div>

                <!-- Contact info -->
                <?= OneServiceContact::render(['section_class' => 'umzug-contact-block']); ?>
            </div>
        </div>
    </section>

    <section class="umzug-testimonials-section">
        <div class="umzug-testimonials-container container">
            <div class="umzug-testimonials-header">
                <div class="umzug-testimonials-badge">
                    <span>BEWERTUNGEN</span>
                </div>
                <h2 class="umzug-testimonials-title">Erfolgsgeschichten unserer Kunden</h2>
            </div>
            <div class="umzug-testimonials-carousel-wrapper">
                <div class="umzug-testimonials-carousel">
                    <div class="umzug-testimonial-card">
                        <div class="umzug-testimonial-user">
                            <div class="umzug-testimonial-profile">
                                <?= Image::render('/assets/images/lagerhouse/umzug/reviews_person.jpg', 'Maxin Will - Product Manager', ['class' => 'umzug-testimonial-avatar']); ?>
                                <div class="umzug-testimonial-info">
                                    <div class="umzug-testimonial-name">Maxin Will</div>
                                    <div class="umzug-testimonial-role">Product Manager</div>
                                </div>
                            </div>
                            <div class="umzug-testimonial-quote-icon">
                                <?= Image::render('/assets/images/lagerhouse/umzug/review_icon.svg', 'Quote Icon', ['class' => 'umzug-quote-icon-svg']); ?>
                            </div>
                        </div>
                        <div class="umzug-testimonial-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamcoLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamco
                        </div>
                    </div>
                    <div class="umzug-testimonial-card">
                        <div class="umzug-testimonial-user">
                            <div class="umzug-testimonial-profile">
                                <?= Image::render('/assets/images/lagerhouse/umzug/reviews_person.jpg', 'Maxin Will - Product Manager', ['class' => 'umzug-testimonial-avatar']); ?>
                                <div class="umzug-testimonial-info">
                                    <div class="umzug-testimonial-name">Maxin Will</div>
                                    <div class="umzug-testimonial-role">Product Manager</div>
                                </div>
                            </div>
                            <div class="umzug-testimonial-quote-icon">
                                <?= Image::render('/assets/images/lagerhouse/umzug/review_icon.svg', 'Quote Icon', ['class' => 'umzug-quote-icon-svg']); ?>
                            </div>
                        </div>
                        <div class="umzug-testimonial-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamcoLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamco
                        </div>
                    </div>
                    <div class="umzug-testimonial-card">
                        <div class="umzug-testimonial-user">
                            <div class="umzug-testimonial-profile">
                                <?= Image::render('/assets/images/lagerhouse/umzug/reviews_person.jpg', 'Maxin Will - Product Manager', ['class' => 'umzug-testimonial-avatar']); ?>
                                <div class="umzug-testimonial-info">
                                    <div class="umzug-testimonial-name">Maxin Will</div>
                                    <div class="umzug-testimonial-role">Product Manager</div>
                                </div>
                            </div>
                            <div class="umzug-testimonial-quote-icon">
                                <?= Image::render('/assets/images/lagerhouse/umzug/review_icon.svg', 'Quote Icon', ['class' => 'umzug-quote-icon-svg']); ?>
                            </div>
                        </div>
                        <div class="umzug-testimonial-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamcoLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamco
                        </div>
                    </div>
                </div>
            </div>
            <div class="umzug-testimonials-pagination">
                <button class="umzug-pagination-dot umzug-pagination-dot-active" data-index="0"></button>
                <button class="umzug-pagination-dot" data-index="1"></button>
                <button class="umzug-pagination-dot" data-index="2"></button>
            </div>
        </div>
    </section>

    <?= OtherServicesSection::render(
        'Verbundener Service',
        'Andere Dienstleistungen',
        'Erkunden Sie unser vollständiges Angebot an Umzugsdienstleistungen, die auf jede Anforderung zugeschnitten sind – von lokalen Umzügen bis hin zu sicherer Lagerung und professioneller Verpackung.',
        'Alle Dienstleistungen ansehen',
        '/lagerhaus/',
        [
            [
                'image' => '/assets/images/lagerhouse/umzug/cta_black.jpg',
                'title' => 'Geschäftsumzüge',
                'description' => 'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.',
                'link' => '/lagerhaus/'
            ],
            [
                'image' => '/assets/images/lagerhouse/umzug/cta_black.jpg',
                'title' => 'Geschäftsumzüge',
                'description' => 'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.',
                'link' => '/lagerhaus/'
            ],
            [
                'image' => '/assets/images/lagerhouse/umzug/cta_black.jpg',
                'title' => 'Geschäftsumzüge',
                'description' => 'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.',
                'link' => '/lagerhaus/'
            ],
            [
                'image' => '/assets/images/lagerhouse/umzug/cta_black.jpg',
                'title' => 'Geschäftsumzüge',
                'description' => 'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.',
                'link' => '/lagerhaus/'
            ]
        ],
        [
            'section_class' => 'other-services-section'
        ]
    ); ?>

        <?= ContactForm::render(
            'Kontaktieren Sie uns',
            'Senden Sie uns Ihre Anfrage – wir melden uns zeitnah zurück und besprechen alle Details zu Ihrem Umzug.',
            [
                'section_class' => 'contact-form-section'
            ]
        );
        ?>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

