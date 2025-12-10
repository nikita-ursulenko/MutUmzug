<?php
/**
 * Image Component
 * 
 * Компонент для удобного использования изображений с автоматической подстановкой alt-текстов
 * 
 * Usage:
 * Image::render('/assets/images/photo.jpg');
 * Image::render('/assets/images/photo.jpg', 'Переопределенный alt');
 * Image::render('/assets/images/photo.jpg', null, ['class' => 'my-class', 'width' => '200']);
 */
class Image {
    /**
     * Глобальный массив с alt-текстами для текущей страницы
     * Загружается автоматически через head.php
     */
    private static $pageImages = [];

    /**
     * Установить конфигурацию изображений для текущей страницы
     * Вызывается автоматически из head.php
     * 
     * @param array $images Массив с alt-текстами
     */
    public static function setPageImages($images) {
        self::$pageImages = $images;
    }

    /**
     * Получить alt-текст для изображения
     * 
     * @param string $src Путь к изображению
     * @param string|null $overrideAlt Переопределенный alt (если задан)
     * @return string Alt-текст
     */
    private static function getAlt($src, $overrideAlt = null) {
        // Если переопределен alt, используем его
        if ($overrideAlt !== null) {
            return $overrideAlt;
        }

        // Ищем в конфигурации текущей страницы
        if (isset(self::$pageImages[$src])) {
            return self::$pageImages[$src];
        }

        // Если не найдено, возвращаем пустую строку
        return '';
    }

    /**
     * Render image component
     * 
     * @param string $src - Путь к изображению (required)
     * @param string|null $alt - Alt текст (optional, если не задан - берется из конфигурации)
     * @param array $attributes - Дополнительные HTML атрибуты (optional)
     * @return string - HTML img tag
     */
    public static function render($src, $alt = null, $attributes = []) {
        // Валидация src
        if (empty($src)) {
            return '';
        }

        // Получаем alt-текст
        $altText = self::getAlt($src, $alt);

        // Экранирование для безопасности
        $escapedSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
        $escapedAlt = htmlspecialchars($altText, ENT_QUOTES, 'UTF-8');

        // Если loading не указан явно, добавляем lazy loading (кроме критических изображений)
        $isCritical = !empty($attributes['loading']) && $attributes['loading'] === 'eager';
        if (!isset($attributes['loading']) && !$isCritical) {
            $attributes['loading'] = 'lazy';
        }
        
        // Добавляем decoding="async" для асинхронной декодировки
        if (!isset($attributes['decoding'])) {
            $attributes['decoding'] = 'async';
        }

        // Собираем дополнительные атрибуты
        $attrs = '';
        if (!empty($attributes)) {
            foreach ($attributes as $key => $value) {
                $escapedKey = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
                $escapedValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                $attrs .= ' ' . $escapedKey . '="' . $escapedValue . '"';
            }
        }

        // Генерируем HTML
        return '<img src="' . $escapedSrc . '" alt="' . $escapedAlt . '"' . $attrs . '>';
    }
}

