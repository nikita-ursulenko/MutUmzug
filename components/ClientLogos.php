<?php
/**
 * ClientLogos Component
 * 
 * Компонент для отображения секции с логотипами клиентов
 * 
 * Usage:
 * ClientLogos::render(
 *     'Schließen Sie sich den 110+ zufriedenen Kunden an, die uns gewählt haben.',
 *     [
 *         '/assets/images/clients/client-01.svg',
 *         '/assets/images/clients/client-02.svg',
 *         ...
 *     ],
 *     [
 *         'section_class' => 'client-logos-section'
 *     ]
 * );
 */
class ClientLogos {
    /**
     * Render client logos section component
     * 
     * @param string $text - Текст слева (например, "Schließen Sie sich den 110+ zufriedenen Kunden an...")
     * @param array $logos - Массив путей к логотипам клиентов
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($text = '', $logos = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'client-logos-section';
        
        // Escape text
        $escapedText = esc_html($text);
        
        // Generate logos HTML
        $logosHTML = '';
        if (!empty($logos) && is_array($logos)) {
            foreach ($logos as $logo) {
                if (!empty($logo)) {
                    $escapedLogo = esc_html($logo);
                    $logosHTML .= '<div class="client-logo-item">';
                    $logosHTML .= Image::render($escapedLogo, '', ['class' => 'client-logo']);
                    $logosHTML .= '</div>';
                }
            }
        }
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="container">';
        $html .= '<div class="client-logos-wrapper">';
        $html .= '<div class="client-logos-heading">';
        $html .= '<h2 class="client-logos-text">' . $escapedText . '</h2>';
        $html .= '</div>';
        $html .= '<div class="client-logos-container">';
        $html .= '<div class="client-logos-gradient client-logos-gradient-left"></div>';
        $html .= '<div class="client-logos-list">';
        $html .= $logosHTML;
        $html .= '</div>';
        $html .= '<div class="client-logos-gradient client-logos-gradient-right"></div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

