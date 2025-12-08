<?php
/**
 * Утилита для миграции данных из старой структуры в новую
 * 
 * Использование: php config/migrate.php
 */

require_once __DIR__ . '/ConfigLoader.php';

echo "🔄 Миграция конфигов из старой структуры в новую...\n\n";

// Загружаем старые данные
$legacyMeta = require __DIR__ . '/meta.php';
$legacyImages = require __DIR__ . '/images.php';

$metaCount = 0;
$imagesCount = 0;

// Мигрируем мета-теги
foreach ($legacyMeta as $path => $data) {
    // Проверяем, не существует ли уже файл
    $normalizedPath = ConfigLoader::normalizePath($path);
    $jsonPath = __DIR__ . '/pages' . $normalizedPath . 'meta.json';
    
    if (file_exists($jsonPath)) {
        echo "⏭️  Пропускаем (уже существует): {$path}\n";
        continue;
    }
    
    if (ConfigLoader::saveMeta($path, $data)) {
        echo "✅ Мигрировано meta: {$path}\n";
        $metaCount++;
    } else {
        echo "❌ Ошибка при миграции meta: {$path}\n";
    }
}

// Мигрируем изображения
foreach ($legacyImages as $path => $data) {
    // Пропускаем общие изображения (*)
    if ($path === '*') {
        continue;
    }
    
    $normalizedPath = ConfigLoader::normalizePath($path);
    
    // Проверяем, не существует ли уже файл
    $jsonPath = __DIR__ . '/pages' . $normalizedPath . 'images.json';
    if (file_exists($jsonPath)) {
        echo "⏭️  Пропускаем (уже существует): {$path}\n";
        continue;
    }
    
    if (ConfigLoader::saveImages($path, $data)) {
        echo "✅ Мигрировано images: {$path}\n";
        $imagesCount++;
    } else {
        echo "❌ Ошибка при миграции images: {$path}\n";
    }
}

echo "\n✨ Миграция завершена!\n";
echo "   - Мета-тегов: {$metaCount}\n";
echo "   - Изображений: {$imagesCount}\n";
echo "\n💡 Старые файлы (meta.php, images.php) можно оставить для обратной совместимости.\n";

