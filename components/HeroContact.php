<?php
/**
 * HeroContact Component
 * 
 * Компонент для отображения hero секции контактов с карточками
 * 
 * Usage:
 * HeroContact::render(
 *     [
 *         'section_class' => 'hero-contact-section',
 *         'image' => '/assets/images/kontakt/hero.jpg'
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

class HeroContact {
    /**
     * Render hero contact component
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
        $contacts = ConfigLoader::loadContacts('HeroContact');
        $contactInfo = isset($contacts['contact_info']) ? $contacts['contact_info'] : [];
        $workingHours = isset($contacts['working_hours']) ? $contacts['working_hours'] : [];
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'hero-contact-section';
        $imagePath = !empty($options['image']) ? esc_url($options['image']) : '';
        
        // Escape data
        $badge = !empty($contacts['badge']) ? esc_html($contacts['badge']) : 'Kontaktieren Sie uns';
        $title = !empty($contacts['title']) ? esc_html($contacts['title']) : 'Kontaktieren Sie uns';
        $description = !empty($contacts['description']) ? esc_html($contacts['description']) : '';
        
        $phone = !empty($contactInfo['phone']) ? esc_html($contactInfo['phone']) : '';
        $email = !empty($contactInfo['email']) ? esc_html($contactInfo['email']) : '';
        $address = !empty($contactInfo['address']) ? esc_html($contactInfo['address']) : '';
        
        $hoursWeekdays = !empty($workingHours['weekdays']) ? esc_html($workingHours['weekdays']) : '';
        $hoursWeekend = !empty($workingHours['weekend']) ? esc_html($workingHours['weekend']) : '';
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="hero-contact-container container">';
        $html .= '<div class="hero-contact-wrapper">';
        
        // Left column - Content
        $html .= '<div class="hero-contact-content">';
        
        // Header section
        $html .= '<div class="hero-contact-header">';
        if (!empty($badge)) {
            $html .= '<div class="hero-contact-badge">' . $badge . '</div>';
        }
        if (!empty($title)) {
            $html .= '<h1 class="hero-contact-title">' . $title . '</h1>';
        }
        if (!empty($description)) {
            $html .= '<p class="hero-contact-description">' . $description . '</p>';
        }
        $html .= '</div>'; // hero-contact-header
        
        // Contact cards grid
        $html .= '<div class="hero-contact-cards">';
        $html .= '<div class="hero-contact-cards-row">';
        
        // Phone card
        $html .= '<div class="hero-contact-card">';
        $html .= '<div class="hero-contact-icon-wrapper">';
        $html .= Image::render('/assets/images/contact/contact.svg', 'Telefon Icon', ['class' => 'hero-contact-icon']);
        $html .= '</div>';
        $html .= '<div class="hero-contact-card-content">';
        $html .= '<h3 class="hero-contact-card-title">Telefon</h3>';
        if (!empty($phone)) {
            $html .= '<a href="tel:' . esc_url(str_replace([' ', '(', ')', '-'], '', $phone)) . '" class="hero-contact-link">' . $phone . '</a>';
        }
        $html .= '</div>';
        $html .= '</div>'; // hero-contact-card
        
        // Email card
        $html .= '<div class="hero-contact-card">';
        $html .= '<div class="hero-contact-icon-wrapper">';
        $html .= Image::render('/assets/images/contact/mail.svg', 'E-Mail Icon', ['class' => 'hero-contact-icon']);
        $html .= '</div>';
        $html .= '<div class="hero-contact-card-content">';
        $html .= '<h3 class="hero-contact-card-title">E-Mail</h3>';
        if (!empty($email)) {
            $html .= '<a href="mailto:' . esc_url($email) . '" class="hero-contact-link">' . $email . '</a>';
        }
        $html .= '</div>';
        $html .= '</div>'; // hero-contact-card
        
        $html .= '</div>'; // hero-contact-cards-row
        
        $html .= '<div class="hero-contact-cards-row">';
        
        // Address card
        $html .= '<div class="hero-contact-card">';
        $html .= '<div class="hero-contact-icon-wrapper">';
        $html .= Image::render('/assets/images/contact/location.svg', 'Adresse Icon', ['class' => 'hero-contact-icon']);
        $html .= '</div>';
        $html .= '<div class="hero-contact-card-content">';
        $html .= '<h3 class="hero-contact-card-title">Adresse</h3>';
        if (!empty($address)) {
            $html .= '<p class="hero-contact-text">' . $address . '</p>';
        }
        $html .= '</div>';
        $html .= '</div>'; // hero-contact-card
        
        // Working hours card
        $html .= '<div class="hero-contact-card">';
        $html .= '<div class="hero-contact-icon-wrapper">';
        $html .= Image::render('/assets/images/contact/time.svg', 'Öffnungszeiten Icon', ['class' => 'hero-contact-icon']);
        $html .= '</div>';
        $html .= '<div class="hero-contact-card-content">';
        $html .= '<h3 class="hero-contact-card-title">Öffnungszeiten</h3>';
        if (!empty($hoursWeekdays)) {
            $html .= '<p class="hero-contact-text">' . $hoursWeekdays . '</p>';
        }
        if (!empty($hoursWeekend)) {
            $html .= '<p class="hero-contact-text">' . $hoursWeekend . '</p>';
        }
        $html .= '</div>';
        $html .= '</div>'; // hero-contact-card
        
        $html .= '</div>'; // hero-contact-cards-row
        $html .= '</div>'; // hero-contact-cards
        
        $html .= '</div>'; // hero-contact-content
        
        $html .= '</div>'; // hero-contact-wrapper
        $html .= '</div>'; // hero-contact-container
        
        // Right column - Image (outside container to overflow)
        if (!empty($imagePath)) {
            $html .= '<div class="hero-contact-image-wrapper">';
            $html .= Image::render($imagePath, 'Kontakt Hero Image', ['class' => 'hero-contact-image']);
            $html .= '</div>';
        }
        
        $html .= '</section>';
        
        return $html;
    }
}

