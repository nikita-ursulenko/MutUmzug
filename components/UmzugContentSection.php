<?php
/**
 * UmzugContentSection Component
 * 
 * Компонент для отображения контентной секции на странице Umzug
 * 
 * Usage:
 * UmzugContentSection::render(
 *     [
 *         'overview' => [
 *             'title' => 'Prezentare generală',
 *             'paragraphs' => ['...', '...']
 *         ],
 *         'why_choose' => [
 *             'title' => 'De ce să ne alegeți pe noi',
 *             'intro' => '...',
 *             'features' => [
 *                 ['title' => '...', 'text' => '...'],
 *                 ...
 *             ]
 *         ],
 *         'how_it_works' => [
 *             'title' => 'Cum funcționează',
 *             'intro' => '...',
 *             'steps' => [
 *                 ['number' => '01', 'title' => '...'],
 *                 ...
 *             ]
 *         ]
 *     ]
 * );
 */

class UmzugContentSection {
    /**
     * Render Umzug Content Section component
     * 
     * @param array $content - Массив с контентом секций
     * @param array $options - Дополнительные опции
     * @return string - HTML разметка
     */
    public static function render($content, $options = []) {
        // Helper functions for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_attr')) {
            function esc_attr($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Default options
        $sectionClass = isset($options['section_class']) ? $options['section_class'] : 'umzug-content-section';
        
        // Escape data
        $escapedSectionClass = esc_attr($sectionClass);
        
        // Start HTML
        $html = '<section class="' . $escapedSectionClass . '">';
        $html .= '<div class="umzug-content-container container">';
        
        // Overview Section
        if (!empty($content['overview'])) {
            $overview = $content['overview'];
            $html .= '<div class="umzug-content-block">';
            $html .= '<div class="umzug-content-header">';
            $html .= '<h2 class="umzug-content-title">' . esc_html($overview['title'] ?? '') . '</h2>';
            
            if (!empty($overview['paragraphs'])) {
                foreach ($overview['paragraphs'] as $paragraph) {
                    $html .= '<div class="umzug-content-text">';
                    $html .= '<p>' . esc_html($paragraph) . '</p>';
                    $html .= '</div>';
                }
            }
            
            $html .= '</div>'; // End umzug-content-header
            $html .= '</div>'; // End umzug-content-block
        }
        
        // Why Choose Section
        if (!empty($content['why_choose'])) {
            $whyChoose = $content['why_choose'];
            $html .= '<div class="umzug-content-block">';
            $html .= '<div class="umzug-content-header">';
            $html .= '<h3 class="umzug-content-title">' . esc_html($whyChoose['title'] ?? '') . '</h3>';
            
            if (!empty($whyChoose['intro'])) {
                $html .= '<div class="umzug-content-text">';
                $html .= '<p>' . esc_html($whyChoose['intro']) . '</p>';
                $html .= '</div>';
            }
            
            if (!empty($whyChoose['features'])) {
                $html .= '<ul class="umzug-features-list">';
                foreach ($whyChoose['features'] as $feature) {
                    $html .= '<li class="umzug-feature-item">';
                    $html .= '<strong>' . esc_html($feature['title'] ?? '') . '</strong> ';
                    $html .= esc_html($feature['text'] ?? '');
                    $html .= '</li>';
                }
                $html .= '</ul>';
            }
            
            $html .= '</div>'; // End umzug-content-header
            $html .= '</div>'; // End umzug-content-block
        }
        
        // How It Works Section
        if (!empty($content['how_it_works'])) {
            $howItWorks = $content['how_it_works'];
            $html .= '<div class="umzug-content-block">';
            $html .= '<div class="umzug-content-header">';
            $html .= '<h4 class="umzug-content-title">' . esc_html($howItWorks['title'] ?? '') . '</h4>';
            
            if (!empty($howItWorks['intro'])) {
                $html .= '<div class="umzug-content-text">';
                $html .= '<p>' . esc_html($howItWorks['intro']) . '</p>';
                $html .= '</div>';
            }
            
            if (!empty($howItWorks['steps'])) {
                $html .= '<div class="umzug-steps-grid">';
                foreach ($howItWorks['steps'] as $step) {
                    $html .= '<div class="umzug-step-card">';
                    $html .= '<div class="umzug-step-number">';
                    $html .= '<span>' . esc_html($step['number'] ?? '') . '</span>';
                    $html .= '</div>';
                    $html .= '<h5 class="umzug-step-title">' . esc_html($step['title'] ?? '') . '</h5>';
                    $html .= '</div>';
                }
                $html .= '</div>';
            }
            
            $html .= '</div>'; // End umzug-content-header
            $html .= '</div>'; // End umzug-content-block
        }
        
        $html .= '</div>'; // End umzug-content-container
        $html .= '</section>';
        
        return $html;
    }
}

