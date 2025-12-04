<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSectionWhite.php';
require_once $rootDir . '/components/AlternatingSection.php';
require_once $rootDir . '/components/Advantages.php';
require_once $rootDir . '/components/Reviews.php';
require_once $rootDir . '/components/FAQ.php';
require_once $rootDir . '/components/FinalCTA.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSectionWhite::render(
        'Umzugsservice Flörsheim – Ihr zuverlässiger Partner für sorgenfreie Umzüge',
        'Sie planen einen Umzug in Flörsheim oder Umgebung? Mit dem <strong>Umzugsservice Flörsheim</strong> von <strong>MUT Umzüge & Transport</strong> sind Sie bestens beraten – ob privat oder gewerblich. Wir bieten Ihnen individuelle Lösungen für jeden Umzugswunsch – professionell, flexibel und zum fairen Preis.',
        [
            'ratings' => [
                '/assets/images/main/svg/myhammer-bewertung.svg',
                '/assets/images/main/svg/google-bewertung.svg'
            ],
            'buttons' => [
                ['text' => 'Angebot anfragen', 'href' => '/kontakt/', 'color' => 'primary'],
                ['text' => 'Rückruf anfordern', 'href' => '/kontakt/', 'color' => 'primary']
            ],
            'allow_html' => true
        ]
    ); ?>

    <!-- Content Section -->
    <?= AlternatingSection::render(
        'Rundum-Service für Ihren Umzug in Flörsheim',
        [
            'Mit unserem erfahrenen Team begleiten wir Sie durch alle Phasen Ihres Umzugs: von der ersten Planung über die Organisation bis hin zum sicheren Transport Ihres Inventars. Dabei spielt es keine Rolle, ob Sie als Privatperson, Unternehmen oder Senior umziehen – wir passen unseren Service an Ihre Anforderungen an.',
            'Auch bei Seniorenumzügen stehen wir Ihnen mit viel Einfühlungsvermögen und Geduld zur Seite. Für Gewerbekunden entwickeln wir maßgeschneiderte Konzepte, damit Ihr Geschäftsbetrieb möglichst unterbrechungsfrei weiterlaufen kann.',
            'Ein besonderes Plus: Wir helfen Ihnen dabei, Umzugskosten transparent zu vergleichen, damit Sie von Anfang an Klarheit über Ihre Investition haben – ganz ohne versteckte Gebühren.'
        ],
        '/assets/images/einzugsgebiete/florsheim/most-florsheim.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Umzugslösungen – für Privatpersonen, Senioren, Firmen und internationale Umzüge',
                'Sicherer Transport von Möbeln, Technik, Akten & sensiblen Gegenständen',
                'Flexibilität & kurzfristige Einsatzbereitschaft, auch bei speziellen Anforderungen',
                'Kompetente Beratung & professionelle Durchführung durch erfahrene Umzugshelfer'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So läuft Ihr Umzug mit MUT Umzüge & Transport in Flörsheim ab',
        [
            'Bereits bei der ersten Kontaktaufnahme nehmen wir uns Zeit für Ihre Wünsche. Gemeinsam erstellen wir einen Umzugsplan, der exakt auf Ihren Zeitrahmen, das Umzugsvolumen und den Materialbedarf abgestimmt ist.',
            'Ob <strong>Firmenumzug</strong>, bei dem Termintreue und Effizienz entscheidend sind, oder ein <strong>einfühlsamer Seniorenumzug</strong> – unser Team arbeitet zuverlässig und mit höchstem Respekt gegenüber Ihren persönlichen Anliegen.',
            'Am Umzugstag kümmern wir uns um den kompletten Ablauf: sorgfältiges Verpacken, sicherer Transport, pünktliche Ankunft. Durch die Möglichkeit, <strong>Umzugspreise im Vorfeld zu vergleichen</strong>, haben Sie Ihre Kosten stets im Blick.'
        ],
        '/assets/images/einzugsgebiete/florsheim/function-florsheim.png',
        'right',
        [
            'section_class' => 'europa-umzug-how-section',
            'wrapper_class' => 'europa-umzug-how-wrapper',
            'image_column_class' => 'europa-umzug-how-image-column',
            'text_column_class' => 'europa-umzug-how-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-how-text'
        ]
    ); ?>

    <!-- Perfect For Section -->
    <?= AlternatingSection::render(
        'Für Privat- und Gewerbeumzüge in Flörsheim optimal aufgestellt',
        [
            'Unsere Umzugsservices sind speziell darauf ausgelegt, <strong>den Bedürfnissen von privaten Haushalten und Unternehmen in Flörsheim gerecht zu werden</strong>. Ob Sie eine kleine Wohnung oder ein ganzes Bürogebäude umziehen möchten – wir finden die passende Lösung.',
            'Für Senioren übernehmen wir auf Wunsch auch Zusatzleistungen wie das Ein- und Auspacken sowie das Möbelstellen am neuen Wohnort – mit größter Sorgfalt und Rücksichtnahme.',
            'Gewerbekunden profitieren von strukturierter Planung und einer <strong>reibungslosen Umsetzung</strong>, damit Ihr Team schnell am neuen Standort arbeitsfähig ist.'
        ],
        '/assets/images/einzugsgebiete/florsheim/box-florsheim.png',
        'left',
        [
            'section_class' => 'europa-umzug-perfect-section',
            'wrapper_class' => 'europa-umzug-perfect-wrapper',
            'image_column_class' => 'europa-umzug-perfect-image-column',
            'text_column_class' => 'europa-umzug-perfect-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-perfect-text'
        ]
    ); ?>

    <!-- Advantages Section - All 5 blocks -->
    <section class="advantages-section advantages-full-section">
        <div class="container">
            <h2 class="advantages-title">Ihre Vorteile mit dem Umzugsservice Flörsheim</h2>
            
            <!-- First Row - 3 blocks -->
            <div class="process-steps">
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                    </div>
                    <h3 class="process-title">Detaillierte Umzugsplanung</h3>
                    <p class="process-description">exakt zugeschnitten auf Ihre Bedürfnisse</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/contact.svg'); ?>
                    </div>
                    <h3 class="process-title">Faire und transparente Preise</h3>
                    <p class="process-description">keine versteckten Kosten</p>
                </div>
                <div class="process-step">
                    <div class="process-icon">
                        <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                    </div>
                    <h3 class="process-title">Zuverlässiges</h3>
                    <p class="process-description">Team mit langjähriger Erfahrung</p>
                </div>
            </div>

            <!-- Second Row - 2 blocks -->
            <div class="advantages-bottom-wrapper">
                <div class="advantages-bottom-margin">
                    <div class="advantages-bottom-card">
                        <div class="advantages-bottom-content">
                            <div class="advantages-bottom-icon-wrapper">
                                <div class="advantages-bottom-icon">
                                    <?= Image::render('/assets/images/main/svg/angebot.svg'); ?>
                                </div>
                            </div>
                            <div class="advantages-bottom-text-wrapper">
                                <h3 class="advantages-bottom-title">Sicherer Transport</h3>
                                <p class="advantages-bottom-description">inklusive Verpackungsmaterial und Versicherung</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="advantages-bottom-margin">
                    <div class="advantages-bottom-card">
                        <div class="advantages-bottom-content">
                            <div class="advantages-bottom-icon-wrapper">
                                <div class="advantages-bottom-icon">
                                    <?= Image::render('/assets/images/main/svg/delivery.svg'); ?>
                                </div>
                            </div>
                            <div class="advantages-bottom-text-wrapper">
                                <h3 class="advantages-bottom-title">VAT-Form-Unterstützung für US- und NATO-Angehörige –</h3>
                                <p class="advantages-bottom-description">steuerfrei umziehen</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Button at the bottom -->
            <div class="process-cta">
                <?= Button::render('Angebot anfragen', '/kontakt/', 'primary'); ?>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <?= Reviews::render(
        '',
        null,
        [
            [
                'text' => 'Absolut zuverlässig und professionell! Mein Umzug war stressfrei und perfekt organisiert. Das Team war pünktlich, freundlich und effizient. Ich bin begeistert von diesem Service!',
                'author' => 'Urbs',
            ],
            [
                'text' => 'Hervorragender Service von Anfang bis Ende! Alle meine Möbel wurden sicher und ohne Schäden transportiert. Die Mitarbeiter waren äußerst hilfsbereit und kompetent. Ich empfehle MUT Umzüge jedem weiter!',
                'author' => 'Fam. Adams'
            ],
            [
                'text' => 'Von der Planung bis zur Umsetzung einfach perfekt! Das Team war stets pünktlich und sorgfältig im Umgang mit meinen Sachen. Ich hatte keinen Grund zur Sorge.',
                'author' => 'Inka'
            ]
        ],
        [
            'background_color' => '#f2f5f7',
            'section_style' => 'padding-top: 0;'
        ]
    );
    ?>

    <!-- FAQ Section -->
    <?= FAQ::render(
        'Häufige Fragen zum Umzug in Flörsheim',
        null,
        [
            [
                'question' => 'Was beinhaltet der Umzugsservice Flörsheim von MUT Umzüge & Transport?',
                'answer' => 'Unser Umzugsservice Flörsheim umfasst alles, was Sie für einen reibungslosen Umzug benötigen. Von der Umzugsplanung bis zum sicheren Transport Ihrer Möbel und Kisten – wir kümmern uns um jeden Schritt, egal ob es sich um einen Gewerbeumzug oder einen Seniorenumzug handelt.'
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
                'answer' => 'Ja, wir bieten Ihnen eine umfassende Umzugsberatung. Dabei helfen wir Ihnen, die besten Entscheidungen für Ihren Umzugsservice Flörsheim zu treffen, sei es bei der Auswahl des richtigen Datums oder bei der Umzugsplanung.'
            ],
            [
                'question' => 'Kann ich den Umzug auch kurzfristig buchen?',
                'answer' => 'Ja, wir bieten auch kurzfristige Termine für Ihren Umzugsservice Flörsheim an. Kontaktieren Sie uns einfach, und wir finden eine Lösung, die zu Ihrem Zeitplan passt, auch wenn der Umzug dringend ansteht.'
            ],
            [
                'question' => 'Wie viele Umzugshelfer benötige ich?',
                'answer' => 'Die Anzahl der Umzugshelfer hängt vom Umfang des Umzugs ab. Bei einem Gewerbeumzug oder einem größeren Umzug planen wir die optimale Anzahl an Helfern in der Umzugsplanung, um den Umzug schnell und effizient durchzuführen.'
            ],
            [
                'question' => 'Gibt es eine Mindestbuchungsdauer für den Umzugsservice Flörsheim?',
                'answer' => 'Es gibt keine Mindestbuchungsdauer für unseren Umzugsservice Flörsheim, aber je früher Sie uns buchen, desto besser können wir Ihnen bei der Planung und den Preisen entgegenkommen. Wir bieten flexible Zeitrahmen, die Ihren Anforderungen entsprechen.'
            ],
            [
                'question' => 'Was passiert, wenn während des Umzugs Schäden auftreten?',
                'answer' => 'Unsere erfahrenen Mitarbeiter sorgen dafür, dass während des Umzugsservice Flörsheim keine Schäden entstehen. Sollte dennoch etwas zu Bruch gehen, ist unser Unternehmen versichert, sodass Sie sich keine Sorgen machen müssen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt kostenloses Angebot für Ihren Umzug in Flörsheim anfordern!',
        [
            'Nutzen Sie den umfassenden Umzugsservice Flörsheim von MUT Umzüge & Transport, um Ihren Umzug professionell und entspannt zu gestalten. Wir begleiten Sie bei jedem Schritt – ob bei einem Privatumzug, einem Seniorenumzug oder einem Gewerbeumzug.',
            'Jetzt unverbindlich Kontakt aufnehmen • Persönliches Angebot erhalten • Sorgenfrei umziehen – mit MUT Umzüge & Transport'
        ],
        [
            'text' => 'Jetzt Rückruf anfordern',
            'href' => '/kontakt/',
            'color' => 'primary'
        ],
        [
            'section_class' => 'final-cta-section',
            'background_color' => '#f2f5f7'
        ]
    );
    ?>
</main>

<?php
require_once $rootDir . '/Layout/footer.php';
?>

