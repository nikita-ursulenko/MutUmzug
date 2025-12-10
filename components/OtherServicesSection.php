<?php
/**
 * OtherServicesSection Component
 * 
 * Отображает секцию "Другие услуги" с сеткой карточек
 */

// Загружаем необходимые компоненты
if (!class_exists('Image')) {
    require_once __DIR__ . '/Image.php';
}

class OtherServicesSection {
    
    /**
     * Render the OtherServicesSection component
     * 
     * @param string $badge Текст бейджа
     * @param string $title Заголовок
     * @param string $description Описание
     * @param string $buttonText Текст кнопки
     * @param string $buttonLink Ссылка кнопки
     * @param array $services Массив услуг (каждая услуга: image, title, description, link)
     * @param array $options Дополнительные опции
     * @return string HTML
     */
    public static function render($badge, $title, $description, $buttonText, $buttonLink, $services = [], $options = []) {
        $sectionClass = $options['section_class'] ?? 'other-services-section';
        
        ob_start();
        ?>
        <section class="<?= htmlspecialchars($sectionClass) ?>">
            <div class="other-services-container container">
                <div class="other-services-wrapper">
                    <!-- Левая часть: текст и кнопка -->
                    <div class="other-services-content">
                        <?php if (!empty($badge)): ?>
                            <div class="other-services-badge">
                                <span><?= htmlspecialchars($badge) ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($title)): ?>
                            <h2 class="other-services-title"><?= htmlspecialchars($title) ?></h2>
                        <?php endif; ?>
                        
                        <?php if (!empty($description)): ?>
                            <div class="other-services-description">
                                <p><?= htmlspecialchars($description) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($buttonText) && !empty($buttonLink)): ?>
                            <a href="<?= htmlspecialchars($buttonLink) ?>" class="other-services-button">
                                <span><?= htmlspecialchars($buttonText) ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Правая часть: сетка карточек -->
                    <?php if (!empty($services)): ?>
                        <div class="other-services-grid">
                            <?php 
                            // Разбиваем на ряды по 2 карточки
                            $rows = array_chunk($services, 2);
                            foreach ($rows as $row): ?>
                                <div class="other-services-grid-row">
                                    <?php foreach ($row as $service): ?>
                                        <a href="<?= htmlspecialchars($service['link'] ?? '#') ?>" class="other-services-card">
                                    <div class="other-services-card-image-wrapper">
                                        <?php if (!empty($service['image'])): ?>
                                            <?= Image::render($service['image'], $service['title'] ?? '', ['class' => 'other-services-card-image']); ?>
                                            <div class="other-services-card-overlay"></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="other-services-card-content">
                                        <?php if (!empty($service['title'])): ?>
                                            <h3 class="other-services-card-title"><?= htmlspecialchars($service['title']) ?></h3>
                                        <?php endif; ?>
                                        <?php if (!empty($service['description'])): ?>
                                            <p class="other-services-card-description"><?= htmlspecialchars($service['description']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }
}

