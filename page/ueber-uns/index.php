<?php
// Определяем корень проекта
// Файл находится в: /page/ueber-uns/index.php
// __DIR__ = /page/ueber-uns
// dirname(__DIR__) = /page
// dirname(dirname(__DIR__)) = корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/AboutCTASection.php';
require_once $rootDir . '/components/AboutTeamSection.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <section class="about-hero-section">
        <div class="about-hero-decoration"></div>
        <div class="about-hero-container">
            <div class="about-hero-content-wrapper container">
                <div class="about-hero-badge">
                    <span>Wer wir sind</span>
                </div>
                <h1 class="about-hero-title">Gebaut, um Sie zu bewegen,<br>emotional und effizient</h1>
            </div>
            <div class="about-hero-slider-wrapper">
                <div class="about-hero-slider" id="aboutHeroSlider">
                    <div class="about-hero-slide">
                        <div class="about-hero-slide-image" style="background-image: url('/assets/images/about/hero/hero1.jpg');"></div>
                    </div>
                    <div class="about-hero-slide">
                        <div class="about-hero-slide-image" style="background-image: url('/assets/images/about/hero/hero2.jpg');"></div>
                    </div>
                    <div class="about-hero-slide">
                        <div class="about-hero-slide-image" style="background-image: url('/assets/images/about/hero/hero3.jpg');"></div>
                    </div>
                    <div class="about-hero-slide">
                        <div class="about-hero-slide-image" style="background-image: url('/assets/images/about/hero/slide4.jpg');"></div>
                    </div>
                    <div class="about-hero-slide">
                        <div class="about-hero-slide-image" style="background-image: url('/assets/images/about/hero/slide5.jpg');"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-stats-numbers-section">
        <div class="about-stats-numbers-container container">
            <div class="about-stats-numbers-wrapper">
                <div class="about-stats-numbers-left">
                    <div class="about-stats-numbers-badge">
                        <span>Vertrauen von Tausenden von Menschen</span>
                    </div>
                    <h2 class="about-stats-numbers-title">Unsere Zahlen sprechen für sich</h2>
                </div>
                <div class="about-stats-numbers-grid">
                    <div class="about-stats-numbers-card">
                        <div class="about-stats-numbers-value">98%</div>
                        <div class="about-stats-numbers-description">Kundenzufriedenheitsrate</div>
                    </div>
                    <div class="about-stats-numbers-card">
                        <div class="about-stats-numbers-value">50+</div>
                        <div class="about-stats-numbers-description">Städte bundesweit abgedeckt</div>
                    </div>
                    <div class="about-stats-numbers-card">
                        <div class="about-stats-numbers-value">Über 1.500</div>
                        <div class="about-stats-numbers-description">Erfolgreich abgeschlossene Umzüge</div>
                    </div>
                    <div class="about-stats-numbers-card">
                        <div class="about-stats-numbers-value">10+ Jahre</div>
                        <div class="about-stats-numbers-description">Erfahrung in der Branche</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?= AboutCTASection::render(
        'Sparen Sie Zeit – erhalten Sie Ihr Angebot in wenigen Minuten.',
        'Angebot anfordern',
        '/kontakt/',
        '/assets/images/cta.jpg',
        [
            'section_class' => 'about-cta-section'
        ]
    ); ?>

    <?= AboutTeamSection::render(
        'Von bescheidenen Anfängen zu landesweiten Umzügen — Eine Geschichte über Service, Wachstum und Hingabe.',
        [
            'Was als kleines lokales Unternehmen mit einem einzigen LKW und einem großen Traum begann, ist zu einem vertrauenswürdigen Umzugspartner für Tausende von Menschen im ganzen Land geworden. Unsere Geschichte ist verwurzelt in Zuverlässigkeit, Fürsorge und der Leidenschaft, Menschen beim Neuanfang zu helfen. Schon am ersten Tag haben wir uns zum Ziel gesetzt, die Art und Weise zu verändern, wie Menschen Umzüge erleben. Wir verstehen, dass ein Umzug nicht nur der Transport von Gütern ist - sondern auch Menschen dabei zu helfen, in neue Lebenskapitel überzutreten, ohne Stress.',
            'Durch unseren Fokus auf faire Preise, qualifizierte Fachkräfte und unübertroffenen Kundenservice haben wir uns einen Ruf für konsistente und qualitativ hochwertige Dienstleistungen aufgebaut. Ob es sich um einen lokalen Umzug oder eine lange Reise handelt, wir bringen das gleiche Maß an Engagement für jede Box, jeden Kilometer, jedes Mal mit.',
            'Wir sind mit unseren Kunden gewachsen - haben unsere Flotte erweitert, die Technologie verbessert und ein Team von Umzugshelfern ausgebildet, denen Ihre Sachen genauso am Herzen liegen wie Ihnen. Und das ist erst der Anfang. Ob es sich um einen lokalen Umzug oder eine lange Reise handelt, wir bringen das gleiche Maß an Engagement für jede Box, jeden Kilometer, jedes Mal mit.'
        ],
        'Dienstleistungen',
        '/services/',
        'Unsere fleißigen Umzugshelfer',
        [
            [
                'name' => 'Ioan Carter',
                'position' => 'Leitender Umzugshelfer',
                'image' => '/assets/images/about/person1.jpg',
                'image_alt' => 'Ioan Carter - Leitender Umzugshelfer'
            ],
            [
                'name' => 'Mike Dawson',
                'position' => 'Spezialist für Verpackung',
                'image' => '/assets/images/about/person2.jpg',
                'image_alt' => 'Mike Dawson - Spezialist für Verpackung'
            ],
            [
                'name' => 'Rachel Lee',
                'position' => 'Logistikkoordinatorin',
                'image' => '/assets/images/about/person3.jpg',
                'image_alt' => 'Rachel Lee - Logistikkoordinatorin'
            ]
        ],
        [
            'section_class' => 'about-team-section'
        ]
    ); ?>

    
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

