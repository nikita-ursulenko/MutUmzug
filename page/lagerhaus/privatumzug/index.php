<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSection.php';
require_once $rootDir . '/components/AlternatingSection.php';

// Мета-теги для этой страницы
$page_title = 'Privatumzug - MUT Umzüge & Transport Wiesbaden';
$page_description = 'Professioneller Privatumzug mit MUT Umzüge & Transport. Ihr Umzug in sicheren Händen – stressfrei und zuverlässig von A nach B.';
$page_keywords = 'Privatumzug, Umzug, Umzugsunternehmen, Wiesbaden, Umzugsservice';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSection::render(
        'PRIVATUMZUG MIT MUT UMZÜGE & TRANSPORT',
        'PLANEN SIE EINEN PRIVATUMZUG WIESBADEN IN NÄCHSTER ZEIT? BEI MUT UMZÜGE & TRANSPORT STEHEN WIR IHNEN MIT UNSEREM ERFAHRENEN TEAM UND UNSERER EXPERTISE ZUR SEITE, UM IHREN PRIVATUMZUG ZU EINEM REIBUNGSLOSEN UND STRESSFREIEN ERLEBNIS ZU MACHEN.',
        [
            'background_image' => '/assets/images/lagerhouse/privatumzug/hero_privat.jpg',
            'section_class' => 'firmenumzug-hero-section privatumzug-hero-section',
            'overlay_class' => 'firmenumzug-hero-background-overlay',
            'container_class' => 'firmenumzug-hero-container',
            'content_wrapper_class' => 'firmenumzug-hero-content-wrapper',
            'title_class' => 'firmenumzug-hero-title',
            'description_block_class' => 'firmenumzug-hero-description-block',
            'description_class' => 'firmenumzug-hero-description'
        ]
    ); ?>

    <!-- Main Content Section -->
    <section class="firmenumzug-content-section">
        <div class="container">
            <div class="firmenumzug-intro">
                <h2 class="firmenumzug-section-title">UNSERE MASSGESCHNEIDERTEN LÖSUNGEN</h2>
                <div class="firmenumzug-intro-text">
                    <p>Wir wissen, dass jeder Privatumzug einzigartig ist und individuelle Anforderungen mit sich bringt.</p>
                    <p>Deshalb bieten wir maßgeschneiderte Lösungen, die auf Ihre spezifischen Bedürfnisse zugeschnitten sind. Egal, ob Sie in eine neue Wohnung, ein Haus oder ein anderes Land umziehen, unser professionelles Team unterstützt Sie von Anfang bis Ende.</p>
                </div>
            </div>

            <!-- Services Cards -->
            <div class="firmenumzug-services-grid">
                <div class="firmenumzug-service-card">
                    <div class="firmenumzug-service-image">
                        <?= Image::render('/assets/images/lagerhouse/privatumzug/consult.jpg'); ?>
                    </div>
                    <div class="firmenumzug-service-content">
                        <h3 class="firmenumzug-service-title">Beratung und Planung</h3>
                        <p class="firmenumzug-service-text">Ein erfolgreicher Privatumzug beginnt mit einer gründlichen Planung. Unser Team steht Ihnen zur Seite, um alle Aspekte Ihres Umzugs zu besprechen und einen detaillierten Umzugsplan zu erstellen.</p>
                        <p class="firmenumzug-service-text">Wir nehmen uns die Zeit, um Ihre Bedürfnisse und Wünsche zu verstehen, damit der Umzug reibungslos verläuft und Sie sich auf das Wesentliche konzentrieren können.</p>
                    </div>
                </div>

                <div class="firmenumzug-service-card">
                    <div class="firmenumzug-service-image">
                        <?= Image::render('/assets/images/lagerhouse/privatumzug/ambalare.jpg'); ?>
                    </div>
                    <div class="firmenumzug-service-content">
                        <h3 class="firmenumzug-service-title">Sichere Verpackung und Transport</h3>
                        <p class="firmenumzug-service-text">Die Sicherheit Ihrer persönlichen Gegenstände liegt uns am Herzen. Unsere erfahrenen Umzugsspezialisten verpacken Ihre Möbel und Besitztümer mit äußerster Sorgfalt, um sie während des Transports optimal zu schützen.</p>
                        <p class="firmenumzug-service-text">Wir verwenden hochwertiges Verpackungsmaterial und moderne Techniken, um Transportschäden zu minimieren und eine sichere Lieferung zu gewährleisten.</p>
                    </div>
                </div>

                <div class="firmenumzug-service-card">
                    <div class="firmenumzug-service-image">
                        <?= Image::render('/assets/images/lagerhouse/privatumzug/echipe.jpg'); ?>
                    </div>
                    <div class="firmenumzug-service-content">
                        <h3 class="firmenumzug-service-title">Modernste Ausstattung und Fahrzeuge</h3>
                        <p class="firmenumzug-service-text">Unsere Umzugsfahrzeuge sind mit fortschrittlicher Technologie und Sicherheitseinrichtungen ausgestattet, um einen reibungslosen Transport Ihrer Güter zu gewährleisten.</p>
                        <p class="firmenumzug-service-text">Unser Fuhrpark wird regelmäßig gewartet und erfüllt höchste Standards, damit Ihre Gegenstände sicher an Ihrem neuen Wohnort ankommen.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reliable Appointment Keeping Section -->
    <?= AlternatingSection::render(
        'ZUVERLÄSSIGE TERMINEINHALTUNG',
        [
            'Wir wissen, dass Zeit eine wertvolle Ressource ist, daher halten wir uns strikt an die vereinbarten Termine.',
            'Sie können sich darauf verlassen, dass wir pünktlich sind und Ihren Privatumzug gemäß Ihrem Zeitplan durchführen.'
        ],
        '/assets/images/lagerhouse/privatumzug/respect.jpg',
        'left',
        [
            'section_class' => 'europa-umzug-how-section',
            'wrapper_class' => 'europa-umzug-how-wrapper',
            'image_column_class' => 'europa-umzug-how-image-column',
            'text_column_class' => 'europa-umzug-how-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-how-text'
        ]
    ); ?>

    <!-- Customer Satisfaction Section -->
    <?= AlternatingSection::render(
        'KUNDENZUFRIEDENHEIT STEHT AN ERSTER STELLE',
        [
            'Die Zufriedenheit unserer Kunden ist unser größter Ansporn. Wir sind stolz darauf, dass viele unserer Kunden uns weiterempfehlen und unsere Dienstleistungen schätzen.',
            'Unser engagiertes Team arbeitet hart daran, Ihre Erwartungen zu übertreffen und Ihnen ein unvergessliches Umzugserlebnis zu bieten.'
        ],
        '/assets/images/lagerhouse/privatumzug/logistic.jpg',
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

    <!-- Call to Action Section -->
    <section class="privatumzug-cta-section">
        <div class="container">
            <div class="privatumzug-cta-wrapper">
                <div class="privatumzug-cta-content">
                    <h2 class="privatumzug-cta-title">RUFEN SIE JETZT FÜR INFORMATIONEN AN</h2>
                    <div class="privatumzug-cta-phone">
                        <div class="privatumzug-cta-phone-icon">
                            <?= Image::render('/assets/images/main/svg/phone.svg'); ?>
                        </div>
                        <a href="tel:+4961113702579" class="privatumzug-cta-phone-number">TEL: +49 61113702579</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
</main>

<?php require_once $rootDir . '/Layout/footer.php'; ?>

