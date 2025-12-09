<?php
/**
 * MissionSection Component
 * 
 * Компонент для отображения секции "Наша Миссия" с изображением
 * 
 * Usage:
 * MissionSection::render(
 *     'Was wir bieten',
 *     'Unsere Mission',
 *     'Текст описания миссии...',
 *     '/assets/images/main/left-image.jpg',
 *     [
 *         'section_class' => 'mission-section'
 *     ]
 * );
 */
class MissionSection {
    /**
     * Render mission section component
     * 
     * @param string $badge - Текст бейджа (например, "Was wir bieten")
     * @param string $title - Заголовок секции
     * @param string $description - Описание миссии
     * @param string $image - Путь к изображению
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($badge = '', $title = '', $description = '', $image = '', $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'mission-section';
        
        // Escape text
        $escapedBadge = esc_html($badge);
        $escapedTitle = esc_html($title);
        $escapedDescription = esc_html($description);
        $escapedImage = !empty($image) ? esc_html($image) : '';
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="mission-section-wrapper">';
        
        // Left side - Image
        if (!empty($escapedImage)) {
            $html .= '<div class="mission-image-side">';
            $html .= Image::render($escapedImage, '', ['class' => 'mission-image']);
            $html .= '</div>';
        }
        
        // Right side - Content
        $html .= '<div class="mission-content-side">';
        $html .= '<div class="mission-content-wrapper">';
        
        // Badge
        if (!empty($escapedBadge)) {
            $html .= '<div class="mission-badge">';
            $html .= '<span>' . $escapedBadge . '</span>';
            $html .= '</div>';
        }
        
        // Content
        $html .= '<div class="mission-content">';
        
        // Title
        if (!empty($escapedTitle)) {
            $html .= '<h2 class="mission-title">' . $escapedTitle . '</h2>';
        }
        
        // Description
        if (!empty($escapedDescription)) {
            $html .= '<div class="mission-description">';
            $html .= '<p>' . $escapedDescription . '</p>';
            $html .= '</div>';
        }
        
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

