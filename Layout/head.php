<?php
/**
 * Head Template
 * 
 * Переменные для переопределения (устанавливаются до подключения этого файла):
 * - $page_title - Заголовок страницы (title)
 * - $page_description - Описание страницы (meta description)
 * - $page_keywords - Ключевые слова (meta keywords, опционально)
 * - $page_og_title - Open Graph title (опционально)
 * - $page_og_description - Open Graph description (опционально)
 * - $page_og_image - Open Graph image (опционально)
 * - $page_lang - Язык страницы (по умолчанию 'de')
 * - $page_path - Путь текущей страницы (для определения мета-тегов и alt-текстов изображений, опционально)
 * - $additional_head - Дополнительный контент для head (опционально)
 * 
 * Автоматическая загрузка мета-тегов:
 * - Если мета-теги не заданы на странице, они автоматически загружаются из config/meta.php
 * - Мета-теги, заданные на странице, имеют приоритет над конфигом
 * - Путь страницы определяется автоматически из $_SERVER['REQUEST_URI']
 * - Open Graph (og_title, og_description) также можно задать в конфиге
 * - Open Graph image (og_image) задается глобально, можно переопределить на странице
 */

// Загружаем компонент Image
if (file_exists(__DIR__ . '/../components/Image.php')) {
    require_once __DIR__ . '/../components/Image.php';
}

// Определяем текущий путь страницы для загрузки конфигурации изображений
if (!isset($page_path)) {
    $page_path = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '/';
    // Нормализуем путь (добавляем / в конце, если нужно)
    if ($page_path !== '/' && substr($page_path, -1) !== '/') {
        $page_path = $page_path . '/';
    }
}

// Загружаем ConfigLoader
if (file_exists(__DIR__ . '/../config/ConfigLoader.php')) {
    require_once __DIR__ . '/../config/ConfigLoader.php';
}

// Загружаем конфигурацию мета-тегов (новая или старая структура)
$metaData = null;
if (class_exists('ConfigLoader')) {
    $metaData = ConfigLoader::loadMeta($page_path);
} else {
    // Fallback к старой структуре
    if (file_exists(__DIR__ . '/../config/meta.php')) {
        $metaConfig = require __DIR__ . '/../config/meta.php';
        if (isset($metaConfig[$page_path])) {
            $metaData = $metaConfig[$page_path];
        }
    }
}

// Если мета-теги не заданы на странице, загружаем из конфига
if ($metaData !== null) {
    if (!isset($page_title) && isset($metaData['title'])) {
        $page_title = $metaData['title'];
    }
    
    if (!isset($page_description) && isset($metaData['description'])) {
        $page_description = $metaData['description'];
    }
    
    if (!isset($page_keywords) && isset($metaData['keywords'])) {
        $page_keywords = $metaData['keywords'];
    }
    
    // Загружаем Open Graph мета-теги из конфига (если не заданы на странице)
    if (!isset($page_og_title) && isset($metaData['og_title'])) {
        $page_og_title = $metaData['og_title'];
    }
    
    if (!isset($page_og_description) && isset($metaData['og_description'])) {
        $page_og_description = $metaData['og_description'];
    }
    
    // Загружаем Open Graph image из конфига (если не задана на странице)
    if (!isset($page_og_image) && isset($metaData['og_image'])) {
        $page_og_image = $metaData['og_image'];
    }
}

// Загружаем конфигурацию изображений (новая или старая структура)
$pageImages = [];
if (class_exists('ConfigLoader')) {
    $imagesData = ConfigLoader::loadImages($page_path);
    if ($imagesData !== null) {
        $pageImages = $imagesData;
    }
} else {
    // Fallback к старой структуре
    if (file_exists(__DIR__ . '/../config/images.php')) {
        $imagesConfig = require __DIR__ . '/../config/images.php';
        
        // Сначала добавляем общие изображения (*)
        if (isset($imagesConfig['*'])) {
            $pageImages = array_merge($pageImages, $imagesConfig['*']);
        }
        
        // Затем добавляем изображения для текущей страницы (переопределяют общие)
        if (isset($imagesConfig[$page_path])) {
            $pageImages = array_merge($pageImages, $imagesConfig[$page_path]);
        }
    }
}

// Передаем конфигурацию в компонент Image
if (!empty($pageImages) && class_exists('Image')) {
    Image::setPageImages($pageImages);
}

// Значения по умолчанию (используются только если не заданы в конфиге и на странице)
$page_title = $page_title ?? 'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge';
$page_description = $page_description ?? 'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen in Wiesbaden. Professionelle Umzüge, Möbeltransport und Umzugsservices für Privat- und Firmenkunden.';
$page_keywords = $page_keywords ?? 'Umzug, Umzugsunternehmen, Wiesbaden, Möbeltransport, Umzugsservice';
$page_lang = $page_lang ?? 'de';
$page_og_title = $page_og_title ?? $page_title;
$page_og_description = $page_og_description ?? $page_description;
$page_og_image = $page_og_image ?? '/assets/images/logo-v2.svg';

