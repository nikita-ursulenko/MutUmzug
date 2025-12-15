<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/privatumzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Privatumzug mit MUT Umzüge & Transport</h1>
                <div class="umzug-hero-description">
                    <p>Planen Sie einen Privatumzug Wiesbaden in nächster Zeit? Bei MUT Umzüge & Transport stehen wir Ihnen mit unserem erfahrenen Team und unserer Expertise zur Seite, um Ihren Privatumzug zu einem reibungslosen und stressfreien Erlebnis zu machen.</p>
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
                'title' => 'Unsere maßgeschneiderte Lösungen',
                'paragraphs' => [
                    'Wir wissen, dass jeder Privatumzug einzigartig ist und individuelle Anforderungen mit sich bringt. Deshalb bieten wir maßgeschneiderte Lösungen, die auf Ihre spezifischen Bedürfnisse zugeschnitten sind. Egal, ob Sie in eine neue Wohnung, ein Haus oder ein anderes Land umziehen, unser professionelles Team unterstützt Sie von Anfang bis Ende.',
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Bei MUT Umzüge & Transport bieten wir Ihnen professionelle Dienstleistungen für Ihren Privatumzug, die höchste Qualität und Zuverlässigkeit garantieren.',
                'features' => [
                    [
                        'title' => 'Beratung und Planung',
                        'text' => 'Ein erfolgreicher Privatumzug beginnt mit einer gründlichen Planung. Unser Team steht Ihnen zur Seite, um alle Aspekte Ihres Umzugs zu besprechen und einen detaillierten Umzugsplan zu erstellen. Wir nehmen uns die Zeit, um Ihre Bedürfnisse und Wünsche zu verstehen, damit der Umzug reibungslos verläuft und Sie sich auf das Wesentliche konzentrieren können.'
                    ],
                    [
                        'title' => 'Sichere Verpackung und Transport',
                        'text' => 'Die Sicherheit Ihrer persönlichen Gegenstände liegt uns am Herzen. Unsere erfahrenen Umzugsspezialisten verpacken Ihre Möbel und Besitztümer mit äußerster Sorgfalt, um sie während des Transports optimal zu schützen. Wir verwenden hochwertiges Verpackungsmaterial und moderne Techniken, um Transportschäden zu minimieren und eine sichere Lieferung zu gewährleisten.'
                    ],
                    [
                        'title' => 'Modernste Ausstattung und Fahrzeuge',
                        'text' => 'Unsere Umzugsfahrzeuge sind mit fortschrittlicher Technologie und Sicherheitseinrichtungen ausgestattet, um einen reibungslosen Transport Ihrer Güter zu gewährleisten. Unser Fuhrpark wird regelmäßig gewartet und erfüllt höchste Standards, damit Ihre Gegenstände sicher an Ihrem neuen Wohnort ankommen.'
                    ],
                    [
                        'title' => 'Zuverlässige Termineinhaltung',
                        'text' => 'Wir wissen, dass Zeit eine wertvolle Ressource ist, daher halten wir uns strikt an die vereinbarten Termine. Sie können sich darauf verlassen, dass wir pünktlich sind und Ihren Privatumzug gemäß Ihrem Zeitplan durchführen.'
                    ],
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Unser erfahrenes Team begleitet Sie durch den gesamten Umzugsprozess, von der ersten Beratung bis zur Ankunft am neuen Wohnort.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Beratung und Planung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Terminvereinbarung'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Verpackung und Vorbereitung'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Transport und Lieferung'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Aufbau und Einrichtung'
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
                                <strong class="umzug-included-title">Beratung und Planung:</strong>
                                <span class="umzug-included-text">Gründliche Planung und detaillierter Umzugsplan, abgestimmt auf Ihre individuellen Bedürfnisse und Wünsche.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Sichere Verpackung:</strong>
                                <span class="umzug-included-text">Professionelle Verpackung Ihrer Möbel und Besitztümer mit hochwertigem Material und modernen Techniken.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Pünktliche Termineinhaltung:</strong>
                                <span class="umzug-included-text">Strikte Einhaltung der vereinbarten Termine, damit Ihr Umzug gemäß Ihrem Zeitplan verläuft.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Entspannt ankommen:</strong>
                                <span class="umzug-included-text">Unser zuvorkommendes Team unterstützt Sie beim Be- und Entladen, dem Aufbau von Möbeln und allen weiteren Anforderungen.</span>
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
