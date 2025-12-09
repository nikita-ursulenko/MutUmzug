<?php
/**
 * SecurityHelper - Вспомогательные функции для безопасности
 */

class SecurityHelper {
    
    /**
     * Генерирует CSRF токен
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Проверяет CSRF токен
     */
    public static function validateCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Валидирует путь страницы (защита от path traversal)
     */
    public static function validatePagePath($path) {
        // Убираем опасные символы
        $path = str_replace(['..', "\0", "\x00"], '', $path);
        
        // Проверяем формат пути
        if (!preg_match('/^(\/[a-z0-9\-_\/]+)?\/?$/', $path)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Санитизирует путь для файловой системы
     */
    public static function sanitizeFilePath($path) {
        // Убираем опасные символы
        $path = str_replace(['..', "\0", "\x00", "\r", "\n"], '', $path);
        
        // Нормализуем разделители
        $path = str_replace('\\', '/', $path);
        
        // Убираем двойные слэши
        $path = preg_replace('#/+#', '/', $path);
        
        return $path;
    }
    
    /**
     * Валидирует данные мета-тегов
     */
    public static function validateMetaData($data) {
        $validated = [];
        
        // Title - обязательное, макс 70 символов
        if (isset($data['title'])) {
            $validated['title'] = substr(trim($data['title']), 0, 70);
            if (empty($validated['title'])) {
                return false;
            }
        } else {
            return false;
        }
        
        // Description - обязательное, макс 160 символов
        if (isset($data['description'])) {
            $validated['description'] = substr(trim($data['description']), 0, 160);
            if (empty($validated['description'])) {
                return false;
            }
        } else {
            return false;
        }
        
        // Keywords - опциональное
        if (isset($data['keywords'])) {
            $validated['keywords'] = substr(trim($data['keywords']), 0, 255);
        }
        
        // OG Title - опциональное
        if (isset($data['og_title'])) {
            $validated['og_title'] = substr(trim($data['og_title']), 0, 70);
        }
        
        // OG Description - опциональное
        if (isset($data['og_description'])) {
            $validated['og_description'] = substr(trim($data['og_description']), 0, 160);
        }
        
        // OG Image - опциональное (путь к изображению)
        if (isset($data['og_image']) && !empty($data['og_image'])) {
            $ogImage = trim($data['og_image']);
            // Проверяем что путь начинается с / и не содержит опасных символов
            if (preg_match('/^\/[a-zA-Z0-9\/._-]+$/', $ogImage)) {
                $validated['og_image'] = $ogImage;
            }
        }
        
        return $validated;
    }
    
    /**
     * Валидирует данные изображений
     */
    public static function validateImagesData($data) {
        if (!is_array($data)) {
            return false;
        }
        
        $validated = [];
        
        foreach ($data as $imagePath => $altText) {
            // Валидируем путь к изображению
            if (!preg_match('/^\/assets\/images\/.+\.(jpg|jpeg|png|gif|svg|webp)$/i', $imagePath)) {
                continue; // Пропускаем невалидные пути
            }
            
            // Санитизируем alt текст
            $altText = substr(trim(strip_tags($altText)), 0, 255);
            
            if (!empty($imagePath) && !empty($altText)) {
                $validated[$imagePath] = $altText;
            }
        }
        
        return $validated;
    }
    
    /**
     * Логирует действия администратора
     */
    public static function logAction($action, $details = '') {
        $logFile = __DIR__ . '/admin.log';
        $logEntry = date('Y-m-d H:i:s') . ' | ' . 
                   ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . ' | ' . 
                   $action . ' | ' . 
                   $details . PHP_EOL;
        
        // Ротация логов (макс 5MB)
        if (file_exists($logFile) && filesize($logFile) > 5 * 1024 * 1024) {
            rename($logFile, $logFile . '.old');
        }
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Проверяет лимит попыток входа
     */
    public static function checkLoginAttempts($maxAttempts = 5, $lockoutTime = 300) {
        // Используем директорию внутри проекта вместо системной temp для лучшей переносимости
        $attemptsDir = __DIR__ . '/.security';
        if (!is_dir($attemptsDir)) {
            @mkdir($attemptsDir, 0700, true);
        }
        $attemptsFile = $attemptsDir . '/attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '.json';
        
        if (file_exists($attemptsFile)) {
            $attempts = json_decode(file_get_contents($attemptsFile), true);
            
            // Проверяем время блокировки
            if (isset($attempts['locked_until']) && time() < $attempts['locked_until']) {
                return false; // Заблокирован
            }
            
            // Сбрасываем если блокировка истекла
            if (isset($attempts['locked_until']) && time() >= $attempts['locked_until']) {
                unlink($attemptsFile);
                return true;
            }
            
            // Проверяем количество попыток
            if (isset($attempts['count']) && $attempts['count'] >= $maxAttempts) {
                $attempts['locked_until'] = time() + $lockoutTime;
                file_put_contents($attemptsFile, json_encode($attempts));
                return false; // Превышен лимит
            }
        }
        
        return true;
    }
    
    /**
     * Записывает неудачную попытку входа
     */
    public static function recordFailedLogin() {
        // Используем директорию внутри проекта вместо системной temp для лучшей переносимости
        $attemptsDir = __DIR__ . '/.security';
        if (!is_dir($attemptsDir)) {
            @mkdir($attemptsDir, 0700, true);
        }
        $attemptsFile = $attemptsDir . '/attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '.json';
        
        $attempts = ['count' => 1, 'first_attempt' => time()];
        if (file_exists($attemptsFile)) {
            $attempts = json_decode(file_get_contents($attemptsFile), true);
            $attempts['count'] = ($attempts['count'] ?? 0) + 1;
            $attempts['last_attempt'] = time();
        }
        
        file_put_contents($attemptsFile, json_encode($attempts));
        
        self::logAction('FAILED_LOGIN', 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    }
    
    /**
     * Сбрасывает счетчик попыток входа
     */
    public static function resetLoginAttempts() {
        // Используем директорию внутри проекта вместо системной temp для лучшей переносимости
        $attemptsDir = __DIR__ . '/.security';
        if (!is_dir($attemptsDir)) {
            @mkdir($attemptsDir, 0700, true);
        }
        $attemptsFile = $attemptsDir . '/attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '.json';
        if (file_exists($attemptsFile)) {
            unlink($attemptsFile);
        }
    }
}

