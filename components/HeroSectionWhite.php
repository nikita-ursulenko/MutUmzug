<?php

class HeroSectionWhite
{
    /**
     * Рендерит белую hero секцию с заголовком, описанием, рейтингами и кнопками
     * 
     * @param string $title Заголовок секции
     * @param string|array $description Описание (строка или массив строк для нескольких параграфов)
     * @param array $options Дополнительные опции:
     *   - 'background_image' => путь к фоновому изображению (опционально)
     *   - 'section_class' => класс для секции (по умолчанию 'europa-umzug-hero-section')
     *   - 'container_class' => класс для контейнера (по умолчанию 'europa-umzug-hero-container')
     *   - 'content_class' => класс для контента (по умолчанию 'europa-umzug-hero-content')
     *   - 'text_column_class' => класс для колонки текста (по умолчанию 'europa-umzug-hero-text-column')
     *   - 'title_class' => класс для заголовка (по умолчанию 'europa-umzug-hero-title')
     *   - 'description_class' => класс для описания (по умолчанию 'europa-umzug-hero-description')
     *   - 'ratings' => массив путей к изображениям рейтингов (опционально)
     *   - 'ratings_class' => класс для контейнера рейтингов (по умолчанию 'europa-umzug-hero-ratings')
     *   - 'rating_class' => класс для отдельного рейтинга (по умолчанию 'europa-umzug-hero-rating')
     *   - 'buttons' => массив кнопок в формате ['text' => 'Текст', 'href' => '/link/', 'color' => 'primary'] (опционально)
     *   - 'buttons_class' => класс для контейнера кнопок (по умолчанию 'europa-umzug-hero-buttons')
     * @return string HTML разметка секции
     */
    public static function render($title, $description, $options = [])
    {
        // Значения по умолчанию
        $defaults = [
            'background_image' => '',
            'section_class' => 'europa-umzug-hero-section',
            'container_class' => 'europa-umzug-hero-container',
            'content_class' => 'europa-umzug-hero-content',
            'text_column_class' => 'europa-umzug-hero-text-column',
            'title_class' => 'europa-umzug-hero-title',
            'description_class' => 'europa-umzug-hero-description',
            'ratings' => [],
            'ratings_class' => 'europa-umzug-hero-ratings',
            'rating_class' => 'europa-umzug-hero-rating',
            'buttons' => [],
            'buttons_class' => 'europa-umzug-hero-buttons'
        ];

        $options = array_merge($defaults, $options);

        // Обработка описания
        $allow_html = isset($options['allow_html']) && $options['allow_html'] === true;
        $raw_html = isset($options['raw_html']) && $options['raw_html'] === true;
        $description_html = '';
        
        if ($raw_html) {
            // Если raw_html = true, используем описание как есть, без дополнительной обертки
            $description_html = $description;
        } else {
            if (is_array($description)) {
                foreach ($description as $desc) {
                    $description_html .= '<div class="' . htmlspecialchars($options['description_class']) . '">';
                    if ($allow_html) {
                        $description_html .= '<p>' . $desc . '</p>';
                    } else {
                        $description_html .= '<p>' . htmlspecialchars($desc) . '</p>';
                    }
                    $description_html .= '</div>';
                }
            } else {
                $description_html = '<div class="' . htmlspecialchars($options['description_class']) . '">';
                if ($allow_html) {
                    $description_html .= '<p>' . $description . '</p>';
                } else {
                    $description_html .= '<p>' . htmlspecialchars($description) . '</p>';
                }
                $description_html .= '</div>';
            }
        }

        // Обработка рейтингов
        $ratings_html = '';
        if (!empty($options['ratings']) && is_array($options['ratings'])) {
            $ratings_html .= '<div class="' . htmlspecialchars($options['ratings_class']) . '">';
            foreach ($options['ratings'] as $rating_path) {
                $ratings_html .= '<div class="' . htmlspecialchars($options['rating_class']) . '">';
                $ratings_html .= Image::render($rating_path);
                $ratings_html .= '</div>';
            }
            $ratings_html .= '</div>';
        }

        // Обработка кнопок
        $buttons_html = '';
        if (!empty($options['buttons']) && is_array($options['buttons'])) {
            $buttons_html .= '<div class="' . htmlspecialchars($options['buttons_class']) . '">';
            foreach ($options['buttons'] as $button) {
                $button_text = isset($button['text']) ? $button['text'] : '';
                $button_href = isset($button['href']) ? $button['href'] : null;
                $button_color = isset($button['color']) ? $button['color'] : 'primary';
                if (!empty($button_text)) {
                    $buttons_html .= Button::render($button_text, $button_href, $button_color);
                }
            }
            $buttons_html .= '</div>';
        }

        // Стиль для фонового изображения (если указано)
        $background_style = '';
        if (!empty($options['background_image'])) {
            $background_style = ' style="background-image: url(\'' . htmlspecialchars($options['background_image']) . '\');"';
        }

        $html = '<section class="' . htmlspecialchars($options['section_class']) . '"' . $background_style . '>';
        $html .= '<div class="' . htmlspecialchars($options['container_class']) . '">';
        $html .= '<div class="' . htmlspecialchars($options['content_class']) . '">';
        $html .= '<div class="' . htmlspecialchars($options['text_column_class']) . '">';
        $html .= '<h1 class="' . htmlspecialchars($options['title_class']) . '">' . htmlspecialchars($title) . '</h1>';
        $html .= $description_html;
        $html .= $ratings_html;
        $html .= $buttons_html;
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</section>';

        return $html;
    }
}

