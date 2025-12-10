<?php
// Определяем корень проекта
// Файл находится в: /page/lagerhaus/index.php
// __DIR__ = /page/lagerhaus
// dirname(__DIR__) = /page
// dirname(dirname(__DIR__)) = корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="lagerhaus-section">
        <div class="container">
            <h1>Lagerhaus</h1>
            <p>Hier wird der Inhalt der Seite Lagerhaus erscheinen.</p>
        </div>
    </section>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

