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

    <section class="about-page-section">
        <div class="container">
            <div class="about-page-content">
                <div class="about-page-main-text">
                    <p>Bei MUT Umzüge & Transport sind wir davon überzeugt, dass unser Erfolg untrennbar mit Ihrer Zufriedenheit verbunden ist. Deshalb legen wir größten Wert auf einen kundenorientierten Ansatz. Wir verstehen, dass kein Projekt dem anderen gleicht, und wir sind bestrebt, auf Ihre individuellen Anforderungen einzugehen.</p>

                    <p>Unsere langjährige Erfahrung in der Umzugs- und Transportbranche ist ein solides Fundament für unsere Arbeit. Wir haben unzählige Umzüge, Transporte und Logistikprojekte erfolgreich durchgeführt, und jedes davon hat dazu beigetragen, unser Fachwissen und unsere Fähigkeiten zu verfeinern.</p>

                    <p>Was uns auszeichnet, ist unsere Vielseitigkeit. Unser Leistungsspektrum erstreckt sich von Privatumzügen über Firmenumzüge bis hin zu Spezialtransporten. Egal, ob Sie umziehen, Waren transportieren oder eine komplette Logistiklösung benötigen - wir sind in der Lage, Projekte jeder Größe und Komplexität anzugehen.</p>

                    <p>Vertrauen ist ein zentraler Wert in unserer Arbeit. Unsere Kunden verlassen sich darauf, dass wir unsere Versprechen halten und pünktlich und zuverlässig liefern. Wir verstehen, dass Vertrauen durch erstklassigen Service und verlässliche Ergebnisse aufgebaut wird.</p>

                    <p>Besonders stolz sind wir auf unsere Empathie und Fürsorge. Bei sensiblen Umzügen, wie beispielsweise Seniorenumzügen, wissen wir, dass es um mehr als nur das physische Bewegen von Gegenständen geht. Wir setzen uns dafür ein, den Übergang so sanft wie möglich zu gestalten.</p>

                    <p>Unsere Verantwortung gegenüber der Umwelt ist uns wichtig. Wir suchen kontinuierlich nach umweltfreundlichen Praktiken und nachhaltigen Lösungen, um unseren ökologischen Fußabdruck zu minimieren.</p>

                    <p>Innovation treibt uns an. Wir investieren in moderne Technologien und Arbeitsweisen, um sicherzustellen, dass wir stets auf dem neuesten Stand sind und unseren Kunden die besten Lösungen bieten können.</p>

                    <p>Unser Team ist stolz auf seinen hervorragenden Kundenservice. Wir sind immer bereit, auf Fragen und Anliegen einzugehen und sicherzustellen, dass jeder Kunde während des gesamten Projekts gut betreut wird.</p>

                    <p>Warum also MUT Umzüge & Transport? Weil wir nicht nur Gegenstände bewegen, sondern auch Veränderungen erleichtern. Wir sind bereit, uns Ihren Herausforderungen zu stellen und sicherzustellen, dass Ihr Umzug oder Transport ein Erfolg wird. Ihr Vertrauen ist unsere Motivation, und Ihre Zufriedenheit ist unser Ziel. Willkommen bei MUT Umzüge & Transport - Ihrem Partner für erfolgreiche Veränderungen.</p>
                </div>

                <div class="about-page-features">
                    <div class="feature-item">
                        <div class="feature-icon"><?= Image::render('/assets/images/about/svg/experience.svg'); ?><h4 class="feature-title"><strong>Langjährige Erfahrung:</strong></h4></div>
                        
                        <p class="feature-description">Mit einer tief verwurzelten Erfahrung in der Umzugs- und Transportbranche sind wir stolz darauf, auf jahrzehntelange Expertise zurückblicken zu können. Diese Erfahrung ermöglicht es uns, selbst die komplexesten Projekte mit Leichtigkeit zu bewältigen.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon"><?= Image::render('/assets/images/about/svg/abordare.svg'); ?><h4 class="feature-title"><strong>Kundenzentrierter Ansatz:</strong></h4></div>
                        <p class="feature-description">Wir verrichten unser Arbeit so, das es für unsere Kunden angenehm und unkompliziert bleibt. Bei Fragen stehen wir Ihnen immer zur Verfügung</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon"><?= Image::render('/assets/images/about/svg/service.svg'); ?><h4 class="feature-title"><strong>Vollständiger Service:</strong></h4></div>
                        <p class="feature-description">Von der Planung bis zur Lieferung bieten wir umfassende Dienstleistungen, die alle Aspekte Ihres Projekts abdecken. Unser Full-Service-Ansatz sorgt für Komfort und Effizienz, unabhängig von der Größe oder Komplexität des Auftrags.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon"><?= Image::render('/assets/images/about/svg/fursoge.svg'); ?><h4 class="feature-title"><strong>Fürsorge und Sorgfalt:</strong></h4></div>
                        <p class="feature-description">Jeder Auftrag wird von uns mit größter Sorgfalt und Verantwortungsbewusstsein ausgeführt. Wir achten auf jedes Detail, um höchste Qualität und Sicherheit in allen Prozessen zu gewährleisten.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon"><?= Image::render('/assets/images/about/svg/inovation.svg'); ?><h4 class="feature-title"><strong>Innovation und Nachhaltigkeit:</strong></h4></div>
                        <p class="feature-description">Wir investieren kontinuierlich in moderne Technologie und umweltfreundliche Praktiken, um sicherzustellen, dass wir stets auf dem neuesten Stand sind und gleichzeitig unsere Verantwortung für die Umwelt wahrnehmen.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon"><?= Image::render('/assets/images/about/svg/vertrauen.svg'); ?><h4 class="feature-title"><strong>Vertrauen und Zuverlässigkeit:</strong></h4></div>
                        <p class="feature-description">Auf uns ist Verlass: Wir halten Zusagen ein, arbeiten transparent und stehen für eine verlässliche Kommunikation sowie termingerechte Ausführung.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

