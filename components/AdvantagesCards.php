<?php
/**
 * AdvantagesCards Component
 * 
 * Usage:
 * AdvantagesCards::render(
 *     'Заголовок секции',
 *     'Описание секции (опционально)',
 *     [
 *         [
 *             'title' => 'Заголовок карточки',
 *             'description' => 'Описание карточки'
 *         ],
 *         ...
 *     ]
 * );
 */
class AdvantagesCards {
    /**
     * Render advantages cards section component
     * 
     * @param string $title - Section title (required)
     * @param string|null $subtitle - Section subtitle (optional)
     * @param array $cards - Array of cards, each containing 'title', 'description' (required)
     * @return string - HTML section
     */
    public static function render($title, $subtitle = null, $cards = []) {
        // Helper function for escaping
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Escape title and subtitle
        $escapedTitle = esc_html($title);
        $escapedSubtitle = $subtitle ? esc_html($subtitle) : '';
        
        // Start output buffering
        ob_start();
        ?>
        <!-- Advantages Cards Section -->
        <section class="advantages-cards-wrapper-section">
            <div class="container">
                <?php if ($title || $subtitle): ?>
                <div class="advantages-cards-header">
                    <?php if ($title): ?>
                    <h2 class="advantages-cards-title"><?= $escapedTitle ?></h2>
                    <?php endif; ?>
                    <?php if ($subtitle): ?>
                    <p class="advantages-cards-subtitle"><?= $escapedSubtitle ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <div class="advantages-cards-grid">
                    <?php foreach ($cards as $card): ?>
                        <div class="advantages-card-item">
                            <div class="advantages-card-box">
                                <div class="advantages-card-inner">
                                    <h3 class="advantages-card-heading"><?= esc_html($card['title'] ?? '') ?></h3>
                                    <p class="advantages-card-text"><?= esc_html($card['description'] ?? '') ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }
}

