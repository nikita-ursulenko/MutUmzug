<?php
// Определяем корень проекта
// Файл находится в: /page/lagerhaus/umzug/index.php
// __DIR__ = /page/lagerhaus/umzug
// dirname(dirname(dirname(__DIR__))) = корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/umzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Umzüge über lange Distanzen</h1>
                <div class="umzug-hero-description">
                    <p>Egal, ob Sie für Arbeit, Familie oder einen Neuanfang umziehen — wir übernehmen alle schweren Aufgaben von Anfang bis Ende.</p>
                </div>
            </div>
            <div class="umzug-hero-image-wrapper">
                <?= Image::render('/assets/images/lagerhouse/umzug.jpg', 'Umzug auf lange Distanz - MUT Umzüge & Transport', ['class' => 'umzug-hero-image']); ?>
            </div>
        </div>
    </section>

    <?= UmzugContentSection::render(
        [
            'overview' => [
                'title' => 'Überblick',
                'paragraphs' => [
                    'Umzüge über lange Distanzen bringen einzigartige Herausforderungen mit sich - von sorgfältiger Planung und präziser Koordination bis hin zum sicheren Transport zwischen Städten oder sogar im ganzen Land. Wir spezialisieren uns darauf, große Umzüge klein erscheinen zu lassen, indem wir jedes Detail mit Professionalität und Sorgfalt handhaben.',
                    'Unsere Umzugsdienste über lange Distanzen sind auf Ihre Bedürfnisse zugeschnitten, egal, ob Sie für Arbeit, Familie oder einen Neuanfang umziehen. Mit unserem erfahrenen Team, transparenten Preisen und bundesweiter Abdeckung stellen wir sicher, dass Ihre Güter sicher reisen und pünktlich ankommen - egal wie weit Sie gehen.'
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Wir verstehen, dass ein Umzug über lange Distanzen mehr ist als nur eine Reise - es ist ein wichtiger Übergang im Leben. Deshalb konzentrieren wir uns auf Zuverlässigkeit, Sicherheit und klare Kommunikation in jedem Schritt.',
                'features' => [
                    [
                        'title' => 'Bundesweite Abdeckung:',
                        'text' => 'Egal wohin Sie gehen, wir bieten Dienstleistungen in wichtigen Städten und Bundesstaaten der USA an'
                    ],
                    [
                        'title' => 'Komplette Dienstleistungen:',
                        'text' => 'Von professioneller Verpackung bis zur Entladung am neuen Standort - wir übernehmen alles, sodass Sie keinen Finger rühren müssen.'
                    ],
                    [
                        'title' => 'Dedizierter Umzugs-Koordinator:',
                        'text' => 'Sie haben einen einzigen Ansprechpartner, der Ihren Umzug organisiert und ihn von Anfang bis Ende stressfrei hält.'
                    ],
                    [
                        'title' => 'Transparente Preise:',
                        'text' => 'Keine versteckten Gebühren oder Überraschungskosten - nur klare und ehrliche Schätzungen basierend auf Entfernung und Gewicht.'
                    ]
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Wir haben die Umzugserfahrung in einen einfachen 3-Schritte-Prozess vereinfacht, der Schnelligkeit, Sicherheit und Seelenfrieden gewährleistet. So verläuft Ihre Reise mit uns:',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Kostenloses Angebot erhalten'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Terminvereinbarung und Vorbereitung'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Umzug und Lieferung'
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
                                <strong class="umzug-included-title">Professionelle Verpackung und Auspacken:</strong>
                                <span class="umzug-included-text">Wir verpacken, schützen und organisieren Ihre Habseligkeiten sorgfältig und packen sie dann sicher in Ihrem neuen Zuhause aus.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Sichere Beladung und Transport:</strong>
                                <span class="umzug-included-text">Unsere erfahrenen Umzugshelfer verwenden moderne Ausrüstung und sichere Techniken, um sicherzustellen, dass alles sicher über lange Distanzen transportiert wird.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Möbelmontage und -demontage:</strong>
                                <span class="umzug-included-text">Wir demontieren Betten, Tische und andere Möbelstücke und montieren sie dann genau dort wieder zusammen, wo Sie sie brauchen.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Echtzeit-Verfolgung und Kommunikation:</strong>
                                <span class="umzug-included-text">Bleiben Sie mit regelmäßigen Updates und direktem Kontakt zu Ihrem persönlichen Umzugs-Koordinator auf dem Laufenden.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Grundversicherung:</strong>
                                <span class="umzug-included-text">Ihre Gegenstände sind mit einer Abdeckung geschützt, die den Industriestandards entspricht. Optionale Vollwertabdeckung verfügbar.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Service areas -->
                <div class="umzug-info-block">
                    <div class="umzug-info-header">
                        <h5 class="umzug-info-title">Servicebereiche</h5>
                        <div class="umzug-service-areas">
                            <div class="umzug-service-area-tag">New York</div>
                            <div class="umzug-service-area-tag">Washington</div>
                            <div class="umzug-service-area-tag">Pennsylvania</div>
                            <div class="umzug-service-area-tag">California</div>
                            <div class="umzug-service-area-tag">Illinois</div>
                            <div class="umzug-service-area-tag">Arizona</div>
                            <div class="umzug-service-area-tag">Florida</div>
                            <div class="umzug-service-area-tag">Georgia</div>
                            <div class="umzug-service-area-tag">Colorado</div>
                            <div class="umzug-service-area-tag">Texas</div>
                            <div class="umzug-service-area-tag">Newzlend</div>
                        </div>
                    </div>
                </div>

                <!-- Contact info -->
                <div class="umzug-info-block umzug-contact-block">
                    <div class="umzug-contact-wrapper">
                        <div class="umzug-contact-card umzug-contact-card-blue">
                            <div class="umzug-contact-icon-wrapper">
                                <?= Image::render('/assets/images/lagerhouse/umzug/call.svg', 'Kontakt Icon', ['class' => 'umzug-contact-icon']); ?>
                            </div>
                            <div class="umzug-contact-content">
                                <h6 class="umzug-contact-title">Kontaktieren Sie uns:</h6>
                                <a href="tel:+18005556767" class="umzug-contact-link">+1 (800) 555-6767</a>
                                <a href="mailto:exemplu@gmail.com" class="umzug-contact-link">exemplu@gmail.com</a>
                            </div>
                        </div>

                        <div class="umzug-contact-card umzug-contact-card-white">
                            <div class="umzug-contact-icon-wrapper umzug-contact-icon-black">
                                <?= Image::render('/assets/images/lagerhouse/umzug/location.svg', 'Standort Icon', ['class' => 'umzug-contact-icon']); ?>
                            </div>
                            <div class="umzug-contact-content">
                                <h6 class="umzug-contact-title umzug-contact-title-black">Büroadresse</h6>
                                <p class="umzug-contact-text">1234 Movers Lane, Houston, TX 77001</p>
                                <p class="umzug-contact-text">Verfügbar: 9:00 – 19:00 (Montag– Samstag)</p>
                            </div>
                        </div>
                    </div>
                </div>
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
                'address' => 'Chisinau, Republic of Moldova',
                'phone' => '061 123 456',
                'email' => 'example123@gmail.com'
            ],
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

