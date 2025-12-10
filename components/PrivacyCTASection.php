<?php
/**
 * PrivacyCTASection Component
 * 
 * CTA секция для страницы Privacy Policy
 */

// Загружаем компонент Image
if (!class_exists('Image')) {
    require_once __DIR__ . '/Image.php';
}

class PrivacyCTASection {
    /**
     * Render privacy CTA section
     * 
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Helper for URL escaping
        if (!function_exists('esc_url')) {
            function esc_url($url) {
                return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'privacy-cta-section';
        $imagePath = !empty($options['image']) ? esc_url($options['image']) : '/assets/images/privacy-policy/cta.jpg';
        $badge = !empty($options['badge']) ? esc_html($options['badge']) : 'Starten Sie Ihre Reise';
        $title = !empty($options['title']) ? esc_html($options['title']) : 'Sind Sie bereit, stressfrei umzuziehen?';
        $buttonText = !empty($options['button_text']) ? esc_html($options['button_text']) : 'Buchen Sie jetzt Ihren Umzug';
        $buttonLink = !empty($options['button_link']) ? esc_url($options['button_link']) : '/kontakt/';
        $linkText = !empty($options['link_text']) ? esc_html($options['link_text']) : 'Kostenloses Angebot erhalten';
        $linkUrl = !empty($options['link_url']) ? esc_url($options['link_url']) : '/kontakt/';
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '" style="background-image: linear-gradient(0deg, rgba(14, 14, 14, 0.7), rgba(14, 14, 14, 0.7)), url(' . esc_url($imagePath) . ');">';
        $html .= '<div class="privacy-cta-container container">';
        $html .= '<div class="privacy-cta-wrapper">';
        
        // Badge
        if (!empty($badge)) {
            $html .= '<div class="privacy-cta-badge">' . $badge . '</div>';
        }
        
        // Title
        if (!empty($title)) {
            $html .= '<h2 class="privacy-cta-title">' . $title . '</h2>';
        }
        
        // Buttons
        $html .= '<div class="privacy-cta-buttons">';
        
        // Primary button
        $html .= '<a href="' . $buttonLink . '" class="privacy-cta-button privacy-cta-button-primary">';
        $html .= '<span>' . $buttonText . '</span>';
        $html .= '</a>';
        
        // Secondary link
        $html .= '<a href="' . $linkUrl . '" class="privacy-cta-button privacy-cta-button-secondary">';
        $html .= '<span>' . $linkText . '</span>';
        $html .= '<svg width="17" height="12" viewBox="0 0 17 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="privacy-cta-arrow">';
        $html .= '<path d="M16.5303 6.53033C16.8232 6.23744 16.8232 5.76256 16.5303 5.46967L11.7574 0.696699C11.4645 0.403806 10.9896 0.403806 10.6967 0.696699C10.4038 0.989593 10.4038 1.46447 10.6967 1.75736L14.9393 6L10.6967 10.2426C10.4038 10.5355 10.4038 11.0104 10.6967 11.3033C10.9896 11.5962 11.4645 11.5962 11.7574 11.3033L16.5303 6.53033ZM0 6.75H16V5.25H0V6.75Z" fill="white"/>';
        $html .= '</svg>';
        $html .= '</a>';
        
        $html .= '</div>'; // privacy-cta-buttons
        
        $html .= '</div>'; // privacy-cta-wrapper
        $html .= '</div>'; // privacy-cta-container
        $html .= '</section>';
        
        return $html;
    }
}

