<?php
/**
 * ConfigLoader - Умный загрузчик конфигураций
 * 
 * Поддерживает:
 * 1. Старую структуру (config/meta.php, config/images.php) - для обратной совместимости
 * 2. Новую структуру (config/pages/{path}/meta.json и images.json) - удобное управление
 * 
 * Приоритет: новая структура > старая структура
 */

class ConfigLoader {
    
    /**
     * Загружает мета-теги для страницы
     * 
     * @param string $pagePath Путь страницы (например, '/' или '/einzugsgebiete/trebur/')
     * @return array|null Массив с мета-тегами или null
     */
    public static function loadMeta($pagePath) {
        // Нормализуем путь
        $pagePath = self::normalizePath($pagePath);
        
        // 1. Пытаемся загрузить из новой структуры (JSON файлы)
        $jsonPath = __DIR__ . '/pages' . $pagePath . 'meta.json';
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if ($data !== null && is_array($data)) {
                return $data;
            }
        }
        
        // 2. Загружаем из старой структуры (PHP массив)
        $metaConfig = self::loadLegacyMeta();
        if (isset($metaConfig[$pagePath])) {
            return $metaConfig[$pagePath];
        }
        
        return null;
    }
    
    /**
     * Загружает alt-тексты для изображений страницы
     * 
     * @param string $pagePath Путь страницы
     * @return array|null Массив с изображениями и alt-текстами
     */
    public static function loadImages($pagePath) {
        // Нормализуем путь
        $pagePath = self::normalizePath($pagePath);
        
        // 1. Пытаемся загрузить из новой структуры (JSON файлы)
        $jsonPath = __DIR__ . '/pages' . $pagePath . 'images.json';
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if ($data !== null && is_array($data)) {
                return $data;
            }
        }
        
        // 2. Загружаем из старой структуры (PHP массив)
        $imagesConfig = self::loadLegacyImages();
        if (isset($imagesConfig[$pagePath])) {
            return $imagesConfig[$pagePath];
        }
        
        // 3. Проверяем общие изображения (*)
        if (isset($imagesConfig['*'])) {
            return $imagesConfig['*'];
        }
        
        return null;
    }
    
    /**
     * Сохраняет мета-теги для страницы (новая структура)
     * 
     * @param string $pagePath Путь страницы
     * @param array $data Массив с мета-тегами
     * @return bool Успех операции
     */
    public static function saveMeta($pagePath, $data) {
        // Валидация пути (защита от path traversal)
        if (class_exists('SecurityHelper')) {
            if (!SecurityHelper::validatePagePath($pagePath)) {
                return false;
            }
            $pagePath = SecurityHelper::sanitizeFilePath($pagePath);
        }
        
        $pagePath = self::normalizePath($pagePath);
        
        // Дополнительная проверка: путь должен быть внутри pages/
        $baseDir = realpath(__DIR__ . '/pages');
        if ($baseDir === false) {
            return false;
        }
        
        // Определяем директорию для файла
        // Для пути /einzugsgebiete/trebur/ нужно создать /pages/einzugsgebiete/trebur/
        $targetDir = __DIR__ . '/pages' . rtrim($pagePath, '/');
        
        // Проверяем что директория внутри baseDir (защита от path traversal)
        $targetDirReal = realpath($targetDir);
        if ($targetDirReal === false) {
            // Директория не существует - создаем
            if (!is_dir($targetDir)) {
                if (!mkdir($targetDir, 0755, true)) {
                    return false;
                }
            }
            $targetDirReal = realpath($targetDir);
        }
        
        // Финальная проверка безопасности
        if ($targetDirReal === false || strpos($targetDirReal, $baseDir) !== 0) {
            return false; // Path traversal attempt
        }
        
        $jsonPath = $targetDirReal . '/meta.json';
        
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        return file_put_contents($jsonPath, $json, LOCK_EX) !== false;
    }
    
    /**
     * Сохраняет alt-тексты для изображений (новая структура)
     * 
     * @param string $pagePath Путь страницы
     * @param array $data Массив с изображениями
     * @return bool Успех операции
     */
    public static function saveImages($pagePath, $data) {
        // Валидация пути (защита от path traversal)
        if (class_exists('SecurityHelper')) {
            if (!SecurityHelper::validatePagePath($pagePath)) {
                return false;
            }
            $pagePath = SecurityHelper::sanitizeFilePath($pagePath);
        }
        
        $pagePath = self::normalizePath($pagePath);
        
        // Дополнительная проверка: путь должен быть внутри pages/
        $baseDir = realpath(__DIR__ . '/pages');
        if ($baseDir === false) {
            return false;
        }
        
        // Определяем директорию для файла
        // Для пути /einzugsgebiete/trebur/ нужно создать /pages/einzugsgebiete/trebur/
        $targetDir = __DIR__ . '/pages' . rtrim($pagePath, '/');
        
        // Проверяем что директория внутри baseDir (защита от path traversal)
        $targetDirReal = realpath($targetDir);
        if ($targetDirReal === false) {
            // Директория не существует - создаем
            if (!is_dir($targetDir)) {
                if (!mkdir($targetDir, 0755, true)) {
                    return false;
                }
            }
            $targetDirReal = realpath($targetDir);
        }
        
        // Финальная проверка безопасности
        if ($targetDirReal === false || strpos($targetDirReal, $baseDir) !== 0) {
            return false; // Path traversal attempt
        }
        
        $jsonPath = $targetDirReal . '/images.json';
        
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        return file_put_contents($jsonPath, $json, LOCK_EX) !== false;
    }
    
    /**
     * Получает список всех страниц с конфигами
     * 
     * @return array Массив путей страниц
     */
    public static function getAllPages() {
        $pages = [];
        
        // Из новой структуры
        $pagesDir = __DIR__ . '/pages';
        if (is_dir($pagesDir)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($pagesDir),
                RecursiveIteratorIterator::LEAVES_ONLY
            );
            
            foreach ($iterator as $file) {
                if ($file->getExtension() === 'json' && $file->getFilename() === 'meta.json') {
                    $path = str_replace([$pagesDir, 'meta.json'], '', $file->getPathname());
                    $path = str_replace(DIRECTORY_SEPARATOR, '/', $path);
                    // Нормализуем путь: пустой путь или только слеш = главная страница
                    $path = trim($path, '/');
                    if (empty($path)) {
                        $path = '/';
                    } else {
                        $path = '/' . $path . '/';
                    }
                    $pages[$path] = true;
                }
            }
        }
        
        // Из старой структуры
        $legacyMeta = self::loadLegacyMeta();
        foreach (array_keys($legacyMeta) as $path) {
            $pages[$path] = true;
        }
        
        ksort($pages);
        return array_keys($pages);
    }
    
    /**
     * Загружает старую структуру мета-тегов (для обратной совместимости)
     * 
     * @return array
     */
    private static function loadLegacyMeta() {
        static $cache = null;
        
        if ($cache === null) {
            $metaFile = __DIR__ . '/meta.php';
            if (file_exists($metaFile)) {
                $cache = require $metaFile;
                if (!is_array($cache)) {
                    $cache = [];
                }
            } else {
                $cache = [];
            }
        }
        
        return $cache;
    }
    
    /**
     * Загружает старую структуру изображений (для обратной совместимости)
     * 
     * @return array
     */
    private static function loadLegacyImages() {
        static $cache = null;
        
        if ($cache === null) {
            $imagesFile = __DIR__ . '/images.php';
            if (file_exists($imagesFile)) {
                $cache = require $imagesFile;
                if (!is_array($cache)) {
                    $cache = [];
                }
            } else {
                $cache = [];
            }
        }
        
        return $cache;
    }
    
    /**
     * Нормализует путь страницы
     * 
     * @param string $path
     * @return string
     */
    public static function normalizePath($path) {
        // Убираем начальный слэш, добавляем конечный если нужно
        $path = trim($path, '/');
        if (empty($path)) {
            return '/';
        }
        return '/' . $path . '/';
    }
}

