<?php
// Определяем корень проекта
// Файл находится в: /page/lagerhaus/index.php
// __DIR__ = /page/lagerhaus
// dirname(__DIR__) = /page
// dirname(dirname(__DIR__)) = корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/ServiceHeroSection.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <?= ServiceHeroSection::render(
        'Unsere Dienstleistungen',
        'Wir bieten eine vollständige Palette von Umzugsdienstleistungen, die darauf ausgelegt sind, Ihren Umzug sorgenfrei, stressfrei und effizient zu gestalten. Egal, ob Sie auf die andere Seite der Stadt oder auf die andere Seite des Landes umziehen.',
        '/assets/images/lagerhouse/hero.jpg',
        [
            [
                'image' => '/assets/images/lagerhouse/hero.jpg',
                'image_alt' => 'Privatumzüge - MUT Umzüge & Transport',
                'title' => 'Privatumzüge',
                'description' => 'Von Wohnungen bis hin zu großen Häusern kümmern wir uns um jedes Detail mit Sorgfalt.',
                'button_text' => 'Angebot anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/lagerhouse/hero.jpg',
                'image_alt' => 'Commercial Moves - MUT Umzüge & Transport',
                'title' => 'Firmenumzüge',
                'description' => 'Professionelle Umzugsdienstleistungen für Unternehmen jeder Größe.',
                'button_text' => 'Angebot anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/lagerhouse/hero.jpg',
                'image_alt' => 'International Moves - MUT Umzüge & Transport',
                'title' => 'Internationale Umzüge',
                'description' => 'Sicherer und zuverlässiger Umzugsservice für internationale Umzüge.',
                'button_text' => 'Angebot anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/lagerhouse/hero.jpg',
                'image_alt' => 'Storage Services - MUT Umzüge & Transport',
                'title' => 'Lagerhaus',
                'description' => 'Sichere und flexible Lagerlösungen für Ihre Güter.',
                'button_text' => 'Angebot anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/lagerhouse/hero.jpg',
                'image_alt' => 'Packing Services - MUT Umzüge & Transport',
                'title' => 'Verpackungsservice',
                'description' => 'Sorgfältige Verpackung Ihrer Möbel und Wertgegenstände.',
                'button_text' => 'Angebot anfordern',
                'button_link' => '/kontakt/'
            ]
        ],
        [
            'section_class' => 'service-hero-section'
        ]
    ); ?>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

