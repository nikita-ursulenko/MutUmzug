<?php
// Определяем корень проекта (теперь на 3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';

// Мета-теги для этой страницы
$page_title = 'Lagerhaus und Einlagerung - MUT Umzüge & Transport Wiesbaden';
$page_description = 'Professionelle Lagerhausdienstleistungen von MUT Umzüge & Transport. Sicher, komfortabel und flexibel – Ihre Güter in sicheren Händen.';
$page_keywords = 'Lagerhaus, Einlagerung, Lager, Wiesbaden, Umzugsunternehmen';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="lagerhaus-hero-section">
        <div class="lagerhaus-hero-background"></div>
        <div class="lagerhaus-hero-overlay"></div>
        <div class="lagerhaus-hero-title-container">
            <div class="lagerhaus-hero-title-wrapper">
                <h1 class="lagerhaus-hero-title">Lagerhaus und Einlagerung mit MUT Umzüge & Transport – Sicher, Komfortabel und Flexibel</h1>
            </div>
        </div>
        <div class="lagerhaus-hero-bottom-container">
            <div class="lagerhaus-hero-bottom-row">
                <div class="lagerhaus-hero-text-column">
                    <div class="lagerhaus-hero-text-block">
                        <p class="lagerhaus-hero-question">Benötigen Sie eine sichere und komfortable Lösung für die Einlagerung Ihrer Güter?</p>
                        <p class="lagerhaus-hero-subtitle">Lagerhaus und Einlagerung mit MUT Umzüge & Transport – Sicher, Komfortabel und Flexibel.</p>
                        <p class="lagerhaus-hero-description">Bei MUT Umzüge & Transport bieten wir Ihnen professionelle Lagerhausdienstleistungen, um Ihre persönlichen oder geschäftlichen Gegenstände sicher und flexibel zu lagern. Unser modernes Lagerhaus gewährleistet eine zuverlässige Aufbewahrung Ihrer Güter, sei es für kurze oder längere Zeiträume.</p>
                    </div>
                </div>
                <div class="lagerhaus-hero-button-column">
                    <div class="lagerhaus-hero-button-wrapper">
                        <?= Button::render('Hier zur Umzugsplanung', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>

    <!-- Our Warehouse Solutions Section -->
    <section class="lagerhaus-content-section">
        <div class="container">
            <div class="lagerhaus-two-column">
                <div class="lagerhaus-text-column">
                    <h3 class="lagerhaus-section-title">Unsere Lagerhauslösungen:</h3>
                    <p class="lagerhaus-text">Unser Lagerhaus bietet die ideale Umgebung für die Einlagerung verschiedenster Güter, sei es Haushaltsgegenstände, Büromöbel, Waren oder Archive.</p>
                    <p class="lagerhaus-text">Wir stellen Ihnen maßgeschneiderte Lagerflächen zur Verfügung, die Ihren individuellen Anforderungen gerecht werden.</p>
                    <div class="lagerhaus-button-wrapper">
                        <?= Button::render('JETZT DEN ERSTEN SCHRITT MACHEN', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
                <div class="lagerhaus-image-column">
                    <div class="lagerhaus-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/lagerhouse2/unsere.png'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>

    <!-- Security Section -->
    <section class="lagerhaus-content-section">
        <div class="container">
            <div class="lagerhaus-two-column lagerhaus-reverse">
                <div class="lagerhaus-text-column">
                    <h3 class="lagerhaus-section-title">Sicherheit und Schutz Ihrer Güter:</h3>
                    <p class="lagerhaus-text">Die Sicherheit Ihrer eingelagerten Güter hat für uns höchste Priorität.</p>
                    <p class="lagerhaus-text">Unser Lagerhaus ist mit modernen Sicherheitssystemen ausgestattet, darunter Videoüberwachung, Alarmanlagen und Zugangskontrollen. Ihr Eigentum ist bei uns in sicheren Händen.</p>
                    <div class="lagerhaus-button-wrapper">
                        <?= Button::render('Mit Experten planen', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
                <div class="lagerhaus-image-column">
                    <div class="lagerhaus-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/lagerhouse2/sicherheit.png'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>

    <!-- Packaging Section -->
    <section class="lagerhaus-content-section">
        <div class="container">
            <div class="lagerhaus-two-column">
                <div class="lagerhaus-text-column">
                    <h3 class="lagerhaus-section-title">Verpackung und Schutz:</h3>
                    <p class="lagerhaus-text">Unsere geschulten Mitarbeiter verpacken Ihre Gegenstände sorgfältig und verwenden hochwertiges Verpackungsmaterial, um einen sicheren Transport zu gewährleisten.</p>
                    <p class="lagerhaus-text">Zudem achten wir darauf, dass jeder Artikel individuell geschützt wird, um Beschädigungen während des Transports zuverlässig zu vermeiden.</p>
                    <p class="lagerhaus-text">Egal, ob Sie Ihre Güter für kurze oder langfristige Zeiträume einlagern möchten, wir passen uns Ihren Bedürfnissen an.</p>
                    <p class="lagerhaus-text">Sie können sich auf uns verlassen, wenn es um die flexible Einlagerung Ihrer Güter geht.</p>
                    <div class="lagerhaus-button-wrapper">
                        <?= Button::render('Unverbindlich beraten lassen', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
                <div class="lagerhaus-image-column">
                    <div class="lagerhaus-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/lagerhouse2/verpackung.png'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>

    <!-- Security Section 2 -->
    <section class="lagerhaus-content-section">
        <div class="container">
            <div class="lagerhaus-two-column lagerhaus-reverse">
                <div class="lagerhaus-text-column">
                    <h3 class="lagerhaus-section-title">Sicherheit und Schutz Ihrer Güter:</h3>
                    <p class="lagerhaus-text">Die Sicherheit Ihrer eingelagerten Güter hat für uns höchste Priorität.</p>
                    <p class="lagerhaus-text">Unser Lagerhaus ist mit modernen Sicherheitssystemen ausgestattet, darunter Videoüberwachung, Alarmanlagen und Zugangskontrollen. Ihr Eigentum ist bei uns in sicheren Händen.</p>
                    <div class="lagerhaus-button-wrapper">
                        <?= Button::render('Profitieren Sie von unserer Erfahrung', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
                <div class="lagerhaus-image-column">
                    <div class="lagerhaus-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/lagerhouse2/schutz.jpg'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>

    <!-- Cleanliness Section -->
    <section class="lagerhaus-content-section">
        <div class="container">
            <div class="lagerhaus-two-column">
                <div class="lagerhaus-text-column">
                    <h3 class="lagerhaus-section-title">Sauberkeit und Klimatisierung:</h3>
                    <p class="lagerhaus-text">Unser Lagerhaus wird regelmäßig gereinigt und gepflegt, um optimale Bedingungen für die Aufbewahrung Ihrer Güter zu gewährleisten.</p>
                    <p class="lagerhaus-text">Darüber hinaus bieten wir klimatisierte Lagerflächen, um empfindliche Gegenstände vor Temperaturschwankungen zu schützen.</p>
                    <div class="lagerhaus-button-wrapper">
                        <?= Button::render('In einer Minute zum Umzugsangebot', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
                <div class="lagerhaus-image-column">
                    <div class="lagerhaus-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/lagerhouse2/sauberkeit.jpg'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>

    <!-- Easy Access Section -->
    <section class="lagerhaus-content-section">
        <div class="container">
            <div class="lagerhaus-two-column lagerhaus-reverse">
                <div class="lagerhaus-text-column">
                    <h3 class="lagerhaus-section-title">Sicherheit und Schutz Ihrer Güter:</h3>
                    <p class="lagerhaus-text">Die Sicherheit Ihrer eingelagerten Güter hat für uns höchste Priorität.</p>
                    <p class="lagerhaus-text">Unser Lagerhaus ist mit modernen Sicherheitssystemen ausgestattet, darunter Videoüberwachung, Alarmanlagen und Zugangskontrollen. Ihr Eigentum ist bei uns in sicheren Händen.</p>
                    <div class="lagerhaus-button-wrapper">
                        <?= Button::render('Profitieren Sie von unserer Erfahrung', '/kontakt/', 'cyan'); ?>
                    </div>
                </div>
                <div class="lagerhaus-image-column">
                    <div class="lagerhaus-image-wrapper">
                        <?= Image::render('/assets/images/lagerhouse/lagerhouse2/gruter.jpg'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider with Logo -->
    <section class="section-divider">
        <div class="divider-line"></div>
        <div class="divider-logo">
            <?= Image::render('/assets/images/logo-v2.svg'); ?>
        </div>
        <div class="divider-line"></div>
    </section>
    
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

