<?php

require_once __DIR__ . '/Image.php';

class AlternatingSection
{
    private static $counter = 0;
    private static $autoAlternate = true;

    /**
     * Сбрасывает счётчик для автоматического чередования позиций
     */
    public static function resetCounter()
    {
        self::$counter = 0;
    }

    /**
     * Включает/выключает автоматическое чередование позиций
     * 
     * @param bool $enabled Включить автоматическое чередование
     */
    public static function setAutoAlternate($enabled = true)
    {
        self::$autoAlternate = $enabled;
    }

    /**
     * Рендерит одну или несколько двухколоночных секций с изображением и текстом
     * Автоматически чередует позицию изображения (слева/справа) при использовании 'auto'
     * 
     * @param string|array $data Если строка - один блок, если массив - несколько блоков
     *   Для одного блока: title, text, image_path, image_position (опционально), options (опционально)
     *   Для нескольких блоков: массив массивов с ключами 'title', 'text', 'image_path', 'image_position' (опционально), 'options' (опционально)
     * @param mixed $text Текст (только если $data - строка, иначе игнорируется)
     * @param string $image_path Путь к изображению (только если $data - строка, иначе игнорируется)
     * @param string $image_position Позиция изображения: 'left', 'right', или 'auto' для автоматического чередования (только если $data - строка)
     * @param array $options Дополнительные опции (только если $data - строка)
     * @return string HTML разметка секции/секций
     */
    public static function render($data, $text = null, $image_path = null, $image_position = 'auto', $options = [])
    {
        // Если передан массив - рендерим несколько секций
        if (is_array($data) && isset($data[0]) && is_array($data[0])) {
            return self::renderMultiple($data);
        }

        // Обработка одного блока (старая логика для обратной совместимости)
        $title = $data;
        
        // Автоматическое чередование позиции
        if ($image_position === 'auto' && self::$autoAlternate) {
            $image_position = (self::$counter % 2 === 0) ? 'left' : 'right';
            self::$counter++;
        }

        return self::renderSingle($title, $text, $image_path, $image_position, $options);
    }

    /**
     * Рендерит несколько двухколоночных секций с автоматическим чередованием
     * 
     * @param array $sections Массив секций, каждая секция содержит:
     *   - 'title' => заголовок
     *   - 'text' => текст (строка или массив)
     *   - 'image_path' => путь к изображению
     *   - 'image_position' => 'left', 'right', или 'auto' (по умолчанию 'auto')
     *   - 'options' => дополнительные опции (опционально)
     * @return string HTML разметка всех секций
     */
    public static function renderMultiple($sections)
    {
        $html = '';
        self::resetCounter();
        
        foreach ($sections as $section) {
            $title = $section['title'] ?? '';
            $text = $section['text'] ?? '';
            $image_path = $section['image_path'] ?? '';
            $image_position = $section['image_position'] ?? 'auto';
            $options = $section['options'] ?? [];

            // Автоматическое чередование позиции
            if ($image_position === 'auto' && self::$autoAlternate) {
                $image_position = (self::$counter % 2 === 0) ? 'left' : 'right';
                self::$counter++;
            }

            $html .= self::renderSingle($title, $text, $image_path, $image_position, $options);
        }

        return $html;
    }

    /**
     * Рендерит одну двухколоночную секцию
     * 
     * @param string $title Заголовок секции
     * @param string|array $text Текст (строка или массив строк для нескольких параграфов)
     * @param string $image_path Путь к изображению
     * @param string $image_position Позиция изображения: 'left' или 'right'
     * @param array $options Дополнительные опции
     * @return string HTML разметка секции
     */
    private static function renderSingle($title, $text, $image_path, $image_position = 'left', $options = [])
    {
        // Значения по умолчанию
        $defaults = [
            'section_class' => 'two-column-section',
            'wrapper_class' => 'two-column-wrapper',
            'image_column_class' => 'two-column-image-column',
            'text_column_class' => 'two-column-text-column',
            'title_class' => 'two-column-title',
            'text_class' => 'two-column-text',
            'list' => null,
            'list_class' => 'two-column-list',
            'list_subtitle' => null,
            'list_subtitle_class' => 'two-column-list-subtitle'
        ];

        $options = array_merge($defaults, $options);

        // Валидация позиции изображения
        $image_position = in_array($image_position, ['left', 'right']) ? $image_position : 'left';

        // Проверка, разрешен ли HTML
        $allow_html = !empty($options['allow_html']);
        
        // Обработка текста
        $text_html = '';
        if (is_array($text)) {
            foreach ($text as $paragraph) {
                if ($allow_html) {
                    $text_html .= '<p>' . $paragraph . '</p>';
                } else {
                    $text_html .= '<p>' . htmlspecialchars($paragraph) . '</p>';
                }
            }
        } else {
            if ($allow_html) {
                $text_html = '<p>' . $text . '</p>';
            } else {
                $text_html = '<p>' . htmlspecialchars($text) . '</p>';
            }
        }

        // Обработка подзаголовка перед списком
        $list_subtitle_html = '';
        if (!empty($options['list_subtitle'])) {
            if ($allow_html) {
                $list_subtitle_html = '<p class="' . htmlspecialchars($options['list_subtitle_class']) . '">' . $options['list_subtitle'] . '</p>';
            } else {
                $list_subtitle_html = '<p class="' . htmlspecialchars($options['list_subtitle_class']) . '">' . htmlspecialchars($options['list_subtitle']) . '</p>';
            }
        }

        // Обработка списка
        $list_html = '';
        if (!empty($options['list']) && is_array($options['list'])) {
            $list_html = '<ul class="' . htmlspecialchars($options['list_class']) . '">';
            foreach ($options['list'] as $item) {
                if ($allow_html) {
                    $list_html .= '<li>' . $item . '</li>';
                } else {
                    $list_html .= '<li>' . htmlspecialchars($item) . '</li>';
                }
            }
            $list_html .= '</ul>';
        }

        // Определение порядка колонок
        $image_column = '<div class="' . htmlspecialchars($options['image_column_class']) . '">' . 
                       Image::render($image_path) . 
                       '</div>';
        
        $text_column = '<div class="' . htmlspecialchars($options['text_column_class']) . '">' .
                      '<h2 class="' . htmlspecialchars($options['title_class']) . '">' . htmlspecialchars($title) . '</h2>' .
                      '<div class="' . htmlspecialchars($options['text_class']) . '">' . $text_html . '</div>' .
                      $list_subtitle_html .
                      $list_html .
                      '</div>';

        // Порядок колонок в зависимости от позиции изображения
        $columns_html = $image_position === 'left' 
            ? $image_column . $text_column 
            : $text_column . $image_column;

        // Поддержка inline стилей для секции
        $section_style = !empty($options['section_style']) ? ' style="' . htmlspecialchars($options['section_style']) . '"' : '';

        $html = '<section class="' . htmlspecialchars($options['section_class']) . '"' . $section_style . '>';
        $html .= '<div class="container">';
        $html .= '<div class="' . htmlspecialchars($options['wrapper_class']) . '">';
        $html .= $columns_html;
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</section>';

        return $html;
    }
}

