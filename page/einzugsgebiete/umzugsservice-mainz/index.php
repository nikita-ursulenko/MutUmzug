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
        'Umzugsservice Mainz – Ihr zuverlässiger Umzugsservice in Mainz',
        'Suchen Sie einen professionellen Umzugsservice in Mainz? Bei MUT Umzüge & Transport bieten wir Ihnen schnelle und stressfreie Lösungen für Ihren Privatumzug, Büroumzug und mehr. Vertrauen Sie auf unser erfahrenes Team und lassen Sie sich die Umzugskosten berechnen – so wissen Sie genau, was auf Sie zukommt. Machen Sie jetzt den Umzugsunternehmen Vergleich und entscheiden Sie sich für den besten Service!',
        [
            'ratings' => [
                '/assets/images/main/svg/myhammer-bewertung.svg',
                '/assets/images/main/svg/google-bewertung.svg'
            ],
            'buttons' => [
                ['text' => 'Angebot anfragen', 'href' => '/kontakt/', 'color' => 'primary'],
                ['text' => 'Rückruf anfordern', 'href' => '/kontakt/', 'color' => 'primary']
            ]
        ]
    ); ?>

    <!-- Content Section -->
    <?= AlternatingSection::render(
        'Alles über den Umzugsservice Mainz',
        [
            'Wenn Sie in Mainz umziehen, ist der Umzugsservice Mainz von MUT Umzüge & Transport die ideale Lösung für einen stressfreien Umzug. Egal, ob es sich um einen Privatumzug oder einen Büroumzug handelt – unser erfahrenes Team sorgt dafür, dass alles reibungslos abläuft. Wir bieten Ihnen nicht nur den Transport Ihrer Möbel und persönlichen Gegenstände, sondern auch einen umfassenden Service, der das Packen, das Ein- und Ausladen sowie die Montage von Möbeln umfasst.',
            'Ein wichtiger Punkt bei der Planung Ihres Umzugs sind die Umzugskosten berechnen. Wir bieten transparente Preise, damit Sie genau wissen, was auf Sie zukommt. Zudem empfehlen wir einen Umzugsunternehmen Vergleich, um sicherzustellen, dass Sie den besten Service zum besten Preis erhalten. Unsere Kunden schätzen die Professionalität und Zuverlässigkeit von MUT Umzüge & Transport, die Ihren Umzug so einfach wie möglich gestalten. Vertrauen Sie uns und erleben Sie, wie unkompliziert ein Umzug sein kann!'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-mainz/most-mainz.png',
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
        'So funktioniert unser Umzugsservice Mainz',
        [
            'Unser Umzugsservice Mainz von MUT Umzüge & Transport sorgt dafür, dass Ihr Umzug so einfach und stressfrei wie möglich verläuft. Vom ersten Kontakt bis zum finalen Transport Ihrer Möbel stehen wir Ihnen mit Rat und Tat zur Seite. Wenn Sie einen Privatumzug oder Büroumzug planen, beginnen wir mit einer ausführlichen Beratung, um Ihre individuellen Wünsche und Anforderungen zu verstehen.',
            'Anschließend erstellen wir einen maßgeschneiderten Plan, der sowohl den Ablauf als auch die Umzugskosten berechnen umfasst. Unser Team kümmert sich um das sorgfältige Verpacken Ihrer Gegenstände, das sichere Ein- und Ausladen sowie den Transport – immer unter Berücksichtigung von Zeit und Aufwand. Bei Bedarf können wir auch zusätzliche Services wie die Möbelmontage oder Entsorgung von Altgeräten anbieten.',
            'Wir empfehlen Ihnen, vor der Entscheidung den Umzugsunternehmen Vergleich durchzuführen, um den besten Service für Ihre Bedürfnisse zu finden. Mit MUT Umzüge & Transport können Sie sicher sein, dass Ihr Umzug in besten Händen ist.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-mainz/function-mainz.png',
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
        'Umzugsservice Mainz: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Der Umzugsservice Mainz von MUT Umzüge & Transport ist speziell auf die Bedürfnisse von Privatkunden und Unternehmen abgestimmt. Wir wissen, dass ein Privatumzug oft mit viel Planung und Stress verbunden ist. Deshalb bieten wir Ihnen einen umfassenden Service, der alles abdeckt – vom sicheren Verpacken Ihrer Möbel und persönlichen Gegenstände bis hin zum zuverlässigen Transport in Ihr neues Zuhause. Für Unternehmen, die einen Büroumzug planen, haben wir maßgeschneiderte Lösungen, um Ihre Büroeinrichtung schnell und effizient umzuziehen, ohne den Geschäftsbetrieb unnötig zu stören.',
            'Um die Umzugskosten berechnen zu können, bieten wir Ihnen eine transparente Preiskalkulation, die auf Ihre individuellen Anforderungen abgestimmt ist. So wissen Sie von Anfang an, welche Kosten auf Sie zukommen. Wir empfehlen zudem, einen Umzugsunternehmen Vergleich durchzuführen, um sicherzustellen, dass Sie den besten Service für Ihre Bedürfnisse bekommen. Mit MUT Umzüge & Transport entscheiden Sie sich für einen Partner, der Ihre Umzugsanforderungen versteht und erfüllt – unabhängig davon, ob Sie privat oder geschäftlich umziehen.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-mainz/box-mainz.png',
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
        'Entdecken Sie die Top Vorteile von MUT Umzüge & Transport\'s Umzugsservice Mainz',
        [
            'Der Umzugsservice Mainz von MUT Umzüge & Transport bietet Ihnen zahlreiche Vorteile, die Ihren Umzug einfacher und stressfreier gestalten. Ob Privatumzug oder Büroumzug – mit uns an Ihrer Seite profitieren Sie von einem professionellen Team, das den gesamten Umzug für Sie organisiert. Ein großer Vorteil ist die Transparenz unserer Dienstleistungen. Wir helfen Ihnen, die Umzugskosten zu berechnen, sodass Sie immer genau wissen, welche Kosten auf Sie zukommen.',
            'Dank unserer Erfahrung und unseres Engagements bieten wir einen maßgeschneiderten Service, der sowohl die Sicherheit Ihrer Möbel als auch die termingerechte Lieferung gewährleistet. Zudem sparen Sie mit uns Zeit und Aufwand – wir kümmern uns um alles, vom Packen über den Transport bis hin zum Ausladen und der Möbelmontage.',
            'Wir empfehlen Ihnen außerdem, einen Umzugsunternehmen Vergleich durchzuführen, um sicherzustellen, dass Sie den besten Service erhalten. Mit MUT Umzüge & Transport entscheiden Sie sich für einen zuverlässigen Partner, der Ihre Umzugswünsche in Mainz zuverlässig umsetzt.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-mainz/relocare-box-mainz.png',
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
        'FAQ zum Umzugsservice Mainz von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Wie kann ich den Umzugsservice Mainz von MUT Umzüge & Transport buchen?',
                'answer' => 'Um den Umzugsservice Mainz von MUT Umzüge & Transport zu buchen, können Sie uns einfach telefonisch oder über unser Kontaktformular erreichen. Wir beraten Sie gerne zu Ihrem Privatumzug oder Büroumzug und erstellen Ihnen ein individuelles Angebot.'
            ],
            [
                'question' => 'Was ist im Preis des Umzugsservices enthalten?',
                'answer' => 'Im Preis für unseren Umzugsservice Mainz sind alle wichtigen Leistungen wie der Transport, das Packen und Ausladen sowie die Montage Ihrer Möbel enthalten. Gerne berechnen wir die Umzugskosten transparent und individuell, je nach Umfang Ihres Umzugs.'
            ],
            [
                'question' => 'Wie kann ich die Umzugskosten berechnen?',
                'answer' => 'Um die Umzugskosten zu berechnen, benötigen wir Informationen zu Ihrem Umzugsvolumen, der Entfernung und den gewünschten Zusatzleistungen. Nach einer kurzen Beratung erhalten Sie von uns ein unverbindliches und transparentes Angebot.'
            ],
            [
                'question' => 'Bieten Sie auch einen Service für Büroumzüge an?',
                'answer' => 'Ja, MUT Umzüge & Transport ist auf Büroumzüge spezialisiert und sorgt dafür, dass Ihr Büro schnell und sicher in die neuen Räumlichkeiten umzieht. Dabei achten wir darauf, dass der Betrieb minimal gestört wird, sodass Sie weiterhin produktiv bleiben können.'
            ],
            [
                'question' => 'Kann ich meinen Privatumzug auch kurzfristig buchen?',
                'answer' => 'Ja, auch kurzfristige Privatumzüge sind bei MUT Umzüge & Transport möglich. Wir bieten Ihnen flexible Termine und garantieren, dass Ihr Umzug schnell und professionell durchgeführt wird.'
            ],
            [
                'question' => 'Welche Zusatzleistungen bietet der Umzugsservice Mainz?',
                'answer' => 'Neben dem klassischen Transport bieten wir viele Zusatzleistungen, wie das professionelle Packen Ihrer Möbel, den Möbelaufbau und die Entsorgung von alten Gegenständen. So wird Ihr Privatumzug oder Büroumzug so unkompliziert wie möglich.'
            ],
            [
                'question' => 'Wie lange dauert ein Umzug mit MUT Umzüge & Transport?',
                'answer' => 'Die Dauer des Umzugs hängt vom Umfang und der Entfernung ab. In der Regel dauert ein Privatumzug in Mainz nur einen Tag, während größere Büroumzüge je nach Größe und Anforderungen auch mehrere Tage in Anspruch nehmen können.'
            ],
            [
                'question' => 'Gibt es eine Versicherung für meinen Umzug?',
                'answer' => 'Ja, wir bieten eine umfassende Versicherung für Ihren Umzug an, sodass Ihre Möbel und Wertgegenstände während des Transports geschützt sind. Unser Umzugsservice Mainz ist darauf ausgelegt, dass Sie sich um nichts sorgen müssen.'
            ],
            [
                'question' => 'Wie vergleiche ich Umzugsunternehmen in Mainz?',
                'answer' => 'Ein Umzugsunternehmen Vergleich hilft Ihnen, den besten Service zum besten Preis zu finden. Achten Sie dabei auf Bewertungen, Leistungen und Transparenz der Preise, um sicherzustellen, dass der Umzugsservice Mainz Ihren Anforderungen entspricht.'
            ],
            [
                'question' => 'Sind die Umzugskosten bei MUT Umzüge & Transport transparent?',
                'answer' => 'Ja, die Umzugskosten bei MUT Umzüge & Transport sind vollkommen transparent. Wir berechnen alle Leistungen genau und informieren Sie im Vorfeld, damit keine versteckten Kosten auf Sie zukommen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt Umzugsservice Mainz anfragen und stressfrei umziehen!',
        [
            'Sind Sie bereit für einen schnellen und unkomplizierten Umzug? MUT Umzüge & Transport bietet Ihnen einen professionellen Umzugsservice Mainz, der perfekt auf Ihre Bedürfnisse abgestimmt ist – ob Privatumzug oder Büroumzug. Kontaktieren Sie uns noch heute, um die Umzugskosten zu berechnen und ein transparentes Angebot zu erhalten. Verlassen Sie sich auf unser erfahrenes Team und genießen Sie einen stressfreien Umzug, der effizient und zuverlässig durchgeführt wird.',
            'Warten Sie nicht länger! Fordern Sie jetzt Ihr individuelles Angebot an und überzeugen Sie sich selbst von den Vorteilen eines erfahrenen Umzugsunternehmens. Ihr Umzug ist bei uns in besten Händen – starten Sie noch heute!'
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
