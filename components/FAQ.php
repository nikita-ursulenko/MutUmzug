<?php
/**
 * FAQ Component
 * 
 * Usage:
 * FAQ::render(
 *     'Заголовок секции',
 *     'Описание секции (опционально)',
 *     [
 *         [
 *             'question' => 'Текст вопроса',
 *             'answer' => 'Текст ответа (может содержать HTML)',
 *             'open' => true // Опционально, открыт ли вопрос по умолчанию
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'faq-section',
 *         'background_color' => '#f5f5f5'
 *     ]
 * );
 */
class FAQ {
    /**
     * Render FAQ section component
     * 
     * @param string|null $title - Section title (optional)
     * @param string|null $description - Section description (optional)
     * @param array $items - Array of FAQ items, each containing 'question', 'answer', 'open' (optional)
     * @param array|null $options - Additional options: ['section_class' => string, 'background_color' => string, 'show_title' => bool, 'show_description' => bool, 'container_class' => string] (optional)
     * @return string - HTML section
     */
    public static function render($title = null, $description = null, $items = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'faq-section';
        $backgroundStyle = !empty($options['background_color']) ? ' style="background-color: ' . esc_html($options['background_color']) . ';"' : '';
        $showTitle = !isset($options['show_title']) || $options['show_title'] !== false;
        $showDescription = !isset($options['show_description']) || $options['show_description'] !== false;
        $containerClass = !empty($options['container_class']) ? esc_html($options['container_class']) : 'container';
        $listClass = !empty($options['list_class']) ? esc_html($options['list_class']) : 'faq-list';
        
        // Escape title and description
        $escapedTitle = $title ? esc_html($title) : '';
        $escapedDescription = $description ? $description : ''; // Description can contain HTML
        
        // Build FAQ items HTML
        $itemsHTML = '';
        foreach ($items as $item) {
            $question = !empty($item['question']) ? esc_html($item['question']) : '';
            $answer = !empty($item['answer']) ? $item['answer'] : ''; // Can contain HTML
            $isOpen = !empty($item['open']) ? ' open' : '';
            
            if (!$question || !$answer) {
                continue; // Skip incomplete items
            }
            
            $itemsHTML .= '<details class="faq-item"' . $isOpen . '>';
            $itemsHTML .= '<summary class="faq-question">' . $question . '<span class="faq-indicator"></span></summary>';
            $itemsHTML .= '<div class="faq-answer">';
            $itemsHTML .= '<p>' . $answer . '</p>';
            $itemsHTML .= '</div>';
            $itemsHTML .= '</details>';
        }
        
        // Build final HTML
        $html = '<section class="' . $sectionClass . '"' . $backgroundStyle . '>';
        $html .= '<div class="' . $containerClass . '">';
        
        if ($showTitle && $escapedTitle) {
            $html .= '<h2 class="section-title">' . $escapedTitle . '</h2>';
        }
        if ($showDescription && $escapedDescription) {
            $html .= '<p class="section-description">' . $escapedDescription . '</p>';
        }
        
        $html .= '<div class="' . $listClass . '">' . $itemsHTML . '</div>';
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

