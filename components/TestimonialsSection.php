<?php
/**
 * TestimonialsSection Component
 * 
 * Компонент для отображения секции с отзывами клиентов
 * 
 * Usage:
 * TestimonialsSection::render(
 *     'De încredere pentru clienți',
 *     'De încredere pentru familii și afaceri deopotrivă',
 *     [
 *         [
 *             'text' => 'Отзыв...',
 *             'name' => 'Имя',
 *             'location' => 'Город',
 *             'avatar' => '/path/to/avatar.jpg',
 *             'type' => 'text' // или 'video'
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'testimonials-section',
 *         'client_image' => '/assets/images/main/client.jpg'
 *     ]
 * );
 */
class TestimonialsSection {
    private static $clientImage = '';
    
    /**
     * Render testimonials section component
     * 
     * @param string $badge - Текст бейджа
     * @param string $title - Заголовок секции
     * @param array $testimonials - Массив отзывов
     * @param array|null $options - Дополнительные опции
     * @return string - HTML section
     */
    public static function render($badge = '', $title = '', $testimonials = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'testimonials-section';
        $clientImage = !empty($options['client_image']) ? esc_html($options['client_image']) : '/assets/images/main/client.jpg';
        
        // Escape text
        $escapedBadge = esc_html($badge);
        $escapedTitle = esc_html($title);
        $escapedClientImage = esc_html($clientImage);
        
        // Store clientImage for use in loop
        self::$clientImage = $escapedClientImage;
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="testimonials-wrapper">';
        $html .= '<div class="testimonials-container container">';
        
        // Header with badge, title and navigation
        $html .= '<div class="testimonials-header">';
        $html .= '<div class="testimonials-header-content">';
        if (!empty($escapedBadge)) {
            $html .= '<div class="testimonials-badge">';
            $html .= '<span>' . $escapedBadge . '</span>';
            $html .= '</div>';
        }
        if (!empty($escapedTitle)) {
            $html .= '<h2 class="testimonials-title">' . $escapedTitle . '</h2>';
        }
        $html .= '</div>';
        
        // Navigation buttons
        $html .= '<div class="testimonials-navigation">';
        $html .= '<button class="testimonials-nav-btn testimonials-nav-prev" aria-label="Previous">';
        $html .= '<svg width="13" height="16" viewBox="0 0 13 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
        $html .= '<path d="M0.8125 8L12.1875 0.5V15.5L0.8125 8Z" fill="#0E0E0E"/>';
        $html .= '</svg>';
        $html .= '</button>';
        $html .= '<button class="testimonials-nav-btn testimonials-nav-next" aria-label="Next">';
        $html .= '<svg width="13" height="16" viewBox="0 0 13 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
        $html .= '<path d="M12.1875 8L0.8125 0.5V15.5L12.1875 8Z" fill="#0E0E0E"/>';
        $html .= '</svg>';
        $html .= '</button>';
        $html .= '</div>';
        $html .= '</div>';
        
        // Carousel container
        $html .= '<div class="testimonials-carousel-wrapper">';
        $html .= '<div class="testimonials-carousel" data-client-image="' . $escapedClientImage . '">';
        
        // Generate testimonial cards
        if (!empty($testimonials) && is_array($testimonials)) {
            foreach ($testimonials as $index => $testimonial) {
                $type = !empty($testimonial['type']) ? $testimonial['type'] : 'text';
                $text = !empty($testimonial['text']) ? $testimonial['text'] : '';
                $name = !empty($testimonial['name']) ? $testimonial['name'] : '';
                $location = !empty($testimonial['location']) ? $testimonial['location'] : '';
                $avatar = !empty($testimonial['avatar']) ? $testimonial['avatar'] : '';
                $videoImage = !empty($testimonial['video_image']) ? $testimonial['video_image'] : '';
                
                $html .= '<div class="testimonial-card testimonial-card-' . esc_html($type) . '">';
                
                if ($type === 'video') {
                    // Video testimonial card - выглядит как текстовая карточка, при наведении показывает фото с плей-кнопкой
                    $html .= '<div class="testimonial-card testimonial-card-video-hover">';
                    // Фоновое изображение при наведении
                    if (!empty(self::$clientImage)) {
                        $html .= '<div class="testimonial-video-hover-image" style="background-image: url(\'' . self::$clientImage . '\');"></div>';
                    }
                    // Градиент поверх изображения
                    $html .= '<div class="testimonial-video-gradient-hover"></div>';
                    // Плей-кнопка (показывается при наведении)
                    $html .= '<button class="testimonial-video-play-hover" aria-label="Play video">';
                    $html .= '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
                    $html .= '<path d="M3 2L13 8L3 14V2Z" fill="#10100F"/>';
                    $html .= '</svg>';
                    $html .= '</button>';
                    // Контент карточки
                    $html .= '<div class="testimonial-content testimonial-video-content-wrapper">';
                    // Текст отзыва (скрывается при наведении)
                    if (!empty($text)) {
                        $html .= '<p class="testimonial-text testimonial-video-text">' . esc_html($text) . '</p>';
                    }
                    $html .= '<div class="testimonial-footer">';
                    $html .= '<div class="testimonial-divider"></div>';
                    $html .= '<div class="testimonial-author">';
                    if (!empty($avatar)) {
                        $html .= Image::render($avatar, '', ['class' => 'testimonial-avatar']);
                    }
                    $html .= '<div class="testimonial-author-info">';
                    $html .= '<h4 class="testimonial-name">' . esc_html($name) . '</h4>';
                    $html .= '<p class="testimonial-location">' . esc_html($location) . '</p>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</div>';
                } else {
                    // Text testimonial card
                    $html .= '<div class="testimonial-content">';
                    if (!empty($text)) {
                        $html .= '<p class="testimonial-text">' . esc_html($text) . '</p>';
                    }
                    $html .= '<div class="testimonial-footer">';
                    $html .= '<div class="testimonial-divider"></div>';
                    $html .= '<div class="testimonial-author">';
                    if (!empty($avatar)) {
                        $html .= Image::render($avatar, '', ['class' => 'testimonial-avatar']);
                    }
                    $html .= '<div class="testimonial-author-info">';
                    $html .= '<h4 class="testimonial-name">' . esc_html($name) . '</h4>';
                    $html .= '<p class="testimonial-location">' . esc_html($location) . '</p>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</div>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

