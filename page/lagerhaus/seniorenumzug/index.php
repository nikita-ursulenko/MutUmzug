<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSection.php';
require_once $rootDir . '/components/AlternatingSection.php';

// Мета-теги для этой страницы
$page_title = 'Seniorenumzug - MUT Umzüge & Transport Wiesbaden';
$page_description = 'Einfühlsamer und professioneller Seniorenumzug mit MUT Umzüge & Transport. Wir begleiten Senioren bei ihrem Umzug mit viel Verständnis und Fürsorge.';
$page_keywords = 'Seniorenumzug, Umzug für Senioren, Umzugsunternehmen, Wiesbaden, Umzugsservice';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSection::render(
        'SENIORENUMZÜGE MIT MUT UMZÜGE & TRANSPORT - EINFÜHLSAM UND PROFESSIONELL',
        'Ein Seniorenumzug ist eine bedeutsame Veränderung im Leben, die mit vielen Emotionen und Herausforderungen verbunden sein kann.',
        [
            'background_image' => '/assets/images/lagerhouse/seniorenumzug/hero_seniorenumzug.jpg',
            'section_class' => 'firmenumzug-hero-section',
            'overlay_class' => 'firmenumzug-hero-background-overlay',
            'container_class' => 'firmenumzug-hero-container',
            'content_wrapper_class' => 'firmenumzug-hero-content-wrapper',
            'title_class' => 'firmenumzug-hero-title',
            'description_block_class' => 'firmenumzug-hero-description-block',
            'description_class' => 'firmenumzug-hero-description'
        ]
    ); ?>

    <!-- Einfühlsam und Professionell Section -->
    <?= AlternatingSection::render(
        'UMZÜGE & TRANSPORT - EINFÜHLSAM UND PROFESSIONELL',
        [
            'Ein Seniorenumzug ist eine bedeutsame Veränderung im Leben, die mit vielen Emotionen und Herausforderungen verbunden sein kann. Bei MUT Umzüge & Transport wissen wir um die besonderen Bedürfnisse und Sensibilität, die ein solcher Umzug mit sich bringt.',
            'Unser spezialisiertes Team steht Ihnen einfühlsam und professionell zur Seite, um diesen Übergang so reibungslos und stressfrei wie möglich zu gestalten.'
        ],
        '/assets/images/lagerhouse/seniorenumzug/recolate.jpg',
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

    <!-- Verständnisvoll und Individuell Section -->
    <?= AlternatingSection::render(
        'VERSTÄNDNISVOLL UND INDIVIDUELL',
        [
            'Wir verstehen, dass ein Seniorenumzug mehr als nur das physische Verlagern von Besitztümern ist. Es ist der Abschied von einem geliebten Zuhause, das oft viele Erinnerungen birgt. Daher nehmen wir uns die Zeit, Ihnen zuzuhören und Ihre speziellen Anforderungen zu verstehen.',
            'Unser Ziel ist es, einen maßgeschneiderten Umzugsplan zu erstellen, der Ihren Bedürfnissen gerecht wird und Ihnen ein Gefühl von Sicherheit und Vertrautheit vermittelt.'
        ],
        '/assets/images/lagerhouse/seniorenumzug/individual.jpg',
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

    <!-- Professionelle Unterstützung Section -->
    <?= AlternatingSection::render(
        'PROFESSIONELLE UNTERSTÜTZUNG IN JEDER PHASE',
        'Unser erfahrenes Team begleitet Sie während des gesamten Umzugsprozesses. Von der ersten Beratung über die sorgfältige Verpackung Ihrer persönlichen Gegenstände bis hin zum Transport und der Einrichtung am neuen Ort - wir kümmern uns um jedes Detail, damit Sie sich auf das Wichtige konzentrieren können: den Neuanfang.',
        '/assets/images/lagerhouse/seniorenumzug/support.jpg',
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
    <!-- Diskretion Section -->
    <section class="firmenumzug-discret-section seniorenumzug-discret-section">
        <div class="firmenumzug-discret-overlay"></div>
        <div class="container">
            <div class="firmenumzug-discret-wrapper">
                <div class="firmenumzug-discret-text-column seniorenumzug-discret-left-column">
                    <h2 class="firmenumzug-discret-title">SENSIBLER UMGANG MIT ERINNERUNGSSTÜCKEN</h2>
                    <p class="firmenumzug-discret-text">Erinnerungsstücke und persönliche Gegenstände sind von unschätzbarem Wert, insbesondere bei einem Seniorenumzug.</p>
                    <p class="firmenumzug-discret-text">Unser Team behandelt diese mit äußerster Sorgfalt und Respekt. Wir gewährleisten, dass Ihre wertvollen Erinnerungen sicher verpackt und transportiert werden, um sie unversehrt an Ihr neues Zuhause zu bringen.</p>
                </div>
                <div class="firmenumzug-discret-text-column seniorenumzug-discret-right-column">
                    <h2 class="firmenumzug-discret-title">BARRIEREFREIHEIT UND KOMFORT</h2>
                    <p class="firmenumzug-discret-text">Wir legen großen Wert darauf, dass der Seniorenumzug barrierefrei und komfortabel abläuft. Unsere Mitarbeiter sind geschult und einfühlsam im Umgang mit älteren Menschen und berücksichtigen eventuelle körperliche Einschränkungen oder besondere Bedürfnisse.</p>
                    <p class="firmenumzug-discret-text">Unsere modernen Transportfahrzeuge sind so ausgestattet, dass der Be- und Entladevorgang mühelos vonstattengeht.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rücksichtsvoller Zeitplan Section -->
    <section>
        <div class="firmenumzug-intro">
            <h2 class="firmenumzug-section-title">Rücksichtsvoller Zeitplan</h2>
            <div class="firmenumzug-intro-text">
                <p>Ein Seniorenumzug kann Zeit benötigen, um sich anzupassen und wohlzufühlen. Wir nehmen Rücksicht auf Ihre individuellen Zeitpläne und sorgen dafür, dass der Umzug in Ihrem Tempo erfolgt.</p>
                <br>
                <p>Unser Team ist stets pünktlich und zuverlässig, damit Sie sich keine Sorgen machen müssen.</p>
            </div>
            <h2 class="firmenumzug-section-title">Ein vertrauensvoller Partner</h2>
            <div class="firmenumzug-intro-text">
                <p>MUT Umzüge & Transport ist Ihr vertrauensvoller Partner für Seniorenumzüge. Wir setzen unser ganzes Herzblut ein, um Ihnen einen nahtlosen Übergang in Ihr neues Zuhause zu ermöglichen.</p>
                <br>
                <p>Unser Ziel ist es, Ihnen Sicherheit und Vertrauen zu vermitteln und Ihnen einen angenehmen Start in diese neue Phase Ihres Lebens zu ermöglichen.</p>
            </div>
        </div>
    </section>

    <!-- Contact CTA Section -->
    <section class="firmenumzug-cta-section seniorenumzug-cta-section">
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

