<?php
// Определяем корень проекта
// Файл находится в: /page/location/index.php
// __DIR__ = /page/location
// dirname(dirname(__DIR__)) = корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';

// Мета-теги автоматически загружаются из config/pages/location/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="container" style="padding: 80px 0;">
        <h1 style="font-size: 42px; font-weight: 600; margin-bottom: 20px;">Location</h1>
        <p style="font-size: 18px; line-height: 1.6; color: #4a4a4a;">
            Diese Seite befindet sich im Aufbau. Bitte kontaktieren Sie uns für weitere Informationen.
        </p>
    </section>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

