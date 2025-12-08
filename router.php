<?php
/**
 * Router для встроенного PHP сервера
 * Позволяет использовать чистые URL без /page/ в адресной строке
 */

$requestUri = $_SERVER['REQUEST_URI'];
$requestPath = parse_url($requestUri, PHP_URL_PATH);

// Обработка robots.txt
if ($requestPath === '/robots.txt') {
    $robotsFile = __DIR__ . '/robots.txt';
    if (file_exists($robotsFile)) {
        header('Content-Type: text/plain; charset=utf-8');
        readfile($robotsFile);
        return true;
    }
}

// Обработка sitemap.xml
if ($requestPath === '/sitemap.xml') {
    $sitemapFile = __DIR__ . '/sitemap.xml.php';
    if (file_exists($sitemapFile)) {
        require $sitemapFile;
        return true;
    }
}

// Убираем начальный и конечный слэши
$cleanPath = trim($requestPath, '/');

// Если это корневая страница, используем index.php напрямую
if (empty($cleanPath)) {
    if (file_exists(__DIR__ . '/index.php')) {
        return false; // Пусть сервер обработает index.php
    }
}

// Если запрашивается существующий файл (CSS, JS, изображения и т.д.), отдаем его напрямую
$requestedFile = __DIR__ . $requestPath;
if (file_exists($requestedFile) && is_file($requestedFile)) {
    return false; // Пусть сервер отдаст файл напрямую
}

// Проверяем, есть ли страница в папке page/
$pagePath = __DIR__ . '/page/' . $cleanPath;

// Если это директория, ищем index.php внутри
if (is_dir($pagePath)) {
    $indexFile = $pagePath . '/index.php';
    if (file_exists($indexFile)) {
        $_SERVER['SCRIPT_NAME'] = '/' . $cleanPath . '/index.php';
        $_SERVER['PHP_SELF'] = '/' . $cleanPath . '/index.php';
        // Не меняем рабочую директорию, чтобы __DIR__ в файлах работал правильно
        require $indexFile;
        return true;
    }
}

// Если это файл с расширением .php в папке page
$pageFile = __DIR__ . '/page/' . $cleanPath . '.php';
if (file_exists($pageFile)) {
    $_SERVER['SCRIPT_NAME'] = '/' . $cleanPath . '.php';
    $_SERVER['PHP_SELF'] = '/' . $cleanPath . '.php';
    // Не меняем рабочую директорию, чтобы __DIR__ в файлах работал правильно
    require $pageFile;
    return true;
}

// Если ничего не найдено, возвращаем false - сервер вернет 404
return false;

