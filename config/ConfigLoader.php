<?php
/**
 * ConfigLoader - Загрузчик конфигураций
 * 
 * Загружает конфигурации из JSON файлов:
 * - config/pages/{path}/meta.json - мета-теги
 * - config/pages/{path}/images.json - alt-тексты для изображений
 * - config/contacts.json - контактная информация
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
        
        // Загружаем из JSON файлов
        $jsonPath = __DIR__ . '/pages' . $pagePath . 'meta.json';
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if ($data !== null && is_array($data)) {
                return $data;
            }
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
        
        // Загружаем из JSON файлов
        $jsonPath = __DIR__ . '/pages' . $pagePath . 'images.json';
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if ($data !== null && is_array($data)) {
                return $data;
            }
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
        
        // Из JSON структуры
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
        
        ksort($pages);
        return array_keys($pages);
    }
    
    /**
     * Автоматически находит все изображения, используемые через Image::render() в коде страницы
     * 
     * @param string $pagePath Путь страницы
     * @return array Массив путей к изображениям (ключ = путь, значение = '')
     */
    public static function scanImagesFromCode($pagePath) {
        $images = [];
        $projectRoot = realpath(__DIR__ . '/..');
        
        if ($projectRoot === false) {
            return $images;
        }
        
        // Определяем файл страницы
        $pagePath = self::normalizePath($pagePath);
        
        $phpFiles = [];
        
        // Для главной страницы - index.php
        if ($pagePath === '/') {
            $indexFile = $projectRoot . '/index.php';
            if (file_exists($indexFile)) {
                $phpFiles[] = $indexFile;
            }
        } else {
            // Для других страниц - page/{path}/index.php
            $cleanPath = trim($pagePath, '/');
            $pageFile = $projectRoot . '/page/' . $cleanPath . '/index.php';
            if (file_exists($pageFile)) {
                $phpFiles[] = $pageFile;
            }
        }
        
        // Всегда добавляем header и footer, так как они используются на всех страницах
        $layoutFiles = [
            $projectRoot . '/Layout/header.php',
            $projectRoot . '/Layout/footer.php'
        ];
        
        foreach ($layoutFiles as $layoutFile) {
            if (file_exists($layoutFile) && !in_array($layoutFile, $phpFiles)) {
                $phpFiles[] = $layoutFile;
            }
        }
        
        // Сканируем компоненты, которые действительно используются на этой странице
        // Находим все require_once/require/include в файле страницы
        if (!empty($phpFiles)) {
            // Берем первый файл как файл страницы (остальные могут быть layout файлами)
            $pageFileIndex = 0;
            foreach ($phpFiles as $idx => $file) {
                if (strpos($file, '/page/') !== false || strpos($file, '/index.php') !== false) {
                    $pageFileIndex = $idx;
                    break;
                }
            }
            
            $pageFileContent = @file_get_contents($phpFiles[$pageFileIndex]);
            if ($pageFileContent !== false) {
                $usedComponents = [];
                
                // Универсальный паттерн: ищем все строки, содержащие /components/ и имя файла .php
                // в контексте require_once/require/include
                // Варианты:
                // - require_once $rootDir . '/components/Component.php';
                // - require_once __DIR__ . '/../components/Component.php';
                // - require_once dirname(__DIR__) . '/components/Component.php';
                
                // Паттерн для поиска строк с /components/ComponentName.php
                // Ищем строку которая содержит require/include И /components/ И .php
                $lines = explode("\n", $pageFileContent);
                foreach ($lines as $line) {
                    $line = trim($line);
                    // Проверяем что это require/include строка и содержит /components/
                    if ((strpos($line, 'require_once') !== false || 
                         strpos($line, 'require') !== false || 
                         strpos($line, 'include') !== false) &&
                        strpos($line, '/components/') !== false &&
                        strpos($line, '.php') !== false) {
                        
                        // Извлекаем имя файла компонента
                        if (preg_match('/\/components\/([a-zA-Z0-9_\/\-]+\.php)/', $line, $matches)) {
                            $componentPath = $matches[1];
                            $componentFile = $projectRoot . '/components/' . $componentPath;
                            if (file_exists($componentFile) && !in_array($componentFile, $usedComponents)) {
                                $usedComponents[] = $componentFile;
                            }
                        }
                    }
                }
                
                // Добавляем найденные компоненты к списку файлов для сканирования
                if (!empty($usedComponents)) {
                    $phpFiles = array_merge($phpFiles, $usedComponents);
                }
            }
        }
        
        // Сканируем каждый PHP файл
        foreach ($phpFiles as $filePath) {
            $content = @file_get_contents($filePath);
            if ($content === false) {
                continue;
            }
            
            // Ищем все вызовы Image::render(...)
            // Важно: проверяем что это реальный вызов функции, а не комментарий
            // Поддерживаем разные варианты:
            // - Image::render('/path/to/image.jpg')
            // - Image::render('/path/to/image.jpg', 'alt')
            // - Image::render('/path/to/image.jpg', null, [...])
            // - Image::render("/path/to/image.jpg")
            
            // Улучшенный паттерн: ищем Image::render( и затем первую строку в кавычках (одинарных или двойных)
            // Поддерживаем экранированные кавычки внутри строки
            // Важно: не находим в комментариях (уже проверяем существование файла)
            $pattern = '/Image::render\s*\(\s*(["\'])((?:(?<=\\\\)\1|(?!\1).)*?)\1/s';
            if (preg_match_all($pattern, $content, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $imagePath = $match[2]; // Второй элемент - содержимое строки без кавычек
                    
                    // Раскодируем экранированные символы
                    $imagePath = stripcslashes($imagePath);
                    
                    // Пропускаем пустые пути
                    if (empty($imagePath)) {
                        continue;
                    }
                    
                    // Нормализуем путь (добавляем / в начале если нет)
                    if ($imagePath[0] !== '/') {
                        $imagePath = '/' . $imagePath;
                    }
                    
                    // Проверяем что путь выглядит как путь к изображению (содержит /assets/ или /images/)
                    if (!empty($imagePath) && (strpos($imagePath, '/assets/') === 0 || strpos($imagePath, '/images/') === 0)) {
                        // КРИТИЧНО: проверяем существование файла перед добавлением
                        // Это исключает ложные срабатывания из комментариев или примеров
                        $fullImagePath = $projectRoot . $imagePath;
                        if (file_exists($fullImagePath) && is_file($fullImagePath)) {
                            $images[$imagePath] = '';
                        }
                    }
                }
            }
            
            // Дополнительно: ищем пути к изображениям в массивах (например, 'image' => '/path/to/image.jpg')
            // Это помогает находить изображения, которые передаются через массивы в компоненты
            $arrayPattern = '/(?:["\']image["\']|["\']img["\'])\s*=>\s*(["\'])((?:(?<=\\\\)\1|(?!\1).)*?)\1/s';
            if (preg_match_all($arrayPattern, $content, $arrayMatches, PREG_SET_ORDER)) {
                foreach ($arrayMatches as $match) {
                    $imagePath = $match[2]; // Второй элемент - содержимое строки без кавычек
                    
                    // Раскодируем экранированные символы
                    $imagePath = stripcslashes($imagePath);
                    
                    // Пропускаем пустые пути
                    if (empty($imagePath)) {
                        continue;
                    }
                    
                    // Нормализуем путь (добавляем / в начале если нет)
                    if ($imagePath[0] !== '/') {
                        $imagePath = '/' . $imagePath;
                    }
                    
                    // Проверяем что путь выглядит как путь к изображению (содержит /assets/ или /images/)
                    if (!empty($imagePath) && (strpos($imagePath, '/assets/') === 0 || strpos($imagePath, '/images/') === 0)) {
                        // КРИТИЧНО: проверяем существование файла перед добавлением
                        $fullImagePath = $projectRoot . $imagePath;
                        if (file_exists($fullImagePath) && is_file($fullImagePath)) {
                            $images[$imagePath] = '';
                        }
                    }
                }
            }
        }
        
        return $images;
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
    
    /**
     * Загружает контактную информацию
     * 
     * @param string $componentName Имя компонента (например, 'ContactForm')
     * @return array|null Массив с контактами или null
     */
    public static function loadContacts($componentName = 'ContactForm') {
        $jsonPath = __DIR__ . '/contacts.json';
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if ($data !== null && is_array($data) && isset($data[$componentName])) {
                return $data[$componentName];
            }
        }
        
        // Возвращаем дефолтные значения
        return [
            'contact_info' => [
                'address' => '',
                'phone' => '',
                'email' => ''
            ],
            'social_links' => [
                'facebook' => '',
                'twitter' => '',
                'linkedin' => ''
            ]
        ];
    }
    
    /**
     * Сохраняет контактную информацию
     * 
     * @param string $componentName Имя компонента
     * @param array $data Массив с контактами
     * @return bool Успех операции
     */
    public static function saveContacts($componentName, $data) {
        $jsonPath = __DIR__ . '/contacts.json';
        
        // Загружаем существующие данные
        $allData = [];
        if (file_exists($jsonPath)) {
            $existing = json_decode(file_get_contents($jsonPath), true);
            if ($existing !== null && is_array($existing)) {
                $allData = $existing;
            }
        }
        
        // Обновляем данные для конкретного компонента
        $allData[$componentName] = $data;
        
        // Сохраняем
        $jsonContent = json_encode($allData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return file_put_contents($jsonPath, $jsonContent) !== false;
    }
    
    /**
     * Получает список всех компонентов с контактами
     * 
     * @return array Массив имен компонентов
     */
    public static function getAllContactComponents() {
        $jsonPath = __DIR__ . '/contacts.json';
        if (file_exists($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            if ($data !== null && is_array($data)) {
                return array_keys($data);
            }
        }
        return [];
    }
}

