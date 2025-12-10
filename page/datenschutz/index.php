<?php
// Определяем корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/PrivacyHeroSection.php';
require_once $rootDir . '/components/PrivacyCTASection.php';

// Мета-теги автоматически загружаются из config/pages/datenschutz/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <?= PrivacyHeroSection::render([
        'section_class' => 'privacy-hero-section',
        'title' => 'Datenschutzerklärung',
        'last_update' => '26. Juni 2025'
    ]); ?>
    
    <section class="privacy-content-section">
        <div class="container">
            <div class="privacy-content-wrapper">
                <div class="privacy-content">
                    <h2>Erhebung personenbezogener Daten</h2>
                    
                    <p>Alle Lorem-Ipsum-Generatoren im Internet neigen dazu, vordefinierte Fragmente nach Bedarf zu wiederholen, was dies zum ersten echten Generator im Internet macht. Er verwendet ein Wörterbuch mit über 200 lateinischen Wörtern, kombiniert mit einer Reihe von Modellsatzstrukturen, um ein Lorem Ipsum zu generieren, das vernünftig aussieht. Daher ist das generierte Lorem Ipsum immer frei von Wiederholungen, eingefügtem Humor oder uncharakteristischen Wörtern usw.</p>
                    <span style="margin-left: 20px; display: block;">

                        <p>Es gibt viele Varianten der verfügbaren Lorem-Ipsum-Passagen.</p>
                        
                        <p>Iusto odio dignissimos ducimus qui blanditiis.</p>
                        
                        <p>Praesentium voluptatum deleniti atque.</p>
                        
                        <p>Quas molestias excepturi sint occaecati.</p>
                    </span>
                    
                    <p>Der Standard-Lorem-Ipsum-Absatz, der seit den 1500er Jahren verwendet wird, ist unten für Interessierte wiedergegeben. Die Abschnitte 1.10.32 und 1.10.33 aus „de Finibus Bonorum et Malorum" von Cicero werden ebenfalls in ihrer <em>exakten ursprünglichen Form</em> wiedergegeben, begleitet von englischen Versionen aus der Übersetzung von H. Rackham aus dem Jahr 1914.</p>
                    
                    <h2>Weitergabe personenbezogener Daten</h2>
                    
                    <p>Es gibt viele Varianten von Lorem-Ipsum-Passagen, aber die Mehrheit hat Änderungen in irgendeiner Form erfahren, durch eingefügten Humor oder zufällige Wörter, die nicht im Entferntesten glaubwürdig erscheinen. Wenn Sie beabsichtigen, eine Lorem-Ipsum-Passage zu verwenden, müssen Sie sicherstellen, dass nichts Peinliches <strong>in der Mitte des Textes versteckt</strong> ist. Alle Lorem-Ipsum-Generatoren im Internet neigen dazu, vordefinierte Fragmente nach Bedarf zu wiederholen, was dies zum ersten echten Generator im Internet macht. Er verwendet ein Wörterbuch mit über 200 lateinischen Wörtern, kombiniert mit einer Handvoll Modellsatzstrukturen, um ein Lorem Ipsum zu generieren, das vernünftig aussieht. Daher ist das generierte Lorem Ipsum immer frei von Wiederholungen, eingefügtem Humor oder uncharakteristischen Wörtern usw.</p>
                    
                    <p>Es wurde in den 1960er Jahren mit der Veröffentlichung von Letraset-Blättern populär, die Lorem-Ipsum-Passagen enthielten, und kürzlich mit Desktop-Publishing-Software wie Aldus PageMaker, die Versionen von Lorem Ipsum enthält.</p>
                    <span style="margin-left: 20px; display: block;">
                        <p>manchmal absichtlich.</p>
                        
                        <p>Klassische lateinische Literatur aus 45 v. Chr.</p>
                        
                        <p>Die Extreme des Guten und Bösen.</p>
                        
                        <p>Dieses Buch ist ein Traktat über die Theorie.</p>
                    </span>
                    
                    <p>Kombiniert mit einer Reihe von Modellsatzstrukturen, um ein Lorem Ipsum zu generieren, das vernünftig aussieht. Daher ist das generierte Lorem Ipsum immer frei von Wiederholungen, eingefügtem Humor oder uncharakteristischen Wörtern usw.</p>
                </div>
            </div>
        </div>
    </section>
    
    <?= PrivacyCTASection::render([
        'section_class' => 'privacy-cta-section',
        'image' => '/assets/images/privacy-policy/cta.jpg',
        'badge' => 'Starten Sie Ihre Reise',
        'title' => 'Sind Sie bereit, stressfrei umzuziehen?',
        'button_text' => 'Buchen Sie jetzt Ihren Umzug',
        'button_link' => '/kontakt/',
        'link_text' => 'Kostenloses Angebot erhalten',
        'link_url' => '/kontakt/'
    ]); ?>
</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

