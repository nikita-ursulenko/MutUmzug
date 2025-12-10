<?php
/**
 * PrivacyHeroSection Component
 * 
 * Hero секция для страницы Privacy Policy
 */

// Загружаем компонент Image
if (!class_exists('Image')) {
    require_once __DIR__ . '/Image.php';
}

class PrivacyHeroSection {
    /**
     * Render privacy hero section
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
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'privacy-hero-section';
        $title = !empty($options['title']) ? esc_html($options['title']) : 'Datenschutzerklärung';
        $lastUpdate = !empty($options['last_update']) ? esc_html($options['last_update']) : date('d.m.Y');
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="privacy-hero-container container">';
        $html .= '<div class="privacy-hero-wrapper">';
        
        // Decorative elements
        $html .= '<div class="privacy-hero-decoration privacy-hero-decoration-left"></div>';
        $html .= '<div class="privacy-hero-decoration privacy-hero-decoration-right"></div>';
        
        // Content
        $html .= '<div class="privacy-hero-content">';
        $html .= '<h1 class="privacy-hero-title">' . $title . '</h1>';
        $html .= '<p class="privacy-hero-subtitle">Letzte Aktualisierung: ' . $lastUpdate . '</p>';
        $html .= '</div>'; // privacy-hero-content
        
        $html .= '</div>'; // privacy-hero-wrapper
        $html .= '</div>'; // privacy-hero-container
        $html .= '</section>';
        
        return $html;
    }
}

