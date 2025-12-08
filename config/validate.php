<?php
/**
 * Скрипт для валидации всех JSON конфигов
 * 
 * Использование:
 * php config/validate.php
 */

require_once __DIR__ . '/ConfigLoader.php';

echo "🔍 Валидация конфигов...\n\n";

$pages = ConfigLoader::getAllPages();
$errors = [];
$warnings = [];

foreach ($pages as $pagePath) {
    echo "Проверка: {$pagePath}\n";
    
    // Проверяем meta
    $meta = ConfigLoader::loadMeta($pagePath);
    if ($meta !== null) {
        // Проверяем обязательные поля
        if (empty($meta['title'])) {
            $errors[] = "{$pagePath}: Отсутствует title";
        } else if (strlen($meta['title']) > 70) {
            $warnings[] = "{$pagePath}: title слишком длинный (" . strlen($meta['title']) . " символов)";
        }
        
        if (empty($meta['description'])) {
            $errors[] = "{$pagePath}: Отсутствует description";
        } else if (strlen($meta['description']) > 160) {
            $warnings[] = "{$pagePath}: description слишком длинный (" . strlen($meta['description']) . " символов)";
        }
    }
    
    // Проверяем images
    $images = ConfigLoader::loadImages($pagePath);
    if ($images !== null && is_array($images)) {
        foreach ($images as $imagePath => $altText) {
            if (!preg_match('/^\/assets\/images\/.+\.(jpg|jpeg|png|gif|svg|webp)$/i', $imagePath)) {
                $errors[] = "{$pagePath}: Неверный путь изображения: {$imagePath}";
            }
            
            if (empty($altText)) {
                $warnings[] = "{$pagePath}: Пустой alt для {$imagePath}";
            }
            
            if (strlen($altText) > 255) {
                $warnings[] = "{$pagePath}: alt слишком длинный для {$imagePath}";
            }
        }
    }
    
    echo "  ✅ OK\n";
}

echo "\n";

if (!empty($errors)) {
    echo "❌ Ошибки (" . count($errors) . "):\n";
    foreach ($errors as $error) {
        echo "   - {$error}\n";
    }
    echo "\n";
}

if (!empty($warnings)) {
    echo "⚠️  Предупреждения (" . count($warnings) . "):\n";
    foreach ($warnings as $warning) {
        echo "   - {$warning}\n";
    }
    echo "\n";
}

if (empty($errors) && empty($warnings)) {
    echo "✅ Все конфиги валидны!\n";
    exit(0);
} else if (empty($errors)) {
    echo "✅ Нет критических ошибок (только предупреждения)\n";
    exit(0);
} else {
    echo "❌ Обнаружены ошибки. Исправьте их перед использованием.\n";
    exit(1);
}

