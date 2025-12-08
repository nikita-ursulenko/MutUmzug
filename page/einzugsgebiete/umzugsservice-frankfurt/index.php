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
        'Umzugsservice Frankfurt – Ihr Partner für Umzüge in Frankfurt',
        'Mit unserem Umzugsservice <a href="https://de.wikipedia.org/wiki/Frankfurt_am_Main" target="_blank" rel="noopener">Frankfurt</a> bieten wir Ihnen sowohl für Privat- als auch Gewerbeumzüge maßgeschneiderte Lösungen. Ob Seniorenumzug, Umzugsplanung oder das Vergleichen von Umzugspreisen – <a href="https://mut-umzug.de/">MUT Umzüge & Transport</a> aus Wiesbaden unterstützt Sie professionell und zuverlässig.',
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
        'ALLES ÜBER DEN UMZUGSSERVICE FRANKFURT',
        [
            'Mit unserem Umzugsservice Frankfurt bieten wir Ihnen als erfahrenes Umzugsunternehmen maßgeschneiderte Lösungen für Privat- und Gewerbekunden. Unser Service umfasst alle Phasen Ihres Umzugs – von der ersten Planung bis hin zum sicheren Transport Ihrer Möbel und Wertgegenstände.',
            'Unser Team von MUT Umzüge & Transport unterstützt Sie bei jedem Schritt und bietet individuelle Lösungen, die genau auf Ihre Bedürfnisse zugeschnitten sind. Ob es sich um einen Firmenumzug, einen Seniorenumzug oder einen privaten Umzug handelt – wir sorgen dafür, dass Ihr Umzug reibungslos und stressfrei verläuft.',
            'Wir legen großen Wert auf faire Preise und Transparenz. Bei uns können Sie verschiedene Umzugspreise vergleichen und erhalten eine detaillierte Kostenschätzung, die alle Aspekte Ihres Umzugs berücksichtigt. Zusätzlich zu unseren Services in Frankfurt unterstützen wir auch Umzüge in Wiesbaden und der umliegenden Region.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/most-frankfurt.png',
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
        'So funktioniert unser Umzugsservice Frankfurt',
        [
            'Unser Umzugsservice Frankfurt von MUT Umzüge & Transport bietet Ihnen eine rundum professionelle Betreuung, damit Ihr Umzug so reibungslos wie möglich verläuft. Die Umzugsplanung ist der erste Schritt, den wir gemeinsam mit Ihnen durchführen. Wir nehmen uns die Zeit, Ihre Bedürfnisse genau zu verstehen, und erstellen einen individuellen Plan, der Ihren Umzugstermin, die Anzahl der benötigten Umzugshelfer und das passende Transportmaterial berücksichtigt.',
            'Für Gewerbeumzüge bieten wir maßgeschneiderte Lösungen, die sicherstellen, dass Ihr Geschäft schnell und effizient umzieht, ohne dass es zu längeren Ausfallzeiten kommt. Für den Seniorenumzug gehen wir besonders einfühlsam vor, damit sich auch ältere Menschen während des Umzugs wohl und sicher fühlen.',
            'Sobald der Plan steht, kümmern wir uns um den Transport, verpacken Ihr Hab und Gut fachgerecht und stellen sicher, dass alles sicher am neuen Zielort ankommt. Darüber hinaus bieten wir Ihnen die Möglichkeit, Umzugspreise zu vergleichen, damit Sie stets den besten Überblick über Ihre Umzugskosten haben. Vertrauen Sie auf den kompetenten Umzugsservice Frankfurt von MUT Umzüge & Transport!'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/function-most.png',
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
        'Umzugsservice Frankfurt: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Der Umzugsservice Frankfurt von MUT Umzüge & Transport ist genau auf die Bedürfnisse von Privatkunden und Unternehmen zugeschnitten. Egal, ob Sie als Privatperson in ein neues Zuhause ziehen oder als Unternehmen einen Gewerbeumzug durchführen möchten, wir bieten Ihnen maßgeschneiderte Lösungen. Für Privatkunden sorgen wir für einen stressfreien Seniorenumzug, bei dem wir alles mit höchster Sorgfalt und Rücksichtnahme durchführen. Dabei ist uns besonders wichtig, dass Sie sich während des gesamten Umzugsprozesses wohl und sicher fühlen.',
            'Für Unternehmen bieten wir einen schnellen und effizienten Gewerbeumzug, der Ihre Betriebsabläufe möglichst wenig beeinträchtigt. Wir stellen sicher, dass Ihre Büros oder Geschäftsräume pünktlich und sicher am neuen Standort bereitstehen. Mit unserer detaillierten Umzugsplanung sorgen wir dafür, dass alle Aspekte des Umzugsprozesses reibungslos ablaufen.',
            'Darüber hinaus bieten wir Ihnen die Möglichkeit, Umzugspreise zu vergleichen, damit Sie eine transparente Vorstellung von den Kosten bekommen und die bestmögliche Entscheidung für Ihren Umzug treffen können. Der Umzugsservice Frankfurt von MUT Umzüge & Transport passt sich individuell an Ihre Bedürfnisse an – egal, ob für den privaten oder gewerblichen Umzug.'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/box-frankfurt.png',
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
        'Entdecken Sie die Top Vorteile von MUT Umzüge & Transport\'s Umzugsservice Frankfurt',
        [
            'Der Umzugsservice Frankfurt von MUT Umzüge & Transport bietet Ihnen zahlreiche Vorteile, die Ihren Umzug zu einer stressfreien Erfahrung machen. Ein großer Vorteil ist unsere detaillierte Umzugsplanung, die es uns ermöglicht, den gesamten Umzug präzise auf Ihre Bedürfnisse abzustimmen. Ganz gleich, ob es sich um einen Gewerbeumzug oder einen Seniorenumzug handelt – wir passen unsere Dienstleistungen genau an.',
            'Ein weiterer Vorteil unseres Umzugsservice Frankfurt ist unsere Transparenz bei den Umzugspreisen. Sie können die Preise im Voraus vergleichen und sich auf faire, klare Angebote verlassen. So vermeiden Sie unerwartete Kosten und können sicherstellen, dass der Umzug innerhalb Ihres Budgets bleibt.',
            'Mit unserem erfahrenen Team profitieren Sie zudem von einem zuverlässigen und effizienten Service. Wir kümmern uns um den gesamten Transport, das Verpacken und den sicheren Transport Ihrer Möbel. Durch unsere umfassende Erfahrung sorgen wir dafür, dass Ihr Umzug so schnell und reibungslos wie möglich verläuft. Vertrauen Sie auf MUT Umzüge & Transport und erleben Sie, wie einfach ein Umzug sein kann!'
        ],
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/relocare-box-frankfurt.png',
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
        'FAQ zum Umzugsservice Frankfurt von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was beinhaltet der Umzugsservice Frankfurt von MUT Umzüge & Transport?',
                'answer' => 'Unser Umzugsservice Frankfurt umfasst alles, was Sie für einen reibungslosen Umzug benötigen. Von der Umzugsplanung bis zum sicheren Transport Ihrer Möbel und Kisten – wir kümmern uns um jeden Schritt, egal ob es sich um einen Gewerbeumzug oder einen Seniorenumzug handelt.'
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
                'answer' => 'Ja, wir bieten Ihnen eine umfassende Umzugsberatung. Dabei helfen wir Ihnen, die besten Entscheidungen für Ihren Umzugsservice Frankfurt zu treffen, sei es bei der Auswahl des richtigen Datums oder bei der Umzugsplanung.'
            ],
            [
                'question' => 'Kann ich den Umzug auch kurzfristig buchen?',
                'answer' => 'Ja, wir bieten auch kurzfristige Termine für Ihren Umzugsservice Frankfurt an. Kontaktieren Sie uns einfach, und wir finden eine Lösung, die zu Ihrem Zeitplan passt, auch wenn der Umzug dringend ansteht.'
            ],
            [
                'question' => 'Wie viele Umzugshelfer benötige ich?',
                'answer' => 'Die Anzahl der Umzugshelfer hängt vom Umfang des Umzugs ab. Bei einem Gewerbeumzug oder einem größeren Umzug planen wir die optimale Anzahl an Helfern in der Umzugsplanung, um den Umzug schnell und effizient durchzuführen.'
            ],
            [
                'question' => 'Gibt es eine Mindestbuchungsdauer für den Umzugsservice Frankfurt?',
                'answer' => 'Es gibt keine Mindestbuchungsdauer für unseren Umzugsservice Frankfurt, aber je früher Sie uns buchen, desto besser können wir Ihnen bei der Planung und den Preisen entgegenkommen. Wir bieten flexible Zeitrahmen, die Ihren Anforderungen entsprechen.'
            ],
            [
                'question' => 'Was passiert, wenn während des Umzugs Schäden auftreten?',
                'answer' => 'Unsere erfahrenen Mitarbeiter sorgen dafür, dass während des Umzugsservice Frankfurt keine Schäden entstehen. Sollte dennoch etwas zu Bruch gehen, ist unser Unternehmen versichert, sodass Sie sich keine Sorgen machen müssen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'JETZT IHREN UMZUG MIT MUT UMZÜGE & TRANSPORT PLANEN!',
        [
            'Nutzen Sie den Umzugsservice Frankfurt von MUT Umzüge & Transport, um Ihren Umzug stressfrei und effizient zu gestalten! Egal, ob es um einen Gewerbeumzug, einen Seniorenumzug oder eine umfassende Umzugsplanung geht – wir bieten Ihnen maßgeschneiderte Lösungen zu fairen Umzugspreisen.',
            'Warten Sie nicht länger und lassen Sie uns gemeinsam Ihren Umzug perfekt organisieren. Kontaktieren Sie uns noch heute, um Ihre individuellen Bedürfnisse zu besprechen und die besten Angebote für Ihren Umzug zu erhalten. Unser Team steht bereit, um Ihnen zu helfen – schnell, zuverlässig und professionell.',
            'Fordern Sie jetzt Ihr persönliches Angebot an und starten Sie Ihren Umzug mit uns!'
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

