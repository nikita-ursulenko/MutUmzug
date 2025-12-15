<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/kuechenumzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Küchenumzug mit MUT Umzüge & Transport - Ihre Küche, sicher und effizient transportiert</h1>
                <div class="umzug-hero-description">
                    <p>Ein Küchenumzug kann eine anspruchsvolle Aufgabe sein, da Küchenmöbel und -geräte oft schwer, sperrig und empfindlich sind. Bei MUT Umzüge & Transport sind wir darauf spezialisiert, Ihren Küchenumzug reibungslos und sicher zu gestalten. Vertrauen Sie uns, um Ihre Küche fachgerecht zu demontieren, zu transportieren und am neuen Ort wieder aufzubauen.</p>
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
                'title' => 'Sorgfältige Planung für Ihren Küchenumzug',
                'paragraphs' => [
                    'Unser erfahrenes Team steht Ihnen bei der Planung Ihres Küchenumzugs zur Seite. Wir nehmen uns die Zeit, Ihre individuellen Anforderungen zu verstehen und einen maßgeschneiderten Umzugsplan zu erstellen.',
                    'Von der Terminabstimmung bis zur Koordination mit anderen Umzugsdienstleistern - wir kümmern uns um jedes Detail, damit Ihr Küchenumzug reibungslos verläuft.',
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Ein Küchenumzug kann eine komplexe und anspruchsvolle Aufgabe sein. Bei uns verstehen wir, dass die Küche das Herz eines jeden Hauses ist. Daher bieten wir Ihnen einen spezialisierten Küchenumzugsservice, der sicherstellt, dass Ihre Küchengeräte und Einrichtungen sicher und effizient an Ihren neuen Standort transportiert werden.',
                'features' => [
                    [
                        'title' => 'Professionelle Demontage und Verpackung',
                        'text' => 'Die Demontage Ihrer Küchenelemente erfordert Fachkenntnisse, um Beschädigungen zu vermeiden. Unsere geschulten Mitarbeiter demontieren Ihre Küche professionell und verpacken sie sorgfältig, um Kratzer oder Brüche während des Transports zu verhindern. Wir verwenden hochwertiges Verpackungsmaterial und Schutzeinrichtungen, um Ihre Küchenmöbel und -geräte sicher zu lagern und zu transportieren.'
                    ],
                    [
                        'title' => 'Transport mit modernen Fahrzeugen',
                        'text' => 'Unser Fuhrpark verfügt über moderne Fahrzeuge mit speziellen Sicherheitseinrichtungen, um Ihre Küche während des Transports optimal zu schützen. Unsere Fahrer sind erfahren und sorgen dafür, dass Ihre Küchenelemente sicher am Zielort ankommen.'
                    ],
                    [
                        'title' => 'Fachgerechter Aufbau Ihrer Küche',
                        'text' => 'Nach dem Transport bauen wir Ihre Küche fachgerecht am neuen Ort wieder auf. Unsere versierten Mitarbeiter stellen sicher, dass alles wieder an seinem Platz ist und dass Ihre Küche voll funktionsfähig ist, damit Sie sich schnell in Ihrem neuen Zuhause zurechtfinden.'
                    ],
                    [
                        'title' => 'Zusätzliche Services für Ihren Komfort',
                        'text' => 'Bei Bedarf bieten wir zusätzliche Services an, um Ihren Küchenumzug so bequem wie möglich zu gestalten. Dazu gehören die Entsorgung alter Küchenmöbel, die Installation neuer Geräte und die Anpassung der Küche an die räumlichen Gegebenheiten am neuen Ort.'
                    ],
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Unser erfahrenes Team kümmert sich um die Demontage, den Transport und die Wiedermontage Ihrer Küche, damit Sie sich in Ihrem neuen Zuhause schnell wieder in Ihrer gewohnten Umgebung fühlen können.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Planung und Beratung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Professionelle Demontage'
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
                        'title' => 'Fachgerechter Aufbau'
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
                                <strong class="umzug-included-title">Professionelle Demontage:</strong>
                                <span class="umzug-included-text">Fachgerechte Demontage Ihrer Küchenelemente durch geschulte Mitarbeiter, um Beschädigungen zu vermeiden.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Sorgfältige Verpackung:</strong>
                                <span class="umzug-included-text">Hochwertiges Verpackungsmaterial und Schutzeinrichtungen für Ihre Küchenmöbel und -geräte.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Sicherer Transport:</strong>
                                <span class="umzug-included-text">Transport mit modernen Fahrzeugen mit speziellen Sicherheitseinrichtungen durch erfahrene Fahrer.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Fachgerechter Aufbau:</strong>
                                <span class="umzug-included-text">Wiedermontage Ihrer Küche am neuen Ort durch versierte Mitarbeiter, damit alles voll funktionsfähig ist.</span>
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
