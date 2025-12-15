<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/UmzugContentSection.php';
require_once $rootDir . '/components/OtherServicesSection.php';
require_once $rootDir . '/components/ContactForm.php';
require_once $rootDir . '/components/OneServiceContact.php';
require_once $rootDir . '/components/UmzugTestimonialsSection.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/internationaler-umzug/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Internationaler Umzug Wiesbaden mit MUT Umzüge & Transport</h1>
                <div class="umzug-hero-description">
                    <p>Planen Sie einen Internationalen Umzug? MUT Umzüge & Transport aus Wiesbaden hilft Ihnen, Ihren Umzug ins Ausland stressfrei zu gestalten. Verlassen Sie sich auf unsere Erfahrung im Auslandstransport und lassen Sie uns Ihren Umzug international sicher und zuverlässig durchführen – mit einer erfahrenen Spedition international an Ihrer Seite.</p>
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
                'title' => 'Alles über den Internationalen Umzug',
                'paragraphs' => [
                    'Ein Internationaler Umzug ist eine große Herausforderung, die sorgfältige Planung und Organisation erfordert. Wenn Sie sich auf einen Umzug ins Ausland vorbereiten, ist es wichtig, einen zuverlässigen Partner wie MUT Umzüge & Transport aus Wiesbaden an Ihrer Seite zu haben. Mit unserer langjährigen Erfahrung im Bereich Auslandstransport garantieren wir Ihnen einen reibungslosen und sicheren Umzug international.',
                    'Ganz gleich, ob Sie privat oder als Unternehmen umziehen – wir bieten Ihnen maßgeschneiderte Lösungen für Ihren internationalen Umzug. Unser Team kümmert sich um alle Aspekte, von der Planung bis hin zum sicheren Transport Ihrer Möbel und Habseligkeiten. Als professionelle Spedition international kennen wir uns bestens mit den Anforderungen und Vorschriften verschiedener Länder aus. Vertrauen Sie auf unsere Expertise, um Ihre internationalen Umzugspläne stressfrei umzusetzen.',
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Ein Internationaler Umzug ist für Privatpersonen und Unternehmen eine bedeutende Veränderung, die sorgfältig geplant werden muss. MUT Umzüge & Transport aus Wiesbaden bietet Ihnen maßgeschneiderte Lösungen, die genau auf Ihre Bedürfnisse abgestimmt sind. Ob Umzug ins Ausland für die Familie oder der Auslandstransport für Ihr Unternehmen – wir sorgen dafür, dass alles reibungslos verläuft.',
                'features' => [
                    [
                        'title' => 'Fachgerechter Transport',
                        'text' => 'Unser Team sorgt dafür, dass Ihre Möbel sicher und unbeschädigt ankommen. Mit unserer langjährigen Erfahrung garantieren wir höchste Sorgfalt.'
                    ],
                    [
                        'title' => 'Versicherungsschutz inklusive',
                        'text' => 'Sie können beruhigt sein – wir versichern Ihre Habseligkeiten während des gesamten Umzugs. Sollte etwas passieren, sind Sie gesetzlich abgesichert.'
                    ],
                    [
                        'title' => 'Steuerfrei Umziehen',
                        'text' => 'NATO- und US-Soldaten profitieren von steuerfreien Umzugsservices durch VAT Forms – für weniger Umzugskosten.'
                    ],
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Ein Internationaler Umzug erfordert eine sorgfältige Planung und präzise Ausführung. MUT Umzüge & Transport aus Wiesbaden begleitet Sie durch den gesamten Prozess, um sicherzustellen, dass Ihr Umzug ins Ausland stressfrei und effizient verläuft. Zunächst beginnen wir mit einer umfassenden Beratung, bei der wir Ihre individuellen Bedürfnisse besprechen und den besten Ablauf für Ihren Auslandstransport planen.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Umfassende Beratung'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Sicheres Verpacken'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Zollformalitäten und Bestimmungen'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Auslandstransport'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Ankunft am Zielort'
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

    <?= UmzugTestimonialsSection::render(
        [
            [
                'avatar' => '/assets/images/lagerhouse/umzug/reviews_person.jpg',
                'name' => 'Thomas Müller',
                'role' => 'Geschäftsführer',
                'text' => 'Wir waren sehr zufrieden mit dem Service von MUT Umzüge. Das Team war pünktlich, professionell und sehr vorsichtig mit unseren Möbeln. Der Umzug nach Frankreich verlief reibungslos und ohne Probleme. Besonders beeindruckt hat uns die gute Kommunikation und die transparente Abrechnung. Sehr empfehlenswert!'
            ],
            [
                'avatar' => '/assets/images/lagerhouse/umzug/reviews_person.jpg',
                'name' => 'Anna Schneider',
                'role' => 'Familienmutter',
                'text' => 'Als Familie mit zwei Kindern war der Umzug nach Spanien eine große Herausforderung. MUT Umzüge hat uns dabei sehr unterstützt. Die Mitarbeiter waren geduldig, freundlich und haben alles sorgfältig verpackt. Besonders die Kinderzimmer wurden mit viel Sorgfalt behandelt. Vielen Dank für den stressfreien Umzug!'
            ],
            [
                'avatar' => '/assets/images/lagerhouse/umzug/reviews_person.jpg',
                'name' => 'Dr. Michael Weber',
                'role' => 'Arzt',
                'text' => 'Der internationale Umzug unserer Praxis war eine komplexe Aufgabe. MUT Umzüge hat alles perfekt organisiert - von der Verpackung der medizinischen Geräte bis zur termingerechten Ankunft in Italien. Die professionelle Herangehensweise und die Zuverlässigkeit haben uns überzeugt. Absolut zuverlässig!'
            ],
            [
                'avatar' => '/assets/images/lagerhouse/umzug/reviews_person.jpg',
                'name' => 'Sabine Hoffmann',
                'role' => 'Unternehmerin',
                'text' => 'Unser Firmenumzug nach Österreich wurde von MUT Umzüge hervorragend durchgeführt. Das Team hat unsere Büroeinrichtung sehr sorgfältig demontiert, verpackt und am neuen Standort wieder aufgebaut. Die minimale Ausfallzeit war entscheidend für unser Geschäft. Top Service!'
            ],
            [
                'avatar' => '/assets/images/lagerhouse/umzug/reviews_person.jpg',
                'name' => 'Peter Fischer',
                'role' => 'Rentner',
                'text' => 'Als Rentner war ich zunächst besorgt wegen des Umzugs nach Portugal. Aber MUT Umzüge hat alle meine Bedenken zerstreut. Die Mitarbeiter waren sehr respektvoll, haben auf meine Wünsche gehört und alles sehr behutsam behandelt. Der Umzug war stressfrei und gut organisiert. Vielen Dank!'
            ]
        ],
        [
            'section_class' => 'umzug-testimonials-section',
            'badge' => 'BEWERTUNGEN',
            'title' => 'Erfolgsgeschichten unserer Kunden'
        ]
    ); ?>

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
