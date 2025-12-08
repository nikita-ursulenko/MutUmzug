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
        'Möbeltransport Wiesbaden mit MUT Umzüge – Ihr zuverlässiger Partner für Umzüge',
        'Mit unserem Transportservice und der erfahrenen Möbelspedition sorgen wir für einen reibungslosen Möbeltransport Wiesbaden. Egal, ob Spezialtransporte oder Expressversand, <a href="https://mut-umzug.de/">MUT Umzüge</a> aus <a href="https://de.wikipedia.org/wiki/Wiesbaden" target="_blank" rel="noopener">Wiesbaden</a> bietet Ihnen maßgeschneiderte Lösungen für Ihren Umzug.',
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
        'Alles über Möbeltransport Wiesbaden',
        [
            'Wenn Sie in Wiesbaden umziehen oder Möbel transportieren möchten, ist der Möbeltransport Wiesbaden eine Aufgabe, die Sie mit einem erfahrenen Partner wie MUT Umzüge an Ihrer Seite stressfrei erledigen können. Unser Transportservice sorgt dafür, dass Ihre Möbel sicher und schnell an den gewünschten Zielort gelangen. Dabei bieten wir nicht nur den klassischen Möbeltransport Wiesbaden, sondern auch spezialisierte Leistungen wie die Möbelspedition, die sich besonders für den sicheren Transport wertvoller oder empfindlicher Möbelstücke eignet.',
            'Für besonders herausfordernde Transporte, wie den Spezialtransport von schweren oder sperrigen Gütern, sind wir bestens gerüstet. Sollte es besonders eilig sein, kümmern wir uns um den schnellen Expressversand Ihrer Möbel, damit Sie so wenig Zeit wie möglich verlieren. Unser Ziel ist es, Ihnen mit unserem Fachwissen und unseren flexiblen Lösungen den Umzug oder Transport so angenehm wie möglich zu gestalten. Vertrauen Sie auf die jahrelange Erfahrung von MUT Umzüge in Wiesbaden!'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/most-wiesbaden.png',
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
        'So funktioniert unsere Möbeltransport Wiesbaden',
        [
            'Der Möbeltransport Wiesbaden mit MUT Umzüge erfolgt in mehreren einfachen, aber sorgfältig geplanten Schritten, um einen sicheren und effizienten Ablauf zu gewährleisten. Zunächst besprechen wir mit Ihnen die Details des Umzugs oder Transports. Welche Möbelstücke müssen transportiert werden? Gibt es besonders empfindliche oder wertvolle Gegenstände, die spezielle Vorsichtsmaßnahmen erfordern? Basierend auf diesen Informationen erstellen wir einen individuellen Plan, der auf Ihre Bedürfnisse zugeschnitten ist.',
            'Unser Transportservice umfasst alles, von der sorgfältigen Verpackung Ihrer Möbel bis hin zum sicheren Transport mit modernen Fahrzeugen. Besonders bei der Möbelspedition kümmern wir uns um den Schutz empfindlicher Möbel, indem wir diese professionell verpacken. Sollte es sich um besonders schwere oder sperrige Objekte handeln, bieten wir Ihnen einen Spezialtransport, der auch diese Herausforderungen meistert. Wenn es besonders schnell gehen muss, setzen wir unseren Expressversand ein, damit Ihre Möbel in kürzester Zeit an den Zielort gelangen. Mit MUT Umzüge haben Sie immer einen zuverlässigen Partner an Ihrer Seite.'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/function-wiesbaden.png',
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
        'Möbeltransport Wiesbaden: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Der Möbeltransport Wiesbaden von MUT Umzüge ist auf die unterschiedlichen Bedürfnisse von Privatkunden und Unternehmen perfekt abgestimmt. Egal, ob Sie als Privatperson in ein neues Zuhause ziehen oder als Unternehmen Büromöbel und Ausstattung transportieren müssen – wir bieten Ihnen maßgeschneiderte Lösungen. Unser Transportservice sorgt dafür, dass Ihre Möbel sicher und pünktlich ankommen, ganz gleich, wie groß oder sperrig sie sind.',
            'Für Privatkunden bieten wir eine zuverlässige Möbelspedition, die besonders auf den sicheren Transport von Möbeln und persönlichen Gegenständen achtet. Wenn es sich um empfindliche oder wertvolle Möbel handelt, bieten wir spezielle Verpackungs- und Transporttechniken an, um diese zu schützen. Unternehmen, die auf der Suche nach einem effizienten Spezialtransport oder einem schnellen Expressversand sind, profitieren von unseren flexiblen und professionellen Lösungen. MUT Umzüge ist der ideale Partner, um die Anforderungen beider Zielgruppen zu erfüllen – ob privat oder gewerblich!'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/box-wiesbaden.png',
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
        'Entdecken Sie die Top Vorteile von MUT Umzüge\'s Möbeltransport Wiesbaden',
        [
            'Wenn Sie sich für den Möbeltransport Wiesbaden mit MUT Umzüge entscheiden, profitieren Sie von vielen Vorteilen, die den gesamten Umzugs- oder Transportprozess stressfrei und effizient machen. Unser Transportservice ist flexibel und passt sich perfekt Ihren Bedürfnissen an. Ob Sie einen einfachen Umzug oder einen anspruchsvollen Spezialtransport planen – wir haben die richtige Lösung für Sie.',
            'Ein weiterer großer Vorteil ist die Erfahrung und Fachkenntnis unserer Mitarbeiter. Bei der Möbelspedition kümmern wir uns nicht nur um den Transport Ihrer Möbel, sondern auch um deren sicheren Schutz, damit alles unbeschadet am Ziel ankommt. Wenn es besonders schnell gehen muss, können Sie unseren Expressversand nutzen, der Ihre Möbel zügig an den gewünschten Ort liefert. Zudem bieten wir transparente Preise und eine zuverlässige Planung, sodass Sie immer genau wissen, was auf Sie zukommt. Mit MUT Umzüge entscheiden Sie sich für einen Partner, der Ihnen den Umzug oder Transport in Wiesbaden und Umgebung so einfach wie möglich macht.'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/relocare-box-wiesbaden.png',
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
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Fachgerechter Transport',
                'text' => 'Unser Team sorgt dafür, dass Ihre Möbel sicher und unbeschädigt ankommen. Mit unserer langjährigen Erfahrung garantieren wir höchste Sorgfalt.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Versicherungsschutz inklusive',
                'text' => 'Sie können beruhigt sein – wir versichern Ihre Habseligkeiten während des gesamten Umzugs. Sollte etwas passieren, sind Sie gesetzlich abgesichert.'
            ],
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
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
            'section_class' => 'advantages-section',
            'background_color' => '#f2f5f7'
        ]
    );
    ?>

    <!-- Reviews Section -->
    <?= Reviews::render(
        'Was Unsere Kunden über Uns sagen',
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
        'FAQ zum Möbeltransport Wiesbaden von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was umfasst der Möbeltransport Wiesbaden von MUT Umzüge?',
                'answer' => 'Der Möbeltransport Wiesbaden von MUT Umzüge umfasst den sicheren Transport Ihrer Möbel, angefangen bei der sorgfältigen Verpackung bis hin zum Transport und Ausladen. Wir bieten auch den Transportservice für spezielle Anforderungen, wie den Spezialtransport von empfindlichen oder sperrigen Möbeln.'
            ],
            [
                'question' => 'Wie viel kostet der Möbeltransport Wiesbaden?',
                'answer' => 'Die Kosten für den Möbeltransport Wiesbaden hängen von verschiedenen Faktoren ab, wie der Entfernung, der Anzahl der Möbelstücke und dem Umfang des Umzugs. Kontaktieren Sie uns, um ein individuelles Angebot für unseren Transportservice zu erhalten.'
            ],
            [
                'question' => 'Bietet MUT Umzüge auch einen Expressversand an?',
                'answer' => 'Ja, wir bieten einen schnellen Expressversand an, wenn es eilig ist. Damit stellen wir sicher, dass Ihre Möbel schnell und sicher an den gewünschten Zielort gelangen, ohne lange Wartezeiten.'
            ],
            [
                'question' => 'Kann ich bei MUT Umzüge auch einen Spezialtransport buchen?',
                'answer' => 'Ja, MUT Umzüge bietet einen Spezialtransport für besonders schwere oder empfindliche Möbelstücke. Wir haben das passende Equipment und die Expertise, um auch herausfordernde Transporte sicher und effizient durchzuführen.'
            ],
            [
                'question' => 'Wie lange im Voraus sollte ich den Möbeltransport Wiesbaden buchen?',
                'answer' => 'Es ist ratsam, den Möbeltransport Wiesbaden mindestens zwei Wochen im Voraus zu buchen, insbesondere wenn Sie spezielle Anforderungen haben. Wir empfehlen Ihnen, frühzeitig mit uns zu sprechen, um den besten Zeitpunkt für Ihren Umzug oder Transport zu finden.'
            ],
            [
                'question' => 'Was passiert, wenn ich während des Möbeltransports Wiesbaden auf Probleme stoße?',
                'answer' => 'Sollten während des Möbeltransports Wiesbaden unerwartete Probleme auftreten, steht Ihnen unser Team immer zur Verfügung, um schnelle Lösungen zu finden. Wir bieten Ihnen auch einen zuverlässigen Transportservice, um alle Probleme effektiv zu lösen.'
            ],
            [
                'question' => 'Übernimmt MUT Umzüge die Verpackung beim Möbeltransport Wiesbaden?',
                'answer' => 'Ja, bei unserem Möbeltransport Wiesbaden bieten wir eine umfassende Verpackungsdienstleistung an. Wir verpacken Ihre Möbel sicher und professionell, um Schäden während des Transports zu vermeiden, und bieten zusätzliche Services wie die Möbelspedition für besonders wertvolle Stücke.'
            ],
            [
                'question' => 'Was ist im Möbeltransport Wiesbaden enthalten?',
                'answer' => 'Der Möbeltransport Wiesbaden umfasst das Verpacken, den Transport und das Ausladen Ihrer Möbel. Unsere Dienstleistungen beinhalten auch den Spezialtransport für unübliche oder empfindliche Gegenstände sowie einen schnellen Expressversand, wenn es dringend ist.'
            ],
            [
                'question' => 'Kann ich bei MUT Umzüge auch einen internationalen Möbeltransport buchen?',
                'answer' => 'Ja, MUT Umzüge bietet auch internationalen Möbeltransport an. Wenn Sie Möbel aus Wiesbaden in ein anderes Land transportieren müssen, können wir Ihnen mit unserem Transportservice und der Möbelspedition eine sichere und schnelle Lösung bieten.'
            ],
            [
                'question' => 'Wie schnell erfolgt der Möbeltransport Wiesbaden?',
                'answer' => 'Die Dauer des Möbeltransports Wiesbaden hängt von der Strecke und der Komplexität des Umzugs ab. Bei dringenden Anfragen bieten wir auch einen Expressversand an, um Ihre Möbel so schnell wie möglich an den Zielort zu bringen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt den Möbeltransport Wiesbaden mit MUT Umzüge buchen – Schnell und zuverlässig!',
        [
            'Möchten Sie Ihren Umzug oder Möbeltransport Wiesbaden stressfrei und professionell erledigen? Dann zögern Sie nicht länger und buchen Sie noch heute unseren Transportservice! Ob es um einen klassischen Umzug, den Spezialtransport von wertvollen Möbeln oder den schnellen Expressversand geht – MUT Umzüge steht Ihnen mit Erfahrung und Zuverlässigkeit zur Seite. Kontaktieren Sie uns jetzt für ein unverbindliches Angebot und erleben Sie, wie einfach und schnell Ihr Möbeltransport Wiesbaden mit uns sein kann!'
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

