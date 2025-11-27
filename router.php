<?php
/**
 * Простой роутер для PHP сервера
 * Обрабатывает запросы к PHP файлам в новой структуре
 */

$requestUri = $_SERVER['REQUEST_URI'];
$requestPath = parse_url($requestUri, PHP_URL_PATH);

// Убираем начальный слэш
$requestPath = ltrim($requestPath, '/');

// Если запрашивается корень, отдаем index.php
if ($requestPath === '' || $requestPath === '/') {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    require __DIR__ . '/index.php';
    return true;
}

// Если запрашивается PHP файл, ищем его в корне или подпапках
if (preg_match('/\.php$/', $requestPath)) {
    $phpFile = __DIR__ . '/' . $requestPath;
    if (file_exists($phpFile) && is_file($phpFile)) {
        $_SERVER['SCRIPT_NAME'] = '/' . $requestPath;
        require $phpFile;
        return true;
    }
}

// Если запрашивается файл ресурса (CSS, JS, изображения), отдаем его напрямую
if (preg_match('/\.(css|js|jpg|jpeg|png|gif|svg|webp|woff|woff2|ttf|eot|ico)$/i', $requestPath)) {
    $resourceFile = __DIR__ . '/' . $requestPath;
    if (file_exists($resourceFile)) {
        return false; // Отдать файл напрямую
    }
}

// Если ничего не найдено, возвращаем 404
http_response_code(404);
echo "404 Not Found";
return true;
