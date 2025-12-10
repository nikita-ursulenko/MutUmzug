<?php
/**
 * FAQ Component
 * 
 * Usage:
 * FAQ::render(
 *     'Заголовок секции',
 *     'Описание секции (опционально)',
 *     [
 *         [
 *             'question' => 'Текст вопроса',
 *             'answer' => 'Текст ответа (может содержать HTML)',
 *             'open' => true // Опционально, открыт ли вопрос по умолчанию
 *         ],
 *         ...
 *     ],
 *     [
 *         'section_class' => 'faq-section',
 *         'background_color' => '#f5f5f5'
 *     ]
 * );
 */
class FAQ {
    /**
     * Get standard FAQ items for einzugsgebiete pages
     * 
     * @param string $location - Location name for FAQ title (e.g., "Eschborn", "Kelkheim")
     * @return array - Array of standard FAQ items
     */
    public static function getEinzugsgebieteItems($location = 'Frankfurt') {
        return [
            [
                'question' => 'Was beinhaltet der Umzugsservice Frankfurt von MUT Umzüge & Transport?',
                'answer' => 'Unser Umzugsservice Frankfurt umfasst alles, was Sie für einen reibungslosen Umzug benötigen. Von der Umzugsplanung bis zum sicheren Transport Ihrer Möbel und Kisten – wir kümmern uns um jeden Schritt, egal ob es sich um einen Gewerbeumzug oder einen Seniorenumzug handelt.'
            ],
            [
                'question' => 'Wie kann ich die Umzugspreise vergleichen?',
                'answer' => 'Mit MUT Umzüge & Transport können Sie ganz einfach Umzugspreise vergleichen. Wir bieten transparente Angebote, die es Ihnen ermöglichen, die besten Preise für den gewünschten Service zu finden, ohne versteckte Kosten.'
            ],
            [
                'question' => 'Was muss ich bei einem Gewerbeumzug beachten?',
                'answer' => 'Bei einem Gewerbeumzug ist es besonders wichtig, dass der Umzug schnell und effizient durchgeführt wird, um die Geschäftsabläufe nicht unnötig zu stören. MUT Umzüge & Transport hilft Ihnen bei der Umzugsplanung und sorgt für einen reibungslosen Übergang.'
            ],
            [
                'question' => 'Wie läuft ein Seniorenumzug mit MUT Umzüge & Transport ab?',
                'answer' => 'Ein Seniorenumzug erfordert besondere Sorgfalt. Wir kümmern uns um alles – vom sicheren Verpacken bis hin zum Transport. Unser Team ist auf den behutsamen Umgang mit den Habseligkeiten älterer Menschen spezialisiert.'
            ],
            [
                'question' => 'Was ist in der Umzugsplanung enthalten?',
                'answer' => 'Die Umzugsplanung bei MUT Umzüge & Transport umfasst die genaue Planung des Umzugsablaufs. Wir besprechen Ihre Wünsche, den Zeitrahmen und alles, was für einen erfolgreichen Umzug notwendig ist, damit keine Details übersehen werden.'
            ],
            [
                'question' => 'Bieten Sie auch eine Umzugsberatung an?',
                'answer' => 'Ja, wir bieten Ihnen eine umfassende Umzugsberatung. Dabei helfen wir Ihnen, die besten Entscheidungen für Ihren Umzugsservice Frankfurt zu treffen, sei es bei der Auswahl des richtigen Datums oder bei der Umzugsplanung.'
            ],
            [
                'question' => 'Kann ich den Umzug auch kurzfristig buchen?',
                'answer' => 'Ja, wir bieten auch kurzfristige Termine für Ihren Umzugsservice Frankfurt an. Kontaktieren Sie uns einfach, und wir finden eine Lösung, die zu Ihrem Zeitplan passt, auch wenn der Umzug dringend ansteht.'
            ],
            [
                'question' => 'Wie viele Umzugshelfer benötige ich?',
                'answer' => 'Die Anzahl der Umzugshelfer hängt vom Umfang des Umzugs ab. Bei einem Gewerbeumzug oder einem größeren Umzug planen wir die optimale Anzahl an Helfern in der Umzugsplanung, um den Umzug schnell und effizient durchzuführen.'
            ],
            [
                'question' => 'Gibt es eine Mindestbuchungsdauer für den Umzugsservice Frankfurt?',
                'answer' => 'Es gibt keine Mindestbuchungsdauer für unseren Umzugsservice Frankfurt, aber je früher Sie uns buchen, desto besser können wir Ihnen bei der Planung und den Preisen entgegenkommen. Wir bieten flexible Zeitrahmen, die Ihren Anforderungen entsprechen.'
            ],
            [
                'question' => 'Was passiert, wenn während des Umzugs Schäden auftreten?',
                'answer' => 'Unsere erfahrenen Mitarbeiter sorgen dafür, dass während des Umzugsservice Frankfurt keine Schäden entstehen. Sollte dennoch etwas zu Bruch gehen, ist unser Unternehmen versichert, sodass Sie sich keine Sorgen machen müssen.'
            ]
        ];
    }

