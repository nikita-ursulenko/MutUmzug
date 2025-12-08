<?php
/**
 * Конфигурация путей проекта
 * 
 * Централизованное определение корня проекта для использования во всех файлах
 * Это обеспечивает правильную работу на любом сервере
 */

// Определяем корень проекта
// Если файл в корне - это корень, если в поддиректории - поднимаемся наверх
if (!defined('PROJECT_ROOT')) {
    // Путь к этому файлу: config/path-config.php
    // Отсюда поднимаемся на один уровень вверх = корень проекта
    define('PROJECT_ROOT', realpath(__DIR__ . '/..') ?: __DIR__ . '/..');
}

// Альтернативный способ - через $_SERVER['DOCUMENT_ROOT']
// Но он не всегда доступен, поэтому используем __DIR__
if (!defined('PROJECT_ROOT_FALLBACK')) {
    $fallbackRoot = isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : null;
    define('PROJECT_ROOT_FALLBACK', $fallbackRoot);
}

/**
 * Возвращает путь к корню проекта
 * @return string Абсолютный путь к корню проекта
 */
function getProjectRoot() {
    return PROJECT_ROOT;
}

/**
 * Возвращает путь относительно корня проекта
 * @param string $relativePath Относительный путь от корня (например, '/components/Button.php')
 * @return string Абсолютный путь
 */
function projectPath($relativePath = '') {
    $relativePath = ltrim($relativePath, '/');
    return PROJECT_ROOT . ($relativePath ? '/' . $relativePath : '');
}

