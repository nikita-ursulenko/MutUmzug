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
        'Überseeumzug Wiesbaden – Ihr Partner für stressfreie Umzüge mit MUT Umzüge & Transport',
        'Planen Sie einen Überseeumzug <a href="https://de.wikipedia.org/wiki/Wiesbaden" target="_blank" rel="noopener" class="text-link">Wiesbaden</a>? <a href="/" class="text-link">MUT Umzüge & Transport</a> hilft Ihnen mit professionellem Service beim Umzug nach Übersee. Wir bieten Ihnen alles rund um den Internationalen Seetransport, die Übersee-Umzugsspedition und den Fernumzug Übersee.',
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

    <!-- About Section -->
    <?= AlternatingSection::render(
        'ALLES ÜBER ÜBERSEEUMZUG WIESBADEN',
        [
            'Ein Überseeumzug aus Wiesbaden ist eine große Herausforderung, aber mit der Unterstützung von MUT Umzüge & Transport wird der Prozess unkompliziert und stressfrei. Ob aus beruflichen oder privaten Gründen – wir bieten Ihnen alles, was Sie für einen reibungslosen Umzug benötigen. Erfahrene Experten begleiten Sie von der ersten Planung bis zum endgültigen Ziel und kümmern sich um alles, von der sicheren Verpackung Ihrer Habseligkeiten bis zum Internationalen Seetransport.',
            'Ein Überseeumzug erfordert eine detaillierte Organisation, die viele logistische Aspekte von Zollbestimmungen bis zu den besten Transportrouten umfasst. Wir helfen Ihnen dabei, den richtigen Plan zu erstellen, um Ihre Sorgen zu lindern. Unser Service beinhaltet eine Übersee-Umzugsspedition, die eine zuverlässige Ausführung gewährleistet. Wir bieten auch Unterstützung für Fernumzug Übersee und überbrücken große Entfernungen mit großer Sorgfalt und Effizienz. Vertrauen Sie auf unsere Erfahrung, um Ihren Wiesbaden Überseeumzug problemlos zu gestalten.'
        ],
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/map.png',
        'left',
        [
            'section_class' => 'europa-umzug-about-section',
            'wrapper_class' => 'europa-umzug-about-wrapper',
            'image_column_class' => 'europa-umzug-about-image-column',
            'text_column_class' => 'europa-umzug-about-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-about-text',
            'list' => [
                'Individuelle Lösungen für jeden Umzug – lokal und international.',
                'Sicherer Transport von Möbeln, Elektronik und empfindlichen Gegenständen.',
                'Erfahrene Umzugsprofis, die ihre Arbeit beherrschen.',
                'Flexibilität bei kurzfristigen Anfragen und besonderen Anforderungen.'
            ],
            'list_class' => 'europa-umzug-features-list'
        ]
    ); ?>

    <!-- How It Works Section -->
    <?= AlternatingSection::render(
        'So funktioniert unsere Überseeumzug Wiesbaden',
        [
            'Ein Überseeumzug Wiesbaden mit MUT Umzüge & Transport ist gut durchdacht und strukturiert. Vom ersten Beratungsgespräch bis zum endgültigen Zielort sorgen wir für einen reibungslosen Ablauf. Zunächst beginnen wir mit einer detaillierten Planung Ihres Umzugs nach Übersee, bei der wir alle Ihre Wünsche und Anforderungen berücksichtigen. Gemeinsam erstellen wir einen individuellen Zeitplan und klären alle wichtigen Fragen zum Internationalen Seetransport, um Ihre Möbel und persönlichen Gegenstände sicher und effizient ans Ziel zu bringen.',
            'Unsere erfahrene Übersee-Umzugsspedition übernimmt den gesamten logistischen Ablauf. Wir kümmern uns um die Verpackung, den Transport und den Zoll, damit Sie sich auf das Wesentliche konzentrieren können. Der Fernumzug Übersee wird von uns mit größter Sorgfalt durchgeführt, egal, ob es sich um kleine oder große Entfernungen handelt. Wir wählen die besten Transportmethoden aus und garantieren, dass alles termingerecht und sicher ankommt. Mit MUT Umzüge & Transport wird Ihr Überseeumzug Wiesbaden zu einer sorgenfreien Erfahrung.'
        ],
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/function.png',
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
        'Überseeumzug Wiesbaden: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Ein Überseeumzug Wiesbaden mit MUT Umzüge & Transport ist speziell auf die Bedürfnisse von Privatkunden und Unternehmen zugeschnitten. Ganz gleich, ob Sie als Privatperson ins Ausland ziehen oder als Unternehmen einen Umzug nach Übersee organisieren müssen – wir bieten Ihnen maßgeschneiderte Lösungen. Für Privatkunden bedeutet dies eine stressfreie Planung und Durchführung ihres Umzugs, bei dem wir uns um alle Details kümmern, von der Verpackung bis hin zum Internationalen Seetransport.',
            'Für Unternehmen ist ein Fernumzug Übersee oft mit komplexen Anforderungen verbunden. Wir sorgen dafür, dass Ihr Umzug effizient und ohne Unterbrechungen im Geschäftsbetrieb verläuft. Unsere Übersee-Umzugsspedition übernimmt alle logistischen Aufgaben, damit Ihre Mitarbeiter schnell und sicher an ihrem neuen Standort arbeiten können. Egal, ob es um Büromöbel, Produktionsgeräte oder IT-Infrastruktur geht, wir haben die richtigen Lösungen. Mit MUT Umzüge & Transport wird Ihr Überseeumzug Wiesbaden garantiert perfekt auf Ihre individuellen Bedürfnisse abgestimmt.'
        ],
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/wiesbaden.png',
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

    <!-- Benefits Section -->
    <?= AlternatingSection::render(
        'Entdecken Sie die Top Vorteile von MUT Umzüge & Transport\'s Überseeumzug Wiesbaden',
        [
            'Ein Überseeumzug Wiesbaden mit MUT Umzüge & Transport bringt zahlreiche Vorteile, die Ihren Umzug nach Übersee stressfrei und sicher machen. Einer der größten Pluspunkte ist unsere langjährige Erfahrung und Expertise in der Übersee-Umzugsspedition. Wir kennen uns mit allen internationalen Vorschriften aus und bieten Ihnen eine reibungslose Abwicklung, von der Planung bis zum finalen Zielort.',
            'Dank unserer professionellen Unterstützung können Sie sich auf einen sicheren Internationalen Seetransport verlassen. Wir garantieren, dass Ihre Möbel und persönlichen Gegenstände pünktlich und in einwandfreiem Zustand am Zielort ankommen. Außerdem bieten wir Ihnen flexible Lösungen für den Fernumzug Übersee, egal wie groß oder klein Ihr Umzug ist. Durch unsere umfassenden Dienstleistungen sparen Sie Zeit und Aufwand und können sich entspannt zurücklehnen. MUT Umzüge & Transport sorgt dafür, dass Ihr Überseeumzug Wiesbaden problemlos und ohne unerwartete Überraschungen abläuft.'
        ],
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/primary.jpg',
        'right',
        [
            'section_class' => 'europa-umzug-benefits-section',
            'wrapper_class' => 'europa-umzug-benefits-wrapper',
            'image_column_class' => 'europa-umzug-benefits-image-column',
            'text_column_class' => 'europa-umzug-benefits-text-column',
            'title_class' => 'europa-umzug-section-title',
            'text_class' => 'europa-umzug-benefits-text'
        ]
    ); ?>

    <!-- Advantages Section -->
    <?= Advantages::render(
        'Vorteile unserer Leistungen',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Fachgerechter Transport',
                'text' => 'Unser Team sorgt dafür, dass Ihre Möbel sicher und unbeschädigt ankommen. Mit unserer langjährigen Erfahrung garantieren wir höchste Sorgfalt.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Sie können beruhigt sein – wir versichern Ihre Habseligkeiten während des gesamten Umzugs. Sollte etwas passieren, sind Sie gesetzlich abgesichert.'
            ],
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Steuerfrei Umziehen',
                'text' => 'NATO- und US-Soldaten profitieren von steuerfreien Umzugsservices durch VAT Forms – für weniger Umzugskosten.'
            ]
        ],
        [
            'text' => 'Angebot anfragen',
            'href' => '/kontakt/',
            'color' => 'primary'
        ],
        [
            'section_class' => 'advantages-section europa-umzug-advantages-section',
            'background_color' => '#f2f5f7'
        ]
    );
    ?>

    <!-- Reviews Section -->
    <?= Reviews::render(
        null, // No title
        null, // No description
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
            'use_section' => false,
            'background_color' => '#f2f5f7',
            'show_title' => false,
            'show_description' => false,
            'section_style' => 'padding-top: 0;',
            'grid_style' => 'margin-top: 0;'
        ]
    );
    ?>

    <!-- FAQ Section -->
    <?= FAQ::render(
        'FAQ zum Überseeumzug Wiesbaden von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was ist ein Überseeumzug Wiesbaden und wie funktioniert er?',
                'answer' => 'Ein Überseeumzug Wiesbaden ist der Transport Ihrer Habseligkeiten über internationale Grenzen hinweg, meist per Schiff. MUT Umzüge & Transport organisiert für Sie den gesamten Prozess, einschließlich Internationalem Seetransport und der Übersee-Umzugsspedition, damit Ihr Umzug nach Übersee reibungslos verläuft.'
            ],
            [
                'question' => 'Wie lange dauert ein Überseeumzug Wiesbaden?',
                'answer' => 'Die Dauer eines Überseeumzugs Wiesbaden hängt von der Zielregion und dem gewählten Transportweg ab. Normalerweise dauert der Fernumzug Übersee zwischen einigen Wochen bis zu mehreren Monaten, je nach Entfernung und Logistik.'
            ],
            [
                'question' => 'Welche Leistungen umfasst der Umzug nach Übersee?',
                'answer' => 'Beim Umzug nach Übersee bieten wir Ihnen alle notwendigen Dienstleistungen wie Verpackung, Transport, Zollabwicklung und Lieferung an den Zielort. Der Internationaler Seetransport wird von uns professionell organisiert, damit alles sicher ankommt.'
            ],
            [
                'question' => 'Wie bereite ich mich auf einen Überseeumzug Wiesbaden vor?',
                'answer' => 'Für einen erfolgreichen Überseeumzug Wiesbaden sollten Sie frühzeitig mit der Planung beginnen. MUT Umzüge & Transport hilft Ihnen bei der Auswahl des richtigen Internationalen Seetransports und sorgt dafür, dass alles rechtzeitig vorbereitet wird.'
            ],
            [
                'question' => 'Was kostet ein Überseeumzug Wiesbaden?',
                'answer' => 'Die Kosten für einen Überseeumzug Wiesbaden hängen von verschiedenen Faktoren ab, wie der Größe des Umzugs, der Zielregion und dem gewählten Transportmittel. Wir bieten Ihnen eine transparente und faire Preisgestaltung, die auf Ihre Bedürfnisse abgestimmt ist.'
            ],
            [
                'question' => 'Welche Zollvorschriften muss ich bei einem Umzug nach Übersee beachten?',
                'answer' => 'Bei einem Umzug nach Übersee müssen Sie sich an die Zollbestimmungen des Ziellandes halten. MUT Umzüge & Transport übernimmt die komplette Zollabwicklung, sodass Sie sich um nichts kümmern müssen.'
            ],
            [
                'question' => 'Wie versichere ich meine Sachen bei einem Überseeumzug Wiesbaden?',
                'answer' => 'Für einen sicheren Überseeumzug Wiesbaden bieten wir Ihnen die Möglichkeit, Ihre Gegenstände während des Internationalen Seetransports zu versichern. Wir beraten Sie gerne zu den besten Versicherungsmöglichkeiten, um Ihre wertvollen Sachen zu schützen.'
            ],
            [
                'question' => 'Kann ich auch ein Auto beim Überseeumzug Wiesbaden transportieren?',
                'answer' => 'Ja, beim Überseeumzug Wiesbaden können wir auch Ihr Auto sicher verpacken und per Schiff transportieren. Wir kümmern uns um alle logistischen Details des Fernumzugs Übersee und sorgen dafür, dass Ihr Fahrzeug sicher ankommt.'
            ],
            [
                'question' => 'Was passiert, wenn meine Sachen beim Internationalen Seetransport beschädigt werden?',
                'answer' => 'Trotz aller Sorgfalt kann es bei einem Internationalen Seetransport zu Schäden kommen. In diesem Fall ist Ihre Versicherung für den Überseeumzug Wiesbaden zuständig. Wir bieten Ihnen die passende Versicherung an, um solche Risiken abzudecken.'
            ],
            [
                'question' => 'Welche Vorteile bietet eine Übersee-Umzugsspedition bei meinem Überseeumzug Wiesbaden?',
                'answer' => 'Eine Übersee-Umzugsspedition sorgt dafür, dass Ihr Überseeumzug Wiesbaden effizient und ohne unerwartete Probleme abläuft. Sie übernehmen die gesamte Logistik und Koordination, sodass Sie sich keine Sorgen um den Fernumzug Übersee machen müssen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'JETZT DEN ÜBERSEEUMZUG WIESBADEN MIT MUT UMZÜGE & TRANSPORT STARTEN!',
        [
            'Sind Sie bereit, Ihren Überseeumzug Wiesbaden einfach und stressfrei zu gestalten? Vertrauen Sie auf die Erfahrung und Expertise von MUT Umzüge & Transport! Unser Team sorgt dafür, dass Ihr Umzug nach Übersee reibungslos verläuft – von der ersten Planung bis zum sicheren Internationalen Seetransport. Wir bieten Ihnen eine maßgeschneiderte Lösung, die perfekt auf Ihre Bedürfnisse abgestimmt ist.',
            'Zögern Sie nicht! Kontaktieren Sie uns noch heute, um mehr über unsere Dienstleistungen zu erfahren und ein unverbindliches Angebot für Ihren Fernumzug Übersee zu erhalten. Wir stehen Ihnen mit Rat und Tat zur Seite, damit Ihr Übersee-Umzugsspedition so einfach wie möglich wird.',
            'Jetzt anrufen und den ersten Schritt in ein neues Kapitel machen!'
        ],
        [
            'text' => 'JETZT RÜCKRUF ANFORDERN',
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

