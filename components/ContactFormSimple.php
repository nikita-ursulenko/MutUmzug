<?php
/**
 * ContactFormSimple Component
 * 
 * Простая контактная форма без админки
 */

class ContactFormSimple {
    /**
     * Render simple contact form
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
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'contact-form-simple-section';
        $badge = !empty($options['badge']) ? esc_html($options['badge']) : 'Brauchst du Hilfe?';
        $title = !empty($options['title']) ? esc_html($options['title']) : 'Bereit für den Umzug? Lass uns sprechen';
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="contact-form-simple-container container">';
        $html .= '<div class="contact-form-simple-wrapper">';
        
        // Header
        $html .= '<div class="contact-form-simple-header">';
        if (!empty($badge)) {
            $html .= '<div class="contact-form-simple-badge">' . $badge . '</div>';
        }
        if (!empty($title)) {
            $html .= '<h2 class="contact-form-simple-title">' . $title . '</h2>';
        }
        $html .= '</div>'; // contact-form-simple-header
        
        // Form card
        $html .= '<div class="contact-form-simple-card">';
        $html .= '<form class="contact-form-simple-form" method="POST" action="#">';
        
        // Name field
        $html .= '<div class="contact-form-field-full">';
        $html .= '<label for="contact-name" class="contact-form-label">Name</label>';
        $html .= '<input type="text" id="contact-name" name="name" class="contact-form-input" required>';
        $html .= '</div>';
        
        // Email and Phone row
        $html .= '<div class="contact-form-row">';
        $html .= '<div class="contact-form-field-half">';
        $html .= '<label for="contact-email" class="contact-form-label">E-Mail-Adresse</label>';
        $html .= '<input type="email" id="contact-email" name="email" class="contact-form-input" required>';
        $html .= '</div>';
        $html .= '<div class="contact-form-field-half">';
        $html .= '<label for="contact-phone" class="contact-form-label">Telefonnummer</label>';
        $html .= '<input type="tel" id="contact-phone" name="phone" class="contact-form-input">';
        $html .= '</div>';
        $html .= '</div>'; // contact-form-row
        
        // Startstadt and Zielstadt row
        $html .= '<div class="contact-form-row">';
        $html .= '<div class="contact-form-field-half">';
        $html .= '<label for="contact-start-city" class="contact-form-label">Startstadt</label>';
        $html .= '<input type="text" id="contact-start-city" name="start_city" class="contact-form-input">';
        $html .= '</div>';
        $html .= '<div class="contact-form-field-half">';
        $html .= '<label for="contact-destination-city" class="contact-form-label">Zielstadt</label>';
        $html .= '<input type="text" id="contact-destination-city" name="destination_city" class="contact-form-input">';
        $html .= '</div>';
        $html .= '</div>'; // contact-form-row
        
        // Message field
        $html .= '<div class="contact-form-field-full">';
        $html .= '<label for="contact-message" class="contact-form-label">Nachricht</label>';
        $html .= '<textarea id="contact-message" name="message" class="contact-form-textarea" rows="5" required></textarea>';
        $html .= '</div>';
        
        // Submit button
        $html .= '<div class="contact-form-submit-wrapper">';
        $html .= '<button type="submit" class="contact-form-submit-button">Senden</button>';
        $html .= '</div>';
        
        $html .= '</form>';
        $html .= '</div>'; // contact-form-simple-card
        
        $html .= '</div>'; // contact-form-simple-wrapper
        $html .= '</div>'; // contact-form-simple-container
        $html .= '</section>';
        
        return $html;
    }
}

