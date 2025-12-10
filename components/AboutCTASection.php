<?php
/**
 * AboutCTASection Component
 * 
 * Компонент для отображения CTA секции на странице "О нас"
 * 
 * Usage:
 * AboutCTASection::render(
 *     'Sparen Sie Zeit – erhalten Sie Ihr Angebot in wenigen Minuten.',
 *     'Angebot anfordern',
 *     '/kontakt/',
 *     '/assets/images/cta.jpg',
 *     [
 *         'section_class' => 'about-cta-section'
 *     ]
 * );
 */

// Загружаем компонент CTAButton
if (!class_exists('CTAButton')) {
    require_once __DIR__ . '/CTAButton.php';
}

class AboutCTASection {
    /**
     * Render about CTA section component
     * 
     * @param string $title - Заголовок секции
     * @param string $buttonText - Текст кнопки
     * @param string $buttonLink - Ссылка кнопки
     * @param string $imagePath - Путь к изображению
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($title = '', $buttonText = '', $buttonLink = '/kontakt/', $imagePath = '', $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'about-cta-section';
        $backgroundColor = !empty($options['background_color']) ? esc_html($options['background_color']) : '#ffffff';
        
        // Escape text
        $escapedTitle = esc_html($title);
        $escapedButtonText = esc_html($buttonText);
        $escapedButtonLink = esc_html($buttonLink);
        $escapedImagePath = esc_html($imagePath);
        
        // Build style attribute for background color
        $styleAttr = 'style="background-color: ' . esc_html($backgroundColor) . ';"';
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '" ' . $styleAttr . '>';
        $html .= '<div class="about-cta-container container">';
        $html .= '<div class="about-cta-wrapper">';
        
        // Left side - Content
        $html .= '<div class="about-cta-content">';
        
        if (!empty($escapedTitle)) {
            $html .= '<h2 class="about-cta-title">' . $escapedTitle . '</h2>';
        }
        
        if (!empty($escapedButtonText) && !empty($escapedButtonLink)) {
            $html .= CTAButton::render($escapedButtonText, $escapedButtonLink, ['class' => 'about-cta-button']);
        }
        
        $html .= '</div>'; // about-cta-content
        
        // Right side - Image
        if (!empty($escapedImagePath)) {
            $html .= '<div class="about-cta-image-wrapper">';
            $html .= '<div class="about-cta-image" style="background-image: url(\'' . $escapedImagePath . '\');"></div>';
            $html .= '</div>'; // about-cta-image-wrapper
        }
        
        $html .= '</div>'; // about-cta-wrapper
        $html .= '</div>'; // about-cta-container
        $html .= '</section>';
        
        return $html;
    }
}

