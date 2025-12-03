<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSection.php';
require_once $rootDir . '/components/AlternatingSection.php';

// Мета-теги для этой страницы
$page_title = 'Küchenumzug - MUT Umzüge & Transport Wiesbaden';
$page_description = 'Professioneller Küchenumzug mit MUT Umzüge & Transport. Ihre Küche sicher und effizient transportiert – mit Fachkompetenz und Sorgfalt.';
$page_keywords = 'Küchenumzug, Küchenmöbel Transport, Küchengeräte Umzug, Wiesbaden, Umzugsunternehmen';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSection::render(
        'KÜCHENUMZUG MIT MUT UMZÜGE & TRANSPORT - IHRE KÜCHE, SICHER UND EFFIZIENT TRANSPORTIERT',
        [
            'Ein Küchenumzug kann eine anspruchsvolle Aufgabe sein, da Küchenmöbel und -geräte oft schwer, sperrig und empfindlich sind.'
        ],
        [
            'background_image' => '/assets/images/lagerhouse/kuechenumzug/hero.jpg',
            'section_class' => 'firmenumzug-hero-section',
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
                <h2 class="firmenumzug-section-title">Küchenumzug mit MUT Umzüge & Transport - Ihre Küche, sicher und effizient transportiert</h2>
                <div class="firmenumzug-intro-text">
                    <p>Ein Küchenumzug kann eine anspruchsvolle Aufgabe sein, da Küchenmöbel und -geräte oft schwer, sperrig und empfindlich sind. Bei MUT Umzüge & Transport sind wir darauf spezialisiert, Ihren Küchenumzug reibungslos und sicher zu gestalten. Vertrauen Sie uns, um Ihre Küche fachgerecht zu demontieren, zu transportieren und am neuen Ort wieder aufzubauen.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Planning Section -->
    <?= AlternatingSection::render(
        'SORGFÄLTIGE PLANUNG FÜR IHREN KÜCHENUMZUG',
        'Unser erfahrenes Team arbeitet eng mit Ihnen zusammen, um Ihren Küchenumzug detailliert zu planen. Wir nehmen Ihre individuellen Anforderungen und Wünsche auf, um einen maßgeschneiderten Umzugsplan zu erstellen, der optimal auf Ihre Bedürfnisse zugeschnitten ist. Dabei kümmern wir uns um jedes Detail – von der Terminplanung bis zur Koordination mit anderen Dienstleistern, um sicherzustellen, dass Ihr Küchenumzug reibungslos verläuft.',
        '/assets/images/lagerhouse/kuechenumzug/planificare.jpg',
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

    <!-- Dismantling and Packing Section -->
    <?= AlternatingSection::render(
        'PROFESSIONELLE DEMONTAGE UND VERPACKUNG',
        'Die Demontage von Küchenelementen erfordert Fachkompetenz, um Schäden zu vermeiden. Unsere geschulten Mitarbeiter demontieren Ihre Küche fachgerecht und verpacken sie sorgfältig, um Kratzer oder Bruchschäden beim Transport zu vermeiden. Wir verwenden hochwertiges Verpackungsmaterial und Schutzausrüstung, um Ihre Küchenmöbel und -geräte sicher zu lagern und zu transportieren.',
        '/assets/images/lagerhouse/kuechenumzug/relocare.jpg',
        'right',
        [
            'section_class' => 'europa-umzug-perfect-section',
            'wrapper_class' => 'europa-umzug-perfect-wrapper',
            'image_column_class' => 'europa-umzug-perfect-image-column',
            'text_column_class' => 'europa-umzug-perfect-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-perfect-text'
        ]
    ); ?>

    <!-- Transport Section -->
    <?= AlternatingSection::render(
        'TRANSPORT MIT MODERNEN FAHRZEUGEN',
        'Unsere Flotte nutzt moderne Fahrzeuge mit speziellen Sicherheitsfunktionen, um Ihre Küche während des Transports optimal zu schützen. Unsere erfahrenen Fahrer sorgen dafür, dass alle Küchenelemente sicher am Zielort ankommen. Wir verwenden spezielle Transportausrüstung und Sicherungssysteme, um Beschädigungen während der Fahrt zu vermeiden.',
        '/assets/images/lagerhouse/kuechenumzug/transport.jpg',
        'left',
        [
            'section_class' => 'europa-umzug-benefits-section',
            'wrapper_class' => 'europa-umzug-benefits-wrapper',
            'image_column_class' => 'europa-umzug-benefits-image-column',
            'text_column_class' => 'europa-umzug-benefits-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-benefits-text'
        ]
    ); ?>

    <!-- Assembly Section -->
    <?= AlternatingSection::render(
        'FACHGERECHTER AUFBAU IHRER KÜCHE',
        'Nach dem Transport montieren wir Ihre Küche am neuen Standort professionell wieder auf. Unsere geschulten Mitarbeiter sorgen dafür, dass alles wieder an seinem Platz ist und Ihre Küche vollständig funktionsfähig ist, damit Sie sich schnell in Ihrem neuen Zuhause einrichten können. Wir überprüfen alle Anschlüsse, stellen die Geräte ein und räumen auf, damit Sie sofort mit dem Kochen beginnen können.',
        '/assets/images/lagerhouse/kuechenumzug/montaj.jpg',
        'right',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text'
        ]
    ); ?>

    <!-- Demontage Section -->
    <?= AlternatingSection::render(
        'KÜCHENUMZUG LEICHT GEMACHT',
        [
            'Ein Küchenumzug kann eine komplexe und anspruchsvolle Aufgabe sein. Bei uns verstehen wir, dass die Küche das Herz eines jeden Hauses ist. Daher bieten wir Ihnen einen spezialisierten Küchenumzugsservice, der sicherstellt, dass Ihre Küchengeräte und Einrichtungen sicher und effizient an Ihren neuen Standort transportiert werden. Unser erfahrenes Team kümmert sich um die Demontage, den Transport und die Wiedermontage Ihrer Küche, damit Sie sich in Ihrem neuen Zuhause schnell wieder in Ihrer gewohnten Umgebung fühlen können.',
            'Verlassen Sie sich auf uns, um Ihren Küchenumzug reibungslos und stressfrei zu gestalten.'
        ],
        '/assets/images/lagerhouse/kuechenumzug/demontage.jpg',
        'left',
        [
            'section_class' => 'europa-umzug-how-section',
            'wrapper_class' => 'europa-umzug-how-wrapper',
            'image_column_class' => 'europa-umzug-how-image-column',
            'text_column_class' => 'europa-umzug-how-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-how-text',
            'section_style' => 'background-color: #FAFAFA;'
        ]
    ); ?>

    <!-- Contact CTA Section -->
    <section class="firmenumzug-cta-section">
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
                                <span class="firmenumzug-cta-button-text">JETZT STARTEN</span>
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

