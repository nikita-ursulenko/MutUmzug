<?php
/**
 * ContactForm Component
 * 
 * Компонент для отображения формы контактов
 * 
 * Usage:
 * ContactForm::render(
 *     'Kontaktieren Sie uns',
 *     'Senden Sie uns Ihre Anfrage – wir melden uns zeitnah zurück und besprechen alle Details zu Ihrem Umzug.',
 *     [
 *         'section_class' => 'contact-form-section'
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

class ContactForm {
    /**
     * Render contact form component
     * 
     * @param string $title - Заголовок формы
     * @param string $subtitle - Подзаголовок формы
     * @param array|null $options - Дополнительные опции (optional)
     * @return string - HTML section
     */
    public static function render($title = '', $subtitle = '', $options = null) {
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
        $contacts = ConfigLoader::loadContacts('ContactForm');
        $contactInfo = isset($contacts['contact_info']) ? $contacts['contact_info'] : [];
        $socialLinks = isset($contacts['social_links']) ? $contacts['social_links'] : [];
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'contact-form-section';
        
        // Escape text
        $escapedTitle = esc_html($title);
        $escapedSubtitle = esc_html($subtitle);
        $escapedAddress = !empty($contactInfo['address']) ? esc_html($contactInfo['address']) : '';
        $escapedPhone = !empty($contactInfo['phone']) ? esc_html($contactInfo['phone']) : '';
        $escapedEmail = !empty($contactInfo['email']) ? esc_html($contactInfo['email']) : '';
        
        // Escape social links
        $escapedFacebook = !empty($socialLinks['facebook']) ? esc_url($socialLinks['facebook']) : '#';
        $escapedTwitter = !empty($socialLinks['twitter']) ? esc_url($socialLinks['twitter']) : '#';
        $escapedLinkedin = !empty($socialLinks['linkedin']) ? esc_url($socialLinks['linkedin']) : '#';
        
        // Generate HTML
        $html = '<section class="' . $sectionClass . '">';
        $html .= '<div class="contact-form-wrapper container">';
        $html .= '<div class="contact-form-container">';
        
        // Form Card
        $html .= '<div class="contact-form-card">';
        
        // Form Content
        $html .= '<div class="contact-form-content">';
        
        // Left side - Form
        $html .= '<div class="contact-form-left">';
        
        // Title and Subtitle
        $html .= '<div class="contact-form-header">';
        if (!empty($escapedTitle)) {
            $html .= '<h2 class="contact-form-title">' . $escapedTitle . '</h2>';
        }
        if (!empty($escapedSubtitle)) {
            $html .= '<p class="contact-form-subtitle">' . $escapedSubtitle . '</p>';
        }
        $html .= '</div>';
        
        // Form
        $html .= '<form class="contact-form-fields" method="POST" action="/kontakt/">';
        $html .= '<div class="contact-form-field">';
        $html .= '<input type="text" name="name" placeholder="Name und Vorname" required>';
        $html .= '</div>';
        
        $html .= '<div class="contact-form-field">';
        $html .= '<input type="tel" name="phone" placeholder="Telefonnummer" required>';
        $html .= '</div>';
        
        $html .= '<div class="contact-form-field contact-form-field-textarea">';
        $html .= '<textarea name="message" placeholder="Nachricht" rows="5" required></textarea>';
        $html .= '</div>';
        
        $html .= '<button type="submit" class="contact-form-button">Senden</button>';
        $html .= '</form>';
        
        $html .= '</div>'; // contact-form-left
        
        // Right side - Illustration and Contact Info
        $html .= '<div class="contact-form-right">';
        
        // Illustration
        $html .= '<div class="contact-form-illustration">';
        $html .= Image::render('/assets/images/form/form_icon.png', '', ['class' => 'contact-form-image']);
        $html .= '</div>';
        
        // Contact Information
        $html .= '<div class="contact-form-info">';
        
        if (!empty($escapedAddress)) {
            $html .= '<div class="contact-info-item">';
            $html .= '<div class="contact-info-icon">';
            $html .= Image::render('/assets/images/form/location.svg', '', ['class' => 'contact-info-icon-svg']);
            $html .= '</div>';
            $html .= '<span class="contact-info-text">' . $escapedAddress . '</span>';
            $html .= '</div>';
        }
        
        if (!empty($escapedPhone)) {
            $html .= '<div class="contact-info-item">';
            $html .= '<div class="contact-info-icon">';
            $html .= Image::render('/assets/images/form/call.svg', '', ['class' => 'contact-info-icon-svg']);
            $html .= '</div>';
            $html .= '<span class="contact-info-text">' . $escapedPhone . '</span>';
            $html .= '</div>';
        }
        
        if (!empty($escapedEmail)) {
            $html .= '<div class="contact-info-item">';
            $html .= '<div class="contact-info-icon">';
            $html .= Image::render('/assets/images/form/mail.svg', '', ['class' => 'contact-info-icon-svg']);
            $html .= '</div>';
            $html .= '<span class="contact-info-text">' . $escapedEmail . '</span>';
            $html .= '</div>';
        }
        
        $html .= '</div>'; // contact-form-info
        
        $html .= '</div>'; // contact-form-right
        
        $html .= '</div>'; // contact-form-content
        
        // Social Media Sidebar
        $html .= '<div class="contact-form-social">';
        if (!empty($escapedFacebook)) {
            $html .= '<a href="' . $escapedFacebook . '" class="social-link" aria-label="Facebook">';
            $html .= Image::render('/assets/images/form/facebook.svg', '', ['class' => 'social-icon']);
            $html .= '</a>';
        }
        if (!empty($escapedTwitter)) {
            $html .= '<a href="' . $escapedTwitter . '" class="social-link" aria-label="Twitter">';
            $html .= Image::render('/assets/images/form/twitter.svg', '', ['class' => 'social-icon']);
            $html .= '</a>';
        }
        if (!empty($escapedLinkedin)) {
            $html .= '<a href="' . $escapedLinkedin . '" class="social-link" aria-label="LinkedIn">';
            $html .= Image::render('/assets/images/form/linkedin.svg', '', ['class' => 'social-icon']);
            $html .= '</a>';
        }
        $html .= '</div>'; // contact-form-social
        
        $html .= '</div>'; // contact-form-card
        
        $html .= '</div>'; // contact-form-container
        $html .= '</div>'; // contact-form-wrapper
        $html .= '</section>';
        
        return $html;
    }
}

