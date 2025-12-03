<?php

class HeroSection
{
    /**
     * Рендерит секцию Hero с фоновым изображением и градиентным оверлеем
     * 
     * @param string $title Заголовок секции
     * @param string|array $description Описание (строка или массив строк для нескольких параграфов)
     * @param array $options Дополнительные опции:
     *   - 'background_image' => путь к фоновому изображению
     *   - 'section_class' => класс для секции (по умолчанию 'firmenumzug-hero-section')
     *   - 'overlay_class' => класс для оверлея (по умолчанию 'firmenumzug-hero-background-overlay')
     *   - 'container_class' => класс для контейнера (по умолчанию 'firmenumzug-hero-container')
     *   - 'content_wrapper_class' => класс для обёртки контента (по умолчанию 'firmenumzug-hero-content-wrapper')
     *   - 'title_class' => класс для заголовка (по умолчанию 'firmenumzug-hero-title')
     *   - 'description_block_class' => класс для блока описания (по умолчанию 'firmenumzug-hero-description-block')
     *   - 'description_class' => класс для параграфов описания (по умолчанию 'firmenumzug-hero-description')
     * @return string HTML разметка секции
     */
    public static function render($title, $description, $options = [])
    {
        // Значения по умолчанию
        $defaults = [
            'background_image' => '/assets/images/lagerhouse/auslandsumzug-2/hero.jpg',
            'section_class' => 'firmenumzug-hero-section',
            'overlay_class' => 'firmenumzug-hero-background-overlay',
            'container_class' => 'firmenumzug-hero-container',
            'content_wrapper_class' => 'firmenumzug-hero-content-wrapper',
            'title_class' => 'firmenumzug-hero-title',
            'description_block_class' => 'firmenumzug-hero-description-block',
            'description_class' => 'firmenumzug-hero-description'
        ];

        $options = array_merge($defaults, $options);

        // Обработка описания
        $description_html = '';
        if (is_array($description)) {
            foreach ($description as $desc) {
                $description_html .= '<p class="' . htmlspecialchars($options['description_class']) . '">' . htmlspecialchars($desc) . '</p>';
            }
        } else {
            $description_html = '<p class="' . htmlspecialchars($options['description_class']) . '">' . htmlspecialchars($description) . '</p>';
        }

        // Стиль для фонового изображения (если указано, добавляем inline стиль)
        $background_style = '';
        if (!empty($options['background_image'])) {
            $background_style = ' style="background-image: url(\'' . htmlspecialchars($options['background_image']) . '\');"';
        }

        $html = '<section class="' . htmlspecialchars($options['section_class']) . '"' . $background_style . '>';
        $html .= '<div class="' . htmlspecialchars($options['overlay_class']) . '"></div>';
        $html .= '<div class="' . htmlspecialchars($options['container_class']) . '">';
        $html .= '<div class="' . htmlspecialchars($options['content_wrapper_class']) . '">';
        $html .= '<h1 class="' . htmlspecialchars($options['title_class']) . '">' . htmlspecialchars($title) . '</h1>';
        $html .= '<div class="' . htmlspecialchars($options['description_block_class']) . '">';
        $html .= $description_html;
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</section>';

        return $html;
    }
}

