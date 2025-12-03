<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSection.php';

// Мета-теги для этой страницы
$page_title = 'Firmenumzug - MUT Umzüge & Transport Wiesbaden';
$page_description = 'Professioneller Firmenumzug mit MUT Umzüge & Transport. Für einen reibungslosen Neustart – Planung, Transport und Umsetzung Ihres Firmenumzugs.';
$page_keywords = 'Firmenumzug, Büroumzug, Firmenumzugsservice, Wiesbaden, Umzugsunternehmen';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSection::render(
        'Firmenumzug mit MUT Umzüge & Transport - Für einen reibungslosen Neustart',
        [
            'Ein Firmenumzug ist ein bedeutsamer Schritt für jedes Unternehmen und erfordert eine professionelle und gut durchdachte Umsetzung.',
            'Bei MUT Umzüge & Transport stehen wir Ihnen als zuverlässiger Partner zur Seite, um Ihren Firmenumzug reibungslos und effizient zu gestalten. Unser Ziel ist es, dass Ihr Unternehmen nahtlos in den neuen Räumlichkeiten durchstarten kann.'
        ],
        [
            'background_image' => '/assets/images/lagerhouse/auslandsumzug-2/hero.jpg'
        ]
    ); ?>

    <!-- Main Content Section -->
    <section class="firmenumzug-content-section">
        <div class="container">
            <div class="firmenumzug-intro">
                <h2 class="firmenumzug-section-title">Firmenumzug mit MUT Umzüge & Transport - Für einen reibungslosen Neustart</h2>
                <div class="firmenumzug-intro-text">
                    <p>Ein Firmenumzug ist ein bedeutsamer Schritt für jedes Unternehmen und erfordert eine professionelle und gut durchdachte Umsetzung. Bei <a href="/" class="text-link">MUT Umzüge & Transport</a> stehen wir Ihnen als zuverlässiger Partner zur Seite, um Ihren Firmenumzug reibungslos und effizient zu gestalten. Unser Ziel ist es, dass Ihr Unternehmen nahtlos in den neuen Räumlichkeiten durchstarten kann.</p>
                </div>
            </div>

            <!-- Services Cards -->
            <div class="firmenumzug-services-grid">
                <div class="firmenumzug-service-card">
                    <div class="firmenumzug-service-image">
                        <?= Image::render('/assets/images/lagerhouse/auslandsumzug-2/transport1.jpg'); ?>
                    </div>
                    <div class="firmenumzug-service-content">
                        <h3 class="firmenumzug-service-title">Professionelle Planung für Ihren Firmenumzug</h3>
                        <p class="firmenumzug-service-text">Unser erfahrenes Team arbeitet eng mit Ihnen zusammen, um Ihren Firmenumzug detailliert zu planen. Wir besprechen Ihre Anforderungen und Wünsche, um einen individuellen Umzugsplan zu erstellen, der optimal auf die Bedürfnisse Ihres Unternehmens zugeschnitten ist. Dabei berücksichtigen wir auch spezielle Anforderungen, die ein Firmenumzug mit sich bringen kann, wie die Minimierung von Ausfallzeiten oder die Sicherung von sensiblen Unternehmensdaten.</p>
                    </div>
                </div>

                <div class="firmenumzug-service-card">
                    <div class="firmenumzug-service-image">
                        <?= Image::render('/assets/images/lagerhouse/auslandsumzug-2/transport2.jpg'); ?>
                    </div>
                    <div class="firmenumzug-service-content">
                        <h3 class="firmenumzug-service-title">Effizienter Transport Ihrer Geschäftsausstattung</h3>
                        <p class="firmenumzug-service-text">Wir transportieren Ihre Geschäftsausstattung, Büromöbel, IT-Infrastruktur und sonstiges Inventar mit größter Sorgfalt und Effizienz. Unsere geschulten Mitarbeiter verpacken alles fachgerecht, um Transportschäden zu minimieren und gewährleisten eine sichere Beförderung Ihrer Unternehmensgüter.</p>
                    </div>
                </div>

                <div class="firmenumzug-service-card">
                    <div class="firmenumzug-service-image">
                        <?= Image::render('/assets/images/lagerhouse/auslandsumzug-2/transport3.jpg'); ?>
                    </div>
                    <div class="firmenumzug-service-content">
                        <h3 class="firmenumzug-service-title">Minimierung von Ausfallzeiten</h3>
                        <p class="firmenumzug-service-text">Wir wissen, dass Zeit im Geschäftsleben kostbar ist. Deshalb arbeiten wir effizient und termingerecht, um die Ausfallzeiten Ihres Unternehmens während des Firmenumzugs so gering wie möglich zu halten. Wir planen den Umzug so, dass Ihre Geschäftstätigkeit möglichst wenig beeinträchtigt wird.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Diskretion Section -->
    <section class="firmenumzug-discret-section">
        <div class="firmenumzug-discret-overlay"></div>
        <div class="container">
            <div class="firmenumzug-discret-wrapper">
                <div class="firmenumzug-discret-text-column">
                    <h2 class="firmenumzug-discret-title">Diskretion und Vertraulichkeit</h2>
                    <p class="firmenumzug-discret-text">Bei einem Firmenumzug ist die Vertraulichkeit Ihrer Unternehmensdaten und sensiblen Informationen von größter Bedeutung. Unsere Mitarbeiter gehen mit höchster Diskretion vor und gewährleisten einen vertrauensvollen Umgang mit Ihren geschäftlichen Angelegenheiten.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service List Section -->
    <section class="firmenumzug-services-list-section">
        <div class="container">
            <div class="firmenumzug-services-list-wrapper">
                <div class="firmenumzug-services-list-image-column">
                    <?= Image::render('/assets/images/lagerhouse/auslandsumzug-2/transport2.jpg'); ?>
                </div>
                <div class="firmenumzug-services-list-text-column">
                    <h2 class="firmenumzug-section-title">Umfassender Firmenumzugsservice</h2>
                    <p class="firmenumzug-services-intro">Unser Firmenumzugsservice umfasst nicht nur den reinen Transport, sondern auch weitere Leistungen, die Ihnen den Umzug erleichtern:</p>
                    <ul class="firmenumzug-services-list">
                        <li>Demontage und Montage Ihrer Büromöbel</li>
                        <li>IT-Transport und Einrichtung</li>
                        <li>Möbel- und Inventarlagerung</li>
                        <li>Entsorgung und Recycling nicht mehr benötigter Gegenstände</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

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

