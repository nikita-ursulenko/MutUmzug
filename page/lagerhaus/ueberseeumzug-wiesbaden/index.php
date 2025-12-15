<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/ueberseeumzug-wiesbaden/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Überseeumzug Wiesbaden – Ihr Partner für stressfreie Umzüge mit MUT Umzüge & Transport</h1>
                <div class="umzug-hero-description">
                    <p>Planen Sie einen Überseeumzug Wiesbaden? MUT Umzüge & Transport hilft Ihnen mit professionellem Service beim Umzug nach Übersee. Wir bieten Ihnen alles rund um den Internationalen Seetransport, die Übersee-Umzugsspedition und den Fernumzug Übersee.</p>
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
                'title' => 'Alles über Überseeumzug Wiesbaden',
                'paragraphs' => [
                    'Ein Überseeumzug Wiesbaden ist eine große Herausforderung, aber mit der Unterstützung von MUT Umzüge & Transport wird der ganze Prozess unkompliziert und stressfrei. Wenn Sie in eine andere Ecke der Welt umziehen möchten, sei es aus beruflichen oder privaten Gründen, bieten wir Ihnen alles, was Sie für einen reibungslosen Umzug benötigen. Unsere erfahrenen Experten begleiten Sie von der ersten Planung bis zum endgültigen Zielort. Dabei kümmern wir uns um alles, von der sicheren Verpackung Ihrer Habseligkeiten bis zum Internationalen Seetransport.',
                    'Der Umzug nach Übersee erfordert eine detaillierte Organisation. Es gibt viele logistische Aspekte zu beachten, von Zollbestimmungen bis hin zu den besten Transportwegen. Wir helfen Ihnen, den richtigen Plan zu erstellen, damit Sie sich keine Sorgen machen müssen. Unser Service umfasst auch die Übersee-Umzugsspedition, die eine zuverlässige Durchführung des Umzugs sicherstellt. Zudem bieten wir Ihnen Unterstützung beim Fernumzug Übersee, um auch große Distanzen mit größter Sorgfalt und Effizienz zu überbrücken. Vertrauen Sie auf unsere Erfahrung, um Ihren Überseeumzug Wiesbaden problemlos zu realisieren.'
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Professionelle Dienstleistungen für Überseeumzüge ab Wiesbaden. Wir bieten individuelle Lösungen für jeden Umzug – lokal und international.',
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
                        'text' => 'Erfahrene Umzugsprofis, die ihre Arbeit beherrschen. Unser Team verfügt über langjährige Erfahrung im Internationalen Seetransport und der Übersee-Umzugsspedition.'
                    ],
                    [
                        'title' => 'Flexibilität',
                        'text' => 'Flexibilität bei kurzfristigen Anfragen und besonderen Anforderungen. Wir passen uns Ihren Zeitplänen und Bedürfnissen an.'
                    ],
                    [
                        'title' => 'Perfekt abgestimmt auf Privatkunden und Unternehmen',
                        'text' => 'Ein Überseeumzug Wiesbaden mit MUT Umzüge & Transport ist speziell auf die Bedürfnisse von Privatkunden und Unternehmen zugeschnitten. Ganz gleich, ob Sie als Privatperson ins Ausland ziehen oder als Unternehmen einen Umzug nach Übersee organisieren müssen – wir bieten Ihnen maßgeschneiderte Lösungen.'
                    ]
                ]
            ],
            'how_it_works' => [
                'title' => 'So funktioniert unsere Überseeumzug Wiesbaden',
                'intro' => 'Ein Überseeumzug Wiesbaden mit MUT Umzüge & Transport ist gut durchdacht und strukturiert. Vom ersten Beratungsgespräch bis zum endgültigen Zielort sorgen wir für einen reibungslosen Ablauf.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Detaillierte Planung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Individueller Zeitplan'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Sichere Verpackung'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Internationaler Seetransport'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Zollabwicklung und Lieferung'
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
                                <strong class="umzug-included-title">Komplette Zollabwicklung:</strong>
                                <span class="umzug-included-text">Wir übernehmen die komplette Zollabwicklung, sodass Sie sich um nichts kümmern müssen.</span>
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

