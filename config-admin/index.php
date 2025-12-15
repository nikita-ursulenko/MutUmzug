<?php
/**
 * Веб-интерфейс для управления конфигами
 * 
 * Доступ: /config-admin/
 * 
 * БЕЗОПАСНОСТЬ:
 * - CSRF защита
 * - Валидация входных данных
 * - Защита от path traversal
 * - Лимит попыток входа
 * - Логирование действий
 */

session_start();

// Загружаем SecurityHelper
require_once __DIR__ . '/../config/SecurityHelper.php';

// Конфигурация безопасности
$username = 'mutumzug'; // ⚠️ ОБЯЗАТЕЛЬНО Поменяйте логин в продакшене!

// Пароль хранится в виде хеша для безопасности
// Для генерации нового хеша выполните: php -r "echo password_hash('ваш-пароль', PASSWORD_DEFAULT);"
// Текущий пароль: 'mutumzug1' (для продакшена ОБЯЗАТЕЛЬНО измените!)
$passwordHash = '$2y$10$0T8OF4Ax/A92jwVUxgMVHeiNHYDJnKuuW0aFl4oyYeyxS7D.AtVJm'; // Хеш от 'mutumzug1'

// Если нужно вернуться к plain text (не рекомендуется):
// $usePlainText = false; // false = использовать хеш, true = plain text (НЕ рекомендуется!)
$usePlainText = false;

$maxLoginAttempts = 5;
$lockoutTime = 300; // 5 минут

// Обработка выхода
if (isset($_GET['logout'])) {
    SecurityHelper::logAction('LOGOUT', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    unset($_SESSION['config_admin']);
    unset($_SESSION['csrf_token']);
    header('Location: /config-admin/');
    exit;
}

// Обработка входа
if (isset($_POST['login'])) {
    // Проверяем лимит попыток
    if (!SecurityHelper::checkLoginAttempts($maxLoginAttempts, $lockoutTime)) {
        $loginError = 'Превышен лимит попыток входа. Попробуйте позже.';
        SecurityHelper::logAction('LOGIN_BLOCKED', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } else {
        // Проверяем логин и пароль
        $inputUsername = $_POST['username'] ?? '';
        $inputPassword = $_POST['password'] ?? '';
        
        // Проверка логина (используем hash_equals для защиты от timing attacks)
        $usernameValid = hash_equals($username, $inputUsername);
        
        // Проверка пароля (безопасное сравнение через password_verify или hash_equals)
        if ($usePlainText) {
            // Режим plain text (НЕ рекомендуется, только для обратной совместимости)
            $passwordValid = hash_equals($passwordHash, $inputPassword);
        } else {
            // Режим хеширования (рекомендуется) - защита от утечки пароля
            $passwordValid = password_verify($inputPassword, $passwordHash);
        }
        
        if ($usernameValid && $passwordValid) {
            $_SESSION['config_admin'] = true;
            SecurityHelper::resetLoginAttempts();
            SecurityHelper::logAction('LOGIN_SUCCESS', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            header('Location: /config-admin/');
            exit;
        } else {
            SecurityHelper::recordFailedLogin();
            $loginError = 'Неверный логин или пароль';
        }
    }
}

// Проверка авторизации
if (!isset($_SESSION['config_admin'])) {
    ?>
    <!DOCTYPE html>
    <html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Config Admin - Login</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif; 
                display: flex; 
                justify-content: center; 
                align-items: center; 
                min-height: 100vh; 
                background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
                padding: 1rem;
            }
            .login-form { 
                background: white; 
                padding: 2.5rem; 
                border-radius: 16px; 
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                width: 100%;
                max-width: 420px;
                animation: slideUp 0.4s ease;
            }
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .login-form h2 {
                margin-bottom: 1.5rem;
                color: #333;
                font-size: 1.75rem;
                font-weight: 700;
                text-align: center;
            }
            input[type="text"],
            input[type="password"] { 
                width: 100%; 
                padding: 0.875rem 1rem; 
                margin: 0.5rem 0; 
                border: 2px solid #dee2e6; 
                border-radius: 8px;
                font-size: 1rem;
                transition: all 0.3s ease;
            }
            input[type="text"]:focus,
            input[type="password"]:focus {
                outline: none;
                border-color: #1e3a8a;
                box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
            }
            .form-group {
                margin-bottom: 1rem;
            }
            .form-group label {
                display: block;
                margin-bottom: 0.5rem;
                color: #495057;
                font-weight: 600;
                font-size: 0.95rem;
            }
            button { 
                width: 100%; 
                padding: 0.875rem; 
                background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
                color: white; 
                border: none; 
                border-radius: 8px; 
                cursor: pointer;
                font-weight: 600;
                font-size: 1rem;
                margin-top: 0.5rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px rgba(15, 23, 42, 0.3);
            }
            button:hover { 
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(30, 58, 138, 0.4);
            }
            button:active {
                transform: translateY(0);
            }
            .login-error {
                background: #f8d7da;
                color: #721c24;
                padding: 0.875rem;
                border-radius: 8px;
                margin-bottom: 1rem;
                border-left: 4px solid #dc3545;
            }
            @media (max-width: 480px) {
                .login-form {
                    padding: 2rem 1.5rem;
                }
                .login-form h2 {
                    font-size: 1.5rem;
                }
            }
        </style>
    </head>
    <body>
        <form method="post" class="login-form">
            <h2>Config Admin Login</h2>
            <?php if (isset($loginError)): ?>
                <div class="login-error">
                    <?= htmlspecialchars($loginError) ?>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="username">Логин</label>
                <input type="text" id="username" name="username" placeholder="Введите логин" required autocomplete="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" placeholder="Введите пароль" required autocomplete="current-password">
            </div>
            <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
            <button type="submit" name="login">Войти</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}

require_once __DIR__ . '/../config/ConfigLoader.php';

/**
 * Определяет MIME-тип файла с использованием нескольких методов
 * @param string $filePath Путь к файлу
 * @param string|null $originalName Оригинальное имя файла (для определения по расширению)
 * @return string MIME-тип файла
 */
function getMimeType($filePath, $originalName = null) {
    // Метод 1: fileinfo расширение (если доступно)
    if (function_exists('finfo_open')) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mimeType = @finfo_file($finfo, $filePath);
            @finfo_close($finfo);
            if ($mimeType && $mimeType !== 'application/octet-stream') {
                return $mimeType;
            }
        }
    }
    
    // Метод 2: mime_content_type (устаревший, но иногда доступен)
    if (function_exists('mime_content_type')) {
        $mimeType = @mime_content_type($filePath);
        if ($mimeType && $mimeType !== 'application/octet-stream') {
            return $mimeType;
        }
    }
    
    // Метод 3: По магическим байтам (для изображений)
    if (file_exists($filePath) && is_readable($filePath)) {
        $handle = @fopen($filePath, 'rb');
        if ($handle) {
            $bytes = @fread($handle, 12);
            @fclose($handle);
            
            if ($bytes) {
                // PNG: начинается с 89 50 4E 47 0D 0A 1A 0A
                if (bin2hex(substr($bytes, 0, 8)) === '89504e470d0a1a0a') {
                    return 'image/png';
                }
                // JPEG: начинается с FF D8 FF
                if (substr($bytes, 0, 3) === "\xFF\xD8\xFF") {
                    return 'image/jpeg';
                }
                // ICO: начинается с 00 00 01 00
                if (substr($bytes, 0, 4) === "\x00\x00\x01\x00") {
                    return 'image/x-icon';
                }
                // GIF: начинается с GIF87a или GIF89a
                if (substr($bytes, 0, 6) === 'GIF87a' || substr($bytes, 0, 6) === 'GIF89a') {
                    return 'image/gif';
                }
            }
        }
    }
    
    // Метод 4: По расширению файла (последний fallback)
    if ($originalName) {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $extensionMap = [
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
        ];
        if (isset($extensionMap[$extension])) {
            return $extensionMap[$extension];
        }
    }
    
    // По умолчанию
    return 'application/octet-stream';
}

$action = $_GET['action'] ?? 'list';
$showPages = isset($_GET['pages']) || $action === 'pages';
$showContacts = isset($_GET['contacts']) || $action === 'contacts';
$showSettings = isset($_GET['settings']) || $action === 'settings';
$showPagesManagement = isset($_GET['pages_management']) || $action === 'pages_management';
$pagePath = $_GET['page'] ?? '';
$componentName = isset($_GET['component']) ? $_GET['component'] : '';
$pageSlug = $_GET['page_slug'] ?? ''; // Для управления страницами lagerhaus

// Валидация пути страницы (защита от path traversal)
if (!empty($pagePath) && !SecurityHelper::validatePagePath($pagePath)) {
    $message = "❌ Некорректный путь страницы";
    $pagePath = '';
    $action = 'list';
}

// Обработка сброса OG image
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_og_image'])) {
    // CSRF защита
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        $message = "❌ Ошибка безопасности (CSRF токен неверен)";
        SecurityHelper::logAction('CSRF_FAILED', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } else {
        $path = $_POST['page_path'] ?? '';
        
        // Валидация пути
        if (!SecurityHelper::validatePagePath($path)) {
            $message = "❌ Некорректный путь страницы";
        } else {
            // Загружаем текущие данные
            $metaData = ConfigLoader::loadMeta($path);
            if ($metaData) {
                // Удаляем og_image из конфига
                unset($metaData['og_image']);
                if (ConfigLoader::saveMeta($path, $metaData)) {
                    SecurityHelper::logAction('RESET_OG_IMAGE', "Path: {$path}");
                    header('Location: ?action=edit&page=' . urlencode($path) . '&tab=meta&saved=1');
                    exit;
                } else {
                    $message = "❌ Ошибка при сбросе OG image";
                }
            }
        }
    }
}

// Обработка сохранения мета-тегов
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_meta'])) {
    // CSRF защита
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        $message = "❌ Ошибка безопасности (CSRF токен неверен)";
        SecurityHelper::logAction('CSRF_FAILED', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } else {
        $path = $_POST['page_path'] ?? '';
        
            // Валидация пути
            if (!SecurityHelper::validatePagePath($path)) {
                $message = "❌ Некорректный путь страницы";
            } else {
                // Обработка загрузки OG image
                $ogImagePath = '';
                if (!empty($_POST['og_image'])) {
                    // Используем указанный путь
                    $ogImagePath = trim($_POST['og_image']);
                } elseif (isset($_FILES['og_image_file']) && $_FILES['og_image_file']['error'] === UPLOAD_ERR_OK) {
                    // Загружаем файл
                    $uploadDir = __DIR__ . '/../assets/images/og/';
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0755, true);
                    }
                    
                    $file = $_FILES['og_image_file'];
                    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
                    $maxSize = 5 * 1024 * 1024; // 5MB
                    
                    // Валидация типа файла
                    $mimeType = getMimeType($file['tmp_name'], $file['name']);
                    
                    if (!in_array($mimeType, $allowedTypes)) {
                        $message = "❌ Неподдерживаемый тип файла. Разрешены: JPG, PNG, GIF, WebP, SVG";
                    } elseif ($file['size'] > $maxSize) {
                        $message = "❌ Файл слишком большой. Максимальный размер: 5MB";
                    } else {
                        // Генерируем уникальное имя файла на основе пути страницы
                        $pathHash = md5($path);
                        $extension = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
                        // Очищаем extension от опасных символов
                        $extension = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($extension));
                        if (empty($extension)) {
                            // Определяем расширение по MIME типу
                            $mimeToExt = [
                                'image/jpeg' => 'jpg',
                                'image/jpg' => 'jpg',
                                'image/png' => 'png',
                                'image/gif' => 'gif',
                                'image/webp' => 'webp',
                                'image/svg+xml' => 'svg'
                            ];
                            $extension = $mimeToExt[$mimeType] ?? 'jpg';
                        }
                        $fileName = 'og_' . $pathHash . '_' . time() . '.' . $extension;
                        $targetPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                            $ogImagePath = '/assets/images/og/' . $fileName;
                            SecurityHelper::logAction('OG_IMAGE_UPLOADED', "Path: {$path}, File: {$fileName}");
                        } else {
                            $message = "❌ Ошибка при загрузке файла. Проверьте права на запись в assets/images/og/";
                        }
                    }
                }
                
                // Если была ошибка загрузки, не продолжаем сохранение
                if (!empty($message) && (isset($_FILES['og_image_file']) && $_FILES['og_image_file']['error'] === UPLOAD_ERR_OK)) {
                    // Ошибка уже установлена выше
                } else {
                    $data = [
                        'title' => $_POST['title'] ?? '',
                        'description' => $_POST['description'] ?? '',
                        'keywords' => $_POST['keywords'] ?? '',
                        'og_title' => $_POST['og_title'] ?? '',
                        'og_description' => $_POST['og_description'] ?? '',
                        'og_image' => $ogImagePath
                    ];
                    
                    // Валидация данных
                    $validatedData = SecurityHelper::validateMetaData($data);
                    if ($validatedData === false) {
                        $message = "❌ Ошибка валидации данных (title и description обязательны)";
                    } else {
                        if (ConfigLoader::saveMeta($path, $validatedData)) {
                            SecurityHelper::logAction('SAVE_META', "Path: {$path}");
                            // Редирект для предотвращения повторной отправки формы
                            header('Location: ?action=edit&page=' . urlencode($path) . '&tab=meta&saved=1');
                            exit;
                        } else {
                            $message = "❌ Ошибка при сохранении. Проверьте права на запись в config/pages/";
                            SecurityHelper::logAction('SAVE_META_FAILED', "Path: {$path}");
                        }
                    }
                }
        }
    }
}

/**
 * Обрабатывает загрузку изображения для страниц lagerhaus
 * @param array $file Массив из $_FILES
 * @param string $baseDir Базовая директория (например, 'lagerhouse')
 * @param string $slug Slug страницы
 * @param string $imageType Тип изображения (например, 'hero', 'gallery_1', 'gallery_2')
 * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
 */
function handleImageUpload($file, $baseDir, $slug, $imageType) {
    $uploadDir = dirname(__DIR__) . "/assets/images/{$baseDir}/{$slug}/";
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    // Валидация типа файла
    $mimeType = getMimeType($file['tmp_name'], $file['name']);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'path' => null, 'error' => "❌ Неподдерживаемый тип файла. Разрешены: JPG, PNG, GIF, WebP"];
    } elseif ($file['size'] > $maxSize) {
        return ['success' => false, 'path' => null, 'error' => "❌ Файл слишком большой. Максимальный размер: 10MB"];
    } else {
        // Генерируем уникальное имя файла
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
        // Очищаем extension от опасных символов
        $extension = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($extension));
        if (empty($extension)) {
            // Определяем расширение по MIME типу
            $mimeToExt = [
                'image/jpeg' => 'jpg',
                'image/jpg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp'
            ];
            $extension = $mimeToExt[$mimeType] ?? 'jpg';
        }
        $fileName = $imageType . '_' . time() . '.' . $extension;
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $imagePath = "/assets/images/{$baseDir}/{$slug}/{$fileName}";
            SecurityHelper::logAction('PAGE_IMAGE_UPLOADED', "Slug: {$slug}, Type: {$imageType}, File: {$fileName}");
            return ['success' => true, 'path' => $imagePath, 'error' => null];
        } else {
            return ['success' => false, 'path' => null, 'error' => "❌ Ошибка при загрузке файла. Проверьте права на запись в assets/images/{$baseDir}/{$slug}/"];
        }
    }
}

/**
 * Изменяет размер изображения используя доступные PHP расширения
 * @param string $sourceFile Путь к исходному файлу
 * @param string $targetFile Путь к целевому файлу
 * @param int $width Ширина
 * @param int $height Высота
 * @return bool Успех операции
 */
