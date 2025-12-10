<?php
/**
 * ServiceHeroSection Component
 * 
 * Компонент для отображения hero секции с услугами на странице "Lagerhaus"
 * 
 * Usage:
 * ServiceHeroSection::render(
 *     'Заголовок',
 *     'Описание',
 *     '/path/to/hero-image.jpg',
 *     [
 *         ['image' => '/path/to/image.jpg', 'title' => 'Заголовок', 'description' => 'Описание', 'button_text' => 'Текст кнопки', 'button_link' => '/link/'],
 *         ...
 *     ]
 * );
 */

// Загружаем необходимые компоненты
if (!class_exists('Image')) {
    require_once __DIR__ . '/Image.php';
}
if (!class_exists('CTAButton')) {
    require_once __DIR__ . '/CTAButton.php';
}

class ServiceHeroSection {
    /**
     * Render Service Hero Section component
     * 
     * @param string $title - Основной заголовок
     * @param string $description - Описание
     * @param string $heroImage - Путь к фоновому изображению hero
     * @param array $serviceCards - Массив карточек услуг
     * @param array $options - Дополнительные опции
     * @return string - HTML разметка
     */
    public static function render($title, $description, $heroImage, $serviceCards, $options = []) {
        // Helper functions for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_url')) {
            function esc_url($url) {
                return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_attr')) {
            function esc_attr($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Default options
        $sectionClass = isset($options['section_class']) ? $options['section_class'] : 'service-hero-section';
        
        // Escape data
        $escapedTitle = esc_html($title);
        $escapedDescription = esc_html($description);
        $escapedHeroImage = esc_url($heroImage);
        $escapedSectionClass = esc_attr($sectionClass);
        
        // Start HTML
        $html = '<section class="' . $escapedSectionClass . '">';
        $html .= '<div class="service-hero-container container">';
        
        // Header section
        $html .= '<div class="service-hero-header">';
        $html .= '<h1 class="service-hero-title">' . $escapedTitle . '</h1>';
        $html .= '<p class="service-hero-description">' . $escapedDescription . '</p>';
        $html .= '</div>'; // End service-hero-header
        
        // Service cards grid
        $html .= '<div class="service-hero-cards-grid">';
        foreach ($serviceCards as $card) {
            $cardImage = isset($card['image']) ? esc_url($card['image']) : '';
            $cardImageAlt = isset($card['image_alt']) ? esc_attr($card['image_alt']) : esc_attr($card['title'] ?? '');
            $cardTitle = isset($card['title']) ? esc_html($card['title']) : '';
            $cardDescription = isset($card['description']) ? esc_html($card['description']) : '';
            $cardButtonText = isset($card['button_text']) ? esc_html($card['button_text']) : 'Angebot anfordern';
            $cardButtonLink = isset($card['button_link']) ? esc_url($card['button_link']) : '/kontakt/';
            // Опциональное выравнивание заголовка карточки
            $cardTitleAlign = isset($card['title_align']) ? esc_attr($card['title_align']) : 'flex-start';
            
            $html .= '<div class="service-hero-card">';
            
            // Card image
            $html .= '<div class="service-hero-card-image">';
            $html .= Image::render($cardImage, $cardImageAlt, ['class' => 'service-hero-card-img']);
            $html .= '</div>'; // End service-hero-card-image
            
            // Card content
            $html .= '<div class="service-hero-card-content">';
            $titleStyle = $cardTitleAlign ? 'style="align-items:' . $cardTitleAlign . ';"' : '';
            $html .= '<h3 class="service-hero-card-title" ' . $titleStyle . '>' . $cardTitle . '</h3>';
            // Описание выводим только если оно не пустое
            if (!empty($cardDescription)) {
                $html .= '<p class="service-hero-card-description">' . $cardDescription . '</p>';
            }
            $html .= '<div class="service-hero-card-button">';
            $html .= CTAButton::render($cardButtonText, $cardButtonLink, ['class' => 'service-hero-cta-button']);
            $html .= '</div>'; // End service-hero-card-button
            $html .= '</div>'; // End service-hero-card-content
            
            $html .= '</div>'; // End service-hero-card
        }
        $html .= '</div>'; // End service-hero-cards-grid
        
        $html .= '</div>'; // End service-hero-container
        $html .= '</section>';
        
        return $html;
    }
}

