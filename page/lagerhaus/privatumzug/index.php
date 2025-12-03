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

    <!-- Relax Section -->
    <section class="privatumzug-relax-section">
        <div class="container">
            <div class="privatumzug-relax-wrapper">
                <div class="privatumzug-relax-text-column">
                    <div class="privatumzug-relax-title-wrapper">
                        <h2 class="privatumzug-relax-title">ENTSPANNT ANKOMMEN</h2>
                    </div>
                    <div class="privatumzug-relax-text-wrapper">
                        <div class="privatumzug-relax-text">
                            <p>Unser Ziel ist es, Ihnen ein stressfreies Umzugserlebnis zu bieten. Wenn Sie mit MUT Umzüge & Transport umziehen, können Sie sich entspannt zurücklehnen, während wir den Rest erledigen.</p>
                            <p>Unser zuvorkommendes Team unterstützt Sie beim Be- und Entladen, dem Aufbau von Möbeln und allen weiteren Anforderungen, die Ihr Umzug mit sich bringt.</p>
                        </div>
                    </div>
                </div>
                <div class="privatumzug-relax-image-column">
                    <div class="privatumzug-relax-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/privatumzug/relax.jpg'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    
    <!-- Contact CTA Section -->
    <section class="firmenumzug-cta-section privatumzug-cta-section">
        <div class="firmenumzug-cta-overlay"></div>
        <div class="container">
            <div class="firmenumzug-cta-wrapper">
                <div class="firmenumzug-cta-content-column">
                    <div class="firmenumzug-cta-title-wrapper">
                        <h1 class="firmenumzug-cta-title">ANFRAGE</h1>
                    </div>
                    <div class="firmenumzug-cta-content-wrapper">
                        <div class="firmenumzug-cta-description">
                            <p>Wenn Sie einen Firmenumzug planen und einen professionellen Partner suchen, der Sie bei jedem Schritt unterstützt, dann zögern Sie nicht, uns zu kontaktieren. Unser erfahrenes Team steht Ihnen gerne zur Verfügung, um Ihre Fragen zu beantworten und Ihnen ein individuelles Angebot für Ihren Firmenumzug zu erstellen.</p>
                        </div>
                        <div class="firmenumzug-cta-contact">
                            <p>Rufen Sie uns an unter: <a href="tel:+4961113702579">+49 61113702579</a></p>
                            <p>E-Mail: <a href="mailto:info@mut-umzug.de">info@mut-umzug.de</a></p>
                        </div>
                        <div class="firmenumzug-cta-conclusion">
                            <p>Verlassen Sie sich auf MUT Umzüge & Transport für einen erfolgreichen Firmenumzug. Wir freuen uns darauf, Ihr Unternehmen bei diesem wichtigen Schritt zu begleiten und Ihnen den bestmöglichen Service zu bieten.</p>
                        </div>
                        <div class="firmenumzug-cta-button-wrapper">
                            <a href="/kontakt/" class="firmenumzug-cta-button">
                                <span class="firmenumzug-cta-button-text" >JETZT STARTEN</span>
                                <?= Image::render('/assets/images/main/svg/arrow-right.svg'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="firmenumzug-cta-image-column"></div>
            </div>
        </div>
    </section>
    
    <!-- Contact Info and Map Section -->
    <section class="firmenumzug-contact-map-section">
        <div class="container">
            <div class="firmenumzug-contact-map-wrapper">
                <div class="firmenumzug-map-column">
                    <div class="firmenumzug-map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2548.1234567890!2d8.2473!3d50.0824!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTDCsDA0JzU2LjYiTiA4wrAxNCc1MC4zIkU!5e0!3m2!1sde!2sde!4v1234567890123!5m2!1sde!2sde"
                             width="100%" 
                             height="450" 
                             style="border:0;" 
                             allowfullscreen="" 
                             loading="lazy" 
                             referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="firmenumzug-contact-info-column">
                    <h2 class="firmenumzug-contact-title">
                        <span class="firmenumzug-contact-title-line">MUT UMZUG &</span>
                        <span class="firmenumzug-contact-title-line">TRANSPORTE</span>
                    </h2>
                    <div class="firmenumzug-contact-details">
                        <p class="firmenumzug-contact-subtitle">Hier finden Sie uns</p>
                        <div class="firmenumzug-contact-address">
                            <p>MUT Umzüge & Transport</p>
                            <p>Mainzer Straße 97</p>
                            <p><a href="https://www.google.com/maps/search/?api=1&query=Mainzer+Straße+97,+65189+Wiesbaden" target="_blank" rel="noopener noreferrer" class="firmenumzug-address-link">65189 Wiesbaden</a></p>
                            <p>Telefon: <a href="tel:+4961113702579">+49 61113702579</a></p>
                            <p>Email: <a href="mailto:Info@mut-umzug.de">Info@mut-umzug.de</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</main>

<?php require_once $rootDir . '/Layout/footer.php'; ?>

