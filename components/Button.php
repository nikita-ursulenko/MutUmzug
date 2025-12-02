<?php
/**
 * Button Component
 * 
 * Usage:
 * Button::render('Кнопка', '/kontakt/', 'primary');
 * Button::render('Кнопка', '/kontakt/', 'accent');
 * Button::render('Кнопка', '/kontakt/', 'secondary');
 * Button::render('Кнопка', '/kontakt/', 'cyan');
 * Button::render('Кнопка', null, 'primary'); // как button, без ссылки
 */
class Button {
    /**
     * Render button component
     * 
     * @param string $text - Button text (required)
     * @param string|null $href - Link URL (optional, if null renders as button)
     * @param string $color - Button color: 'primary', 'accent', 'secondary', or 'cyan' (default: 'primary')
     * @param array $attributes - Additional HTML attributes (optional)
     * @return string - HTML button/link
     */
    public static function render($text, $href = null, $color = 'primary', $attributes = []) {
        // Validate color
        $validColors = ['primary', 'accent', 'secondary', 'cyan'];
        $color = in_array($color, $validColors) ? $color : 'primary';
        
        // Build class
        $class = 'btn btn-' . $color;
        if (!empty($attributes['class'])) {
            $class .= ' ' . $attributes['class'];
            unset($attributes['class']);
        }
        
        // Helper functions for escaping (if not using WordPress)
        if (!function_exists('esc_attr')) {
            function esc_attr($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_url')) {
            function esc_url($url) {
                return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            }
        }
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Determine button type (default is 'button', can be overridden via attributes)
        $buttonType = 'button';
        if (isset($attributes['type'])) {
            $buttonType = $attributes['type'];
            unset($attributes['type']);
        }
        
        // Build additional attributes
        $attrs = '';
        foreach ($attributes as $key => $value) {
            $attrs .= ' ' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . '="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"';
        }
        
        // Escape output
        $escapedClass = htmlspecialchars($class, ENT_QUOTES, 'UTF-8');
        $escapedHref = $href ? htmlspecialchars($href, ENT_QUOTES, 'UTF-8') : '';
        $escapedText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        $escapedType = htmlspecialchars($buttonType, ENT_QUOTES, 'UTF-8');
        
        // Render button or link
        if ($href) {
            return '<a href="' . $escapedHref . '" class="' . $escapedClass . '"' . $attrs . '>' . $escapedText . '</a>';
        } else {
            return '<button type="' . $escapedType . '" class="' . $escapedClass . '"' . $attrs . '>' . $escapedText . '</button>';
        }
    }
}
