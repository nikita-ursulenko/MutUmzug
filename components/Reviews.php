<?php
/**
 * Reviews Component
 * 
 * Usage:
 * Reviews::render(
 *     'Заголовок секции',
 *     'Описание секции (опционально)',
 *     [
 *         [
 *             'text' => 'Текст отзыва',
 *             'author' => 'Имя автора'
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'reviews-section',
 *         'background_color' => '#f2f5f7',
 *         'show_title' => true,
 *         'show_description' => true
 *     ]
 * );
 */
class Reviews {
    /**
     * Render reviews section component
     * 
     * @param string|null $title - Section title (optional)
     * @param string|null $description - Section description (optional)
     * @param array $reviews - Array of reviews, each containing 'text', 'author' (required)
     * @param array|null $options - Additional options: ['section_class' => string, 'background_color' => string, 'show_title' => bool, 'show_description' => bool, 'container_class' => string] (optional)
     * @return string - HTML section
     */
    public static function render($title = null, $description = null, $reviews = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'reviews-section';
        $backgroundStyle = !empty($options['background_color']) ? ' style="background-color: ' . esc_html($options['background_color']) . ';"' : '';
        $showTitle = !isset($options['show_title']) || $options['show_title'] !== false;
        $showDescription = !isset($options['show_description']) || $options['show_description'] !== false;
        $containerClass = !empty($options['container_class']) ? esc_html($options['container_class']) : 'container';
        $gridClass = !empty($options['grid_class']) ? esc_html($options['grid_class']) : 'reviews-grid';
        $gridStyle = !empty($options['grid_style']) ? ' style="' . esc_html($options['grid_style']) . '"' : '';
        
        // Escape title and description
        $escapedTitle = $title ? esc_html($title) : '';
        $escapedDescription = $description ? $description : ''; // Description can contain HTML
        
        // Build reviews HTML
        $reviewsHTML = '';
        foreach ($reviews as $review) {
            $reviewText = !empty($review['text']) ? $review['text'] : ''; // Can contain HTML
            $reviewAuthor = !empty($review['author']) ? esc_html($review['author']) : '';
            $cardStyle = !empty($review['card_style']) ? ' style="' . esc_html($review['card_style']) . '"' : '';
            
            $reviewsHTML .= '<div class="review-card"' . $cardStyle . '>';
            if ($reviewText) {
                $reviewsHTML .= '<p class="review-text">' . $reviewText . '</p>';
            }
            if ($reviewAuthor) {
                $reviewsHTML .= '<h4 class="review-author">' . $reviewAuthor . '</h4>';
            }
            $reviewsHTML .= '</div>';
        }
        
        // Build final HTML
        $html = '';
        
        // Check if we should wrap in section or just use container
        $useSection = !empty($options['use_section']) ? $options['use_section'] : true;
        
        if ($useSection) {
            $html .= '<section class="' . $sectionClass . '"' . $backgroundStyle . '>';
        }
        
        $html .= '<div class="' . $containerClass . '"' . ($backgroundStyle && !$useSection ? $backgroundStyle : '') . '>';
        
        if ($showTitle && $escapedTitle) {
            $html .= '<h2 class="section-title">' . $escapedTitle . '</h2>';
        }
        if ($showDescription && $escapedDescription) {
            $html .= '<p class="section-description">' . $escapedDescription . '</p>';
        }
        
        $html .= '<div class="' . $gridClass . '"' . $gridStyle . '">' . $reviewsHTML . '</div>';
        $html .= '</div>';
        
        if ($useSection) {
            $html .= '</section>';
        }
        
        return $html;
    }
}