function resizeImage($sourceFile, $targetFile, $width, $height) {
    // Метод 1: Imagick (предпочтительно)
    if (extension_loaded('imagick')) {
        try {
            $image = new Imagick($sourceFile);
            $image->setImageFormat('png');
            $image->setImageBackgroundColor(new ImagickPixel('transparent'));
            
            // Изменяем размер с сохранением пропорций
            $image->resizeImage($width, $height, Imagick::FILTER_LANCZOS, 1, true);
            
            // Обрезаем до нужного размера (если нужно)
            $image->setImagePage($width, $height, 0, 0);
            $image->setImageExtent($width, $height);
            
            $result = $image->writeImage($targetFile);
            $image->clear();
            $image->destroy();
            
            if ($result) {
                return true;
            }
        } catch (Exception $e) {
            // Продолжаем к следующему методу
        }
    }
    
    // Метод 2: GD Library (fallback)
    if (extension_loaded('gd')) {
        $mimeType = getMimeType($sourceFile);
        
        // Загружаем исходное изображение
        $sourceImage = null;
        if ($mimeType === 'image/png' || $mimeType === 'image/x-png') {
            $sourceImage = @imagecreatefrompng($sourceFile);
        } elseif (in_array($mimeType, ['image/jpeg', 'image/jpg'])) {
            $sourceImage = @imagecreatefromjpeg($sourceFile);
        } elseif ($mimeType === 'image/gif') {
            $sourceImage = @imagecreatefromgif($sourceFile);
        }
        
        if (!$sourceImage) {
            return false;
        }
        
        // Получаем размеры исходного изображения
        $sourceWidth = imagesx($sourceImage);
        $sourceHeight = imagesy($sourceImage);
        
        // Создаем новое изображение
        $targetImage = imagecreatetruecolor($width, $height);
        
        // Включаем прозрачность для PNG
        imagealphablending($targetImage, false);
        imagesavealpha($targetImage, true);
        $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
        imagefill($targetImage, 0, 0, $transparent);
        
        // Масштабируем с сохранением пропорций
        $ratio = min($width / $sourceWidth, $height / $sourceHeight);
        $newWidth = (int)($sourceWidth * $ratio);
        $newHeight = (int)($sourceHeight * $ratio);
        
        // Центрируем
        $x = (int)(($width - $newWidth) / 2);
        $y = (int)(($height - $newHeight) / 2);
        
        imagecopyresampled($targetImage, $sourceImage, $x, $y, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);
        
        // Сохраняем PNG
        $result = imagepng($targetImage, $targetFile, 9);
        
        imagedestroy($sourceImage);
        imagedestroy($targetImage);
        
        return $result;
    }
    
    return false;
}

/**
 * Создает ICO файл из PNG (простое копирование PNG как ICO)
 * @param string $pngFile Путь к PNG файлу
 * @param string $icoFile Путь к создаваемому ICO файлу
 * @return bool Успех операции
 */
function createIcoFromPng($pngFile, $icoFile) {
    // Простое решение: копируем PNG как ICO
    // Большинство браузеров примут PNG с расширением .ico
    if (file_exists($pngFile)) {
        return copy($pngFile, $icoFile);
    }
    return false;
}

// Функция для генерации всех размеров favicon из PNG файла
function generateFaviconSet($sourceFile, $projectRoot) {
    $errors = [];
    $generatedFiles = [];
    
    // Проверяем наличие исходного файла
    if (!file_exists($sourceFile) || !is_readable($sourceFile)) {
        return ['success' => false, 'error' => "Исходный файл не найден или недоступен: {$sourceFile}"];
    }
    
    // Проверяем наличие PHP расширений для работы с изображениями
    $hasImagick = extension_loaded('imagick');
    $hasGD = extension_loaded('gd');
    
    if (!$hasImagick && !$hasGD) {
        return ['success' => false, 'error' => 'Не найдены PHP расширения для работы с изображениями. Требуется Imagick или GD extension.'];
    }
    
    // Нормализуем пути
    $sourceFileReal = realpath($sourceFile);
    if (!$sourceFileReal) {
        $sourceFileReal = $sourceFile;
    }
    $projectRootReal = realpath($projectRoot);
    if (!$projectRootReal) {
        $projectRootReal = $projectRoot;
    }
    
    // Проверяем MIME тип исходного файла
    $mimeType = getMimeType($sourceFileReal, basename($sourceFile));
    
    if (!in_array($mimeType, ['image/png', 'image/jpeg', 'image/jpg'])) {
        return ['success' => false, 'error' => "Неподдерживаемый тип файла: {$mimeType}. Требуется PNG или JPEG."];
    }
    
    // Размеры для генерации
    $sizes = [
        ['width' => 16, 'height' => 16, 'file' => 'favicon-16x16.png'],
        ['width' => 32, 'height' => 32, 'file' => 'favicon-32x32.png'],
        ['width' => 180, 'height' => 180, 'file' => 'apple-touch-icon.png'],
        ['width' => 192, 'height' => 192, 'file' => 'android-chrome-192x192.png'],
        ['width' => 512, 'height' => 512, 'file' => 'android-chrome-512x512.png']
    ];
    
    // Генерируем PNG файлы разных размеров
    foreach ($sizes as $item) {
        $targetFile = $projectRootReal . '/' . $item['file'];
        
        if (resizeImage($sourceFileReal, $targetFile, $item['width'], $item['height'])) {
            if (file_exists($targetFile) && filesize($targetFile) > 0) {
                $generatedFiles[] = $item['file'];
            } else {
                $errors[] = "Ошибка генерации {$item['file']}: файл не создан";
            }
        } else {
            $errors[] = "Ошибка генерации {$item['file']}: не удалось изменить размер изображения";
        }
    }
    
    // Генерируем ICO файл (используем 32x32 PNG как основу)
    $icoFile = $projectRootReal . '/favicon.ico';
    $favicon32 = $projectRootReal . '/favicon-32x32.png';
    
    if (file_exists($favicon32) && filesize($favicon32) > 0) {
        if (createIcoFromPng($favicon32, $icoFile)) {
            $generatedFiles[] = 'favicon.ico';
        } else {
            $errors[] = "Ошибка генерации favicon.ico: не удалось создать ICO файл";
        }
    } else {
        $errors[] = "Ошибка генерации favicon.ico: отсутствует favicon-32x32.png";
    }
    
    // Создаем site.webmanifest
    $manifestFile = $projectRoot . '/site.webmanifest';
    $manifestContent = json_encode([
        'name' => 'MUT Umzüge & Transport',
        'short_name' => 'MUT Umzug',
        'icons' => [
            ['src' => '/android-chrome-192x192.png', 'sizes' => '192x192', 'type' => 'image/png'],
            ['src' => '/android-chrome-512x512.png', 'sizes' => '512x512', 'type' => 'image/png']
        ],
        'theme_color' => '#ffffff',
        'background_color' => '#ffffff',
        'display' => 'standalone'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    
    if (file_put_contents($manifestFile, $manifestContent)) {
        $generatedFiles[] = 'site.webmanifest';
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors, 'generated' => $generatedFiles];
    }
    
    return ['success' => true, 'generated' => $generatedFiles];
}

// Обработка загрузки favicon
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_favicon'])) {
    // CSRF защита
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        $message = "❌ Ошибка безопасности (CSRF токен неверен)";
        SecurityHelper::logAction('CSRF_FAILED', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } else {
        if (isset($_FILES['favicon_file']) && $_FILES['favicon_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['favicon_file'];
            
            // Проверка типа файла
            $mimeType = getMimeType($file['tmp_name'], $file['name']);
            
            // Fallback: используем тип из $_FILES, если функция вернула общий тип
            if ($mimeType === 'application/octet-stream' && !empty($file['type'])) {
                $mimeType = $file['type'];
            }
            
            // Разрешенные типы для favicon (приоритет на PNG для генерации всех размеров)
            $allowedMimes = [
                'image/png',
                'image/x-icon',
                'image/vnd.microsoft.icon',
                'image/jpeg'
            ];
            
            if (!in_array($mimeType, $allowedMimes)) {
                $message = "❌ Недопустимый тип файла. Рекомендуется PNG (96x96 или больше) для генерации всех размеров";
            } else {
                // Проверка размера (макс 5MB для PNG)
                if ($file['size'] > 5 * 1024 * 1024) {
                    $message = "❌ Файл слишком большой. Максимальный размер: 5MB";
                } else {
                    $projectRoot = dirname(__DIR__);
                    
                    // Используем sys_get_temp_dir() для временного файла (более надежно, без пробелов в пути)
                    $tempDir = sys_get_temp_dir();
                    $tempFile = $tempDir . DIRECTORY_SEPARATOR . 'favicon_' . time() . '_' . mt_rand(1000, 9999) . '.png';
                    
                    // Если загружен PNG, используем его для генерации
                    // Если ICO/JPG, конвертируем в PNG сначала
                    if ($mimeType === 'image/png') {
                        // Проверяем, что это действительно PNG, читая первые байты
                        $handle = @fopen($file['tmp_name'], 'rb');
                        if ($handle) {
                            $header = fread($handle, 8);
                            fclose($handle);
                            // PNG файл должен начинаться с 89 50 4E 47 0D 0A 1A 0A
                            if (bin2hex(substr($header, 0, 8)) === '89504e470d0a1a0a') {
                                // Просто копируем PNG
                                if (!copy($file['tmp_name'], $tempFile)) {
                                    $message = "❌ Ошибка при копировании файла";
                                    $tempFile = null;
                                }
                            } else {
                                // Это не PNG, нужно конвертировать
                                $tempFile = null;
                            }
                        } else {
                            $message = "❌ Ошибка при чтении файла";
                            $tempFile = null;
                        }
                    }
                    
                    // Если файл не PNG или не удалось скопировать, конвертируем в PNG
                    if (!$tempFile || ($tempFile && !file_exists($tempFile))) {
                        // Создаем новый temp файл если его нет
                        if (!$tempFile) {
                            $tempFile = $tempDir . DIRECTORY_SEPARATOR . 'favicon_' . time() . '_' . mt_rand(1000, 9999) . '.png';
                        }
                        
                        // Конвертируем используя PHP расширения
                        $convertSuccess = false;
                        
                        // Метод 1: Imagick
                        if (extension_loaded('imagick')) {
                            try {
                                $image = new Imagick($file['tmp_name']);
                                $image->setImageFormat('png');
                                $image->setImageBackgroundColor(new ImagickPixel('transparent'));
                                $result = $image->writeImage($tempFile);
                                $image->clear();
                                $image->destroy();
                                if ($result && file_exists($tempFile) && filesize($tempFile) > 0) {
                                    $convertSuccess = true;
                                }
                            } catch (Exception $e) {
                                // Продолжаем к следующему методу
                            }
                        }
                        
                        // Метод 2: GD Library
                        if (!$convertSuccess && extension_loaded('gd')) {
                            $sourceImage = null;
                            if (in_array($mimeType, ['image/jpeg', 'image/jpg'])) {
                                $sourceImage = @imagecreatefromjpeg($file['tmp_name']);
                            } elseif ($mimeType === 'image/gif') {
                                $sourceImage = @imagecreatefromgif($file['tmp_name']);
                            } elseif ($mimeType === 'image/png') {
                                $sourceImage = @imagecreatefrompng($file['tmp_name']);
                            }
                            
                            if ($sourceImage) {
                                $result = imagepng($sourceImage, $tempFile, 9);
                                imagedestroy($sourceImage);
                                if ($result && file_exists($tempFile) && filesize($tempFile) > 0) {
                                    $convertSuccess = true;
                                }
                            }
                        }
                        
                        if (!$convertSuccess) {
                            $message = "❌ Не удалось конвертировать файл в PNG. Убедитесь, что установлено расширение Imagick или GD.";
                            @unlink($tempFile);
                            $tempFile = null;
                        }
                    }
                    
                    // Если temp файл создан, генерируем все размеры
                    if (file_exists($tempFile)) {
                        // Делаем резервную копию существующих файлов
                        $faviconFiles = [
                            'favicon.ico',
                            'favicon-16x16.png',
                            'favicon-32x32.png',
                            'apple-touch-icon.png',
                            'android-chrome-192x192.png',
                            'android-chrome-512x512.png',
                            'site.webmanifest'
                        ];
                        
                        $backupDir = $projectRoot . '/favicon_backup_' . time();
                        @mkdir($backupDir, 0755, true);
                        
                        foreach ($faviconFiles as $favFile) {
                            $oldFile = $projectRoot . '/' . $favFile;
                            if (file_exists($oldFile)) {
                                @copy($oldFile, $backupDir . '/' . $favFile);
                            }
                        }
                        
                        // Генерируем все размеры
                        $result = generateFaviconSet($tempFile, $projectRoot);
                        
                        // Удаляем временный файл
                        @unlink($tempFile);
                        
                        if ($result['success']) {
                            $generatedCount = count($result['generated']);
                            $message = "✅ Favicon успешно загружен! Сгенерировано файлов: {$generatedCount}";
                            SecurityHelper::logAction('FAVICON_UPLOADED', "Generated files: " . implode(', ', $result['generated']));
                            
                            // Редирект для обновления страницы
                            header('Location: ?action=settings&favicon_saved=1');
                            exit;
                        } else {
                            $errorMsg = isset($result['error']) ? $result['error'] : implode(', ', $result['errors'] ?? []);
                            $message = "⚠️ Favicon загружен, но возникли ошибки при генерации: {$errorMsg}";
                            if (isset($result['generated']) && !empty($result['generated'])) {
                                $message .= " Сгенерировано: " . implode(', ', $result['generated']);
                            }
                        }
                    }
                }
            }
        } else {
            if (isset($_FILES['favicon_file'])) {
                $error = $_FILES['favicon_file']['error'];
                $errorMessages = [
                    UPLOAD_ERR_INI_SIZE => "❌ Файл превышает размер, разрешенный в php.ini",
                    UPLOAD_ERR_FORM_SIZE => "❌ Файл превышает размер, указанный в форме",
                    UPLOAD_ERR_PARTIAL => "❌ Файл был загружен только частично",
                    UPLOAD_ERR_NO_FILE => "❌ Файл не был загружен",
                    UPLOAD_ERR_NO_TMP_DIR => "❌ Отсутствует временная папка",
                    UPLOAD_ERR_CANT_WRITE => "❌ Не удалось записать файл на диск",
                    UPLOAD_ERR_EXTENSION => "❌ Загрузка была остановлена расширением PHP"
                ];
                $message = $errorMessages[$error] ?? "❌ Неизвестная ошибка при загрузке файла";
            } else {
                $message = "❌ Файл не был загружен";
            }
        }
    }
}

// Обработка сохранения контактов
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_contacts'])) {
    // CSRF защита
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        $message = "❌ Ошибка безопасности (CSRF токен неверен)";
        SecurityHelper::logAction('CSRF_FAILED', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } else {
        $component = $_POST['component_name'] ?? 'ContactForm';
        
        // Валидация имени компонента
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $component)) {
            $message = "❌ Некорректное имя компонента";
        } else {
            // Разные структуры данных для разных компонентов
            if ($component === 'OneServiceContact') {
                $data = [
                    'contact_info' => [
                        'phone' => trim($_POST['phone'] ?? ''),
                        'email' => trim($_POST['email'] ?? '')
                    ],
                    'service_info' => [
                        'contact_title' => trim($_POST['contact_title'] ?? ''),
                        'address_title' => trim($_POST['address_title'] ?? ''),
                        'address' => trim($_POST['address'] ?? ''),
                        'hours' => trim($_POST['hours'] ?? '')
                    ]
                ];
            } elseif ($component === 'HeroContact') {
                $data = [
                    'badge' => trim($_POST['badge'] ?? ''),
                    'title' => trim($_POST['title'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                    'contact_info' => [
                        'phone' => trim($_POST['phone'] ?? ''),
                        'email' => trim($_POST['email'] ?? ''),
                        'address' => trim($_POST['address'] ?? '')
                    ],
                    'working_hours' => [
                        'weekdays' => trim($_POST['hours_weekdays'] ?? ''),
                        'weekend' => trim($_POST['hours_weekend'] ?? '')
                    ]
                ];
            } else {
                // ContactForm и другие компоненты по умолчанию
                $data = [
                    'contact_info' => [
                        'address' => trim($_POST['address'] ?? ''),
                        'phone' => trim($_POST['phone'] ?? ''),
                        'email' => trim($_POST['email'] ?? '')
                    ],
                    'social_links' => [
                        'facebook' => trim($_POST['facebook'] ?? ''),
                        'twitter' => trim($_POST['twitter'] ?? ''),
                        'linkedin' => trim($_POST['linkedin'] ?? '')
                    ]
                ];
            }
            
            if (ConfigLoader::saveContacts($component, $data)) {
                SecurityHelper::logAction('SAVE_CONTACTS', "Component: {$component}");
                header('Location: ?action=contacts&component=' . urlencode($component) . '&saved=1');
                exit;
            } else {
                $message = "❌ Ошибка при сохранении. Проверьте права на запись в config/contacts.json";
                SecurityHelper::logAction('SAVE_CONTACTS_FAILED', "Component: {$component}");
            }
        }
    }
}

