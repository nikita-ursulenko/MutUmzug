<?php
/**
 * Dynamic XML Sitemap Generator
 * 
 * Автоматически генерирует sitemap.xml на основе структуры страниц в папке page/
 */

header('Content-Type: application/xml; charset=utf-8');

// Базовый URL сайта - определяется автоматически или через переменную окружения
// Можно переопределить через переменную окружения BASE_URL
$baseUrl = getenv('BASE_URL') ?: (
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . 
    ($_SERVER['HTTP_HOST'] ?? 'mut-umzug.de')
);

// Получаем текущую дату в формате W3C
$currentDate = date('c');

// Функция для получения приоритета страницы
function getPriority($path) {
    if ($path === '/') return '1.0';
    if (strpos($path, '/einzugsgebiete/') !== false) return '0.8';
    if (strpos($path, '/lagerhaus/') !== false) return '0.8';
    if ($path === '/ueber-uns/' || $path === '/kontakt/') return '0.9';
    return '0.7';
}

// Функция для получения частоты обновления
function getChangeFreq($path) {
    if ($path === '/') return 'weekly';
    return 'monthly';
}

// Собираем все страницы
$pages = [];

// Главная страница
$pages[] = [
    'loc' => $baseUrl . '/',
    'lastmod' => $currentDate,
    'changefreq' => 'weekly',
    'priority' => '1.0'
];

// Сканируем папку page/
function scanPages($dir, $basePath = '', $baseUrl = 'https://mut-umzug.de') {
    $pages = [];
    $items = scandir($dir);
    
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $path = $dir . '/' . $item;
        
        if (is_dir($path)) {
            // Если это директория, ищем index.php внутри
            $indexFile = $path . '/index.php';
            if (file_exists($indexFile)) {
                $pagePath = $basePath . '/' . $item;
                $pages[] = [
                    'loc' => $baseUrl . $pagePath . '/',
                    'lastmod' => date('c', filemtime($indexFile)),
                    'changefreq' => getChangeFreq($pagePath . '/'),
                    'priority' => getPriority($pagePath . '/')
                ];
            }
            // Рекурсивно сканируем поддиректории
            $subPages = scanPages($path, $basePath . '/' . $item, $baseUrl);
            $pages = array_merge($pages, $subPages);
        }
    }
    
    return $pages;
}

// Сканируем страницы (передаем $baseUrl в функцию)
$additionalPages = scanPages(__DIR__ . '/page', '', $baseUrl);
$pages = array_merge($pages, $additionalPages);

// Генерируем XML
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($page['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>" . htmlspecialchars($page['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
    echo "    <changefreq>" . htmlspecialchars($page['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
    echo "    <priority>" . htmlspecialchars($page['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>' . "\n";
?>