    /**
     * Render FAQ section component
     * 
     * @param string|null $title - Section title (optional)
     * @param string|null $description - Section description (optional)
     * @param array|null $items - Array of FAQ items, each containing 'question', 'answer', 'open' (optional). If null and 'use_einzugsgebiete_template' is true, will use standard template
     * @param array|null $options - Additional options: 
     *   ['section_class' => string, 'background_color' => string, 'show_title' => bool, 'show_description' => bool, 
     *    'container_class' => string, 'use_einzugsgebiete_template' => bool, 'einzugsgebiete_location' => string] (optional)
     * @return string - HTML section
     */
    public static function render($title = null, $description = null, $items = [], $options = null) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Get options
        $sectionClass = !empty($options['section_class']) ? esc_html($options['section_class']) : 'faq-section';
        $backgroundStyle = !empty($options['background_color']) ? ' style="background-color: ' . esc_html($options['background_color']) . ';"' : '';
        $showTitle = !isset($options['show_title']) || $options['show_title'] !== false;
        $showDescription = !isset($options['show_description']) || $options['show_description'] !== false;
        $containerClass = !empty($options['container_class']) ? esc_html($options['container_class']) : 'faq-containe, container';
        $listClass = !empty($options['list_class']) ? esc_html($options['list_class']) : 'faq-list';
        $useEinzugsgebieteTemplate = !empty($options['use_einzugsgebiete_template']);
        $einzugsgebieteLocation = !empty($options['einzugsgebiete_location']) ? $options['einzugsgebiete_location'] : 'Eschborn';
        $badge = !empty($options['badge']) ? esc_html($options['badge']) : '';
        
        // Use standard einzugsgebiete template if requested
        if ($useEinzugsgebieteTemplate && (empty($items) || $items === null)) {
            $items = self::getEinzugsgebieteItems($einzugsgebieteLocation);
            // Set default title if not provided
            if (empty($title)) {
                $title = 'FAQ zum Umzugsservice ' . $einzugsgebieteLocation . ' von MUT Umzüge & Transport';
            }
        }
        
        // Ensure items is an array
        if (!is_array($items)) {
            $items = [];
        }
        
        // Escape title and description
        $escapedTitle = $title ? esc_html($title) : '';
        $escapedDescription = $description ? $description : ''; // Description can contain HTML
        
        // Build FAQ items HTML and collect questions/answers for Schema.org
        $itemsHTML = '';
        $schemaQuestions = [];
        
        foreach ($items as $item) {
            $question = !empty($item['question']) ? esc_html($item['question']) : '';
            $answer = !empty($item['answer']) ? $item['answer'] : ''; // Can contain HTML
            $isOpen = !empty($item['open']) ? ' open' : '';
            
            if (!$question || !$answer) {
                continue; // Skip incomplete items
            }
            
            // Strip HTML tags from answer for Schema.org (keep only plain text)
            $answerPlainText = strip_tags($answer);
            
            // Collect for Schema.org
            $schemaQuestions[] = [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $answerPlainText
                ]
            ];
            
            $itemsHTML .= '<div class="faq-item-wrapper">';
            $itemsHTML .= '<details class="faq-item"' . $isOpen . '>';
            $itemsHTML .= '<summary class="faq-question">';
            $itemsHTML .= '<div class="faq-question-text">' . $question . '</div>';
            $itemsHTML .= '<div class="faq-toggle-button">';
            $itemsHTML .= '<svg class="faq-plus-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">';
            $itemsHTML .= '<path d="M10 3V17M3 10H17" stroke="#0E0E0E" stroke-width="1.64773" stroke-linecap="round"/>';
            $itemsHTML .= '</svg>';
            $itemsHTML .= '</div>';
            $itemsHTML .= '</summary>';
            $itemsHTML .= '<div class="faq-answer">';
            $itemsHTML .= '<div class="faq-answer-content">' . $answer . '</div>';
            $itemsHTML .= '</div>';
            $itemsHTML .= '</details>';
            $itemsHTML .= '</div>';
        }
        
        // Build Schema.org JSON-LD for FAQPage
        $schemaJSON = '';
        if (!empty($schemaQuestions)) {
            $schemaData = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $schemaQuestions
            ];
            $schemaJSON = '<script type="application/ld+json">' . json_encode($schemaData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
        }
        
        // Build final HTML
        $html = '<section class="' . $sectionClass . '"' . $backgroundStyle . '>';
        $html .= $schemaJSON; // Add Schema.org JSON-LD before section content
        $html .= '<div class="' . $containerClass . '">';
        
        $html .= '<div class="faq-header">';
        if ($badge) {
            $html .= '<div class="faq-badge">';
            $html .= '<span>' . $badge . '</span>';
            $html .= '</div>';
        }
        if ($showTitle && $escapedTitle) {
            $html .= '<h2 class="faq-title">' . $escapedTitle . '</h2>';
        }
        $html .= '</div>';
        
        $html .= '<div class="' . $listClass . '">' . $itemsHTML . '</div>';
        $html .= '</div>';
        $html .= '</section>';
        
        return $html;
    }
}

