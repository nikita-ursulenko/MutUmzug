<?php
// Определяем корень проекта
// Файл находится в: /page/kontakt/index.php
// __DIR__ = /page/kontakt
// dirname(dirname(__DIR__)) = корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroContact.php';
require_once $rootDir . '/components/ContactFormSimple.php';

// Мета-теги автоматически загружаются из config/pages/kontakt/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <?= HeroContact::render([
        'section_class' => 'hero-contact-section',
        'image' => '/assets/images/contact/hero.jpg'
    ]); ?>
    
    <?= ContactFormSimple::render([
        'section_class' => 'contact-form-simple-section',
        'badge' => 'Brauchst du Hilfe?',
        'title' => 'Bereit für den Umzug? Lass uns sprechen'
    ]); ?>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

