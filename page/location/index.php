<?php
// Определяем корень проекта
// Файл находится в: /page/location/index.php
// __DIR__ = /page/location
// dirname(dirname(__DIR__)) = корень проекта
$rootDir = dirname(dirname(__DIR__));

// Подключаем компоненты
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/ServiceHeroSection.php';
require_once $rootDir . '/components/AboutCTASection.php';
require_once $rootDir . '/components/FAQ.php';
require_once $rootDir . '/components/ContactForm.php';

// Мета-теги автоматически загружаются из config/pages/location/meta.json

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
<?= ServiceHeroSection::render(
        'Orte, in denen wir arbeiten',
        'Wir kommen aus Wiesbaden und bieten unsere Dienstleistungen auch in den folgenden Städten an:',
        '',
        [
            [
                'image' => '/assets/images/location/taunus.png',
                'image_alt' => 'Taunus - MUT Umzüge & Transport',
                'title' => 'Taunus',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/location/rheingau.png',
                'image_alt' => 'Rheingau - MUT Umzüge & Transport',
                'title' => 'Rheingau',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/location/rheinhessen.png',
                'image_alt' => 'Rheinhessen - MUT Umzüge & Transport',
                'title' => 'Rheinhessen',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/location/frankfurt-main-taunus.png',
                'image_alt' => 'Frankfurt / Main-Taunus - MUT Umzüge & Transport',
                'title' => 'Frankfurt / Main-Taunus',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/location/frankfurt.png',
                'image_alt' => 'Frankfurt - MUT Umzüge & Transport',
                'title' => 'Frankfurt',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/location/wetterau.png',
                'image_alt' => 'Wetterau - MUT Umzüge & Transport',
                'title' => 'Wetterau',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ],
            [
                'image' => '/assets/images/location/darmstadt.png',
                'image_alt' => 'Darmstadt - MUT Umzüge & Transport',
                'title' => 'Darmstadt',
                'description' => '',
                'title_align' => 'center',
                'button_text' => 'Angebot Anfordern',
                'button_link' => '/kontakt/'
            ]
        ],
        [
            'section_class' => 'service-hero-section'
        ]
    ); ?>

<?= AboutCTASection::render(
        'Sparen Sie Zeit – erhalten Sie Ihr Angebot in wenigen Minuten.',
        'Angebot anfordern',
        '/kontakt/',
        '/assets/images/cta.jpg',
        [
            'section_class' => 'about-cta-section',
            'background_color' => '#ffffff'
        ]
    ); ?>

    <?= FAQ::render(
        'Häufig gestellte Fragen',
        null,
        [
            [
                'question' => 'Was kostet ein Umzug mit MUT Umzüge & Transport?',
                'answer' => 'Die Kosten für Ihren Umzug hängen von Faktoren wie der Entfernung, dem Umfang des Möbeltransports und den benötigten Umzugsservices ab. Unser Team erstellt Ihnen gerne ein unverbindliches Angebot für Ihren Umzug mit dem Umzugsunternehmen Wiesbaden.',
                'open' => true
            ],
            [
                'question' => 'Bietet MUT Umzüge & Transport auch internationale Umzüge an?',
                'answer' => 'Ja, wir organisieren internationale Umzüge und übernehmen die gesamte Planung und den sicheren Möbeltransport für Sie. Egal, ob innerhalb Europas oder Übersee – MUT Umzüge & Transport ist Ihr zuverlässiger Partner.'
            ],
            [
                'question' => 'Welche Leistungen bietet Ihr Umzugsservice in Wiesbaden an?',
                'answer' => 'Unser Umzugsservice Wiesbaden umfasst alles, was Sie für einen reibungslosen Umzug benötigen, von der Verpackung bis zum Möbeltransport. MUT Umzüge & Transport passt den Service individuell an Ihre Bedürfnisse an.'
            ],
            [
                'question' => 'Kann ich den Umzug auch nur für bestimmte Möbel buchen?',
                'answer' => 'Selbstverständlich können Sie auch nur den Möbeltransport für einzelne Stücke buchen. MUT Umzüge & Transport bietet flexible Lösungen, sodass Sie nur die Leistungen nutzen, die Sie wirklich benötigen.'
            ],
            [
                'question' => 'Kümmert sich MUT Umzüge & Transport um den Umzug innerhalb von Frankfurt?',
                'answer' => 'Ja, wir übernehmen gerne Ihren Umzug Frankfurt und sorgen für einen sicheren Möbeltransport in die neue Wohnung oder das Büro. Unsere Umzugsfirma ist auch in Frankfurt für Sie da.'
            ],
            [
                'question' => 'Bietet MUT Umzüge & Transport auch Verpackungsmaterial und Hilfe beim Packen an?',
                'answer' => 'Ja, wir stellen Ihnen auf Wunsch Verpackungsmaterial zur Verfügung und helfen Ihnen beim sicheren Packen Ihrer Möbel. So bleibt Ihr Umzug mit MUT Umzüge & Transport sicher und stressfrei.'
            ],
            [
                'question' => 'Wie lange im Voraus sollte ich meinen Umzug bei MUT Umzüge & Transport buchen?',
                'answer' => 'Für einen reibungslosen Ablauf empfehlen wir, Ihren Umzug so früh wie möglich zu buchen. Besonders in der Hauptsaison ist unser Umzugsservice Wiesbaden schnell ausgebucht.'
            ],
            [
                'question' => 'Kann MUT Umzüge & Transport auch meinen Umzug in Mainz übernehmen?',
                'answer' => 'Ja, wir bieten Ihnen einen umfassenden Umzug Mainz-Service und übernehmen den gesamten Möbeltransport bis zu Ihrer neuen Adresse in Mainz oder Umgebung. Vertrauen Sie auf unsere Erfahrung in der Region.'
            ],
            [
                'question' => 'Übernimmt MUT Umzüge & Transport auch Firmenumzüge?',
                'answer' => 'Ja, wir haben viel Erfahrung mit Firmenumzügen und bieten eine umfassende Unterstützung. Unser Umzugsservice sorgt dafür, dass der Möbeltransport und die Einrichtung Ihrer Büros reibungslos verlaufen.'
            ],
            [
                'question' => 'Kann ich meinen Umzug auch ins europäische Ausland buchen?',
                'answer' => 'MUT Umzüge & Transport bietet einen zuverlässigen europaweiten Umzug-Service. Wir übernehmen die gesamte Organisation und den sicheren Möbeltransport, sodass Ihr Umzug innerhalb Europas stressfrei verläuft.'
            ]
        ],
        [
            'section_class' => 'faq-section',
            'badge' => 'Brauchen Sie Hilfe?',
            'container_class' => 'faq-container container'
        ]
    );
    ?>

    <?= ContactForm::render(
        'Kontaktieren Sie uns',
        'Senden Sie uns Ihre Anfrage – wir melden uns zeitnah zurück und besprechen alle Details zu Ihrem Umzug.',
        [
            'address' => 'Chisinau, Republic of Moldova',
            'phone' => '061 123 456',
            'email' => 'example123@gmail.com'
        ],
        [
            'section_class' => 'contact-form-section'
        ]
    );
    ?>

</main>

<?php
// Подключаем footer
require_once $rootDir . '/Layout/footer.php';
?>

