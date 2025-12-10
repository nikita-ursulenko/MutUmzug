<?php
/**
 * AboutStatsSection Component
 * 
 * Компонент для отображения секции статистики "О нас"
 * 
 * Usage:
 * AboutStatsSection::render(
 *     'Über uns',
 *     'Описание...',
 *     [
 *         [
 *             'label' => 'Mutări finalizate',
 *             'value' => '1,500+',
 *             'description' => 'Описание...',
 *             'image' => '/assets/images/main/bus-box.png',
 *             'type' => 'blue'
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'about-stats-section'
 *     ]
 * );
 */
class AboutStatsSection {
    /**
     * Render about stats section component
     * 
     * @param string $badge - Текст бейджа
     * @param string $description - Описание секции
     * @param array $stats - Массив статистики
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($badge = '', $description = '', $stats = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'about-stats-section';
        
        // Escape text
        $escapedBadge = esc_html($badge);
        $escapedDescription = esc_html($description);
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="about-stats-wrapper container">';
        $html .= '<div class="about-stats-container">';
        
        // Header
        $html .= '<div class="about-stats-header container">';
        
        // Badge
        if (!empty($escapedBadge)) {
            $html .= '<div class="about-stats-badge">';
            $html .= '<span>' . $escapedBadge . '</span>';
            $html .= '</div>';
        }
        
        // Description
        if (!empty($escapedDescription)) {
            $html .= '<div class="about-stats-description">';
            $html .= '<p>' . $escapedDescription . '</p>';
            $html .= '</div>';
        }
        
        $html .= '</div>';
        
        // Stats Grid
        if (!empty($stats)) {
            $html .= '<div class="about-stats-grid">';
            
            // Left column (first row items)
            $html .= '<div class="about-stats-column about-stats-column-left">';
            
            // First row - Blue card (large)
            $html .= '<div class="about-stats-row">';
            if (!empty($stats[0])) {
                $stat = $stats[0];
                $html .= '<div class="about-stat-card-wrapper">';
                $html .= '<div class="about-stat-card about-stat-card-blue about-stat-card-large">';
                $html .= '<div class="about-stat-content">';
                $html .= '<div class="about-stat-text-wrapper">';
                $html .= '<div class="about-stat-label">' . esc_html($stat['label']) . '</div>';
                $html .= '<div class="about-stat-value-wrapper">';
                $html .= '<div class="about-stat-value">' . esc_html($stat['value']) . '</div>';
                $html .= '<div class="about-stat-description">' . esc_html($stat['description']) . '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
                if (!empty($stat['image'])) {
                    $html .= '<div class="about-stat-image-wrapper">';
                    $html .= Image::render($stat['image'], '', ['class' => 'about-stat-image']);
                    $html .= '</div>';
                }
                $html .= '</div>';
                $html .= '</div>';
            }
            $html .= '</div>';
            
            // Second row - White card with image
            $html .= '<div class="about-stats-row">';
            if (!empty($stats[1])) {
                $stat = $stats[1];
                $html .= '<div class="about-stat-card-wrapper-white">';
                if (!empty($stat['image'])) {
                    $html .= '<div class="about-stat-bento-image">';
                    $html .= Image::render($stat['image'], '', ['class' => 'about-stat-image']);
                    $html .= '</div>';
                }
                $html .= '<div class="about-stat-card about-stat-card-white">';
                $html .= '<div class="about-stat-content">';
                $html .= '<div class="about-stat-text-wrapper">';
                $html .= '<div class="about-stat-label">' . esc_html($stat['label']) . '</div>';
                $html .= '<div class="about-stat-value-wrapper">';
                $html .= '<div class="about-stat-value">' . esc_html($stat['value']) . '</div>';
                $html .= '<div class="about-stat-description">' . esc_html($stat['description']) . '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
            }
            $html .= '</div>';
            
            $html .= '</div>';
            
            // Right column (second row items)
            $html .= '<div class="about-stats-column about-stats-column-right">';
            
            // Image top
            if (!empty($stats[2]) && !empty($stats[2]['image'])) {
                $html .= '<div class="about-stat-image-top">';
                $html .= Image::render($stats[2]['image'], '', ['class' => 'about-stat-image']);
                $html .= '</div>';
            }
            
            // Black card
            if (!empty($stats[3])) {
                $stat = $stats[3];
                $html .= '<div class="about-stat-card-wrapper">';
                $html .= '<div class="about-stat-card about-stat-card-black">';
                $html .= '<div class="about-stat-text-wrapper">';
                $html .= '<div class="about-stat-label">' . esc_html($stat['label']) . '</div>';
                $html .= '<div class="about-stat-value-wrapper">';
                $html .= '<div class="about-stat-value">' . esc_html($stat['value']) . '</div>';
                $html .= '<div class="about-stat-description">' . esc_html($stat['description']) . '</div>';
                $html .= '</div>';
                $html .= '</div>';
                
                // Avatars (inside black card, right side)
                if (!empty($stat['avatars'])) {
                    $html .= '<div class="about-stat-avatars">';
                    foreach ($stat['avatars'] as $avatar) {
                        if ($avatar['type'] === 'heart') {
                            $html .= '<div class="about-stat-avatar about-stat-avatar-heart">';
                            $html .= '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
                            $html .= '<path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#EF1616"/>';
                            $html .= '</svg>';
                            $html .= '</div>';
                        } else {
                            $html .= '<div class="about-stat-avatar">';
                            $html .= Image::render($avatar['image'], '', ['class' => 'about-stat-avatar-image']);
                            $html .= '</div>';
                        }
                    }
                    $html .= '</div>';
                }
                
                $html .= '</div>';
                $html .= '</div>';
            }
            
            $html .= '</div>';
            $html .= '</div>';
        }
        
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

