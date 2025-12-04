<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSection.php';
require_once $rootDir . '/components/AlternatingSection.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="regionaler-hero-section" style="background-image: url('/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/hero-regionale.jpg');">
        <div class="regionaler-hero-overlay"></div>
        <div class="container">
            <div class="regionaler-hero-wrapper">
                <div class="regionaler-hero-left-column">
                    <h1 class="regionaler-hero-title">REGIONALER UND<br>ÜBERREGIONALER UMZUG MIT<br>MUT UMZÜGE & TRANSPORT -<br>FLEXIBEL UND ZUVERLÄSSIG</h1>
                </div>
                <div class="regionaler-hero-right-column">
                    <p class="regionaler-hero-text">Ob Sie innerhalb Ihrer Stadt oder in eine entfernte Region umziehen - bei MUT Umzüge & Transport sind wir Ihr verlässlicher Partner für regionale und überregionale Umzüge.</p>
                    <p class="regionaler-hero-text">Unser erfahrenes Team steht für Flexibilität, Professionalität und eine sorgfältige Abwicklung, damit Ihr Umzug reibungslos und stressfrei verläuft, egal wie weit die Reise geht.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section with Image -->
    <?= AlternatingSection::render(
        'Regionaler Umzug - Ihr Umzugsexperte vor Ort',
        'Ein Umzug innerhalb Ihrer Stadt oder in der näheren Umgebung kann trotz der kürzeren Distanz Herausforderungen mit sich bringen. Wir sind mit den Gegebenheiten vor Ort bestens vertraut und wissen, wie wichtig es ist, den Umzug effizient zu gestalten.',
        '/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/umzugsexperte.jpg',
        'left',
        [
            'section_class' => 'regionaler-content-section',
            'wrapper_class' => 'regionaler-content-wrapper',
            'image_column_class' => 'regionaler-content-image-column',
            'text_column_class' => 'regionaler-content-text-column',
            'title_class' => 'regionaler-content-title',
            'text_class' => 'regionaler-content-text',
            'list_subtitle' => 'Unser regionaler Umzugsservice bietet Ihnen:',
            'list_subtitle_class' => 'regionaler-content-list-subtitle',
            'list' => [
                'Eine zeitnahe Planung und Organisation, damit Ihr Umzug reibungslos vonstatten geht.',
                'Eine professionelle Verpackung Ihrer Habseligkeiten, um Transportschäden zu vermeiden.',
                'Erfahrene Mitarbeiter, die Ihr Eigentum sicher und sorgfältig in Ihr neues Zuhause bringen.',
                'Eine pünktliche und zuverlässige Durchführung, damit Sie schnell in Ihrem neuen Heim ankommen.'
            ],
            'list_class' => 'regionaler-content-list'
        ]
    ); ?>

    <!-- Überregionaler Umzug Section -->
    <?= AlternatingSection::render(
        'Überregionaler Umzug - Komfortabel und Sicher',
        'Planen Sie einen Umzug in eine andere Stadt oder gar ein anderes Land? Ein überregionaler Umzug erfordert eine gründliche Planung und Organisation. Wir bei MUT Umzüge & Transport sind bestens darauf vorbereitet und bieten Ihnen:',
        '/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/relocate.jpg',
        'right',
        [
            'section_class' => 'regionaler-content-section',
            'wrapper_class' => 'regionaler-content-wrapper',
            'image_column_class' => 'regionaler-content-image-column',
            'text_column_class' => 'regionaler-content-text-column',
            'title_class' => 'regionaler-content-title',
            'text_class' => 'regionaler-content-text',
            'list' => [
                'Eine umfassende Beratung und Planung, um Ihren Umzug reibungslos zu koordinieren.',
                'Die Möglichkeit, Ihre persönlichen Anforderungen und Wünsche zu berücksichtigen, um einen maßgeschneiderten Umzugsplan zu erstellen.',
                'Einen zuverlässigen Transport Ihrer Güter, damit Sie sich auf das Ankommen in Ihrer neuen Umgebung konzentrieren können.',
                'Unterstützung bei Zoll- und Einreisebestimmungen, wenn Sie ins Ausland umziehen.',
                'Die Gewissheit, dass Ihr Umzug in den Händen erfahrener Profis liegt, die Ihren Besitz mit größter Sorgfalt behandeln.'
            ],
            'list_class' => 'regionaler-content-list'
        ]
    ); ?>

    <!-- Vertrauen Section -->
    <?= AlternatingSection::render(
        'Vertrauen Sie auf unsere Erfahrung',
        'Wir legen großen Wert auf Diskretion und Vertraulichkeit und sorgen dafür, dass alle persönlichen Informationen und Umzugsdetails Ihrer Mitarbeiterinnen und Mitarbeiter vertraulich behandelt werden. Unsere geschulten Mitarbeiterinnen und Mitarbeiter gehen mit höchster Sensibilität vor und gewährleisten einen vertrauensvollen Umgang mit allen Belangen rund um den Mitarbeiterumzug.',
        '/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/vertrauen.jpg',
        'left',
        [
            'section_class' => 'regionaler-content-section',
            'wrapper_class' => 'regionaler-content-wrapper',
            'image_column_class' => 'regionaler-content-image-column',
            'text_column_class' => 'regionaler-content-text-column',
            'title_class' => 'regionaler-content-title',
            'text_class' => 'regionaler-content-text'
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
                            <br>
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

<?php
require_once $rootDir . '/Layout/footer.php';
?>

