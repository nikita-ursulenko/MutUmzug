<?php
/**
 * Скрипт для массового обновления конфигов
 * 
 * Использование:
 * php config/bulk-update.php
 * 
 * Или отредактируйте массив $updates ниже и запустите
 */

require_once __DIR__ . '/ConfigLoader.php';
require_once __DIR__ . '/SecurityHelper.php';

echo "🔄 Массовое обновление конфигов\n\n";

// Массив обновлений: путь => данные
$updates = [
    // Пример: обновление главной страницы
    // '/' => [
    //     'meta' => [
    //         'title' => 'Новый заголовок',
    //         'description' => 'Новое описание',
    //         'keywords' => 'новые, ключевые, слова'
    //     ]
    // ],
    
    // Пример: обновление страницы einzugsgebiete
    // '/einzugsgebiete/trebur/' => [
    //     'meta' => [
    //         'title' => 'Umzugsservice Trebur – MUT Umzüge & Transport',
    //         'description' => 'Описание...',
    //         'keywords' => 'ключевые, слова'
    //     ],
    //     'images' => [
    //         '/assets/images/path/image.jpg' => 'Alt текст'
    //     ]
    // ],
];

if (empty($updates)) {
    echo "ℹ️  Нет данных для обновления.\n";
    echo "📝 Отредактируйте массив \$updates в файле bulk-update.php\n";
    exit(0);
}

$success = 0;
$failed = 0;

foreach ($updates as $path => $data) {
    echo "Обновление: {$path}\n";
    
    // Обновляем мета-теги
    if (isset($data['meta'])) {
        // Валидация
        $validatedMeta = SecurityHelper::validateMetaData($data['meta']);
        if ($validatedMeta === false) {
            echo "  ❌ Ошибка валидации meta для {$path}\n";
            $failed++;
            continue;
        }
        
        if (ConfigLoader::saveMeta($path, $validatedMeta)) {
            echo "  ✅ Meta обновлено\n";
            $success++;
        } else {
            echo "  ❌ Ошибка сохранения meta для {$path}\n";
            $failed++;
        }
    }
    
    // Обновляем изображения
    if (isset($data['images'])) {
        // Валидация
        $validatedImages = SecurityHelper::validateImagesData($data['images']);
        if ($validatedImages === false) {
            echo "  ❌ Ошибка валидации images для {$path}\n";
            $failed++;
            continue;
        }
        
        if (ConfigLoader::saveImages($path, $validatedImages)) {
            echo "  ✅ Images обновлено\n";
            $success++;
        } else {
            echo "  ❌ Ошибка сохранения images для {$path}\n";
            $failed++;
        }
    }
    
    echo "\n";
}

echo "✨ Обновление завершено!\n";
echo "   ✅ Успешно: {$success}\n";
echo "   ❌ Ошибок: {$failed}\n";

