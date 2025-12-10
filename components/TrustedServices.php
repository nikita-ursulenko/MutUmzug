<?php
/**
 * TrustedServices Component
 * 
 * Компонент для отображения секции с услугами компании
 * 
 * Usage:
 * TrustedServices::render(
 *     'De ce să ne alegi',
 *     'Mutători de încredere care oferă liniște sufletească',
 *     [
 *         [
 *             'title' => 'Umzugsservice',
 *             'icon' => '/assets/images/main/mutatori/delivery.svg',
 *             'description' => 'Unser Umzugsservice stellt sicher...'
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'trusted-services-section'
 *     ]
 * );
 */
class TrustedServices {
    /**
     * Render trusted services section component
     * 
     * @param string $badge - Текст бейджа (например, "De ce să ne alegi")
     * @param string $title - Заголовок секции
     * @param array $services - Массив услуг, каждая содержит 'title', 'icon', 'description'
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($badge = '', $title = '', $services = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'trusted-services-section';
        
        // Escape text
        $escapedBadge = esc_html($badge);
        $escapedTitle = esc_html($title);
        
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="container">';
        $html .= '<div class="trusted-services-wrapper">';
        
        // Badge
        if (!empty($escapedBadge)) {
            $html .= '<div class="trusted-services-badge">';
            $html .= '<span>' . $escapedBadge . '</span>';
            $html .= '</div>';
        }
        
        // Title and Services
        $html .= '<div class="trusted-services-content">';
        
        // Title
        if (!empty($escapedTitle)) {
            $html .= '<h2 class="trusted-services-title">' . $escapedTitle . '</h2>';
        }
        
        // Services Grid
        $html .= '<div class="trusted-services-grid container">';
        // First row - 3 cards
        $html .= '<div class="trusted-services-row trusted-services-row-first">';
        for ($i = 0; $i < 3 && $i < count($services); $i++) {
            if (!empty($services[$i]['title']) && !empty($services[$i]['icon'])) {
                $service = $services[$i];
                $escapedServiceTitle = esc_html($service['title']);
                $escapedServiceIcon = esc_html($service['icon']);
                $escapedServiceDesc = !empty($service['description']) ? esc_html($service['description']) : '';
                
                $html .= '<div class="trusted-service-card">';
                $html .= '<div class="trusted-service-card-content">';
                $html .= '<div class="trusted-service-header">';
                $html .= '<h3 class="trusted-service-title">' . $escapedServiceTitle . '</h3>';
                $html .= '<div class="trusted-service-icon">';
                $html .= Image::render($escapedServiceIcon, '', ['class' => 'service-icon']);
                $html .= '</div>';
                $html .= '</div>';
                if (!empty($escapedServiceDesc)) {
                    $html .= '<div class="trusted-service-description">';
                    $html .= '<p>' . $escapedServiceDesc . '</p>';
                    $html .= '</div>';
                }
                $html .= '</div>';
                $html .= '</div>';
            }
        }
        $html .= '</div>';
        
        // Second row - 2 cards
        if (count($services) > 3) {
            $html .= '<div class="trusted-services-row trusted-services-row-second">';
            for ($i = 3; $i < count($services); $i++) {
                if (!empty($services[$i]['title']) && !empty($services[$i]['icon'])) {
                    $service = $services[$i];
                    $escapedServiceTitle = esc_html($service['title']);
                    $escapedServiceIcon = esc_html($service['icon']);
                    $escapedServiceDesc = !empty($service['description']) ? esc_html($service['description']) : '';
                    
                    $html .= '<div class="trusted-service-card">';
                    $html .= '<div class="trusted-service-content">';
                    $html .= '<div class="trusted-service-header">';
                    $html .= '<h3 class="trusted-service-title">' . $escapedServiceTitle . '</h3>';
                    $html .= '<div class="trusted-service-icon">';
                    $html .= Image::render($escapedServiceIcon, '', ['class' => 'service-icon']);
                    $html .= '</div>';
                    $html .= '</div>';
                    if (!empty($escapedServiceDesc)) {
                        $html .= '<div class="trusted-service-description">';
                        $html .= '<p>' . $escapedServiceDesc . '</p>';
                        $html .= '</div>';
                    }
                    $html .= '</div>';
                    $html .= '</div>';
                }
            }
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

