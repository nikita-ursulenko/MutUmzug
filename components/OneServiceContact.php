<?php
/**
 * OneServiceContact Component
 * 
 * Компонент для отображения контактных карточек на странице услуги
 * 
 * Usage:
 * OneServiceContact::render(
 *     [
 *         'section_class' => 'umzug-contact-block'
 *     ]
 * );
 * 
 * Данные загружаются автоматически из config/contacts.json
 */

// Загружаем компонент Image
if (!class_exists('Image')) {
    require_once __DIR__ . '/Image.php';
}

// Загружаем ConfigLoader
if (!class_exists('ConfigLoader')) {
    require_once __DIR__ . '/../config/ConfigLoader.php';
}

class OneServiceContact {
    /**
     * Render one service contact component
     * 
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Helper for URL escaping
        if (!function_exists('esc_url')) {
            function esc_url($url) {
                return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Загружаем данные из конфига
        $contacts = ConfigLoader::loadContacts('OneServiceContact');
        $contactInfo = isset($contacts['contact_info']) ? $contacts['contact_info'] : [];
        $serviceInfo = isset($contacts['service_info']) ? $contacts['service_info'] : [];
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'umzug-contact-block';
        
        // Escape data
        $phone = !empty($contactInfo['phone']) ? esc_html($contactInfo['phone']) : '';
        $email = !empty($contactInfo['email']) ? esc_html($contactInfo['email']) : '';
        $address = !empty($serviceInfo['address']) ? esc_html($serviceInfo['address']) : '';
        $hours = !empty($serviceInfo['hours']) ? esc_html($serviceInfo['hours']) : '';
        $addressTitle = !empty($serviceInfo['address_title']) ? esc_html($serviceInfo['address_title']) : 'Büroadresse';
        $contactTitle = !empty($serviceInfo['contact_title']) ? esc_html($serviceInfo['contact_title']) : 'Kontaktieren Sie uns:';
        
        // Generate HTML
        $html = '<div class="umzug-info-block ' . $sectionClass . '">';
        $html .= '<div class="umzug-contact-wrapper">';
        
        // Blue contact card
        $html .= '<div class="umzug-contact-card umzug-contact-card-blue">';
        $html .= '<div class="umzug-contact-icon-wrapper">';
        $html .= Image::render('/assets/images/lagerhouse/umzug/call.svg', 'Kontakt Icon', ['class' => 'umzug-contact-icon']);
        $html .= '</div>';
        $html .= '<div class="umzug-contact-content">';
        $html .= '<h6 class="umzug-contact-title">' . $contactTitle . '</h6>';
        if (!empty($phone)) {
            $html .= '<a href="tel:' . esc_url(str_replace([' ', '(', ')', '-'], '', $phone)) . '" class="umzug-contact-link">' . $phone . '</a>';
        }
        if (!empty($email)) {
            $html .= '<a href="mailto:' . esc_url($email) . '" class="umzug-contact-link">' . $email . '</a>';
        }
        $html .= '</div>';
        $html .= '</div>';
        
        // White address card
        $html .= '<div class="umzug-contact-card umzug-contact-card-white">';
        $html .= '<div class="umzug-contact-icon-wrapper umzug-contact-icon-black">';
        $html .= Image::render('/assets/images/lagerhouse/umzug/location.svg', 'Standort Icon', ['class' => 'umzug-contact-icon']);
        $html .= '</div>';
        $html .= '<div class="umzug-contact-content">';
        $html .= '<h6 class="umzug-contact-title umzug-contact-title-black">' . $addressTitle . '</h6>';
        if (!empty($address)) {
            $html .= '<p class="umzug-contact-text">' . $address . '</p>';
        }
        if (!empty($hours)) {
            $html .= '<p class="umzug-contact-text">' . $hours . '</p>';
        }
        $html .= '</div>';
        $html .= '</div>';
        
        $html .= '</div>'; // umzug-contact-wrapper
        $html .= '</div>'; // umzug-info-block
        
        return $html;
    }
}