// Определяем базовый URL для canonical и OG image
// Для локальной разработки используем относительный путь, для продакшена - абсолютный
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'mut-umzug.de';
$port = (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] != 80 && $_SERVER['SERVER_PORT'] != 443) ? ':' . $_SERVER['SERVER_PORT'] : '';
$baseUrl = $protocol . '://' . $host . $port;
$canonicalUrl = $baseUrl . $page_path;

// Для Open Graph image используем полный URL
if (strpos($page_og_image, 'http') !== 0) {
    $page_og_image_full = $baseUrl . (strpos($page_og_image, '/') === 0 ? $page_og_image : '/' . $page_og_image);
} else {
    $page_og_image_full = $page_og_image;
}

// Экранирование для безопасности
function esc_html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="<?php echo esc_html($page_lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($page_title); ?></title>
    
    <!-- Favicon -->
    <?php
    $projectRoot = dirname(__DIR__);
    
    // Используем относительные пути для favicon (работают везде)
    // Apple Touch Icon (iOS)
    $appleIcon = $projectRoot . '/apple-touch-icon.png';
    if (file_exists($appleIcon)) {
        $timestamp = filemtime($appleIcon);
        echo '    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?' . $timestamp . '">' . "\n";
    }
    
    // Favicon PNG (современные браузеры)
    $favicon32 = $projectRoot . '/favicon-32x32.png';
    if (file_exists($favicon32)) {
        $timestamp = filemtime($favicon32);
        echo '    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?' . $timestamp . '">' . "\n";
    }
    
    $favicon16 = $projectRoot . '/favicon-16x16.png';
    if (file_exists($favicon16)) {
        $timestamp = filemtime($favicon16);
        echo '    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?' . $timestamp . '">' . "\n";
    }
    
    // Favicon ICO (старые браузеры)
    $faviconIco = $projectRoot . '/favicon.ico';
    if (file_exists($faviconIco)) {
        $timestamp = filemtime($faviconIco);
        echo '    <link rel="icon" type="image/x-icon" href="/favicon.ico?' . $timestamp . '">' . "\n";
        echo '    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico?' . $timestamp . '">' . "\n";
    }
    
    // Web App Manifest (Android, PWA)
    $manifest = $projectRoot . '/site.webmanifest';
    if (file_exists($manifest)) {
        $timestamp = filemtime($manifest);
        echo '    <link rel="manifest" href="/site.webmanifest?' . $timestamp . '">' . "\n";
    }
    
    // Theme color для мобильных браузеров
    echo '    <meta name="theme-color" content="#0170b9">' . "\n";
    ?>
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo esc_html($canonicalUrl); ?>">
    
    <!-- Meta Description -->
    <meta name="description" content="<?php echo esc_html($page_description); ?>">
    
    <!-- Meta Keywords (опционально) -->
    <?php if (!empty($page_keywords)): ?>
    <meta name="keywords" content="<?php echo esc_html($page_keywords); ?>">
    <?php endif; ?>
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_html($canonicalUrl); ?>">
    <meta property="og:title" content="<?php echo esc_html($page_og_title); ?>">
    <meta property="og:description" content="<?php echo esc_html($page_og_description); ?>">
    <meta property="og:image" content="<?php echo esc_html($page_og_image_full); ?>">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_html($page_og_title); ?>">
    <meta name="twitter:description" content="<?php echo esc_html($page_og_description); ?>">
    <meta name="twitter:image" content="<?php echo esc_html($page_og_image_full); ?>">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "MUT Umzüge & Transport",
        "image": "<?php echo esc_html($baseUrl . '/assets/images/logo-v2.svg'); ?>",
        "@id": "<?php echo esc_html($baseUrl); ?>",
        "url": "<?php echo esc_html($baseUrl); ?>",
        "telephone": "+4961113702579",
        "priceRange": "$$",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Mainzer Straße 97",
            "addressLocality": "Wiesbaden",
            "postalCode": "65189",
            "addressCountry": "DE"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 50.0793,
            "longitude": 8.2405
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday"
            ],
            "opens": "08:00",
            "closes": "18:00"
        },
        "sameAs": [
            "https://mut-umzug.de"
        ]
    }
    </script>
    
    <!-- Preconnect для шрифтов -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Preload критического CSS -->
    <link rel="preload" href="/assets/css/styles.min.css" as="style">
    
    <!-- Preload первого hero изображения для главной страницы -->
    <?php if ($page_path === '/' || $page_path === ''): ?>
    <link rel="preload" href="/assets/images/hero/colladge.slider1.jpg" as="image" fetchpriority="high">
    <?php endif; ?>
    
    <!-- Google Fonts с display=swap для оптимизации -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter+Tight:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter+Tight:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="/assets/css/styles.min.css">
    
    <!-- Дополнительный контент для head (если задан) -->
    <?php if (!empty($additional_head)): ?>
        <?php echo $additional_head; ?>
    <?php endif; ?>
</head>

