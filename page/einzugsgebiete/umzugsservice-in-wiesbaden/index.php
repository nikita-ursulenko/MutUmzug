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
        'Ihr zuverlässiger Umzugsservice in Wiesbaden – Umzugsservice in Wiesbaden',
        'Ob <a href="/lagerhaus/privatumzug/" target="_blank" rel="noopener">Privatumzug</a> oder <a href="/lagerhaus/auslandsumzug-2/" target="_blank" rel="noopener">Firmenumzug</a> – <a href="https://mut-umzug.de/">MUT Umzüge & Transport</a> in <a href="https://de.wikipedia.org/wiki/Wiesbaden" target="_blank" rel="noopener">Wiesbaden</a> bietet professionelle Umzugshilfe für jeden Bedarf. Transparent und fair beraten wir Sie zu Umzugskosten und allen wichtigen Schritten für einen reibungslosen Ablauf.',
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
        'Alles über unseren Umzugsservice in Wiesbaden',
        [
            'Der Umzugsservice in Wiesbaden von MUT Umzüge & Transport bietet Ihnen alles, was Sie für einen stressfreien Umzug benötigen. Ganz gleich, ob Sie einen Privatumzug oder einen Firmenumzug planen – wir stehen Ihnen mit einer professionellen und flexiblen Lösung zur Seite. Unser Team übernimmt nicht nur den Transport, sondern auch die sorgfältige Planung und Organisation Ihres Umzugs.',
            'Wenn Sie sich für unseren Umzugsservice in Wiesbaden entscheiden, profitieren Sie von einer detaillierten Beratung, die Ihnen hilft, Ihre Umzugskosten transparent zu kalkulieren. Wir bieten Ihnen verschiedene Leistungen, die genau auf Ihre Bedürfnisse abgestimmt sind, von der Umzugshilfe beim Packen bis hin zur vollständigen Übernahme des gesamten Umzugsprozesses. Unsere erfahrenen Mitarbeiter sorgen dafür, dass alles sicher und termingerecht an Ihrem neuen Zielort ankommt. Ob für Privatpersonen oder Unternehmen – wir machen Ihren Umzug so einfach wie möglich.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/most-wiesbaden.png',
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
        'So funktioniert unser Umzugsservice Wiesbaden',
        [
            'Unser Umzugsservice in Wiesbaden bei MUT Umzüge & Transport beginnt mit einer umfassenden Beratung, bei der wir Ihre individuellen Wünsche und Anforderungen besprechen. Egal, ob Sie einen Privatumzug oder einen Firmenumzug durchführen möchten, wir stellen sicher, dass jeder Schritt des Umzugsprozesses optimal auf Ihre Bedürfnisse abgestimmt wird.',
            'Nachdem Sie uns Ihre Wünsche mitgeteilt haben, erstellen wir einen transparenten Plan und eine genaue Kostenübersicht, sodass Sie Ihre Umzugskosten im Blick behalten. Unser Team übernimmt alles: vom sicheren Verpacken Ihrer Möbel und Wertsachen bis hin zum sorgfältigen Transport. Sollte zusätzliche Umzugshilfe erforderlich sein, stellen wir Ihnen tatkräftige Unterstützung zur Verfügung, um den Umzug schnell und effizient durchzuführen.',
            'Mit MUT Umzüge & Transport können Sie sicher sein, dass Ihr Umzug sowohl für private als auch für geschäftliche Zwecke reibungslos verläuft – ohne versteckte Kosten und mit maximaler Sorgfalt.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/function-wiesbaden.png',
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
        'Umzugsservice Wiesbaden: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Der Umzugsservice in Wiesbaden von MUT Umzüge & Transport ist ideal auf die Bedürfnisse sowohl von Privatumzug als auch Firmenumzug zugeschnitten. Für Privatkunden bieten wir maßgeschneiderte Lösungen, die den Umzug in Ihr neues Zuhause so angenehm wie möglich gestalten. Wir kümmern uns um alles – vom sicheren Transport Ihrer Möbel bis zur sorgfältigen Verpackung Ihrer wertvollen Besitztümer.',
            'Auch für Unternehmen ist unser Service perfekt geeignet. Ein Firmenumzug erfordert eine besonders präzise Planung und Durchführung, um Ausfallzeiten zu minimieren und den Geschäftsbetrieb schnellstmöglich fortzuführen. MUT Umzüge & Transport stellt sicher, dass Ihr Umzug effizient und ohne unnötige Verzögerungen erfolgt. Unsere Umzugshilfe steht Ihnen dabei jederzeit zur Seite, um den gesamten Prozess reibungslos zu gestalten.',
            'Ganz gleich, ob Sie privat oder geschäftlich umziehen – wir bieten Ihnen flexible Lösungen und sorgen für transparente Umzugskosten, damit Sie sich entspannt auf den Umzug konzentrieren können.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/box-wiesbaden.png',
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
        'Entdecken Sie die Top Vorteile von MUT Umzüge & Transport\'s Umzugsservice Wiesbaden',
        [
            'Mit dem Umzugsservice in Wiesbaden von MUT Umzüge & Transport profitieren Sie von zahlreichen Vorteilen, die Ihren Umzug einfacher und stressfreier gestalten. Egal, ob Sie einen Privatumzug oder Firmenumzug planen, wir bieten Ihnen einen professionellen Service, der speziell auf Ihre Bedürfnisse abgestimmt ist.',
            'Ein großer Vorteil unseres Umzugsservice in Wiesbaden ist die transparente Kostenaufstellung. Wir helfen Ihnen, Ihre Umzugskosten genau zu kalkulieren, sodass keine versteckten Kosten entstehen. Zudem bieten wir Ihnen tatkräftige Umzugshilfe, um Ihren Umzug schnell und effizient durchzuführen. Unsere erfahrenen Mitarbeiter kümmern sich um alles – vom sicheren Verpacken bis zum sorgfältigen Transport Ihrer Möbel und Wertgegenstände.',
            'Besonders für Unternehmen bieten wir maßgeschneiderte Lösungen für einen reibungslosen Firmenumzug, bei dem Ausfallzeiten minimiert und Ihre betrieblichen Abläufe nicht gestört werden. Vertrauen Sie auf MUT Umzüge & Transport, wenn Sie einen stressfreien Umzug wünschen.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/relocare-box-wiesbaden.png',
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
        'FAQ zum Umzugsservice in Wiesbaden von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was ist im Umzugsservice in Wiesbaden von MUT Umzüge & Transport enthalten?',
                'answer' => 'Unser Umzugsservice Wiesbaden umfasst alles, was für einen reibungslosen Umzug nötig ist: vom Packen über den sicheren Transport bis hin zur Möbelmontage. Egal ob Privatumzug oder Firmenumzug, wir bieten Ihnen die passende Unterstützung und transparente Umzugskosten.'
            ],
            [
                'question' => 'Wie kann ich die Umzugskosten für meinen Umzug in Wiesbaden berechnen?',
                'answer' => 'Die Umzugskosten werden individuell je nach Umfang des Umzugs, der Distanz und der benötigten Umzugshilfe kalkuliert. Nach einer kostenlosen Beratung und Besichtigung erhalten Sie eine transparente Kostenaufstellung von uns.'
            ],
            [
                'question' => 'Bietet MUT Umzüge & Transport auch Unterstützung bei einem Privatumzug in Wiesbaden?',
                'answer' => 'Ja, wir bieten Ihnen professionelle Umzugshilfe für jeden Privatumzug in Wiesbaden. Unser Team kümmert sich um das Verpacken, den Transport und die Montage Ihrer Möbel – schnell und zuverlässig.'
            ],
            [
                'question' => 'Wie lange dauert ein Firmenumzug mit MUT Umzüge & Transport?',
                'answer' => 'Die Dauer eines Firmenumzugs hängt vom Umfang des Umzugs und der Anzahl der zu transportierenden Gegenstände ab. Wir planen den Umzug in Wiesbaden sorgfältig, um Ausfallzeiten für Ihr Unternehmen zu minimieren und den Umzug schnellstmöglich abzuschließen.'
            ],
            [
                'question' => 'Wie kann ich den Umzugsservice in Wiesbaden von MUT Umzüge & Transport buchen?',
                'answer' => 'Sie können unseren Umzugsservice Wiesbaden ganz einfach telefonisch oder über unser Kontaktformular buchen. Wir besprechen Ihre Wünsche und erstellen ein maßgeschneidertes Angebot, das sowohl Privatumzug als auch Firmenumzug abdeckt.'
            ],
            [
                'question' => 'Werden meine Möbel während des Umzugs sicher transportiert?',
                'answer' => 'Ja, wir behandeln Ihre Möbel mit größter Sorgfalt. Unsere erfahrenen Mitarbeiter von MUT Umzüge & Transport verpacken alles fachgerecht, um Schäden während des Transports zu vermeiden. Wir bieten Ihnen zudem passende Umzugshilfe, um alles sicher und schnell zu bewegen.'
            ],
            [
                'question' => 'Was kostet eine Umzugshilfe für meinen Umzug in Wiesbaden?',
                'answer' => 'Die Kosten für Umzugshilfe richten sich nach dem Umfang des Umzugs und der benötigten Unterstützung. Wir erstellen Ihnen eine transparente Kostenschätzung, damit Sie immer wissen, mit welchen Umzugskosten Sie rechnen können.'
            ],
            [
                'question' => 'Kann ich den Umzugsservice in Wiesbaden auch für einen internationalen Umzug nutzen?',
                'answer' => 'Ja, unser Umzugsservice Wiesbaden bietet auch Unterstützung bei internationalen Umzügen an. Wir kümmern uns um den sicheren Transport Ihrer Möbel und sorgen für alle nötigen Formalitäten, egal ob Privatumzug oder Firmenumzug.'
            ],
            [
                'question' => 'Muss ich beim Privatumzug in Wiesbaden selbst packen?',
                'answer' => 'Sie können entscheiden, ob Sie den Privatumzug selbst packen oder unsere Umzugshilfe in Anspruch nehmen möchten. Wir bieten Ihnen professionelle Unterstützung beim Verpacken, sodass der Umzug noch reibungsloser verläuft.'
            ],
            [
                'question' => 'Kann ich den Umzugsservice in Wiesbaden auch kurzfristig buchen?',
                'answer' => 'In vielen Fällen bieten wir auch kurzfristige Termine an. Kontaktieren Sie uns einfach und wir prüfen die Verfügbarkeit für Ihren Privatumzug oder Firmenumzug und passen uns Ihren Zeitrahmen an.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Ihren Umzug mit MUT Umzüge & Transport starten – Kontaktieren Sie uns noch heute!',
        [
            'Möchten Sie einen Privatumzug oder Firmenumzug in Wiesbaden stressfrei und professionell durchführen? Dann sind Sie bei MUT Umzüge & Transport genau richtig! Unser Umzugsservice Wiesbaden bietet Ihnen maßgeschneiderte Lösungen zu transparenten Umzugskosten und sorgt dafür, dass Ihr Umzug schnell und reibungslos verläuft.',
            'Zögern Sie nicht länger – nehmen Sie noch heute Kontakt mit uns auf, um Ihr unverbindliches Angebot zu erhalten. Egal, ob Sie Unterstützung bei der Umzugshilfe benötigen oder einen vollständigen Service wünschen, wir stehen Ihnen zur Seite. Klicken Sie jetzt auf den Button und starten Sie Ihren Umzug mit den Experten!'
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