// Обработка сохранения изображений
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_images'])) {
    // CSRF защита
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        $message = "❌ Ошибка безопасности (CSRF токен неверен)";
        SecurityHelper::logAction('CSRF_FAILED', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } else {
        $path = $_POST['page_path'] ?? '';
        
        // Валидация пути
        if (!SecurityHelper::validatePagePath($path)) {
            $message = "❌ Некорректный путь страницы";
        } else {
            $data = [];
            
            // Обрабатываем существующие изображения
            if (isset($_POST['images_path']) && is_array($_POST['images_path'])) {
                foreach ($_POST['images_path'] as $index => $imagePath) {
                    if (!empty($imagePath) && isset($_POST['images_alt'][$index])) {
                        $altText = trim($_POST['images_alt'][$index] ?? '');
                        if (!empty($altText)) {
                            $data[$imagePath] = $altText;
                        }
                    }
                }
            }
            
            // Валидация данных изображений
            $validatedData = SecurityHelper::validateImagesData($data);
            
            if (ConfigLoader::saveImages($path, $validatedData)) {
                SecurityHelper::logAction('SAVE_IMAGES', "Path: {$path}, Count: " . count($validatedData));
                // Редирект для предотвращения повторной отправки формы
                header('Location: ?action=edit&page=' . urlencode($path) . '&tab=images&saved=1');
                exit;
            } else {
                $message = "❌ Ошибка при сохранении. Проверьте права на запись в config/pages/";
                SecurityHelper::logAction('SAVE_IMAGES_FAILED', "Path: {$path}");
            }
        }
    }
}

