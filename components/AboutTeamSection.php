<?php
/**
 * AboutTeamSection Component
 * 
 * Компонент для отображения секции с информацией о команде на странице "О нас"
 * 
 * Usage:
 * AboutTeamSection::render(
 *     'Заголовок',
 *     ['Параграф 1', 'Параграф 2', 'Параграф 3'],
 *     'Текст кнопки',
 *     '/ссылка/',
 *     'Подзаголовок команды',
 *     [
 *         ['name' => 'Имя', 'position' => 'Должность', 'image' => '/path/to/image.jpg'],
 *         ...
 *     ]
 * );
 */

// Загружаем необходимые компоненты
if (!class_exists('Image')) {
    require_once __DIR__ . '/Image.php';
}
if (!class_exists('CTAButton')) {
    require_once __DIR__ . '/CTAButton.php';
}

class AboutTeamSection {
    /**
     * Render About Team Section component
     * 
     * @param string $title - Основной заголовок
     * @param array $paragraphs - Массив параграфов текста
     * @param string $buttonText - Текст кнопки CTA
     * @param string $buttonLink - Ссылка кнопки CTA
     * @param string $teamTitle - Подзаголовок для команды
     * @param array $teamMembers - Массив данных о сотрудниках
     * @param array $options - Дополнительные опции
     * @return string - HTML разметка
     */
    public static function render($title, $paragraphs, $buttonText, $buttonLink, $teamTitle, $teamMembers, $options = []) {
        // Helper functions for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_url')) {
            function esc_url($url) {
                return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_attr')) {
            function esc_attr($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Default options
        $sectionClass = isset($options['section_class']) ? $options['section_class'] : 'about-team-section';
        
        // Escape data
        $escapedTitle = esc_html($title);
        $escapedTeamTitle = esc_html($teamTitle);
        $escapedButtonText = esc_html($buttonText);
        $escapedButtonLink = esc_url($buttonLink);
        $escapedSectionClass = esc_attr($sectionClass);
        
        // Start HTML
        $html = '<section class="' . $escapedSectionClass . '">';
        $html .= '<div class="about-team-container container">';
        $html .= '<div class="about-team-wrapper">';
        
        // Main content section
        $html .= '<div class="about-team-content">';
        
        // Title
        $html .= '<h2 class="about-team-main-title">' . $escapedTitle . '</h2>';
        
        // Paragraphs
        $html .= '<div class="about-team-text">';
        foreach ($paragraphs as $paragraph) {
            $html .= '<p>' . esc_html($paragraph) . '</p>';
        }
        $html .= '</div>';
        
        // CTA Button
        $html .= '<div class="about-team-cta">';
        $html .= CTAButton::render($escapedButtonText, $escapedButtonLink, ['class' => 'about-team-button']);
        $html .= '</div>';
        
        $html .= '</div>'; // End about-team-content
        
        // Team section
        $html .= '<div class="about-team-members">';
        $html .= '<h3 class="about-team-subtitle">' . $escapedTeamTitle . '</h3>';
        
        // Team members grid
        $html .= '<div class="about-team-grid">';
        foreach ($teamMembers as $member) {
            $memberName = isset($member['name']) ? esc_html($member['name']) : '';
            $memberPosition = isset($member['position']) ? esc_html($member['position']) : '';
            $memberImage = isset($member['image']) ? esc_url($member['image']) : '';
            $memberImageAlt = isset($member['image_alt']) ? esc_attr($member['image_alt']) : esc_attr($memberName);
            
            $html .= '<div class="about-team-card">';
            
            // Image wrapper
            $html .= '<div class="about-team-card-image-wrapper">';
            $html .= Image::render($memberImage, $memberImageAlt, ['class' => 'about-team-card-image']);
            $html .= '</div>'; // End about-team-card-image-wrapper
            
            // Card info
            $html .= '<div class="about-team-card-info">';
            $html .= '<h4 class="about-team-card-name">' . $memberName . '</h4>';
            $html .= '<p class="about-team-card-position">' . $memberPosition . '</p>';
            $html .= '</div>'; // End about-team-card-info
            
            $html .= '</div>'; // End about-team-card
        }
        $html .= '</div>'; // End about-team-grid
        
        $html .= '</div>'; // End about-team-members
        
        $html .= '</div>'; // End about-team-wrapper
        $html .= '</div>'; // End about-team-container
        $html .= '</section>';
        
        return $html;
    }
}

