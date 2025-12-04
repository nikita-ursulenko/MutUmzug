<?php
/**
 * Final CTA Component
 * 
 * Usage:
 * FinalCTA::render(
 *     'Заголовок секции',
 *     [
 *         'Первый параграф текста',
 *         'Второй параграф текста'
 *     ],
 *     [
 *         'text' => 'Текст кнопки',
 *         'href' => '/kontakt/',
 *         'color' => 'primary'
 *     ],
 *     [
 *         'section_class' => 'final-cta-section',
 *         'background_color' => '#f2f5f7'
 *     ]
 * );
 */
class FinalCTA {
    /**
     * Render final CTA section component
     * 
     * @param string $title - Section title (required)
     * @param array|string $content - Content: array of paragraphs or single string (required)
     * @param array|null $button - Button config: ['text' => string, 'href' => string, 'color' => string] (optional)
     * @param array|null $options - Additional options: ['section_class' => string, 'background_color' => string, 'title_class' => string, 'content_class' => string, 'button_class' => string] (optional)
     * @return string - HTML section
     */
    public static function render($title, $content = [], $button = null, $options = null) {
        // Require dependencies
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
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'final-cta-section';
        $backgroundStyle = !empty($options['background_color']) ? ' style="background-color: ' . esc_html($options['background_color']) . ';"' : '';
        $titleClass = !empty($options['title_class']) ? esc_html($options['title_class']) : 'final-cta-title';
        $contentClass = !empty($options['content_class']) ? esc_html($options['content_class']) : 'final-cta-content';
        $buttonClass = !empty($options['button_class']) ? esc_html($options['button_class']) : 'final-cta-button';
        
        // Build content HTML
        $contentHTML = '';
        if (is_string($content)) {
            // Single string - treat as one paragraph
            $contentHTML = '<p>' . nl2br(esc_html($content)) . '</p>';
        } elseif (is_array($content)) {
            // Array of paragraphs
            foreach ($content as $paragraph) {
                if (!empty($paragraph)) {
                    $contentHTML .= '<p>' . nl2br(esc_html($paragraph)) . '</p>';
                }
            }
        }
        
        // Build button HTML
        $buttonHTML = '';
        if ($button && !empty($button['text'])) {
            $buttonText = $button['text'];
            $buttonHref = !empty($button['href']) ? $button['href'] : '/kontakt/';
            $buttonColor = !empty($button['color']) ? $button['color'] : 'primary';
            
            $buttonHTML = '<div class="' . $buttonClass . '">';
            $buttonHTML .= Button::render($buttonText, $buttonHref, $buttonColor);
            $buttonHTML .= '</div>';
        }
        
        // Build final HTML
        $html = '<section class="' . $sectionClass . '"' . $backgroundStyle . '>';
        $html .= '<div class="container">';
        $html .= '<h2 class="' . $titleClass . '">' . $escapedTitle . '</h2>';
        if ($contentHTML) {
            $html .= '<div class="' . $contentClass . '">' . $contentHTML . '</div>';
        }
        if ($buttonHTML) {
            $html .= $buttonHTML;
        }
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