// Обработка сохранения страницы lagerhaus (создание/редактирование)
// Должна быть ДО начала HTML вывода, чтобы header() работал корректно
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        $message = "❌ Ошибка безопасности. Обновите страницу и попробуйте снова.";
    } else {
        $slug = trim($_POST['page_slug'] ?? '');
        $menuTitle = trim($_POST['menu_title'] ?? '');
        $heroTitle = trim($_POST['hero_title'] ?? '');
        $heroDescription = trim($_POST['hero_description'] ?? '');
        $uploadError = null;
        
        // Обработка загрузки hero изображения
        $heroImage = trim($_POST['hero_image'] ?? '/assets/images/lagerhouse/umzug.jpg');
        if (isset($_FILES['hero_image_file']) && $_FILES['hero_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload($_FILES['hero_image_file'], 'lagerhouse', $slug, 'hero');
            if ($uploadResult['success']) {
                $heroImage = $uploadResult['path'];
            } else {
                $uploadError = $uploadResult['error'];
            }
        }
        
        // Overview
        $overviewTitle = trim($_POST['overview_title'] ?? 'Überblick');
        $overviewParagraphs = array_filter(array_map('trim', explode("\n", $_POST['overview_paragraphs'] ?? '')));
        
        // Why Choose
        $whyChooseTitle = trim($_POST['why_choose_title'] ?? 'Warum uns wählen');
        $whyChooseIntro = trim($_POST['why_choose_intro'] ?? '');
        $whyChooseFeatures = [];
        for ($i = 1; $i <= 10; $i++) {
            $featureTitle = trim($_POST["why_choose_feature_{$i}_title"] ?? '');
            $featureText = trim($_POST["why_choose_feature_{$i}_text"] ?? '');
            if (!empty($featureTitle) || !empty($featureText)) {
                $whyChooseFeatures[] = ['title' => $featureTitle, 'text' => $featureText];
            }
        }
        
        // How it works
        $howItWorksTitle = trim($_POST['how_it_works_title'] ?? 'Wie es funktioniert');
        $howItWorksIntro = trim($_POST['how_it_works_intro'] ?? '');
        $howItWorksSteps = [];
        for ($i = 1; $i <= 5; $i++) {
            $stepNumber = trim($_POST["how_it_works_step_{$i}_number"] ?? '');
            $stepTitle = trim($_POST["how_it_works_step_{$i}_title"] ?? '');
            if (!empty($stepNumber) || !empty($stepTitle)) {
                $howItWorksSteps[] = ['number' => $stepNumber, 'title' => $stepTitle];
            }
        }
        
        // Обработка загрузки gallery изображений
        $galleryImage1 = trim($_POST['gallery_image_1'] ?? '/assets/images/lagerhouse/umzug/cta1.png');
        if (isset($_FILES['gallery_image_1_file']) && $_FILES['gallery_image_1_file']['error'] === UPLOAD_ERR_OK) {
            if (empty($uploadError)) {
                $uploadResult = handleImageUpload($_FILES['gallery_image_1_file'], 'lagerhouse', $slug, 'gallery_1');
                if ($uploadResult['success']) {
                    $galleryImage1 = $uploadResult['path'];
                } else {
                    $uploadError = $uploadResult['error'];
                }
            }
        }
        
        $galleryImage2 = trim($_POST['gallery_image_2'] ?? '/assets/images/lagerhouse/umzug/cta2.jpg');
        if (isset($_FILES['gallery_image_2_file']) && $_FILES['gallery_image_2_file']['error'] === UPLOAD_ERR_OK) {
            if (empty($uploadError)) {
                $uploadResult = handleImageUpload($_FILES['gallery_image_2_file'], 'lagerhouse', $slug, 'gallery_2');
                if ($uploadResult['success']) {
                    $galleryImage2 = $uploadResult['path'];
                } else {
                    $uploadError = $uploadResult['error'];
                }
            }
        }
        
        // What is included
        $includedItems = [];
        for ($i = 1; $i <= 10; $i++) {
            $itemTitle = trim($_POST["included_item_{$i}_title"] ?? '');
            $itemText = trim($_POST["included_item_{$i}_text"] ?? '');
            if (!empty($itemTitle) || !empty($itemText)) {
                $includedItems[] = ['title' => $itemTitle, 'text' => $itemText];
            }
        }
        
        // Service areas
        $serviceAreas = array_filter(array_map('trim', explode("\n", $_POST['service_areas'] ?? '')));
        
        // Валидация (продолжаем только если не было ошибок загрузки файлов)
        if (!empty($uploadError)) {
            $message = $uploadError;
        } elseif (empty($slug) || !preg_match('/^[a-z0-9-]+$/', $slug)) {
            $message = "❌ Некорректный slug страницы (только латиница, цифры и дефисы)";
        } elseif (empty($heroTitle)) {
            $message = "❌ Заголовок hero обязателен";
        } else {
            // Создаем директорию страницы
            $pageDir = dirname(__DIR__) . '/page/lagerhaus/' . $slug;
            if (!is_dir($pageDir)) {
                mkdir($pageDir, 0755, true);
            }
            
            // Генерируем PHP файл на основе шаблона
            $phpContent = '<?php
// Определяем корень проекта
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . \'/components/Image.php\';
require_once $rootDir . \'/components/UmzugContentSection.php\';
require_once $rootDir . \'/components/OtherServicesSection.php\';
require_once $rootDir . \'/components/ContactForm.php\';
require_once $rootDir . \'/components/OneServiceContact.php\';

// Мета-теги автоматически загружаются из config/pages/lagerhaus/' . addslashes($slug) . '/meta.json

// Подключаем head и header
require_once $rootDir . \'/Layout/head.php\';
require_once $rootDir . \'/Layout/header.php\';
?>

<main class="main-content">
    <section class="umzug-hero-section">
        <div class="umzug-hero-container container">
            <div class="umzug-hero-header">
                <h1 class="umzug-hero-title">' . addslashes($heroTitle) . '</h1>
                <div class="umzug-hero-description">
                    <p>' . addslashes($heroDescription) . '</p>
                </div>
            </div>
            <div class="umzug-hero-image-wrapper">
                <?= Image::render(\'' . addslashes($heroImage) . '\', \'Umzug - MUT Umzüge & Transport\', [\'class\' => \'umzug-hero-image\']); ?>
            </div>
        </div>
    </section>

    <?= UmzugContentSection::render(
        [
            \'overview\' => [
                \'title\' => \'' . addslashes($overviewTitle) . '\',
                \'paragraphs\' => [';
            
            foreach ($overviewParagraphs as $para) {
                $phpContent .= "\n                    '" . addslashes($para) . "',";
            }
            
            $phpContent .= '
                ]
            ],
            \'why_choose\' => [
                \'title\' => \'' . addslashes($whyChooseTitle) . '\',
                \'intro\' => \'' . addslashes($whyChooseIntro) . '\',
                \'features\' => [';
            
            foreach ($whyChooseFeatures as $feature) {
                $phpContent .= "
                    [
                        'title' => '" . addslashes($feature['title']) . "',
                        'text' => '" . addslashes($feature['text']) . "'
                    ],";
            }
            
            $phpContent .= '
                ]
            ],
            \'how_it_works\' => [
                \'title\' => \'' . addslashes($howItWorksTitle) . '\',
                \'intro\' => \'' . addslashes($howItWorksIntro) . '\',
                \'steps\' => [';
            
            foreach ($howItWorksSteps as $step) {
                $phpContent .= "
                    [
                        'number' => '" . addslashes($step['number']) . "',
                        'title' => '" . addslashes($step['title']) . "'
                    ],";
            }
            
            $phpContent .= '
                ]
            ]
        ],
        [
            \'section_class\' => \'umzug-content-section\'
        ]
    ); ?>

    <section class="umzug-gallery-section">
        <div class="umzug-gallery-container container">
            <div class="umzug-gallery-wrapper">
                <div class="umzug-gallery-item umzug-gallery-item-large">
                    <?= Image::render(\'' . addslashes($galleryImage1) . '\', \'Umzugsservice Galerie - MUT Umzüge & Transport\', [\'class\' => \'umzug-gallery-image\']); ?>
                </div>
                <div class="umzug-gallery-item umzug-gallery-item-small">
                    <?= Image::render(\'' . addslashes($galleryImage2) . '\', \'Umzugsservice Galerie - MUT Umzüge & Transport\', [\'class\' => \'umzug-gallery-image\']); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="umzug-info-section">
        <div class="umzug-info-container container">
            <div class="umzug-info-content">
                <!-- What is included -->
                <div class="umzug-info-block">
                    <div class="umzug-info-header">
                        <h5 class="umzug-info-title">Was enthalten ist</h5>
                        <ul class="umzug-included-list">';
            
            foreach ($includedItems as $item) {
                $phpContent .= "
                            <li class=\"umzug-included-item\">
                                <strong class=\"umzug-included-title\">" . htmlspecialchars($item['title']) . ":</strong>
                                <span class=\"umzug-included-text\">" . htmlspecialchars($item['text']) . "</span>
                            </li>";
            }
            
            $phpContent .= '
                        </ul>
                    </div>
                </div>

                <!-- Service areas -->
                <div class="umzug-info-block">
                    <div class="umzug-info-header">
                        <h5 class="umzug-info-title">Servicebereiche</h5>
                        <div class="umzug-service-areas">';
            
            foreach ($serviceAreas as $area) {
                $phpContent .= "
                            <div class=\"umzug-service-area-tag\">" . htmlspecialchars($area) . "</div>";
            }
            
            $phpContent .= '
                        </div>
                    </div>
                </div>

                <!-- Contact info -->
                <?= OneServiceContact::render([\'section_class\' => \'umzug-contact-block\']); ?>
            </div>
        </div>
    </section>

    <section class="umzug-testimonials-section">
        <div class="umzug-testimonials-container container">
            <div class="umzug-testimonials-header">
                <div class="umzug-testimonials-badge">
                    <span>BEWERTUNGEN</span>
                </div>
                <h2 class="umzug-testimonials-title">Erfolgsgeschichten unserer Kunden</h2>
            </div>
            <div class="umzug-testimonials-carousel-wrapper">
                <div class="umzug-testimonials-carousel">
                    <div class="umzug-testimonial-card">
                        <div class="umzug-testimonial-user">
                            <div class="umzug-testimonial-profile">
                                <?= Image::render(\'/assets/images/lagerhouse/umzug/reviews_person.jpg\', \'Maxin Will - Product Manager\', [\'class\' => \'umzug-testimonial-avatar\']); ?>
                                <div class="umzug-testimonial-info">
                                    <div class="umzug-testimonial-name">Maxin Will</div>
                                    <div class="umzug-testimonial-role">Product Manager</div>
                                </div>
                            </div>
                            <div class="umzug-testimonial-quote-icon">
                                <?= Image::render(\'/assets/images/lagerhouse/umzug/review_icon.svg\', \'Quote Icon\', [\'class\' => \'umzug-quote-icon-svg\']); ?>
                            </div>
                        </div>
                        <div class="umzug-testimonial-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamcoLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamco
                        </div>
                    </div>
                    <div class="umzug-testimonial-card">
                        <div class="umzug-testimonial-user">
                            <div class="umzug-testimonial-profile">
                                <?= Image::render(\'/assets/images/lagerhouse/umzug/reviews_person.jpg\', \'Maxin Will - Product Manager\', [\'class\' => \'umzug-testimonial-avatar\']); ?>
                                <div class="umzug-testimonial-info">
                                    <div class="umzug-testimonial-name">Maxin Will</div>
                                    <div class="umzug-testimonial-role">Product Manager</div>
                                </div>
                            </div>
                            <div class="umzug-testimonial-quote-icon">
                                <?= Image::render(\'/assets/images/lagerhouse/umzug/review_icon.svg\', \'Quote Icon\', [\'class\' => \'umzug-quote-icon-svg\']); ?>
                            </div>
                        </div>
                        <div class="umzug-testimonial-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamcoLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamco
                        </div>
                    </div>
                    <div class="umzug-testimonial-card">
                        <div class="umzug-testimonial-user">
                            <div class="umzug-testimonial-profile">
                                <?= Image::render(\'/assets/images/lagerhouse/umzug/reviews_person.jpg\', \'Maxin Will - Product Manager\', [\'class\' => \'umzug-testimonial-avatar\']); ?>
                                <div class="umzug-testimonial-info">
                                    <div class="umzug-testimonial-name">Maxin Will</div>
                                    <div class="umzug-testimonial-role">Product Manager</div>
                                </div>
                            </div>
                            <div class="umzug-testimonial-quote-icon">
                                <?= Image::render(\'/assets/images/lagerhouse/umzug/review_icon.svg\', \'Quote Icon\', [\'class\' => \'umzug-quote-icon-svg\']); ?>
                            </div>
                        </div>
                        <div class="umzug-testimonial-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamcoLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation ullamco
                        </div>
                    </div>
                </div>
            </div>
            <div class="umzug-testimonials-pagination">
                <button class="umzug-pagination-dot umzug-pagination-dot-active" data-index="0"></button>
                <button class="umzug-pagination-dot" data-index="1"></button>
                <button class="umzug-pagination-dot" data-index="2"></button>
            </div>
        </div>
    </section>

    <?= OtherServicesSection::render(
        \'Verbundener Service\',
        \'Andere Dienstleistungen\',
        \'Erkunden Sie unser vollständiges Angebot an Umzugsdienstleistungen, die auf jede Anforderung zugeschnitten sind – von lokalen Umzügen bis hin zu sicherer Lagerung und professioneller Verpackung.\',
        \'Alle Dienstleistungen ansehen\',
        \'/lagerhaus/\',
        [
            [
                \'image\' => \'/assets/images/lagerhouse/umzug/cta_black.jpg\',
                \'title\' => \'Geschäftsumzüge\',
                \'description\' => \'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.\',
                \'link\' => \'/lagerhaus/\'
            ],
            [
                \'image\' => \'/assets/images/lagerhouse/umzug/cta_black.jpg\',
                \'title\' => \'Geschäftsumzüge\',
                \'description\' => \'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.\',
                \'link\' => \'/lagerhaus/\'
            ],
            [
                \'image\' => \'/assets/images/lagerhouse/umzug/cta_black.jpg\',
                \'title\' => \'Geschäftsumzüge\',
                \'description\' => \'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.\',
                \'link\' => \'/lagerhaus/\'
            ],
            [
                \'image\' => \'/assets/images/lagerhouse/umzug/cta_black.jpg\',
                \'title\' => \'Geschäftsumzüge\',
                \'description\' => \'Professionelle Büro- und Geschäftsumzüge mit minimaler Ausfallzeit.\',
                \'link\' => \'/lagerhaus/\'
            ]
        ],
        [
            \'section_class\' => \'other-services-section\'
        ]
    ); ?>

        <?= ContactForm::render(
            \'Kontaktieren Sie uns\',
            \'Senden Sie uns Ihre Anfrage – wir melden uns zeitnah zurück und besprechen alle Details zu Ihrem Umzug.\',
            [
                \'section_class\' => \'contact-form-section\'
            ]
        );
        ?>
</main>

<?php
// Подключаем footer
require_once $rootDir . \'/Layout/footer.php\';
?>
';
            
            // Сохраняем файл
            if (file_put_contents($pageDir . '/index.php', $phpContent)) {
                // Создаем директорию конфига
                $configDir = dirname(__DIR__) . '/config/pages/lagerhaus/' . $slug;
                if (!is_dir($configDir)) {
                    mkdir($configDir, 0755, true);
                }
                
                // Создаем базовый конфиг meta.json если его нет
                $metaFile = $configDir . '/meta.json';
                if (!file_exists($metaFile)) {
                    $metaData = [
                        'title' => $heroTitle . ' - MUT Umzüge & Transport',
                        'description' => !empty($heroDescription) ? $heroDescription : $heroTitle,
                        'keywords' => 'Umzug, Umzugsunternehmen, Wiesbaden, ' . $heroTitle
                    ];
                    file_put_contents($metaFile, json_encode($metaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                }
                
                // Сохраняем page-config.json с полной конфигурацией
                $pageConfigData = [
                    'menu_title' => $menuTitle,
                    'hero' => [
                        'title' => $heroTitle,
                        'description' => $heroDescription,
                        'image' => $heroImage
                    ],
                    'overview' => [
                        'title' => $overviewTitle,
                        'paragraphs' => $overviewParagraphs
                    ],
                    'why_choose' => [
                        'title' => $whyChooseTitle,
                        'intro' => $whyChooseIntro,
                        'features' => $whyChooseFeatures
                    ],
                    'how_it_works' => [
                        'title' => $howItWorksTitle,
                        'intro' => $howItWorksIntro,
                        'steps' => $howItWorksSteps
                    ],
                    'gallery' => [
                        'image_1' => $galleryImage1,
                        'image_2' => $galleryImage2
                    ],
                    'included_items' => $includedItems,
                    'service_areas' => $serviceAreas
                ];
                $pageConfigFile = $configDir . '/page-config.json';
                file_put_contents($pageConfigFile, json_encode($pageConfigData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                
                SecurityHelper::logAction('PAGE_SAVED', "Page: lagerhaus/{$slug}");
                header('Location: ?action=pages_management&saved=1');
                exit;
            } else {
                $message = "❌ Ошибка при сохранении файла страницы";
            }
        }
    }
}

$pages = ConfigLoader::getAllPages();

// Функция для проверки наличия активной страницы в дереве
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif; 
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #065f46 100%)
            padding: 1rem;
            min-height: 100vh;
            line-height: 1.6;
        }
        .container { 
            margin: 0 auto; 
            background: white; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); 
            display: flex; 
            flex-direction: column; 
            min-height: calc(100vh - 2rem);
            overflow: hidden;
        }
        header { 
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); 
            color: white; 
            padding: 1.5rem 2rem; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        header h1 { 
            font-size: 1.75rem; 
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        header a { 
            color: white; 
            text-decoration: none; 
            padding: 0.625rem 1.25rem; 
            border-radius: 8px; 
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            font-weight: 500;
        }
        header a:hover { 
            background: rgba(255,255,255,0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .content { 
            display: flex; 
            flex: 1; 
            overflow: hidden;
        }
        .sidebar { 
            width: 320px; 
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
            border-right: 3px solid #dee2e6; 
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 8px rgba(0,0,0,0.08);
        }
        .sidebar-header { 
            padding: 0; 
            border-bottom: 3px solid #dee2e6; 
            background: white;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            padding: 0.5rem;
            gap: 0.5rem;
        }
        .sidebar-nav-button {
            padding: 1rem 1.25rem;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            text-align: left;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            color: #495057;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .sidebar-nav-button:hover {
            background: #f1f5f9;
            color: #1e3a8a;
            border-color: #1e3a8a;
            transform: translateX(4px);
            box-shadow: 0 4px 8px rgba(30, 58, 138, 0.2);
        }
        .sidebar-nav-button.active {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: white;
            border-color: #1e3a8a;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.4);
        }
        .sidebar-nav-button.active:hover {
            background: linear-gradient(135deg, #1e293b 0%, #1e40af 100%);
            color: white;
            transform: translateX(4px);
        }
        .sidebar-nav-icon {
            font-size: 1.25rem;
        }
        .main-content { 
            flex: 1; 
            padding: 2rem; 
            overflow-y: auto;
            background: #ffffff;
        }
        .page-list { 
            list-style: none; 
        }
        .page-list li { 
            padding: 0.75rem; 
            border-bottom: 1px solid #eee; 
            transition: background 0.2s;
        }
        .page-list li:hover {
            background: #f8f9fa;
        }
        .page-list a { 
            text-decoration: none; 
            color: #333; 
            display: block; 
        }
        .form-group { 
            margin-bottom: 1.5rem; 
        }
        .form-group label { 
            display: block; 
            margin-bottom: 0.5rem; 
            font-weight: 600;
            color: #495057;
            font-size: 0.95rem;
        }
        .form-group input, .form-group textarea { 
            width: 100%; 
            padding: 0.75rem; 
            border: 2px solid #dee2e6; 
            border-radius: 8px; 
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }
        .form-group textarea { 
            min-height: 120px; 
            resize: vertical; 
        }
        button { 
            padding: 0.75rem 1.5rem; 
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(15, 23, 42, 0.3);
        }
        button:hover { 
            transform: translateY(-2px);
            background: linear-gradient(135deg, #1e293b 0%, #1e40af 100%);
            box-shadow: 0 6px 12px rgba(30, 58, 138, 0.4);
        }
        button:active {
            transform: translateY(0);
        }
        .message { 
            padding: 1rem 1.25rem; 
            margin-bottom: 1.5rem; 
            border-radius: 8px;
            border-left: 4px solid;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .message.success { 
            background: #d4edda; 
            color: #155724; 
            border-color: #28a745;
        }
        .message.error { 
            background: #f8d7da; 
            color: #721c24; 
            border-color: #dc3545;
        }
        .tabs { 
            border-bottom: 2px solid #dee2e6; 
            margin-bottom: 1.5rem;
            display: flex;
            gap: 0.5rem;
        }
        .tabs a { 
            display: inline-block; 
            padding: 0.875rem 1.75rem; 
            text-decoration: none; 
            color: #6c757d;
            border-bottom: 3px solid transparent; 
            margin-bottom: -2px;
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 8px 8px 0 0;
        }
        .tabs a:hover {
            background: #f8f9fa;
            color: #495057;
        }
        .tabs a.active { 
            color: #1e3a8a; 
            border-bottom-color: #1e3a8a;
            background: #f8f9fa;
        }
        .image-section-title {
            margin: 1.5rem 0 0.75rem;
            padding: 0.35rem 0;
            border-bottom: 2px solid #dee2e6;
            font-weight: 700;
            color: #343a40;
            letter-spacing: 0.2px;
        }
        .image-row { 
            display: grid; 
            grid-template-columns: 120px 1fr; 
            gap: 1.5rem; 
            margin-bottom: 1.5rem; 
            align-items: start; 
            padding: 1.5rem; 
            background: #f8f9fa; 
            border-radius: 12px; 
            border: 2px solid #dee2e6;
            transition: all 0.3s ease;
        }
        .image-row:hover {
            border-color: #1e3a8a;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.1);
        }
        .image-preview { 
            width: 100px; 
            height: 100px; 
            object-fit: cover; 
            border-radius: 8px; 
            border: 2px solid #dee2e6; 
            background: white; 
            display: block;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .image-info { 
            display: flex; 
            flex-direction: column; 
            gap: 0.75rem; 
        }
        .image-path { 
            font-size: 0.8rem; 
            color: #6c757d; 
            font-family: 'Courier New', monospace; 
            word-break: break-all; 
            margin-top: 0.5rem; 
            padding-top: 0.75rem; 
            border-top: 2px solid #dee2e6;
            line-height: 1.5;
        }
        .image-row input[type="text"] { 
            padding: 0.75rem; 
            border: 2px solid #dee2e6; 
            border-radius: 8px; 
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .image-row input[type="text"]:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }
        .image-row label { 
            font-size: 0.9rem; 
            font-weight: 600; 
            color: #495057; 
        }
        input[type="file"] {
            cursor: pointer;
        }
        input[type="file"]::file-selector-button {
            padding: 0.625rem 1.25rem;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 0.75rem;
            transition: all 0.3s ease;
        }
        input[type="file"]::file-selector-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(30, 58, 138, 0.4);
        }
        
        /* Адаптивность */
        @media (max-width: 1024px) {
            .sidebar {
                width: 280px;
            }
            .main-content {
                padding: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            header {
                padding: 1rem 1.25rem;
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            header h1 {
                font-size: 1.5rem;
            }
            .content {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
                max-height: 300px;
            }
            .sidebar-header {
                position: relative;
            }
            .main-content {
                padding: 1.25rem;
                max-height: none;
            }
            .image-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .image-preview {
                width: 100%;
                max-width: 150px;
                margin: 0 auto;
            }
            .tabs {
                flex-wrap: wrap;
            }
            .tabs a {
                padding: 0.75rem 1.25rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            header h1 {
                font-size: 1.25rem;
            }
            .main-content {
                padding: 1rem;
            }
            .form-group input,
            .form-group textarea {
                padding: 0.625rem;
                font-size: 0.9rem;
            }
            button {
                width: 100%;
                padding: 0.875rem;
            }
            .image-row {
                padding: 1rem;
            }
        }
        
        /* Скроллбар */
        .sidebar::-webkit-scrollbar,
        .main-content::-webkit-scrollbar {
            width: 8px;
        }
        .sidebar::-webkit-scrollbar-track,
        .main-content::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .sidebar::-webkit-scrollbar-thumb,
        .main-content::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover,
        .main-content::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .clearfix::after { 
            content: ""; 
            display: table; 
            clear: both; 
        }
        
        /* Dashboard стили */
        .dashboard {
            padding: 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        .stat-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            box-shadow: 0 4px 6px rgba(15, 23, 42, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(30, 58, 138, 0.4);
        }
        .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #1e3a8a 0%, #065f46 100%);
        }
        .stat-card:nth-child(3) {
            background: linear-gradient(135deg, #0f172a 0%, #065f46 100%);
        }
        .stat-card:nth-child(4) {
            background: linear-gradient(135deg, #065f46 0%, #1e3a8a 100%);
        }
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.9;
        }
        .stat-content {
            flex: 1;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.25rem;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 500;
        }
        .dashboard-section {
            margin-bottom: 2.5rem;
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #dee2e6;
        }
        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #dee2e6;
        }
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        .quick-link-card {
            background: white;
            padding: 1.25rem;
            border-radius: 10px;
            border: 2px solid #dee2e6;
            text-decoration: none;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .quick-link-card:hover {
            border-color: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
            color: #1e3a8a;
            text-decoration: none;
        }
        .quick-link-icon {
            font-size: 1.5rem;
        }
        .quick-link-name {
            flex: 1;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .quick-link-arrow {
            color: #1e3a8a;
            font-size: 1.25rem;
            transition: transform 0.3s ease;
        }
        .quick-link-card:hover .quick-link-arrow {
            transform: translateX(4px);
        }
        .recent-pages {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .recent-page-item {
            background: white;
            padding: 1rem 1.25rem;
            border-radius: 10px;
            border: 2px solid #dee2e6;
            text-decoration: none;
            color: #495057;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .recent-page-item:hover {
            border-color: #1e3a8a;
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
            color: #1e3a8a;
            text-decoration: none;
        }
        .recent-page-info {
            flex: 1;
        }
        .recent-page-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.25rem;
            color: #212529;
        }
        .recent-page-item:hover .recent-page-title {
            color: #1e3a8a;
        }
        .recent-page-path {
            font-size: 0.85rem;
            color: #6c757d;
            font-family: monospace;
        }
        .recent-page-time {
            font-size: 0.9rem;
            color: #6c757d;
            white-space: nowrap;
            margin-left: 1rem;
        }
        .info-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 1rem 1.25rem;
            color: #856404;
            line-height: 1.6;
        }
        
        /* Адаптивность для dashboard */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            .stat-card {
                padding: 1.25rem;
            }
            .stat-icon {
                font-size: 2rem;
            }
            .stat-value {
                font-size: 1.75rem;
            }
            .quick-links {
                grid-template-columns: 1fr;
            }
            .recent-page-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            .recent-page-time {
                margin-left: 0;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-section {
                padding: 1.25rem;
            }
        }
        
        /* Стили для списка страниц */
        .pages-list-view {
            padding: 0;
        }
        .pages-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .pages-stat-item {
            background: white;
            padding: 1.25rem;
            border-radius: 10px;
            border: 2px solid #dee2e6;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .pages-stat-value {
            display: block;
            font-size: 2rem;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }
        .pages-stat-label {
            display: block;
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }
        .pages-search {
            margin-bottom: 2rem;
        }
        .pages-search-input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .pages-search-input:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }
        .pages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }
        .page-card {
            background: white;
            border: 2px solid #dee2e6;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }
        .page-card:hover {
            border-color: #1e3a8a;
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(30, 58, 138, 0.2);
        }
        .page-card-header {
            margin-bottom: 1rem;
        }
        .page-card-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }
        .page-card-link {
            color: #212529;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .page-card-link:hover {
            color: #1e3a8a;
            text-decoration: none;
        }
        .page-card-body {
            flex: 1;
            margin-bottom: 1rem;
        }
        .page-card-path {
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 1rem;
            word-break: break-all;
        }
        .page-card-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .page-badge {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        .badge-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fbbf24;
        }
        .badge-info {
            background: #dbeafe;
            color: #1e3a8a;
            border: 1px solid #60a5fa;
        }
        .badge-secondary {
            background: #f3f4f6;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }
        .page-card-date {
            color: #6c757d;
            font-size: 0.85rem;
        }
        .page-card-footer {
            padding-top: 1rem;
            border-top: 1px solid #dee2e6;
        }
        .page-card-button {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(15, 23, 42, 0.3);
        }
        .page-card-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(30, 58, 138, 0.4);
            color: white;
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .pages-grid {
                grid-template-columns: 1fr;
            }
            .pages-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .pages-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1 style="display: flex; align-items: center; gap: 0.75rem;">
                <img src="/assets/images/develop.svg" alt="Sykors Media" style="width: 50px; height: 50px;">
                Admin Panel
            </h1>
            <a href="?logout=1" style="color: white; text-decoration: none;">Выход</a>
        </header>
        <div class="content">
            <div class="sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-nav">
                        <a href="?" class="sidebar-nav-button <?= (!$showPages && !$showContacts && !$showSettings && !$showPagesManagement && empty($pagePath)) ? 'active' : '' ?>">
                            <span class="sidebar-nav-icon">🏠</span>
                            <span>Dashboard</span>
                        </a>
                        <a href="?action=pages" class="sidebar-nav-button <?= ($showPages && empty($pagePath)) ? 'active' : '' ?>">
                            <span class="sidebar-nav-icon">📁</span>
                            <span>Meta pages</span>
                        </a>
                        <a href="?action=contacts" class="sidebar-nav-button <?= ($showContacts) ? 'active' : '' ?>">
                            <span class="sidebar-nav-icon">📞</span>
                            <span>Kontakt</span>
                        </a>
                        <a href="?action=pages_management" class="sidebar-nav-button <?= ($showPagesManagement) ? 'active' : '' ?>">
                            <span class="sidebar-nav-icon">📝</span>
                            <span>Управление страницами</span>
                        </a>
                        <a href="?action=settings" class="sidebar-nav-button <?= ($showSettings) ? 'active' : '' ?>">
                            <span class="sidebar-nav-icon">⚙️</span>
                            <span>Общие настройки</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="main-content">
                <?php if (isset($message)): ?>
                    <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($showPages && empty($pagePath)): ?>
                    <?php
                    // Собираем детальную информацию о всех страницах
                    $allPages = ConfigLoader::getAllPages();
                    $pagesInfo = [];
                    
                    foreach ($allPages as $page) {
                        $metaData = ConfigLoader::loadMeta($page);
                        $imagesData = ConfigLoader::loadImages($page);
                        // Получаем автоматически найденные изображения
                        $scannedImages = ConfigLoader::scanImagesFromCode($page);
                        
                        // Объединяем сохраненные и найденные изображения
                        $allImages = $imagesData ?? [];
                        if (!empty($scannedImages) && is_array($scannedImages)) {
                            foreach ($scannedImages as $imgPath => $emptyAlt) {
                                if (!isset($allImages[$imgPath])) {
                                    $allImages[$imgPath] = '';
                                }
                            }
                        }
                        
                        $pagePathNormalized = ConfigLoader::normalizePath($page);
                        $metaFile = __DIR__ . '/../config/pages' . $pagePathNormalized . 'meta.json';
                        $imagesFile = __DIR__ . '/../config/pages' . $pagePathNormalized . 'images.json';
                        
                        $hasMeta = !empty($metaData);
                        $hasImages = !empty($allImages) && is_array($allImages) && count($allImages) > 0;
                        $imagesCount = $hasImages ? count($allImages) : 0;
                        $lastModified = null;
                        
                        if (file_exists($metaFile)) {
                            $lastModified = filemtime($metaFile);
                        } elseif (file_exists($imagesFile)) {
                            $lastModified = filemtime($imagesFile);
                        }
                        
                        $pagesInfo[] = [
                            'path' => $page,
                            'title' => $metaData['title'] ?? basename(trim($page, '/')),
                            'hasMeta' => $hasMeta,
                            'hasImages' => $hasImages,
                            'imagesCount' => $imagesCount,
                            'lastModified' => $lastModified
                        ];
                    }
                    
                    // Сортируем по последнему изменению (новые сверху)
                    usort($pagesInfo, function($a, $b) {
                        $timeA = $a['lastModified'] ?? 0;
                        $timeB = $b['lastModified'] ?? 0;
                        return $timeB - $timeA;
                    });
                    
                    // Подсчитываем статистику
                    $withMeta = array_filter($pagesInfo, fn($p) => $p['hasMeta']);
                    $withImages = array_filter($pagesInfo, fn($p) => $p['hasImages']);
                    $totalImages = array_sum(array_column($pagesInfo, 'imagesCount'));
                    ?>
                    <div class="pages-list-view">
                        <h2 style="margin-bottom: 2rem; color: #212529; font-size: 2rem; font-weight: 700;">📄 Все страницы</h2>
                        
                        <!-- Поиск -->
                        <div class="pages-search">
                            <input type="text" id="pagesSearchInput" placeholder="🔍 Поиск страниц..." class="pages-search-input">
                        </div>
                        
                        <!-- Список страниц -->
                        <div class="pages-grid" id="pagesGrid">
                            <?php foreach ($pagesInfo as $pageInfo): ?>
                                <div class="page-card" data-page-path="<?= htmlspecialchars($pageInfo['path']) ?>" data-page-title="<?= htmlspecialchars(strtolower($pageInfo['title'])) ?>">
                                    <div class="page-card-header">
                                        <h3 class="page-card-title">
                                            <a href="?action=edit&page=<?= urlencode($pageInfo['path']) ?>" class="page-card-link">
                                                <?= htmlspecialchars($pageInfo['title']) ?>
                                            </a>
                                        </h3>
                                    </div>
                                    <div class="page-card-body">
                                        <div class="page-card-path"><?= htmlspecialchars(rtrim($pageInfo['path'], '/')) ?></div>
                                        
                                        <div class="page-card-badges">
                                            <?php if ($pageInfo['hasMeta']): ?>
                                                <span class="page-badge badge-success">✓ Мета-теги</span>
                                            <?php else: ?>
                                                <span class="page-badge badge-warning">⚠ Без мета-тегов</span>
                                            <?php endif; ?>
                                            
                                            <?php if ($pageInfo['hasImages']): ?>
                                                <span class="page-badge badge-info">🖼️ <?= $pageInfo['imagesCount'] ?> фото</span>
                                            <?php else: ?>
                                                <span class="page-badge badge-secondary">📷 Нет фото</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if ($pageInfo['lastModified']): ?>
                                            <div class="page-card-date">
                                                <small>Обновлено: <?= date('d.m.Y H:i', $pageInfo['lastModified']) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="page-card-footer">
                                        <a href="?action=edit&page=<?= urlencode($pageInfo['path']) ?>" class="page-card-button">
                                            Изменить →
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div id="pagesNoResults" style="display: none; text-align: center; padding: 3rem; color: #6c757d;">
                            <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">🔍 Страницы не найдены</p>
                            <p>Попробуйте изменить поисковый запрос</p>
                        </div>
                    </div>
                    
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const searchInput = document.getElementById('pagesSearchInput');
                        const pagesGrid = document.getElementById('pagesGrid');
                        const noResults = document.getElementById('pagesNoResults');
                        
                        if (searchInput) {
                            searchInput.addEventListener('input', function(e) {
                                const searchTerm = e.target.value.toLowerCase().trim();
                                const cards = pagesGrid.querySelectorAll('.page-card');
                                let visibleCount = 0;
                                
                                cards.forEach(card => {
                                    const path = card.dataset.pagePath.toLowerCase();
                                    const title = card.dataset.pageTitle;
                                    const matches = path.includes(searchTerm) || title.includes(searchTerm);
                                    
                                    if (matches || !searchTerm) {
                                        card.style.display = 'block';
                                        visibleCount++;
                                    } else {
                                        card.style.display = 'none';
                                    }
                                });
                                
                                if (visibleCount === 0 && searchTerm) {
                                    pagesGrid.style.display = 'none';
                                    noResults.style.display = 'block';
                                } else {
                                    pagesGrid.style.display = 'grid';
                                    noResults.style.display = 'none';
                                }
                            });
                        }
                    });
                    </script>
                <?php elseif ($showContacts && !empty($componentName)): ?>
                    <?php
                    // Форма редактирования выбранного компонента
                    $contactData = ConfigLoader::loadContacts($componentName);
                    $contactInfo = $contactData['contact_info'] ?? [];
                    $socialLinks = $contactData['social_links'] ?? [];
                    $serviceInfo = $contactData['service_info'] ?? [];
                    $workingHours = $contactData['working_hours'] ?? [];
                    $isOneServiceContact = ($componentName === 'OneServiceContact');
                    $isHeroContact = ($componentName === 'HeroContact');
                    ?>
                    <div class="contacts-edit-view">
                        <h2 style="margin-bottom: 2rem; color: #212529; font-size: 2rem; font-weight: 700;">📞 Контакты</h2>
                        
                        <div style="margin-bottom: 1.5rem;">
                            <a href="?action=contacts" style="color: #1e3a8a; text-decoration: none; font-weight: 600;">← Назад к списку</a>
                        </div>
                        
                        <form method="POST" style="background: #f8f9fa; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                            <input type="hidden" name="component_name" value="<?= htmlspecialchars($componentName) ?>">
                            
                            <div style="margin-bottom: 2rem;">
                                <h3 style="margin-bottom: 1rem; color: #212529; font-size: 1.25rem; font-weight: 700;">
                                    Компонент: <span style="color: #1e3a8a;"><?= htmlspecialchars($componentName) ?></span>
                                </h3>
                            </div>
                            
                            <?php if ($isOneServiceContact): ?>
                                <!-- Форма для OneServiceContact -->
                                <div style="margin-bottom: 2.5rem;">
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Синяя карточка (Контакты)
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="contact_title" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                            <input type="text" id="contact_title" name="contact_title" value="<?= htmlspecialchars($serviceInfo['contact_title'] ?? '') ?>" 
                                                   placeholder="Kontaktieren Sie uns:" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Телефон:</label>
                                            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($contactInfo['phone'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Email:</label>
                                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($contactInfo['email'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                    </div>
                                </div>
                                
                                <div style="margin-bottom: 2.5rem;">
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Белая карточка (Адрес)
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="address_title" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                            <input type="text" id="address_title" name="address_title" value="<?= htmlspecialchars($serviceInfo['address_title'] ?? '') ?>" 
                                                   placeholder="Büroadresse" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Адрес:</label>
                                            <input type="text" id="address" name="address" value="<?= htmlspecialchars($serviceInfo['address'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="hours" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Рабочие часы:</label>
                                            <input type="text" id="hours" name="hours" value="<?= htmlspecialchars($serviceInfo['hours'] ?? '') ?>" 
                                                   placeholder="Verfügbar: 9:00 – 19:00 (Montag– Samstag)" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                    </div>
                                </div>
                            <?php elseif ($isHeroContact): ?>
                                <!-- Форма для HeroContact -->
                                <div style="margin-bottom: 2.5rem;">
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Основная информация
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="badge" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Бейдж:</label>
                                            <input type="text" id="badge" name="badge" value="<?= htmlspecialchars($contactData['badge'] ?? '') ?>" 
                                                   placeholder="Kontaktieren Sie uns" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="title" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                            <input type="text" id="title" name="title" value="<?= htmlspecialchars($contactData['title'] ?? '') ?>" 
                                                   placeholder="Kontaktieren Sie uns" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="description" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Описание:</label>
                                            <textarea id="description" name="description" rows="4" 
                                                      placeholder="Unser freundliches Team ist hier, um Ihnen zu helfen..." 
                                                      style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; resize: vertical;" 
                                                      onfocus="this.style.borderColor='#1e3a8a'" 
                                                      onblur="this.style.borderColor='#dee2e6'"><?= htmlspecialchars($contactData['description'] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <div style="margin-bottom: 2.5rem;">
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Контактная информация
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Телефон:</label>
                                            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($contactInfo['phone'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Email:</label>
                                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($contactInfo['email'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Адрес:</label>
                                            <textarea id="address" name="address" rows="3" 
                                                      style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; resize: vertical;" 
                                                      onfocus="this.style.borderColor='#1e3a8a'" 
                                                      onblur="this.style.borderColor='#dee2e6'"><?= htmlspecialchars($contactInfo['address'] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <div style="margin-bottom: 2.5rem;">
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Рабочие часы
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="hours_weekdays" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Будние дни:</label>
                                            <input type="text" id="hours_weekdays" name="hours_weekdays" value="<?= htmlspecialchars($workingHours['weekdays'] ?? '') ?>" 
                                                   placeholder="Montag - Freitag: 9:00 - 18:00" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="hours_weekend" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Выходные:</label>
                                            <input type="text" id="hours_weekend" name="hours_weekend" value="<?= htmlspecialchars($workingHours['weekend'] ?? '') ?>" 
                                                   placeholder="Samstag: 9:00 - 16:00" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Форма для ContactForm и других компонентов -->
                                <div style="margin-bottom: 2.5rem;">
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Контактная информация
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Адрес:</label>
                                            <input type="text" id="address" name="address" value="<?= htmlspecialchars($contactInfo['address'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Телефон:</label>
                                            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($contactInfo['phone'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Email:</label>
                                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($contactInfo['email'] ?? '') ?>" 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem; font-weight: 700; border-bottom: 2px solid #1e3a8a; padding-bottom: 0.5rem;">
                                        Социальные сети
                                    </h3>
                                    
                                    <div style="display: grid; gap: 1.5rem;">
                                        <div>
                                            <label for="facebook" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Facebook URL:</label>
                                            <input type="url" id="facebook" name="facebook" value="<?= htmlspecialchars($socialLinks['facebook'] ?? '') ?>" 
                                                   placeholder="https://facebook.com/..." 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="twitter" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Twitter URL:</label>
                                            <input type="url" id="twitter" name="twitter" value="<?= htmlspecialchars($socialLinks['twitter'] ?? '') ?>" 
                                                   placeholder="https://twitter.com/..." 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                        
                                        <div>
                                            <label for="linkedin" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">LinkedIn URL:</label>
                                            <input type="url" id="linkedin" name="linkedin" value="<?= htmlspecialchars($socialLinks['linkedin'] ?? '') ?>" 
                                                   placeholder="https://linkedin.com/..." 
                                                   style="width: 100%; padding: 0.875rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" 
                                                   onfocus="this.style.borderColor='#1e3a8a'" 
                                                   onblur="this.style.borderColor='#dee2e6'">
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                                <button type="submit" name="save_contacts" 
                                        style="padding: 0.875rem 2rem; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 6px rgba(15, 23, 42, 0.3);"
                                        onmouseover="this.style.transform='translateY(-2px)'; this.style.background='linear-gradient(135deg, #1e293b 0%, #1e40af 100%)'; this.style.boxShadow='0 6px 12px rgba(30, 58, 138, 0.4)'"
                                        onmouseout="this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)'; this.style.boxShadow='0 4px 6px rgba(15, 23, 42, 0.3)'">
                                    💾 Сохранить
                                </button>
                            </div>
                        </form>
                    </div>
                <?php elseif ($showSettings): ?>
                    <div class="pages-list-view">
                        <?php if (isset($_GET['favicon_saved'])): ?>
                            <div class="message success" style="margin-bottom: 1.5rem;">
                                ✅ Favicon успешно загружен! Обновите страницу в браузере, чтобы увидеть изменения.
                            </div>
                        <?php endif; ?>
                        
                        <h2 style="margin-bottom: 2rem; color: #212529; font-size: 2rem; font-weight: 700;">⚙️ Общие настройки</h2>
                        
                        <!-- Загрузка Favicon -->
                        <div style="margin: 2rem 0; padding: 1.5rem; background: #f8f9fa; border-radius: 12px; border: 2px solid #dee2e6;">
                            <h3 style="margin: 0 0 1rem 0; color: #212529; font-size: 1.25rem; font-weight: 600;">🎨 Загрузка Favicon</h3>
                            <p style="margin: 0 0 0.5rem 0; color: #6c757d; font-size: 0.95rem;">
                                <strong>Рекомендуется:</strong> PNG файл 96x96px или больше (желательно квадратный)
                            </p>
                            <p style="margin: 0 0 1rem 0; color: #6c757d; font-size: 0.9rem;">
                                Система автоматически сгенерирует все необходимые размеры для всех устройств и браузеров:<br>
                                • favicon.ico (16x16, 32x32, 48x48)<br>
                                • favicon-16x16.png, favicon-32x32.png<br>
                                • apple-touch-icon.png (180x180 для iOS)<br>
                                • android-chrome-192x192.png, android-chrome-512x512.png<br>
                                • site.webmanifest
                            </p>
                            
                            <?php
                            $projectRoot = dirname(__DIR__);
                            $faviconFiles = [
                                'favicon.ico' => 'Favicon ICO',
                                'favicon-16x16.png' => '16x16 PNG',
                                'favicon-32x32.png' => '32x32 PNG',
                                'apple-touch-icon.png' => 'Apple Touch Icon',
                                'android-chrome-192x192.png' => 'Android 192x192',
                                'android-chrome-512x512.png' => 'Android 512x512',
                                'site.webmanifest' => 'Web Manifest'
                            ];
                            
                            $existingFiles = [];
                            $missingFiles = [];
                            foreach ($faviconFiles as $file => $label) {
                                $filePath = $projectRoot . '/' . $file;
                                if (file_exists($filePath)) {
                                    $existingFiles[$file] = [
                                        'label' => $label,
                                        'size' => filesize($filePath),
                                        'date' => filemtime($filePath)
                                    ];
                                } else {
                                    $missingFiles[$file] = $label;
                                }
                            }
                            ?>
                            
                            <?php if (!empty($existingFiles)): ?>
                                <div style="margin-bottom: 1rem; padding: 0.75rem; background: #d4edda; border-radius: 8px; border-left: 4px solid #28a745;">
                                    <strong style="color: #155724;">✓ Favicon файлы найдены:</strong>
                                    <div style="margin-top: 0.5rem; color: #155724; font-size: 0.85rem;">
                                        <?php foreach ($existingFiles as $file => $info): ?>
                                            <div style="margin: 0.25rem 0;">
                                                • <?= htmlspecialchars($info['label']) ?> 
                                                (<?= number_format($info['size'] / 1024, 1) ?> KB)
                                                <?php if ($info['date']): ?>
                                                    - <?= date('d.m.Y H:i', $info['date']) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (!empty($missingFiles)): ?>
                                        <div style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid #c3e6cb; color: #856404; font-size: 0.85rem;">
                                            <strong>Отсутствуют:</strong> <?= implode(', ', array_values($missingFiles)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div style="margin-bottom: 1rem; padding: 0.75rem; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
                                    <strong style="color: #856404;">⚠ Favicon файлы не найдены</strong>
                                    <div style="margin-top: 0.5rem; color: #856404; font-size: 0.9rem;">
                                        Загрузите PNG файл для автоматической генерации всех необходимых размеров
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" enctype="multipart/form-data" style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                                <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                                <input type="file" name="favicon_file" accept=".png,.ico,.jpg,.jpeg" required 
                                       style="padding: 0.5rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 0.9rem; cursor: pointer; flex: 1; min-width: 200px;">
                                <button type="submit" name="upload_favicon" 
                                        style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; white-space: nowrap;">
                                    📤 Загрузить и Сгенерировать
                                </button>
                            </form>
                        </div>
                    </div>
                <?php elseif ($showPagesManagement): ?>
                    <?php
                    // Обработка удаления страницы
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_page'])) {
                        if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
                            $message = "❌ Ошибка безопасности. Обновите страницу и попробуйте снова.";
                        } else {
                            $slugToDelete = $_POST['page_slug'] ?? '';
                            if (!empty($slugToDelete) && preg_match('/^[a-z0-9-]+$/', $slugToDelete)) {
                                $pageDir = dirname(__DIR__) . '/page/lagerhaus/' . $slugToDelete;
                                $pageFile = $pageDir . '/index.php';
                                
                                if (file_exists($pageFile)) {
                                    // Удаляем директорию страницы
                                    function deleteDirectory($dir) {
                                        if (!file_exists($dir)) return true;
                                        if (!is_dir($dir)) return unlink($dir);
                                        foreach (scandir($dir) as $item) {
                                            if ($item == '.' || $item == '..') continue;
                                            if (!deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) return false;
                                        }
                                        return rmdir($dir);
                                    }
                                    
                                    if (deleteDirectory($pageDir)) {
                                        // Удаляем конфиг страницы если есть
                                        $configDir = dirname(__DIR__) . '/config/pages/lagerhaus/' . $slugToDelete;
                                        $metaFile = $configDir . '/meta.json';
                                        $imagesFile = $configDir . '/images.json';
                                        $pageConfigFile = $configDir . '/page-config.json';
                                        if (file_exists($metaFile)) @unlink($metaFile);
                                        if (file_exists($imagesFile)) @unlink($imagesFile);
                                        if (file_exists($pageConfigFile)) @unlink($pageConfigFile);
                                        if (is_dir($configDir) && count(scandir($configDir)) == 2) @rmdir($configDir);
                                        
                                        SecurityHelper::logAction('PAGE_DELETED', "Page: lagerhaus/{$slugToDelete}");
                                        header('Location: ?action=pages_management&deleted=1');
                                        exit;
                                    } else {
                                        $message = "❌ Ошибка при удалении страницы";
                                    }
                                }
                            }
                        }
                    }
                    
                    // Получаем список существующих страниц
                    $lagerhausDir = dirname(__DIR__) . '/page/lagerhaus';
                    $existingPages = [];
                    if (is_dir($lagerhausDir)) {
                        $dirs = scandir($lagerhausDir);
                        foreach ($dirs as $dir) {
                            if ($dir != '.' && $dir != '..' && is_dir($lagerhausDir . '/' . $dir) && file_exists($lagerhausDir . '/' . $dir . '/index.php')) {
                                $existingPages[] = $dir;
                            }
                        }
                    }
                    sort($existingPages);
                    
                    // Если редактирование - загружаем данные страницы
                    $editMode = !empty($pageSlug) && in_array($pageSlug, $existingPages);
                    $pageData = null;
                    if ($editMode) {
                        // Загружаем конфигурацию из JSON
                        $configFile = dirname(__DIR__) . '/config/pages/lagerhaus/' . $pageSlug . '/page-config.json';
                        if (file_exists($configFile)) {
                            $pageConfig = json_decode(file_get_contents($configFile), true);
                            if ($pageConfig) {
                                $pageData = [
                                    'slug' => $pageSlug,
                                    'menu_title' => $pageConfig['menu_title'] ?? '',
                                    'hero_title' => $pageConfig['hero']['title'] ?? '',
                                    'hero_description' => $pageConfig['hero']['description'] ?? '',
                                    'hero_image' => $pageConfig['hero']['image'] ?? '/assets/images/lagerhouse/umzug.jpg',
                                    'overview_title' => $pageConfig['overview']['title'] ?? 'Überblick',
                                    'overview_paragraphs' => implode("\n", $pageConfig['overview']['paragraphs'] ?? []),
                                    'why_choose_title' => $pageConfig['why_choose']['title'] ?? 'Warum uns wählen',
                                    'why_choose_intro' => $pageConfig['why_choose']['intro'] ?? '',
                                    'why_choose_features' => $pageConfig['why_choose']['features'] ?? [],
                                    'how_it_works_title' => $pageConfig['how_it_works']['title'] ?? 'Wie es funktioniert',
                                    'how_it_works_intro' => $pageConfig['how_it_works']['intro'] ?? '',
                                    'how_it_works_steps' => $pageConfig['how_it_works']['steps'] ?? [],
                                    'gallery_image_1' => $pageConfig['gallery']['image_1'] ?? '/assets/images/lagerhouse/umzug/cta1.png',
                                    'gallery_image_2' => $pageConfig['gallery']['image_2'] ?? '/assets/images/lagerhouse/umzug/cta2.jpg',
                                    'included_items' => $pageConfig['included_items'] ?? [],
                                    'service_areas' => implode("\n", $pageConfig['service_areas'] ?? [])
                                ];
                            }
                        }
                        
                        // Если конфиг не найден, пытаемся парсить PHP файл (fallback)
                        if (!$pageData) {
                            $pageFile = $lagerhausDir . '/' . $pageSlug . '/index.php';
                            $pageContent = file_get_contents($pageFile);
                            
                            preg_match('/umzug-hero-title">(.+?)<\/h1>/s', $pageContent, $heroTitleMatch);
                            preg_match('/umzug-hero-description">\s*<p>(.+?)<\/p>/s', $pageContent, $heroDescMatch);
                            preg_match('/Image::render\(\'(.+?)\', \'Umzug - MUT Umzüge & Transport\'/s', $pageContent, $heroImageMatch);
                            
                            $pageData = [
                                'slug' => $pageSlug,
                                'hero_title' => $heroTitleMatch[1] ?? '',
                                'hero_description' => $heroDescMatch[1] ?? '',
                                'hero_image' => $heroImageMatch[1] ?? '/assets/images/lagerhouse/umzug.jpg'
                            ];
                        }
                    }
                    ?>
                    <div class="pages-management-view">
                        <h2 style="margin-bottom: 2rem; color: #212529; font-size: 2rem; font-weight: 700;">📝 Управление страницами</h2>
                        
                        <?php if (isset($_GET['deleted'])): ?>
                            <div class="message success" style="margin-bottom: 1.5rem;">
                                ✅ Страница успешно удалена!
                            </div>
                        <?php elseif (isset($message)): ?>
                            <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>" style="margin-bottom: 1.5rem;">
                                <?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_GET['saved'])): ?>
                            <div id="save-notification" style="position: fixed; bottom: 20px; right: 20px; background: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 9999; display: flex; align-items: center; gap: 0.75rem; font-weight: 500; animation: slideInRight 0.3s ease-out;">
                                <span style="font-size: 1.25rem;">✅</span>
                                <span>Страница успешно сохранена!</span>
                            </div>
                            <script>
                                (function() {
                                    const notification = document.getElementById('save-notification');
                                    if (notification) {
                                        // Автоматически скрываем через 4 секунды
                                        setTimeout(function() {
                                            notification.style.animation = 'slideOutRight 0.3s ease-out';
                                            setTimeout(function() {
                                                notification.remove();
                                                // Убираем параметр saved из URL без перезагрузки
                                                const url = new URL(window.location);
                                                url.searchParams.delete('saved');
                                                window.history.replaceState({}, '', url);
                                            }, 300);
                                        }, 4000);
                                    }
                                })();
                            </script>
                            <style>
                                @keyframes slideInRight {
                                    from {
                                        transform: translateX(100%);
                                        opacity: 0;
                                    }
                                    to {
                                        transform: translateX(0);
                                        opacity: 1;
                                    }
                                }
                                @keyframes slideOutRight {
                                    from {
                                        transform: translateX(0);
                                        opacity: 1;
                                    }
                                    to {
                                        transform: translateX(100%);
                                        opacity: 0;
                                    }
                                }
                            </style>
                        <?php endif; ?>
                        
                        <?php if ($editMode || isset($_GET['create'])): ?>
                            <?php
                            // Форма создания/редактирования страницы
                            $isEdit = $editMode;
                            $formTitle = $isEdit ? 'Редактирование страницы' : 'Создание новой страницы';
                            ?>
                            <div style="margin-bottom: 1.5rem;">
                                <a href="?action=pages_management" style="color: #1e3a8a; text-decoration: none; font-weight: 600;">← Назад к списку</a>
                            </div>
                            
                            <form method="POST" enctype="multipart/form-data" style="background: #f8f9fa; padding: 2rem; border-radius: 12px;">
                                <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                                
                                <h3 style="margin-bottom: 1.5rem; color: #212529; font-size: 1.5rem;"><?= htmlspecialchars($formTitle) ?></h3>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Slug страницы (URL путь):</label>
                                    <input type="text" name="page_slug" value="<?= htmlspecialchars($pageData['slug'] ?? '') ?>" 
                                           <?= $isEdit ? 'readonly style="background: #e9ecef;"' : '' ?>
                                           pattern="[a-z0-9-]+" required
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                    <small style="color: #6c757d; font-size: 0.875rem;">Только латиница, цифры и дефисы. Пример: meine-umzugsservice</small>
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Название в меню:</label>
                                    <input type="text" name="menu_title" value="<?= htmlspecialchars($pageData['menu_title'] ?? '') ?>" 
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                    <small style="color: #6c757d; font-size: 0.875rem;">Название пункта меню (опционально)</small>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">Hero секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                    <input type="text" name="hero_title" value="<?= htmlspecialchars($pageData['hero_title'] ?? '') ?>" required
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Описание:</label>
                                    <textarea name="hero_description" rows="3" 
                                              style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;"><?= htmlspecialchars($pageData['hero_description'] ?? '') ?></textarea>
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Изображение hero:</label>
                                    <div style="margin-bottom: 0.75rem;">
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #6c757d; font-size: 0.9rem;">Загрузить новое изображение (опционально):</label>
                                        <input type="file" name="hero_image_file" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" 
                                               style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; background: white; cursor: pointer; font-size: 0.95rem;">
                                    </div>
                                    <div>
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #6c757d; font-size: 0.9rem;">Или указать путь к существующему изображению:</label>
                                        <input type="text" name="hero_image" value="<?= htmlspecialchars($pageData['hero_image'] ?? '/assets/images/lagerhouse/umzug.jpg') ?>" 
                                               style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                    </div>
                                    <?php if (!empty($pageData['hero_image'])): ?>
                                        <div style="margin-top: 0.75rem;">
                                            <small style="color: #6c757d; font-size: 0.85rem;">Текущее изображение: </small>
                                            <img src="<?= htmlspecialchars($pageData['hero_image']) ?>" alt="Hero preview" style="max-width: 200px; max-height: 150px; border: 1px solid #dee2e6; border-radius: 6px; margin-top: 0.5rem;">
                                        </div>
                                    <?php endif; ?>
                                    <small style="display: block; margin-top: 0.5rem; color: #6c757d; font-size: 0.85rem;">
                                        Поддерживаемые форматы: JPG, PNG, GIF, WebP. Максимальный размер: 10MB
                                    </small>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">Overview секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                    <input type="text" name="overview_title" value="<?= htmlspecialchars($pageData['overview_title'] ?? 'Überblick') ?>" 
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Параграфы (каждый с новой строки):</label>
                                    <textarea name="overview_paragraphs" rows="5" 
                                              style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;"><?= htmlspecialchars($pageData['overview_paragraphs'] ?? '') ?></textarea>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">Why Choose секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                    <input type="text" name="why_choose_title" value="<?= htmlspecialchars($pageData['why_choose_title'] ?? 'Warum uns wählen') ?>" 
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Вводный текст:</label>
                                    <textarea name="why_choose_intro" rows="3" 
                                              style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;"><?= htmlspecialchars($pageData['why_choose_intro'] ?? '') ?></textarea>
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Особенности (до 10):</label>
                                    <?php 
                                    $features = $pageData['why_choose_features'] ?? [];
                                    for ($i = 1; $i <= 10; $i++): 
                                        $feature = $features[$i - 1] ?? ['title' => '', 'text' => ''];
                                    ?>
                                        <div style="margin-bottom: 1rem; padding: 1rem; background: white; border-radius: 8px; border: 1px solid #dee2e6;">
                                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057; font-size: 0.9rem;">Особенность <?= $i ?>:</label>
                                            <input type="text" name="why_choose_feature_<?= $i ?>_title" value="<?= htmlspecialchars($feature['title']) ?>" placeholder="Заголовок" 
                                                   style="width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.9rem;">
                                            <textarea name="why_choose_feature_<?= $i ?>_text" rows="2" placeholder="Текст" 
                                                      style="width: 100%; padding: 0.5rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.9rem;"><?= htmlspecialchars($feature['text']) ?></textarea>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">How It Works секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Заголовок:</label>
                                    <input type="text" name="how_it_works_title" value="<?= htmlspecialchars($pageData['how_it_works_title'] ?? 'Wie es funktioniert') ?>" 
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Вводный текст:</label>
                                    <textarea name="how_it_works_intro" rows="3" 
                                              style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;"><?= htmlspecialchars($pageData['how_it_works_intro'] ?? '') ?></textarea>
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Шаги (до 5):</label>
                                    <?php 
                                    $steps = $pageData['how_it_works_steps'] ?? [];
                                    for ($i = 1; $i <= 5; $i++): 
                                        $step = $steps[$i - 1] ?? ['number' => '', 'title' => ''];
                                    ?>
                                        <div style="margin-bottom: 1rem; padding: 1rem; background: white; border-radius: 8px; border: 1px solid #dee2e6;">
                                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057; font-size: 0.9rem;">Шаг <?= $i ?>:</label>
                                            <input type="text" name="how_it_works_step_<?= $i ?>_number" value="<?= htmlspecialchars($step['number']) ?>" placeholder="Номер (например: 01)" 
                                                   style="width: 20%; padding: 0.5rem; margin-right: 1rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.9rem;">
                                            <input type="text" name="how_it_works_step_<?= $i ?>_title" value="<?= htmlspecialchars($step['title']) ?>" placeholder="Название шага" 
                                                   style="width: 75%; padding: 0.5rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.9rem;">
                                        </div>
                                    <?php endfor; ?>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">Gallery секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Изображение 1 (большое):</label>
                                    <div style="margin-bottom: 0.75rem;">
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #6c757d; font-size: 0.9rem;">Загрузить новое изображение (опционально):</label>
                                        <input type="file" name="gallery_image_1_file" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" 
                                               style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; background: white; cursor: pointer; font-size: 0.95rem;">
                                    </div>
                                    <div>
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #6c757d; font-size: 0.9rem;">Или указать путь к существующему изображению:</label>
                                        <input type="text" name="gallery_image_1" value="<?= htmlspecialchars($pageData['gallery_image_1'] ?? '/assets/images/lagerhouse/umzug/cta1.png') ?>" 
                                               style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                    </div>
                                    <?php 
                                    $currentGalleryImage1 = $pageData['gallery_image_1'] ?? '/assets/images/lagerhouse/umzug/cta1.png';
                                    if (!empty($currentGalleryImage1)): ?>
                                        <div style="margin-top: 0.75rem;">
                                            <small style="color: #6c757d; font-size: 0.85rem;">Текущее изображение: </small>
                                            <img src="<?= htmlspecialchars($currentGalleryImage1) ?>" alt="Gallery 1 preview" style="max-width: 200px; max-height: 150px; border: 1px solid #dee2e6; border-radius: 6px; margin-top: 0.5rem; display: block;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Изображение 2 (маленькое):</label>
                                    <div style="margin-bottom: 0.75rem;">
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #6c757d; font-size: 0.9rem;">Загрузить новое изображение (опционально):</label>
                                        <input type="file" name="gallery_image_2_file" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" 
                                               style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; background: white; cursor: pointer; font-size: 0.95rem;">
                                    </div>
                                    <div>
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #6c757d; font-size: 0.9rem;">Или указать путь к существующему изображению:</label>
                                        <input type="text" name="gallery_image_2" value="<?= htmlspecialchars($pageData['gallery_image_2'] ?? '/assets/images/lagerhouse/umzug/cta2.jpg') ?>" 
                                               style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;">
                                    </div>
                                    <?php 
                                    $currentGalleryImage2 = $pageData['gallery_image_2'] ?? '/assets/images/lagerhouse/umzug/cta2.jpg';
                                    if (!empty($currentGalleryImage2)): ?>
                                        <div style="margin-top: 0.75rem;">
                                            <small style="color: #6c757d; font-size: 0.85rem;">Текущее изображение: </small>
                                            <img src="<?= htmlspecialchars($currentGalleryImage2) ?>" alt="Gallery 2 preview" style="max-width: 200px; max-height: 150px; border: 1px solid #dee2e6; border-radius: 6px; margin-top: 0.5rem; display: block;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">What is Included секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Элементы списка (до 10):</label>
                                    <?php 
                                    $includedItems = $pageData['included_items'] ?? [];
                                    for ($i = 1; $i <= 10; $i++): 
                                        $item = $includedItems[$i - 1] ?? ['title' => '', 'text' => ''];
                                    ?>
                                        <div style="margin-bottom: 1rem; padding: 1rem; background: white; border-radius: 8px; border: 1px solid #dee2e6;">
                                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057; font-size: 0.9rem;">Элемент <?= $i ?>:</label>
                                            <input type="text" name="included_item_<?= $i ?>_title" value="<?= htmlspecialchars($item['title']) ?>" placeholder="Заголовок" 
                                                   style="width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.9rem;">
                                            <textarea name="included_item_<?= $i ?>_text" rows="2" placeholder="Текст" 
                                                      style="width: 100%; padding: 0.5rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.9rem;"><?= htmlspecialchars($item['text']) ?></textarea>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                                
                                <hr style="margin: 2rem 0; border: none; border-top: 2px solid #dee2e6;">
                                
                                <h4 style="margin-bottom: 1rem; color: #212529;">Service Areas секция</h4>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Области обслуживания (каждая с новой строки):</label>
                                    <textarea name="service_areas" rows="5" placeholder="New York&#10;Washington&#10;Pennsylvania"
                                              style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; font-size: 1rem;"><?= htmlspecialchars($pageData['service_areas'] ?? '') ?></textarea>
                                </div>
                                
                                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                                    <button type="submit" name="save_page" 
                                            style="padding: 0.75rem 2rem; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 1rem;">
                                        💾 Сохранить страницу
                                    </button>
                                    <a href="?action=pages_management" 
                                       style="padding: 0.75rem 2rem; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 1rem; text-decoration: none; display: inline-block;">
                                        Отмена
                                    </a>
                                </div>
                            </form>
                        <?php else: ?>
                            <!-- Список существующих страниц -->
                            <div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                                <div>
                                    <h3 style="margin: 0 0 0.5rem 0; color: #212529; font-size: 1.5rem; font-weight: 700;">Страницы</h3>
                                    <p style="margin: 0; color: #6c757d; font-size: 0.95rem;">Управление страницами в директории lagerhaus/</p>
                                </div>
                                <a href="?action=pages_management&create=1" 
                                   style="display: inline-flex; align-items: center; gap: 0.75rem; padding: 0.875rem 1.75rem; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: white; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 1rem; box-shadow: 0 4px 6px rgba(30, 58, 138, 0.25); transition: all 0.2s ease; white-space: nowrap;">
                                    <span style="font-size: 1.25rem;">➕</span>
                                    <span>Создать новую страницу</span>
                                </a>
                            </div>
                            
                            <style>
                                a[href*="create=1"]:hover {
                                    transform: translateY(-2px);
                                    box-shadow: 0 6px 12px rgba(30, 58, 138, 0.35) !important;
                                }
                                
                                .page-cards-grid {
                                    display: grid;
                                    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                                    gap: 1.5rem;
                                }
                                
                                @media (max-width: 768px) {
                                    .page-cards-grid {
                                        grid-template-columns: 1fr;
                                    }
                                }
                                
                                @media (min-width: 1200px) {
                                    .page-cards-grid {
                                        grid-template-columns: repeat(auto-fill, minmax(320px, 450px));
                                    }
                                }
                                
                                @media (min-width: 1600px) {
                                    .page-cards-grid {
                                        grid-template-columns: repeat(auto-fill, minmax(320px, 420px));
                                    }
                                }
                                
                                .page-card {
                                    background: white;
                                    border-radius: 16px;
                                    padding: 1.75rem;
                                    box-shadow: 0 4px 6px rgba(0,0,0,0.07), 0 1px 3px rgba(0,0,0,0.06);
                                    border: 2px solid #e9ecef;
                                    transition: all 0.3s ease;
                                    position: relative;
                                    overflow: hidden;
                                    display: flex;
                                    flex-direction: column;
                                    max-width: 100%;
                                    box-sizing: border-box;
                                }
                                
                                .page-card::before {
                                    content: '';
                                    position: absolute;
                                    top: 0;
                                    right: 0;
                                    width: 80px;
                                    height: 80px;
                                    background: linear-gradient(135deg, rgba(30, 58, 138, 0.05) 0%, rgba(15, 23, 42, 0.05) 100%);
                                    border-radius: 0 16px 0 60px;
                                }
                                
                                
                                .page-card-header {
                                    margin-bottom: 1.5rem;
                                    position: relative;
                                    z-index: 1;
                                }
                                
                                .page-card-header h3 {
                                    display: flex;
                                    align-items: center;
                                    gap: 0.75rem;
                                    margin: 0 0 0.75rem 0;
                                    color: #212529;
                                    font-size: 1.35rem;
                                    font-weight: 700;
                                    line-height: 1.2;
                                }
                                
                                .page-card-header h3::before {
                                    content: '📄';
                                    width: 40px;
                                    height: 40px;
                                    background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
                                    border-radius: 10px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    font-size: 1.25rem;
                                    flex-shrink: 0;
                                }
                                
                                .page-card-path {
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    color: #6c757d;
                                    font-size: 0.875rem;
                                    font-family: 'Courier New', 'Monaco', monospace;
                                    background: #f8f9fa;
                                    padding: 0.5rem 0.75rem;
                                    border-radius: 8px;
                                    border: 1px solid #e9ecef;
                                }
                                
                                .page-card-footer {
                                    margin-top: auto;
                                    padding-top: 1.25rem;
                                    border-top: 2px solid #f1f3f5;
                                    display: flex;
                                    gap: 0.75rem;
                                    position: relative;
                                    z-index: 1;
                                    width: 100%;
                                    box-sizing: border-box;
                                }
                                
                                .page-card-footer a,
                                .page-card-footer button {
                                    padding: 0.625rem 0.75rem;
                                    border-radius: 10px;
                                    text-decoration: none;
                                    text-align: center;
                                    font-size: 0.875rem;
                                    font-weight: 600;
                                    transition: all 0.2s ease;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    border: none;
                                    cursor: pointer;
                                    font-family: inherit;
                                    min-width: 0;
                                    flex: 1;
                                    box-sizing: border-box;
                                    white-space: nowrap;
                                }
                                
                                .page-card-footer form {
                                    margin: 0;
                                    display: flex;
                                    min-width: 0;
                                    flex: 1;
                                }
                                
                                .page-card-footer form button {
                                    width: 100%;
                                    box-sizing: border-box;
                                    min-width: 0;
                                }
                                
                                @media (max-width: 480px) {
                                    .page-card-footer {
                                        flex-direction: column;
                                    }
                                    
                                    .page-card-footer a,
                                    .page-card-footer form {
                                        flex: none;
                                        width: 100%;
                                    }
                                }
                                
                                
                                .page-card-footer a[href*="page_slug"] {
                                    background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
                                    color: white;
                                    box-shadow: 0 2px 4px rgba(30, 58, 138, 0.2);
                                }
                                
                                .page-card-footer a[href*="page_slug"]:hover {
                                    box-shadow: 0 4px 8px rgba(30, 58, 138, 0.3) !important;
                                    transform: translateY(-1px);
                                }
                                
                                .page-card-footer button[type="submit"] {
                                    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                    color: white;
                                    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
                                }
                                
                                .page-card-footer button[type="submit"]:hover {
                                    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3) !important;
                                    transform: translateY(-1px);
                                }
                            </style>
                            
                            <?php if (empty($existingPages)): ?>
                                <div style="padding: 3rem 2rem; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 16px; text-align: center; border: 2px dashed #dee2e6;">
                                    <div style="font-size: 3rem; margin-bottom: 1rem;">📄</div>
                                    <p style="margin: 0; color: #6c757d; font-size: 1.1rem; font-weight: 500;">Пока нет созданных страниц</p>
                                    <p style="margin: 0.5rem 0 0 0; color: #adb5bd; font-size: 0.95rem;">Создайте первую страницу используя кнопку выше</p>
                                </div>
                            <?php else: ?>
                                <div class="page-cards-grid">
                                    <?php foreach ($existingPages as $slug): ?>
                                        <div class="page-card">
                                            <div class="page-card-header">
                                                <h3><?= htmlspecialchars(ucfirst(str_replace('-', ' ', $slug))) ?></h3>
                                                <div class="page-card-path">
                                                    <span style="color: #adb5bd;">📁</span>
                                                    <span>/lagerhaus/<?= htmlspecialchars($slug) ?>/</span>
                                                </div>
                                            </div>
                                            <div class="page-card-footer">
                                                <a href="/lagerhaus/<?= htmlspecialchars($slug) ?>/" target="_blank">
                                                    Просмотр
                                                </a>
                                                <a href="?action=pages_management&page_slug=<?= urlencode($slug) ?>">
                                                    Редактировать
                                                </a>
                                                <form method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить эту страницу?');">
                                                    <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                                                    <input type="hidden" name="page_slug" value="<?= htmlspecialchars($slug) ?>">
                                                    <button type="submit" name="delete_page">
                                                        Удалить
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php elseif ($showContacts): ?>
                    <?php
                    // Список компонентов с контактами
                    $components = ConfigLoader::getAllContactComponents();
                    if (empty($components)) {
                        $components = ['ContactForm']; // По умолчанию
                    }
                    
                    // Собираем информацию о компонентах
                    $componentsInfo = [];
                    $contactsFile = __DIR__ . '/../config/contacts.json';
                    $lastModified = file_exists($contactsFile) ? filemtime($contactsFile) : null;
                    
                    foreach ($components as $comp) {
                        $contactData = ConfigLoader::loadContacts($comp);
                        $hasContactInfo = false;
                        $hasSocialLinks = false;
                        
                        if ($comp === 'OneServiceContact') {
                            // Для OneServiceContact проверяем другую структуру
                            $hasContactInfo = !empty($contactData['contact_info']) && 
                                             (!empty($contactData['contact_info']['phone']) || 
                                              !empty($contactData['contact_info']['email']));
                            $hasSocialLinks = !empty($contactData['service_info']) && 
                                             (!empty($contactData['service_info']['address']) || 
                                              !empty($contactData['service_info']['hours']));
                        } else {
                            // Для ContactForm и других
                            $hasContactInfo = !empty($contactData['contact_info']) && 
                                             (!empty($contactData['contact_info']['address']) || 
                                              !empty($contactData['contact_info']['phone']) || 
                                              !empty($contactData['contact_info']['email']));
                            $hasSocialLinks = !empty($contactData['social_links']) && 
                                             (!empty($contactData['social_links']['facebook']) || 
                                              !empty($contactData['social_links']['twitter']) || 
                                              !empty($contactData['social_links']['linkedin']));
                        }
                        
                        $componentsInfo[] = [
                            'name' => $comp,
                            'hasContactInfo' => $hasContactInfo,
                            'hasSocialLinks' => $hasSocialLinks,
                            'lastModified' => $lastModified
                        ];
                    }
                    ?>
                    <div class="contacts-list-view">
                        <h2 style="margin-bottom: 2rem; color: #212529; font-size: 2rem; font-weight: 700;">📞 Контакты</h2>
                        
                        <!-- Список компонентов -->
                        <div class="pages-grid" style="margin-top: 2rem;">
                            <?php foreach ($componentsInfo as $compInfo): ?>
                                <div class="page-card">
                                    <div class="page-card-header">
                                        <h3 class="page-card-title">
                                            <?= htmlspecialchars($compInfo['name']) ?>
                                        </h3>
                                    </div>
                                    <div class="page-card-body">
                                        <div class="page-card-badges">
                                            <?php if ($compInfo['hasContactInfo']): ?>
                                                <span class="page-badge badge-success">✓ Контакты</span>
                                            <?php else: ?>
                                                <span class="page-badge badge-warning">⚠ Без контактов</span>
                                            <?php endif; ?>
                                            
                                            <?php if ($compInfo['name'] === 'OneServiceContact'): ?>
                                                <?php if ($compInfo['hasSocialLinks']): ?>
                                                    <span class="page-badge badge-info">📍 Адрес</span>
                                                <?php else: ?>
                                                    <span class="page-badge badge-secondary">📍 Нет адреса</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <?php if ($compInfo['hasSocialLinks']): ?>
                                                    <span class="page-badge badge-info">🔗 Соц. сети</span>
                                                <?php else: ?>
                                                    <span class="page-badge badge-secondary">🔗 Нет соц. сетей</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if ($compInfo['lastModified']): ?>
                                            <div class="page-card-date">
                                                <small>Обновлено: <?= date('d.m.Y H:i', $compInfo['lastModified']) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="page-card-footer">
                                        <a href="?action=contacts&component=<?= urlencode($compInfo['name']) ?>" class="page-card-button">
                                            Изменить →
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php elseif ($action === 'list' || empty($pagePath)): ?>
                    <?php
                    // Собираем статистику для dashboard
                    $allPages = ConfigLoader::getAllPages();
                    $totalPages = count($allPages);
                    
                    // Подсчитываем страницы с конфигами (новая структура)
                    $pagesWithMeta = 0;
                    $pagesWithImages = 0;
                    $totalImages = 0;
                    $recentPages = [];
                    $pagesWithCompleteConfig = 0; // Страницы с полной конфигурацией (включая OG)
                    
                    foreach ($allPages as $page) {
                        $metaData = ConfigLoader::loadMeta($page);
                        $imagesData = ConfigLoader::loadImages($page);
                        // Получаем автоматически найденные изображения
                        $scannedImages = ConfigLoader::scanImagesFromCode($page);
                        
                        // Объединяем сохраненные и найденные изображения
                        $allImages = $imagesData ?? [];
                        if (!empty($scannedImages) && is_array($scannedImages)) {
                            foreach ($scannedImages as $imgPath => $emptyAlt) {
                                if (!isset($allImages[$imgPath])) {
                                    $allImages[$imgPath] = '';
                                }
                            }
                        }
                        
                        // Проверяем наличие базовых мета-тегов
                        $hasBasicMeta = !empty($metaData) && 
                                       !empty($metaData['title']) && 
                                       !empty($metaData['description']);
                        
                        // Проверяем наличие OG тегов
                        // OG image по умолчанию одинаковая для всех: '/assets/images/logo-v2.svg'
                        // Но можно задать индивидуальную og_image для каждой страницы
                        $hasOGTitle = !empty($metaData['og_title']);
                        $hasOGDescription = !empty($metaData['og_description']);
                        $hasOGImage = !empty($metaData['og_image']); // Индивидуальная og_image (не дефолтная)
                        
                        // OG считается настроенным, если есть хотя бы один из явно заданных OG тегов
                        // (дефолтная og_image не считается, так как она одинаковая для всех)
                        $hasOG = $hasOGTitle || $hasOGDescription || $hasOGImage;
                        
                        // Полная конфигурация = базовые мета + OG теги (хотя бы один)
                        $hasCompleteConfig = $hasBasicMeta && $hasOG;
                        
                        if ($metaData) {
                            $pagesWithMeta++;
                            
                            if ($hasCompleteConfig) {
                                $pagesWithCompleteConfig++;
                            }
                            
                            // Получаем дату изменения meta.json
                            $pagePathNormalized = ConfigLoader::normalizePath($page);
                            $metaFile = __DIR__ . '/../config/pages' . $pagePathNormalized . 'meta.json';
                            if (file_exists($metaFile)) {
                                $recentPages[] = [
                                    'type' => 'page',
                                    'path' => $page,
                                    'time' => filemtime($metaFile),
                                    'title' => $metaData['title'] ?? basename($page)
                                ];
                            }
                        }
                        
                        // Учитываем как сохраненные, так и автоматически найденные изображения
                        if (!empty($allImages) && is_array($allImages) && count($allImages) > 0) {
                            $pagesWithImages++;
                            $totalImages += count($allImages);
                        }
                    }
                    
                    // Добавляем изменения контактов
                    $contactsFile = __DIR__ . '/../config/contacts.json';
                    if (file_exists($contactsFile)) {
                        $contactsModified = filemtime($contactsFile);
                        if ($contactsModified) {
                            $recentPages[] = [
                                'type' => 'contacts',
                                'path' => 'contacts',
                                'time' => $contactsModified,
                                'title' => '📞 Контакты'
                            ];
                        }
                    }
                    
                    // Добавляем изменения favicon (общие настройки)
                    $projectRoot = dirname(__DIR__);
                    $faviconFiles = [
                        'favicon.ico',
                        'favicon-16x16.png',
                        'favicon-32x32.png',
                        'apple-touch-icon.png',
                        'android-chrome-192x192.png',
                        'android-chrome-512x512.png',
                        'site.webmanifest'
                    ];
                    
                    $faviconLastModified = 0;
                    foreach ($faviconFiles as $favFile) {
                        $favPath = $projectRoot . '/' . $favFile;
                        if (file_exists($favPath)) {
                            $fileTime = filemtime($favPath);
                            if ($fileTime > $faviconLastModified) {
                                $faviconLastModified = $fileTime;
                            }
                        }
                    }
                    
                    if ($faviconLastModified > 0) {
                        $recentPages[] = [
                            'type' => 'settings',
                            'path' => 'settings',
                            'time' => $faviconLastModified,
                            'title' => '⚙️ Общие настройки (Favicon)'
                        ];
                    }
                    
                    // Сортируем по дате изменения
                    usort($recentPages, function($a, $b) {
                        return $b['time'] - $a['time'];
                    });
                    $recentPages = array_slice($recentPages, 0, 5);
                    
                    // Подсчитываем страницы без полной конфигурации (нет OG тегов или базовых мета)
                    $pagesWithoutConfig = $totalPages - $pagesWithCompleteConfig;
                    
                    ?>
                    <div class="dashboard">
                        <h2 style="margin-bottom: 2rem; color: #212529; font-size: 2rem; font-weight: 700;">📊 Панель управления</h2>
                        
                        <!-- Статистика -->
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon">📄</div>
                                <div class="stat-content">
                                    <div class="stat-value"><?= $totalPages ?></div>
                                    <div class="stat-label">Всего страниц</div>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon">✅</div>
                                <div class="stat-content">
                                    <div class="stat-value"><?= $pagesWithCompleteConfig ?></div>
                                    <div class="stat-label">С полной конфигурацией</div>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon">🖼️</div>
                                <div class="stat-content">
                                    <div class="stat-value"><?= $totalImages ?></div>
                                    <div class="stat-label">Изображений</div>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon">⚠️</div>
                                <div class="stat-content">
                                    <div class="stat-value"><?= $pagesWithoutConfig ?></div>
                                    <div class="stat-label">Без полной конфигурации</div>
                                    <div style="font-size: 0.75rem; opacity: 0.8; margin-top: 0.25rem;">(нет OG или мета-тегов)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Недавно измененные -->
                        <?php if (!empty($recentPages)): ?>
                        <div class="dashboard-section">
                            <h3 class="section-title">🕒 Недавно измененные</h3>
                            <div class="recent-pages">
                                <?php foreach ($recentPages as $recent): ?>
                                    <?php
                                    // Формируем ссылку в зависимости от типа
                                    $link = '';
                                    $displayPath = '';
                                    if ($recent['type'] === 'page') {
                                        $link = '?action=edit&page=' . urlencode($recent['path']);
                                        $displayPath = $recent['path'];
                                    } elseif ($recent['type'] === 'contacts') {
                                        $link = '?action=contacts';
                                        $displayPath = 'config/contacts.json';
                                    } elseif ($recent['type'] === 'settings') {
                                        $link = '?action=settings';
                                        $displayPath = 'Favicon файлы';
                                    }
                                    ?>
                                    <a href="<?= htmlspecialchars($link) ?>" class="recent-page-item">
                                        <div class="recent-page-info">
                                            <div class="recent-page-title"><?= htmlspecialchars($recent['title']) ?></div>
                                            <div class="recent-page-path"><?= htmlspecialchars($displayPath) ?></div>
                                        </div>
                                        <div class="recent-page-time"><?= date('d.m.Y H:i', $recent['time']) ?></div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Начать работу -->
                        <div class="dashboard-section">
                            <h3 class="section-title">🚀 Начать работу</h3>
                            <p style="color: #6c757d; margin-bottom: 1rem;">Выберите страницу из списка слева для редактирования мета-тегов и изображений.</p>
                            <div class="info-box">
                                <strong>💡 Совет:</strong> Используйте поиск или навигацию в боковом меню для быстрого доступа к нужной странице.
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php
                    // Загружаем данные только если они еще не загружены (после сохранения)
                    if (!isset($metaData)) {
                        $metaData = ConfigLoader::loadMeta($pagePath);
                    }
                    if (!isset($imagesData)) {
                        $imagesData = ConfigLoader::loadImages($pagePath) ?? [];
                    }
                    
                    // Автоматически сканируем изображения из кода
                    $scannedImages = ConfigLoader::scanImagesFromCode($pagePath);
                    
                    // Объединяем: сначала изображения из конфига (сохраняем их alt-тексты), затем найденные из кода
                    $allImages = $imagesData; // Начинаем с конфига
                    foreach ($scannedImages as $imgPath => $emptyAlt) {
                        // Добавляем найденные изображения, если их еще нет в конфиге
                        if (!isset($allImages[$imgPath])) {
                            $allImages[$imgPath] = ''; // Пустой alt для новых
                        }
                    }
                    
                    // Помечаем какие изображения новые (найдены в коде, но нет в конфиге)
                    $newImages = array_diff_key($scannedImages, $imagesData);
                    
                    $tab = $_GET['tab'] ?? 'meta';
                    ?>
                    
                    <h2>Редактирование: <?= htmlspecialchars($pagePath) ?></h2>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <a href="?action=pages" style="color: #1e3a8a; text-decoration: none; font-weight: 600;">← Назад к списку</a>
                    </div>
                    
                    <div class="tabs">
                        <a href="?action=edit&page=<?= urlencode($pagePath) ?>&tab=meta" class="<?= $tab === 'meta' ? 'active' : '' ?>">
                            Мета-теги
                        </a>
                        <a href="?action=edit&page=<?= urlencode($pagePath) ?>&tab=images" class="<?= $tab === 'images' ? 'active' : '' ?>">
                            Изображения
                        </a>
                    </div>
                    
                    <?php if ($tab === 'meta'): ?>
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                            <input type="hidden" name="page_path" value="<?= htmlspecialchars($pagePath) ?>">
                            
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" value="<?= htmlspecialchars($metaData['title'] ?? '') ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" required><?= htmlspecialchars($metaData['description'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Keywords</label>
                                <input type="text" name="keywords" value="<?= htmlspecialchars($metaData['keywords'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>OG Title (опционально)</label>
                                <input type="text" name="og_title" value="<?= htmlspecialchars($metaData['og_title'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>OG Description (опционально)</label>
                                <textarea name="og_description"><?= htmlspecialchars($metaData['og_description'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>OG Image (опционально)</label>
                                
                                <?php 
                                $currentOGImage = $metaData['og_image'] ?? '';
                                $defaultOGImage = '/assets/images/logo-v2.svg';
                                $displayOGImage = !empty($currentOGImage) ? $currentOGImage : $defaultOGImage;
                                $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'mut-umzug.de');
                                $ogImageUrl = $baseUrl . $displayOGImage;
                                ?>
                                
                                <!-- Превью текущего OG image -->
                                <div style="margin-bottom: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; border: 2px solid #dee2e6;">
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <img src="<?= htmlspecialchars($ogImageUrl) ?>" alt="OG Image Preview" 
                                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 6px; border: 2px solid #dee2e6;"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div style="display: none; width: 120px; height: 120px; align-items: center; justify-content: center; background: #e9ecef; border-radius: 6px; color: #6c757d; font-size: 0.85rem; text-align: center; padding: 0.5rem;">
                                            Ошибка загрузки
                                        </div>
                                        <div style="flex: 1;">
                                            <div style="font-weight: 600; margin-bottom: 0.25rem; color: #495057;">Текущее изображение:</div>
                                            <div style="font-family: monospace; font-size: 0.85rem; color: #6c757d; word-break: break-all;">
                                                <?= htmlspecialchars($displayOGImage) ?>
                                            </div>
                                            <?php if (empty($currentOGImage)): ?>
                                                <div style="font-size: 0.8rem; color: #6c757d; margin-top: 0.25rem;">(дефолтное)</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Загрузка нового файла -->
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Загрузить новое изображение:</label>
                                    <input type="file" name="og_image_file" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp,image/svg+xml" 
                                           style="width: 100%; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px; background: white; cursor: pointer;">
                                    <small style="display: block; margin-top: 0.5rem; color: #6c757d; font-size: 0.85rem;">
                                        Поддерживаемые форматы: JPG, PNG, GIF, WebP, SVG. Максимальный размер: 5MB
                                    </small>
                                </div>
                                
                                <!-- Или указать путь вручную -->
                                <div style="border-top: 2px solid #dee2e6; padding-top: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #495057;">Или указать путь к существующему изображению:</label>
                                    <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                                        <input type="text" name="og_image" value="<?= htmlspecialchars($currentOGImage) ?>" 
                                               placeholder="/assets/images/custom-og-image.jpg" 
                                               style="flex: 1; padding: 0.75rem; border: 2px solid #dee2e6; border-radius: 8px;">
                                        <?php if (!empty($currentOGImage)): ?>
                                        <form method="post" style="margin: 0;" onsubmit="return confirm('Сбросить OG image к дефолтной?');">
                                            <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                                            <input type="hidden" name="page_path" value="<?= htmlspecialchars($pagePath) ?>">
                                            <button type="submit" name="reset_og_image" 
                                                    style="padding: 0.75rem 1.25rem; background: #dc3545; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; white-space: nowrap; transition: all 0.3s ease;"
                                                    onmouseover="this.style.background='#c82333'; this.style.transform='translateY(-2px)'"
                                                    onmouseout="this.style.background='#dc3545'; this.style.transform='translateY(0)'">
                                                🔄 Сбросить
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                    <small style="display: block; margin-top: 0.5rem; color: #6c757d; font-size: 0.85rem;">
                                        💡 Если не указано, будет использоваться дефолтная: <code>/assets/images/logo-v2.svg</code>
                                        <br>Путь от корня сайта, например: <code>/assets/images/custom-og-image.jpg</code>
                                    </small>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_meta">💾 Сохранить</button>
                        </form>
                    <?php else: ?>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= SecurityHelper::generateCSRFToken() ?>">
                            <input type="hidden" name="page_path" value="<?= htmlspecialchars($pagePath) ?>">
                            
                            <?php if (!empty($newImages)): ?>
                                <div style="background: #d1ecf1; border-left: 4px solid #0c5460; padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                        <strong style="color: #0c5460;">🔍 Автоматически найдено изображений: <?= count($newImages) ?></strong>
                                    </div>
                                    <p style="color: #0c5460; margin: 0; font-size: 0.9rem;">
                                        Следующие изображения используются через <code>Image::render()</code> в коде, но еще не добавлены в конфигурацию. 
                                        Отредактируйте alt-тексты и нажмите "Сохранить", чтобы добавить их в конфигурацию.
                                    </p>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($allImages)): ?>
                                <?php
                                // Группируем изображения по секциям: Header / Body / Footer
                                $headerKeys = ['/assets/images/logo-v2.svg'];
                                $footerKeys = [
                                    '/assets/images/footer_logo.svg',
                                    '/assets/images/develop.svg',
                                    '/assets/images/facebook.svg',
                                    '/assets/images/linkedin.svg',
                                    '/assets/images/twitter.svg',
                                ];

                                $sections = ['header' => [], 'body' => [], 'footer' => []];
                                foreach ($allImages as $imgPath => $altText) {
                                    // Проверяем является ли изображение новым (найдено автоматически)
                                    $isNew = isset($newImages[$imgPath]);
                                    if (in_array($imgPath, $headerKeys, true)) {
                                        $sections['header'][$imgPath] = $altText;
                                    } elseif (in_array($imgPath, $footerKeys, true)) {
                                        $sections['footer'][$imgPath] = $altText;
                                    } else {
                                        $sections['body'][$imgPath] = $altText;
                                    }
                                }

                                // Рендер строки изображения
                                $renderImageRow = function($imgPath, $altText, &$imgIndex, $isNew = false) use ($newImages) {
                                    $projectRoot = realpath(__DIR__ . '/..');
                                    $normalizedImgPath = $imgPath;
                                    if (!empty($normalizedImgPath) && $normalizedImgPath[0] !== '/') {
                                        $normalizedImgPath = '/' . $normalizedImgPath;
                                    }
                                    $fullImagePath = $projectRoot && $normalizedImgPath ? realpath($projectRoot . $normalizedImgPath) : false;
                                    $imageExists = $fullImagePath !== false && file_exists($fullImagePath);

                                    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
                                    $host = $_SERVER['HTTP_HOST'] ?? 'mut-umzug.de';
                                    $baseUrl = $protocol . $host;
                                    $imageUrl = $baseUrl . $normalizedImgPath;
                                    
                                    // Проверяем является ли изображение новым
                                    $isNewImage = $isNew || isset($newImages[$imgPath]);
                                    ?>
                                    <div class="image-row" <?= $isNewImage ? 'style="border-left: 4px solid #28a745; background: #f0fff4; position: relative;"' : '' ?>>
                                        <?php if ($isNewImage): ?>
                                            <div style="position: absolute; top: 0.5rem; right: 0.5rem; background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; z-index: 10;">
                                                НОВОЕ
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="Preview" class="image-preview"
                                                 onerror="this.style.display='none'; var errorDiv = this.nextElementSibling; if(errorDiv) { errorDiv.style.display='flex'; errorDiv.innerHTML='Ошибка загрузки<br><small>' + '<?= htmlspecialchars($imageUrl) ?>' + '</small>'; }">
                                            <div class="image-preview" style="display: none; align-items: center; justify-content: center; color: #999; font-size: 0.8rem; text-align: center; padding: 0.5rem; background: #f0f0f0; min-height: 100px;">
                                                Ошибка загрузки
                                            </div>
                                        </div>
                                        <div class="image-info">
                                            <label>Alt текст</label>
                                            <input type="text" name="images_alt[<?= $imgIndex ?>]" value="<?= htmlspecialchars($altText) ?>" placeholder="Alt текст для изображения">
                                            <div class="image-path" title="URL: <?= htmlspecialchars($imageUrl) ?>">
                                                <?= htmlspecialchars($imgPath) ?>
                                            </div>
                                            <input type="hidden" name="images_path[<?= $imgIndex ?>]" value="<?= htmlspecialchars($imgPath) ?>">
                                        </div>
                                    </div>
                                    <?php
                                    $imgIndex++;
                                };
                                ?>
                                <div id="imagesContainer">
                                    <?php $imgIndex = 0; ?>

                                    <?php if (!empty($sections['header'])): ?>
                                        <div class="image-section-title">Header</div>
                                        <?php foreach ($sections['header'] as $imgPath => $altText): ?>
                                            <?php $renderImageRow($imgPath, $altText, $imgIndex, isset($newImages[$imgPath])); ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (!empty($sections['body'])): ?>
                                        <div class="image-section-title">Body</div>
                                        <?php foreach ($sections['body'] as $imgPath => $altText): ?>
                                            <?php $renderImageRow($imgPath, $altText, $imgIndex, isset($newImages[$imgPath])); ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (!empty($sections['footer'])): ?>
                                        <div class="image-section-title">Footer</div>
                                        <?php foreach ($sections['footer'] as $imgPath => $altText): ?>
                                            <?php $renderImageRow($imgPath, $altText, $imgIndex, isset($newImages[$imgPath])); ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <p style="color: #6c757d; padding: 2rem; text-align: center; background: #f8f9fa; border-radius: 8px;">
                                    Нет изображений для этой страницы
                                </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($allImages)): ?>
                                <button type="submit" name="save_images" style="margin-top: 1rem;">💾 Сохранить изменения</button>
                                <?php if (!empty($newImages)): ?>
                                    <small style="display: block; margin-top: 0.5rem; color: #6c757d; font-size: 0.85rem;">
                                        💡 После сохранения все найденные изображения будут добавлены в конфигурацию.
                                    </small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script>
    </script>
</body>
</html>

