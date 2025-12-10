<?php
/**
 * ProcessSteps Component
 * 
 * Компонент для отображения секции с шагами процесса работы
 * 
 * Usage:
 * ProcessSteps::render(
 *     'WAS WIR TUN',
 *     'Bei MUT Umzüge & Transport bieten wir Ihnen...',
 *     [
 *         [
 *             'icon' => '/assets/images/main/task.svg',
 *             'title' => 'Angebot anfragen',
 *             'description' => 'Füllen Sie in nur 90 Sekunden unser kurzes Formular aus, um ein kostenloses Angebot zu erhalten. Ganz einfach und schnell!'
 *         ],
 *         ...
 *     ],
 *     [
 *         'button_text' => 'Angebot anfordern',
 *         'button_href' => '/kontakt/'
 *     ]
 * );
 */
class ProcessSteps {
    /**
     * Render process steps section component
     * 
     * @param string $badge - Текст бейджа (например, "WAS WIR TUN")
     * @param string $description - Описание секции
     * @param array $steps - Массив шагов, каждый содержит 'icon', 'title', 'description'
     * @param array|null $options - Дополнительные опции (button_text, button_href)
     * @return string - HTML section
     */
    public static function render($badge = '', $description = '', $steps = [], $options = null) {
        // Require dependencies
        require_once __DIR__ . '/Image.php';
        
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $buttonText = !empty($options['button_text']) ? esc_html($options['button_text']) : 'Angebot anfordern';
        $buttonHref = !empty($options['button_href']) ? esc_html($options['button_href']) : '/kontakt/';
        
        // Escape text
        $escapedBadge = esc_html($badge);
        $escapedDescription = $description; // Can contain HTML
        
        // Build steps HTML
        $stepsHTML = '';
        foreach ($steps as $step) {
            $stepIcon = !empty($step['icon']) ? $step['icon'] : '';
            $stepTitle = !empty($step['title']) ? esc_html($step['title']) : '';
            $stepDescription = !empty($step['description']) ? esc_html($step['description']) : '';
            
            $stepsHTML .= '<div class="process-steps-card">';
            $stepsHTML .= '<div class="process-steps-card-inner">';
            
            if ($stepIcon) {
                $stepsHTML .= '<div class="process-steps-icon">';
                $stepsHTML .= Image::render($stepIcon, '', ['class' => 'process-steps-icon-img']);
                $stepsHTML .= '</div>';
            }
            
            $stepsHTML .= '<div class="process-steps-content">';
            
            if ($stepTitle) {
                $stepsHTML .= '<h3 class="process-steps-title">' . $stepTitle . '</h3>';
            }
            
            if ($stepDescription) {
                $stepsHTML .= '<p class="process-steps-description">' . esc_html($stepDescription) . '</p>';
            }
            
            $stepsHTML .= '</div>'; // .process-steps-content
            $stepsHTML .= '</div>'; // .process-steps-card-inner
            $stepsHTML .= '</div>'; // .process-steps-card
        }
        
        // Build CTA button HTML
        $ctaHTML = '';
        if ($buttonText) {
            $ctaHTML = '<div class="process-steps-cta">';
            $ctaHTML .= '<a href="' . $buttonHref . '" class="process-steps-button">';
            $ctaHTML .= '<span>' . $buttonText . '</span>';
            $ctaHTML .= '</a>';
            $ctaHTML .= '</div>';
        }
        
        // Build final HTML
        $html = '<section class="process-steps-section">';
        $html .= '<div class="process-steps-wrapper container">';
        $html .= '<div class="process-steps-container">';
        $html .= '<div class="process-steps-header">';
        
        if ($escapedBadge) {
            $html .= '<div class="process-steps-badge">';
            $html .= '<span>' . $escapedBadge . '</span>';
            $html .= '</div>';
        }
        
        if ($escapedDescription) {
            $html .= '<div class="process-steps-description-text">';
            $html .= '<p>' . $escapedDescription . '</p>';
            $html .= '</div>';
        }
        
        $html .= '</div>'; // .process-steps-header
        
        $html .= '<div class="process-steps-grid">';
        $html .= $stepsHTML;
        $html .= '</div>'; // .process-steps-grid
        
        if ($ctaHTML) {
            $html .= $ctaHTML;
        }
        
        $html .= '</div>'; // .process-steps-container
        $html .= '</div>'; // .process-steps-wrapper
        $html .= '</section>';
        
        return $html;
    }
}
