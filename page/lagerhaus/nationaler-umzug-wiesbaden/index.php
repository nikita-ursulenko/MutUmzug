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
        'Nationaler Umzug Wiesbaden mit MUT Umzüge & Transport',
        'Planen Sie einen nationalen Umzug <a href="https://de.wikipedia.org/wiki/Wiesbaden" target="_blank" rel="noopener" class="text-link">Wiesbaden</a>? Wir bieten Ihnen professionellen Umzugsservice Deutschland für Ihren Inlandsumzug oder Fernumzug. Vertrauen Sie auf die Experten von <a href="https://mut-umzug.de/" class="text-link">MUT Umzüge & Transport</a>, Ihrem zuverlässigen Partner für Umzüge innerhalb Deutschlands.',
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
        'ALLES ÜBER DEN NATIONALEN UMZUG WIESBADEN',
        [
            'Ein nationaler Umzug Wiesbaden ist ein gut durchdachter Prozess, der sorgfältige Planung erfordert. Wenn Sie sich für einen Inlandsumzug oder Fernumzug entscheiden, bietet MUT Umzüge & Transport maßgeschneiderte Lösungen, die perfekt auf Ihre Bedürfnisse zugeschnitten sind. Unser Umzugsservice Deutschland garantiert Ihnen Sicherheit und Effizienz von Anfang bis Ende.',
            'Mit unserer langjährigen Erfahrung und unserem individuellen Ansatz stellen wir sicher, dass Ihr nationaler Umzug Wiesbaden reibungslos verläuft. Wir bieten Ihnen einen Rundum-Service – von der professionellen Verpackung bis zum sicheren Transport Ihrer Möbel und Habseligkeiten. Vertrauen Sie auf unser Team, um Ihren Umzug so stressfrei wie möglich zu gestalten.'
        ],
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/weisbaden.png',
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
        'So funktioniert unser Nationaler Umzug Wiesbaden',
        [
            'Ein nationaler Umzug Wiesbaden mit MUT Umzüge & Transport läuft in mehreren gut abgestimmten Schritten ab, um Ihnen den bestmöglichen Service zu bieten. Zunächst beginnen wir mit einer persönlichen Beratung, um Ihre Wünsche und Anforderungen genau zu verstehen. Egal, ob es sich um einen Inlandsumzug oder einen Fernumzug handelt, wir stellen sicher, dass jeder Schritt auf Ihre Bedürfnisse zugeschnitten ist.',
            'Im nächsten Schritt erstellen wir einen detaillierten Plan für den Umzug. Unsere erfahrenen Umzugsprofis übernehmen das Verpacken Ihrer Möbel und Güter sorgfältig, sodass alles sicher transportiert wird. Bei einem Umzug innerhalb Deutschlands garantieren wir eine zuverlässige und pünktliche Lieferung. Der Transport selbst erfolgt mit modernen Fahrzeugen, die Ihre Sachen sicher ans Ziel bringen.',
            'Unser Umzugsservice Deutschland geht über den bloßen Transport hinaus: Wir bieten Ihnen auch Zusatzleistungen wie Möbelmontage und Entsorgung an, damit Ihr Umzug so stressfrei wie möglich verläuft. Vertrauen Sie auf die Expertise von MUT Umzüge & Transport, um Ihren nationalen Umzug Wiesbaden effizient und professionell durchzuführen.'
        ],
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/map.png',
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
        'Nationaler Umzug Wiesbaden: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Ein nationaler Umzug Wiesbaden mit MUT Umzüge & Transport ist genau auf die unterschiedlichen Anforderungen von Privatkunden und Unternehmen abgestimmt. Ob Sie als Privatperson in eine neue Wohnung ziehen oder ein Unternehmen einen Inlandsumzug innerhalb Deutschlands plant, wir bieten für jedes Vorhaben den passenden Service.',
            'Für Privatkunden bedeutet dies, dass wir uns um jedes Detail kümmern – von der sorgfältigen Verpackung Ihrer Möbel bis hin zum sicheren Transport. Wir verstehen, dass der Umzug ins neue Heim aufregend und gleichzeitig stressig sein kann. Daher bieten wir Ihnen einen umfassenden Umzugsservice Deutschland, der Ihnen die Arbeit abnimmt.',
            'Für Unternehmen stellen wir sicher, dass der Fernumzug oder der Inlandsumzug effizient und ohne Unterbrechung des Betriebsablaufs durchgeführt wird. Wir bieten maßgeschneiderte Lösungen, die Ihre Geschäftsbedürfnisse berücksichtigen und für eine schnelle, unkomplizierte Umsetzung sorgen. Mit MUT Umzüge & Transport haben sowohl Privatkunden als auch Unternehmen einen zuverlässigen Partner an ihrer Seite.'
        ],
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/barlin.png',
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
        'Entdecken Sie die Top Vorteile von MUT Umzüge & Transport\'s Nationalem Umzug Wiesbaden',
        [
            'Ein nationaler Umzug Wiesbaden mit MUT Umzüge & Transport bietet zahlreiche Vorteile, die Ihren Umzug zu einer stressfreien Erfahrung machen. Zunächst einmal profitieren Sie von unserer langjährigen Erfahrung und Expertise im Bereich Inlandsumzug und Fernumzug. Wir kümmern uns um jedes Detail, sodass Sie sich auf den neuen Abschnitt in Ihrem Leben konzentrieren können.',
            'Ein weiterer Vorteil ist unser flexibler Umzugsservice Deutschland, der auf die individuellen Bedürfnisse von Privatkunden und Unternehmen abgestimmt ist. Ob Sie innerhalb Deutschlands umziehen oder von weit her kommen, wir bieten Ihnen maßgeschneiderte Lösungen. Unsere geschulten Mitarbeiter packen Ihre Möbel sicher und effizient, und der Transport erfolgt mit modernsten Fahrzeugen.',
            'Mit MUT Umzüge & Transport genießen Sie zudem Planungssicherheit, da wir Ihre Umzugslogistik genau koordinieren. Unser nationaler Umzug Wiesbaden gewährleistet Ihnen pünktliche Lieferung und eine stressfreie Abwicklung. Vertrauen Sie uns für einen unkomplizierten und professionellen Umzug – ganz gleich, wohin es Sie führt!'
        ],
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/house.png',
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
        'FAQ zum Nationaler Umzug Wiesbaden von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was ist ein nationaler Umzug Wiesbaden?',
                'answer' => 'Ein nationaler Umzug Wiesbaden bezeichnet den Umzug von einer Stadt in Deutschland zu einer anderen innerhalb des Landes. MUT Umzüge & Transport bietet Ihnen einen zuverlässigen Umzugsservice Deutschland, um sicherzustellen, dass Ihr Umzug reibungslos und pünktlich verläuft.'
            ],
            [
                'question' => 'Wie viel kostet ein nationaler Umzug Wiesbaden?',
                'answer' => 'Die Kosten für einen nationalen Umzug Wiesbaden hängen von verschiedenen Faktoren ab, wie zum Beispiel der Entfernung, dem Umfang des Umzugs und den zusätzlichen Dienstleistungen. Wir bieten Ihnen ein individuelles Angebot, das genau auf Ihre Bedürfnisse abgestimmt ist.'
            ],
            [
                'question' => 'Bieten Sie einen Umzugsservice für Unternehmen an?',
                'answer' => 'Ja, MUT Umzüge & Transport bietet maßgeschneiderte Lösungen für den Inlandsumzug von Unternehmen. Wir kümmern uns um den sicheren und schnellen Transport, damit Ihr Geschäftsbetrieb so wenig wie möglich unterbrochen wird.'
            ],
            [
                'question' => 'Was ist der Unterschied zwischen einem Inlandsumzug und einem Fernumzug?',
                'answer' => 'Ein Inlandsumzug bezieht sich auf Umzüge innerhalb Deutschlands, während ein Fernumzug größere Entfernungen umfasst, oft über 500 km. MUT Umzüge & Transport bietet für beide Arten von Umzügen einen professionellen Service.'
            ],
            [
                'question' => 'Wie lange dauert ein nationaler Umzug Wiesbaden?',
                'answer' => 'Die Dauer eines nationalen Umzugs Wiesbaden hängt von der Entfernung und dem Umfang des Umzugs ab. In der Regel dauert ein Umzug innerhalb Deutschlands zwischen einem Tag und mehreren Tagen, je nach Entfernung und Umfang der Umzugsgüter.'
            ],
            [
                'question' => 'Sind meine Möbel während des Umzugs versichert?',
                'answer' => 'Ja, MUT Umzüge & Transport sorgt dafür, dass Ihre Möbel und persönlichen Gegenstände während des gesamten Inlandsumzugs sicher und versichert transportiert werden. Unsere Versicherung bietet Schutz bei eventuellen Schäden oder Verlusten.'
            ],
            [
                'question' => 'Muss ich beim Umzug innerhalb Deutschlands selbst packen?',
                'answer' => 'Nein, unser Umzugsservice Deutschland umfasst auch das professionelle Verpacken Ihrer Möbel und Gegenstände. Wenn Sie es wünschen, übernehmen wir den gesamten Packservice, sodass Sie sich zurücklehnen können.'
            ],
            [
                'question' => 'Welche Zusatzleistungen bieten Sie beim nationalen Umzug Wiesbaden an?',
                'answer' => 'Neben dem Standardtransport bieten wir Ihnen zusätzliche Dienstleistungen wie Möbelmontage, Entsorgung von Altgeräten oder sogar die Einrichtung Ihres neuen Zuhauses. Diese Zusatzleistungen können Sie je nach Bedarf hinzubuchen.'
            ],
            [
                'question' => 'Kann ich den Umzugstermin kurzfristig ändern?',
                'answer' => 'Ja, bei MUT Umzüge & Transport sind wir flexibel. Sollten Sie den Termin für Ihren nationalen Umzug Wiesbaden oder Fernumzug verschieben müssen, versuchen wir, einen neuen Termin zu finden, der Ihnen passt.'
            ],
            [
                'question' => 'Wie kann ich den Umzugsservice von MUT Umzüge & Transport buchen?',
                'answer' => 'Die Buchung für einen nationalen Umzug Wiesbaden oder einen Inlandsumzug können Sie einfach über unsere Website oder telefonisch vornehmen. Wir beraten Sie gerne und erstellen ein individuelles Angebot, das perfekt zu Ihren Bedürfnissen passt.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'JETZT IHREN NATIONALEN UMZUG WIESBADEN MIT MUT UMZÜGE & TRANSPORT PLANEN',
        [
            'Sind Sie bereit für einen stressfreien nationalen Umzug Wiesbaden? Lassen Sie uns Ihnen helfen, Ihren Umzug innerhalb Deutschlands oder sogar einen Fernumzug schnell und sicher durchzuführen. Bei MUT Umzüge & Transport bieten wir Ihnen einen maßgeschneiderten Umzugsservice Deutschland, der perfekt auf Ihre Bedürfnisse abgestimmt ist.',
            'Warten Sie nicht länger und sichern Sie sich noch heute ein unverbindliches Angebot! Kontaktieren Sie uns jetzt, um alle Details zu besprechen und Ihren Umzug mit einem zuverlässigen Partner zu starten. Ihr stressfreier Umzug ist nur einen Klick entfernt – vertrauen Sie auf die Profis von MUT Umzüge & Transport!'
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

