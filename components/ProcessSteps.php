<?php
/**
 * ProcessSteps Component
 * 
 * Usage:
 * ProcessSteps::render(
 *     'Заголовок секции',
 *     'Описание секции',
 *     [
 *         [
 *             'icon' => '/assets/images/main/svg/angebot.svg',
 *             'title' => 'Заголовок шага',
 *             'description' => 'Описание шага'
 *         ],
 *         ...
 *     ],
 *     [
 *         'text' => 'Текст кнопки',
 *         'href' => '/kontakt/',
 *         'color' => 'accent'
 *     ]
 * );
 */
class ProcessSteps {
    /**
     * Render process steps section component
     * 
     * @param string $title - Section title (required)
     * @param string $description - Section description (required)
     * @param array $steps - Array of steps, each containing 'icon', 'title', 'description' (required)
     * @param array|null $cta - CTA button config: ['text' => string, 'href' => string, 'color' => string] (optional)
     * @return string - HTML section
     */
    public static function render($title, $description, $steps = [], $cta = null) {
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
        // Description can contain HTML (like <br> tags), so we output it as-is
        $escapedDescription = $description;
        
        // Build steps HTML
        $stepsHTML = '';
        foreach ($steps as $step) {
            $stepIcon = !empty($step['icon']) ? $step['icon'] : '';
            $stepTitle = !empty($step['title']) ? esc_html($step['title']) : '';
            $stepDescription = !empty($step['description']) ? esc_html($step['description']) : '';
            
            $stepsHTML .= '<div class="process-step">';
            if ($stepIcon) {
                $stepsHTML .= '<div class="process-icon">' . Image::render($stepIcon) . '</div>';
            }
            if ($stepTitle) {
                $stepsHTML .= '<h3 class="process-title">' . $stepTitle . '</h3>';
            }
            if ($stepDescription) {
                $stepsHTML .= '<p class="process-description">' . $stepDescription . '</p>';
            }
            $stepsHTML .= '</div>';
        }
        
        // Build CTA button HTML
        $ctaHTML = '';
        if ($cta && !empty($cta['text'])) {
            $ctaText = $cta['text'];
            $ctaHref = !empty($cta['href']) ? $cta['href'] : '/kontakt/';
            $ctaColor = !empty($cta['color']) ? $cta['color'] : 'accent';
            
            $ctaHTML = '<div class="process-cta">';
            $ctaHTML .= Button::render($ctaText, $ctaHref, $ctaColor);
            $ctaHTML .= '</div>';
        }
        
        // Build final HTML
        $html = '<section class="process-section">';
        $html .= '<div class="container">';
        $html .= '<h2 class="section-title">' . $escapedTitle . '</h2>';
        $html .= '<p class="section-description">' . $escapedDescription . '</p>';
        $html .= '<div class="process-steps">' . $stepsHTML . '</div>';
        if ($ctaHTML) {
            $html .= $ctaHTML;
        }
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

