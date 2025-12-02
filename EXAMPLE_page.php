<?php
/**
 * ПРИМЕР: Как использовать переопределение мета-тегов для каждой страницы
 * 
 * Скопируйте эту структуру для создания новых страниц.
 */

// Подключаем компоненты
require_once __DIR__ . '/components/Button.php';

// ========================================
// ПЕРЕОПРЕДЕЛЕНИЕ МЕТА-ТЕГОВ ДЛЯ ЭТОЙ СТРАНИЦЫ
// ========================================

// Заголовок страницы (отображается во вкладке браузера)
$page_title = 'Kontakt – MUT Umzüge & Transport Wiesbaden';

// Описание страницы (meta description)
$page_description = 'Kontaktieren Sie MUT Umzüge & Transport in Wiesbaden für ein kostenloses Angebot. Unser Team steht Ihnen gerne zur Verfügung für alle Fragen rund um Ihren Umzug.';

// Ключевые слова (опционально)
$page_keywords = 'Umzug Wiesbaden kontakt, Umzugsunternehmen Wiesbaden, Angebot Umzug';

// Open Graph данные для социальных сетей (опционально)
$page_og_title = 'Kontakt – MUT Umzüge & Transport';
$page_og_description = 'Kontaktieren Sie uns für ein kostenloses Angebot';
$page_og_image = '/assets/images/logo-v2.svg';

// Язык страницы (по умолчанию 'de')
// $page_lang = 'de';

// Дополнительный контент для head (например, дополнительные стили или скрипты)
// $additional_head = '<link rel="canonical" href="https://example.com/kontakt/">';

// ========================================
// ПОДКЛЮЧЕНИЕ ШАБЛОНОВ
// ========================================

// Подключаем head и header
require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>

<main class="main-content">
            <!-- Ваш контент страницы здесь -->
            <section class="contact-section">
                <div class="container">
                    <h1>Kontakt</h1>
                    <p>Содержимое страницы...</p>
                    
                    <!-- Пример использования компонента Image -->
                    <!-- Использует alt из конфигурации для текущей страницы -->
                    <?php echo Image::render('/assets/images/main/main-about.jpg'); ?>
                    
                    <!-- Переопределение alt для конкретного изображения -->
                    <?php echo Image::render('/assets/images/main/main-about.jpg', 'Особое описание для этого изображения'); ?>
                    
                    <!-- С дополнительными атрибутами -->
                    <?php echo Image::render('/assets/images/logo-v2.svg', null, [
                        'class' => 'contact-logo',
                        'width' => '200',
                        'height' => '100',
                        'loading' => 'lazy'
                    ]); ?>
                </div>
            </section>
</main>

<?php
// Подключаем footer
require_once __DIR__ . '/Layout/footer.php';
?>

