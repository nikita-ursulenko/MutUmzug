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

// Мета-теги автоматически загружаются из config/pages/lagerhaus/lagerhaus/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">Lagerhaus und Einlagerung mit MUT Umzüge & Transport - Sicher, Komfortabel und Flexibel</h1>
                <div class="umzug-hero-description">
                    <p>Benötigen Sie eine sichere und komfortable Lösung für die Einlagerung Ihrer Güter? Lagerhaus und Einlagerung mit MUT Umzüge & Transport – Sicher, Komfortabel und Flexibel. Bei MUT Umzüge & Transport bieten wir Ihnen professionelle Lagerhausdienstleistungen, um Ihre persönlichen oder geschäftlichen Gegenstände sicher und flexibel zu lagern. Unser modernes Lagerhaus gewährleistet eine zuverlässige Aufbewahrung Ihrer Güter, sei es für kurze oder längere Zeiträume.</p>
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
                    'Unser Lagerhaus bietet die ideale Umgebung für die Einlagerung verschiedenster Güter, sei es Haushaltsgegenstände, Büromöbel, Waren oder Archive.',
                    'Wir stellen Ihnen maßgeschneiderte Lagerflächen zur Verfügung, die Ihren individuellen Anforderungen gerecht werden.',
                ]
            ],
            'why_choose' => [
                'title' => 'Warum uns wählen',
                'intro' => 'Wir verstehen, dass die Einlagerung Ihrer Güter Vertrauen und Zuverlässigkeit erfordert. Deshalb bieten wir Ihnen umfassende Lagerhauslösungen, die Sicherheit, Sauberkeit und Flexibilität in den Mittelpunkt stellen.',
                'features' => [
                    [
                        'title' => 'Sicherheit und Schutz Ihrer Güter',
                        'text' => 'Die Sicherheit Ihrer eingelagerten Güter hat für uns höchste Priorität. Unser Lagerhaus ist mit modernen Sicherheitssystemen ausgestattet, darunter Videoüberwachung, Alarmanlagen und Zugangskontrollen. Ihr Eigentum ist bei uns in sicheren Händen.'
                    ],
                    [
                        'title' => 'Verpackung und Schutz',
                        'text' => 'Unsere geschulten Mitarbeiter verpacken Ihre Gegenstände sorgfältig und verwenden hochwertiges Verpackungsmaterial, um einen sicheren Transport zu gewährleisten. Zudem achten wir darauf, dass jeder Artikel individuell geschützt wird, um Beschädigungen während des Transports zuverlässig zu vermeiden.'
                    ],
                    [
                        'title' => 'Sauberkeit und Klimatisierung',
                        'text' => 'Unser Lagerhaus wird regelmäßig gereinigt und gepflegt, um optimale Bedingungen für die Aufbewahrung Ihrer Güter zu gewährleisten. Darüber hinaus bieten wir klimatisierte Lagerflächen, um empfindliche Gegenstände vor Temperaturschwankungen zu schützen.'
                    ],
                    [
                        'title' => 'Einfacher Zugriff auf Ihre Güter',
                        'text' => 'Wir wissen, dass Sie möglicherweise Zugriff auf Ihre eingelagerten Güter benötigen. Deshalb bieten wir Ihnen eine bequeme und unkomplizierte Möglichkeit, auf Ihre Lagerflächen zuzugreifen, wenn Sie sie benötigen. Egal, ob Sie Ihre Güter für kurze oder langfristige Zeiträume einlagern möchten, wir passen uns Ihren Bedürfnissen an.'
                    ],
                ]
            ],
            'how_it_works' => [
                'title' => 'Wie es funktioniert',
                'intro' => 'Unser Lagerhausservice wird in mehreren klar strukturierten Schritten durchgeführt, um Ihnen einen reibungslosen Ablauf zu gewährleisten.',
                'steps' => [
                    [
                        'number' => '01',
                        'title' => 'Beratung und Bedarfsanalyse'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Verpackung und Vorbereitung'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Transport und Einlagerung'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Sichere Verwahrung'
                    ],
                    [
                        'number' => '05',
                        'title' => 'Zugriff und Rücktransport'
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
                                <strong class="umzug-included-title">Maßgeschneiderte Lagerflächen:</strong>
                                <span class="umzug-included-text">Wir stellen Ihnen individuelle Lagerflächen zur Verfügung, die Ihren spezifischen Anforderungen und Bedürfnissen gerecht werden. Egal ob Haushaltsgegenstände, Büromöbel, Waren oder Archive.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Moderne Sicherheitssysteme:</strong>
                                <span class="umzug-included-text">Unser Lagerhaus ist mit Videoüberwachung, Alarmanlagen und Zugangskontrollen ausgestattet, um maximale Sicherheit für Ihre Güter zu gewährleisten.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Professionelle Verpackung:</strong>
                                <span class="umzug-included-text">Unsere geschulten Mitarbeiter verpacken Ihre Gegenstände sorgfältig mit hochwertigem Verpackungsmaterial und achten auf individuellen Schutz jedes Artikels.</span>
                            </li>
                            <li class="umzug-included-item">
                                <strong class="umzug-included-title">Klimatisierte Lagerräume:</strong>
                                <span class="umzug-included-text">Wir bieten klimatisierte Lagerflächen an, um empfindliche Gegenstände vor Temperaturschwankungen zu schützen. Regelmäßige Reinigung und Pflege gewährleisten optimale Bedingungen.</span>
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
