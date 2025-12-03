<?php
/**
 * Advantages Component
 * 
 * Usage:
 * Advantages::render(
 *     'Заголовок секции',
 *     'Описание секции (опционально)',
 *     [
 *         [
 *             'icon' => '/assets/images/main/svg/delivery.svg',
 *             'title' => 'Заголовок преимущества',
 *             'text' => 'Описание преимущества'
 *         ],
 *         ...
 *     ],
 *     [
 *         'text' => 'Текст кнопки',
 *         'href' => '/kontakt/',
 *         'color' => 'primary'
 *     ]
 * );
 */
class Advantages {
    /**
     * Render advantages section component
     * 
     * @param string $title - Section title (required)
     * @param string|null $description - Section description (optional)
     * @param array $advantages - Array of advantages, each containing 'icon', 'title', 'text' (required)
     * @param array|null $cta - CTA button config: ['text' => string, 'href' => string, 'color' => string] (optional)
     * @param array|null $options - Additional options: ['section_class' => string, 'background_color' => string] (optional)
     * @return string - HTML section
     */
    public static function render($title, $description = null, $advantages = [], $cta = null, $options = null) {
        // Require dependencies
        require_once __DIR__ . '/Image.php';
        require_once __DIR__ . '/Button.php';
        
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Escape title
        $escapedTitle = esc_html($title);
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'advantages-section';
        $backgroundStyle = !empty($options['background_color']) ? ' style="background-color: ' . esc_html($options['background_color']) . ';"' : '';
        
        // Build advantages HTML
        $advantagesHTML = '';
        foreach ($advantages as $advantage) {
            $advIcon = !empty($advantage['icon']) ? $advantage['icon'] : '';
            $advTitle = !empty($advantage['title']) ? esc_html($advantage['title']) : '';
            $advText = !empty($advantage['text']) ? esc_html($advantage['text']) : '';
            
            $advantagesHTML .= '<div class="process-step">';
            if ($advIcon) {
                $advantagesHTML .= '<div class="process-icon">' . Image::render($advIcon) . '</div>';
            }
            if ($advTitle) {
                $advantagesHTML .= '<h3 class="process-title">' . $advTitle . '</h3>';
            }
            if ($advText) {
                $advantagesHTML .= '<p class="process-description">' . $advText . '</p>';
            }
            $advantagesHTML .= '</div>';
        }
        
        // Build CTA button HTML
        $ctaHTML = '';
        if ($cta && !empty($cta['text'])) {
            $ctaText = $cta['text'];
            $ctaHref = !empty($cta['href']) ? $cta['href'] : '/kontakt/';
            $ctaColor = !empty($cta['color']) ? $cta['color'] : 'primary';
            
            $ctaHTML = '<div class="process-cta">';
            $ctaHTML .= Button::render($ctaText, $ctaHref, $ctaColor);
            $ctaHTML .= '</div>';
        }
        
        // Build final HTML
        $html = '<section class="' . $sectionClass . '"' . $backgroundStyle . '>';
        $html .= '<div class="container">';
        $html .= '<h2 class="advantages-title">' . $escapedTitle . '</h2>';
        if ($description) {
            $html .= '<p class="advantages-description">' . $description . '</p>';
        }
        $html .= '<div class="process-steps">' . $advantagesHTML . '</div>';
        if ($ctaHTML) {
            $html .= $ctaHTML;
        }
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

