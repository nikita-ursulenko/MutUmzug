<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/regionaler-und-uberregionaler-umzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Regionaler und Überregionaler Umzug mit MUT Umzüge & Transport - Flexibel und Zuverlässig</h1>
                <div class="umzug-hero-description">
                    <p>Ob Sie innerhalb Ihrer Stadt oder in eine entfernte Region umziehen - bei MUT Umzüge & Transport sind wir Ihr verlässlicher Partner für regionale und überregionale Umzüge. Unser erfahrenes Team steht für Flexibilität, Professionalität und eine sorgfältige Abwicklung, damit Ihr Umzug reibungslos und stressfrei verläuft, egal wie weit die Reise geht.</p>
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
                'title' => 'Überblick',
                'paragraphs' => [
                    'Ein Umzug innerhalb Ihrer Stadt oder in der näheren Umgebung kann trotz der kürzeren Distanz Herausforderungen mit sich bringen. Wir sind mit den Gegebenheiten vor Ort bestens vertraut und wissen, wie wichtig es ist, den Umzug effizient zu gestalten.',
                    'Planen Sie einen Umzug in eine andere Stadt oder gar ein anderes Land? Ein überregionaler Umzug erfordert eine gründliche Planung und Organisation. Wir bei MUT Umzüge & Transport sind bestens darauf vorbereitet und bieten Ihnen umfassende Unterstützung für Ihren Umzug.'
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Wir legen großen Wert auf Diskretion und Vertraulichkeit und sorgen dafür, dass alle persönlichen Informationen und Umzugsdetails vertraulich behandelt werden.',
                'features' => [
                    [
                        'title' => 'Regionaler Umzug - Ihr Umzugsexperte vor Ort',
                        'text' => 'Ein Umzug innerhalb Ihrer Stadt oder in der näheren Umgebung kann trotz der kürzeren Distanz Herausforderungen mit sich bringen. Wir sind mit den Gegebenheiten vor Ort bestens vertraut und wissen, wie wichtig es ist, den Umzug effizient zu gestalten. Unser regionaler Umzugsservice bietet Ihnen eine zeitnahe Planung und Organisation, eine professionelle Verpackung Ihrer Habseligkeiten, erfahrene Mitarbeiter und eine pünktliche und zuverlässige Durchführung.'
                    ],
                    [
                        'title' => 'Überregionaler Umzug - Komfortabel und Sicher',
                        'text' => 'Planen Sie einen Umzug in eine andere Stadt oder gar ein anderes Land? Ein überregionaler Umzug erfordert eine gründliche Planung und Organisation. Wir bei MUT Umzüge & Transport sind bestens darauf vorbereitet und bieten Ihnen: eine umfassende Beratung und Planung, die Möglichkeit Ihre persönlichen Anforderungen zu berücksichtigen, einen zuverlässigen Transport Ihrer Güter, Unterstützung bei Zoll- und Einreisebestimmungen und die Gewissheit, dass Ihr Umzug in den Händen erfahrener Profis liegt.'
                    ],
                    [
                        'title' => 'Vertrauen Sie auf unsere Erfahrung',
                        'text' => 'Wir legen großen Wert auf Diskretion und Vertraulichkeit und sorgen dafür, dass alle persönlichen Informationen und Umzugsdetails Ihrer Mitarbeiterinnen und Mitarbeiter vertraulich behandelt werden. Unsere geschulten Mitarbeiterinnen und Mitarbeiter gehen mit höchster Sensibilität vor und gewährleisten einen vertrauensvollen Umgang mit allen Belangen rund um den Mitarbeiterumzug.'
                    ]
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Unser erfahrenes Team steht für Flexibilität, Professionalität und eine sorgfältige Abwicklung, damit Ihr Umzug reibungslos und stressfrei verläuft.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Beratung und Planung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Maßgeschneiderte Lösung'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Professionelle Verpackung'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Sicherer Transport'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Zuverlässige Durchführung'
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
                                <strong class="umzug-included-title">Zeitnahe Planung:</strong>
                                <span class="umzug-included-text">Eine zeitnahe Planung und Organisation, damit Ihr Umzug reibungslos vonstatten geht.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Professionelle Verpackung:</strong>
                                <span class="umzug-included-text">Eine professionelle Verpackung Ihrer Habseligkeiten, um Transportschäden zu vermeiden.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Erfahrene Mitarbeiter:</strong>
                                <span class="umzug-included-text">Erfahrene Mitarbeiter, die Ihr Eigentum sicher und sorgfältig in Ihr neues Zuhause bringen.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Pünktliche Durchführung:</strong>
                                <span class="umzug-included-text">Eine pünktliche und zuverlässige Durchführung, damit Sie schnell in Ihrem neuen Heim ankommen.</span>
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

