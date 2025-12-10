<?php
/**
 * CTAButton Component
 * 
 * Компонент для отображения черной CTA кнопки
 * 
 * Usage:
 * CTAButton::render('Angebot anfordern', '/kontakt/');
 * CTAButton::render('Angebot anfordern', '/kontakt/', ['class' => 'custom-class']);
 */

class CTAButton {
    /**
     * Render CTA button component
     * 
     * @param string $text - Текст кнопки
     * @param string|null $href - Ссылка (optional, если null - рендерится как button)
     * @param array $attributes - Дополнительные HTML атрибуты (optional)
     * @return string - HTML button/link
     */
    public static function render($text, $href = null, $attributes = []) {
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
        
        // Build class
        $class = 'cta-button';
        if (!empty($attributes['class'])) {
            $class .= ' ' . $attributes['class'];
            unset($attributes['class']);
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
            $attrs .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
        }
        
        // Escape output
        $escapedClass = esc_attr($class);
        $escapedHref = $href ? esc_url($href) : '';
        $escapedText = esc_html($text);
        $escapedType = esc_attr($buttonType);
        
        // Render button or link
        if ($href) {
            return '<a href="' . $escapedHref . '" class="' . $escapedClass . '"' . $attrs . '><span>' . $escapedText . '</span></a>';
        } else {
            return '<button type="' . $escapedType . '" class="' . $escapedClass . '"' . $attrs . '><span>' . $escapedText . '</span></button>';
        }
    }
}

