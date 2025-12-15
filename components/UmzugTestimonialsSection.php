<?php
/**
 * UmzugTestimonialsSection Component
 * 
 * Компонент для отображения секции с отзывами клиентов для страниц Umzug
 * 
 * Usage:
 * UmzugTestimonialsSection::render(
 *     [
 *         [
 *             'avatar' => '/assets/images/lagerhouse/umzug/reviews_person.jpg',
 *             'name' => 'Maxin Will',
 *             'role' => 'Product Manager',
 *             'text' => 'Lorem ipsum dolor sit amet...'
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'umzug-testimonials-section',
 *         'badge' => 'BEWERTUNGEN',
 *         'title' => 'Erfolgsgeschichten unserer Kunden'
 *     ]
 * );
 */
class UmzugTestimonialsSection {
    /**
     * Render umzug testimonials section component
     * 
     * @param array $testimonials - Массив отзывов
     * @param array|null $options - Дополнительные опции
     * @return string - HTML section
     */
    public static function render($testimonials = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'umzug-testimonials-section';
        $badge = !empty($options['badge']) ? esc_html($options['badge']) : 'BEWERTUNGEN';
        $title = !empty($options['title']) ? esc_html($options['title']) : 'Erfolgsgeschichten unserer Kunden';
        
        // Escape text
        $escapedBadge = esc_html($badge);
        $escapedTitle = esc_html($title);
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="umzug-testimonials-container container">';
        
        // Header
        $html .= '<div class="umzug-testimonials-header">';
        $html .= '<div class="umzug-testimonials-badge">';
        $html .= '<span>' . $escapedBadge . '</span>';
        $html .= '</div>';
        $html .= '<h2 class="umzug-testimonials-title">' . $escapedTitle . '</h2>';
        $html .= '</div>';
        
        // Carousel wrapper
        $html .= '<div class="umzug-testimonials-carousel-wrapper">';
        $html .= '<div class="umzug-testimonials-carousel">';
        
        // Generate testimonial cards
        if (!empty($testimonials) && is_array($testimonials)) {
            foreach ($testimonials as $index => $testimonial) {
                $avatar = !empty($testimonial['avatar']) ? $testimonial['avatar'] : '/assets/images/lagerhouse/umzug/reviews_person.jpg';
                $name = !empty($testimonial['name']) ? $testimonial['name'] : '';
                $role = !empty($testimonial['role']) ? $testimonial['role'] : '';
                $text = !empty($testimonial['text']) ? $testimonial['text'] : '';
                
                $html .= '<div class="umzug-testimonial-card">';
                $html .= '<div class="umzug-testimonial-user">';
                $html .= '<div class="umzug-testimonial-profile">';
                $html .= Image::render($avatar, $name . ' - ' . $role, ['class' => 'umzug-testimonial-avatar']);
                $html .= '<div class="umzug-testimonial-info">';
                $html .= '<div class="umzug-testimonial-name">' . esc_html($name) . '</div>';
                $html .= '<div class="umzug-testimonial-role">' . esc_html($role) . '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '<div class="umzug-testimonial-quote-icon">';
                $html .= Image::render('/assets/images/lagerhouse/umzug/review_icon.svg', 'Quote Icon', ['class' => 'umzug-quote-icon-svg']);
                $html .= '</div>';
                $html .= '</div>';
                $html .= '<div class="umzug-testimonial-text">';
                $html .= esc_html($text);
                $html .= '</div>';
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
        $html .= '</div>';
        
        // Pagination
        $testimonialsCount = !empty($testimonials) && is_array($testimonials) ? count($testimonials) : 3;
        $html .= '<div class="umzug-testimonials-pagination">';
        for ($i = 0; $i < $testimonialsCount; $i++) {
            $activeClass = $i === 0 ? ' umzug-pagination-dot-active' : '';
            $html .= '<button class="umzug-pagination-dot' . $activeClass . '" data-index="' . $i . '"></button>';
        }
        $html .= '</div>';
        
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}
