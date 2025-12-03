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
</main>

<?php require_once $rootDir . '/Layout/footer.php'; ?>

