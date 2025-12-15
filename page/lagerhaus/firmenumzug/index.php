<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/firmenumzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Firmenumzug mit MUT Umzüge & Transport - Für einen reibungslosen Neustart</h1>
                <div class="umzug-hero-description">
                    <p>Ein Firmenumzug ist ein bedeutsamer Schritt für jedes Unternehmen und erfordert eine professionelle und gut durchdachte Umsetzung. Bei MUT Umzüge & Transport stehen wir Ihnen als zuverlässiger Partner zur Seite, um Ihren Firmenumzug reibungslos und effizient zu gestalten. Unser Ziel ist es, dass Ihr Unternehmen nahtlos in den neuen Räumlichkeiten durchstarten kann.</p>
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
                    'Ein Firmenumzug ist ein bedeutsamer Schritt für jedes Unternehmen und erfordert eine professionelle und gut durchdachte Umsetzung. Bei MUT Umzüge & Transport stehen wir Ihnen als zuverlässiger Partner zur Seite, um Ihren Firmenumzug reibungslos und effizient zu gestalten. Unser Ziel ist es, dass Ihr Unternehmen nahtlos in den neuen Räumlichkeiten durchstarten kann.',
                    'Unser erfahrenes Team arbeitet eng mit Ihnen zusammen, um Ihren Firmenumzug detailliert zu planen. Wir besprechen Ihre Anforderungen und Wünsche, um einen individuellen Umzugsplan zu erstellen, der optimal auf die Bedürfnisse Ihres Unternehmens zugeschnitten ist.',
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Wir verstehen, dass ein Firmenumzug mehr ist als nur ein Transport – es ist ein wichtiger Übergang für Ihr Unternehmen. Deshalb konzentrieren wir uns auf Zuverlässigkeit, Sicherheit und klare Kommunikation in jedem Schritt.',
                'features' => [
                    [
                        'title' => 'Professionelle Planung für Ihren Firmenumzug',
                        'text' => 'Unser erfahrenes Team arbeitet eng mit Ihnen zusammen, um Ihren Firmenumzug detailliert zu planen. Wir besprechen Ihre Anforderungen und Wünsche, um einen individuellen Umzugsplan zu erstellen, der optimal auf die Bedürfnisse Ihres Unternehmens zugeschnitten ist. Dabei berücksichtigen wir auch spezielle Anforderungen, die ein Firmenumzug mit sich bringen kann, wie die Minimierung von Ausfallzeiten oder die Sicherung von sensiblen Unternehmensdaten.'
                    ],
                    [
                        'title' => 'Effizienter Transport Ihrer Geschäftsausstattung',
                        'text' => 'Wir transportieren Ihre Geschäftsausstattung, Büromöbel, IT-Infrastruktur und sonstiges Inventar mit größter Sorgfalt und Effizienz. Unsere geschulten Mitarbeiter verpacken alles fachgerecht, um Transportschäden zu minimieren und gewährleisten eine sichere Beförderung Ihrer Unternehmensgüter.'
                    ],
                    [
                        'title' => 'Minimierung von Ausfallzeiten',
                        'text' => 'Wir wissen, dass Zeit im Geschäftsleben kostbar ist. Deshalb arbeiten wir effizient und termingerecht, um die Ausfallzeiten Ihres Unternehmens während des Firmenumzugs so gering wie möglich zu halten. Wir planen den Umzug so, dass Ihre Geschäftstätigkeit möglichst wenig beeinträchtigt wird.'
                    ],
                    [
                        'title' => 'Diskretion und Vertraulichkeit',
                        'text' => 'Bei einem Firmenumzug ist die Vertraulichkeit Ihrer Unternehmensdaten und sensiblen Informationen von größter Bedeutung. Unsere Mitarbeiter gehen mit höchster Diskretion vor und gewährleisten einen vertrauensvollen Umgang mit Ihren geschäftlichen Angelegenheiten.'
                    ],
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Unser Firmenumzugsservice wird in mehreren klar strukturierten Schritten durchgeführt, um Ihnen einen reibungslosen Ablauf zu gewährleisten.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Beratung und Planung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Vorbereitung und Verpackung'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Demontage und Transport'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Montage und Einrichtung'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Abschluss und Übergabe'
                    ],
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
                                <strong class="umzug-included-title">Demontage und Montage Ihrer Büromöbel:</strong>
                                <span class="umzug-included-text">Wir demontieren Ihre Büromöbel sorgfältig und setzen sie am neuen Standort wieder fachgerecht zusammen. Unsere Experten kümmern sich um jede Schraube und jeden Scharnier, damit Ihre Möbel in perfektem Zustand ankommen.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">IT-Transport und Einrichtung:</strong>
                                <span class="umzug-included-text">Unsere Spezialisten transportieren Ihre IT-Ausrüstung sicher und richten sie am neuen Standort professionell ein. Wir sorgen dafür, dass Ihre Computer, Server und Netzwerke schnell wieder einsatzbereit sind.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Möbel- und Inventarlagerung:</strong>
                                <span class="umzug-included-text">Falls zwischen Auszug und Einzug eine Wartezeit besteht, bieten wir sichere Lagerungsmöglichkeiten für Ihre Möbel und Ihr Inventar. Unsere Lagerräume sind klimakontrolliert und versichert.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Entsorgung und Recycling nicht mehr benötigter Gegenstände:</strong>
                                <span class="umzug-included-text">Wir helfen Ihnen bei der Entsorgung von nicht mehr benötigten Gegenständen und sorgen für umweltgerechtes Recycling. So können Sie sich auf das Wesentliche konzentrieren.</span>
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
