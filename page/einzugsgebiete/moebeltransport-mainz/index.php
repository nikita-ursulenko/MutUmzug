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
        'Möbeltransport Mainz mit MUT Umzüge & Transport – Ihr Umzugsprofi aus Mainz',
        'Suchen Sie einen zuverlässigen Möbeltransport <a href="https://de.wikipedia.org/wiki/Mainz" target="_blank" rel="noopener">Mainz</a>? Mit unserem Möbeltransportservice bringen wir Ihre Möbel sicher ans Ziel. Egal ob Transport für schwere Möbel, Beiladungen oder ein Umzugstransporter mieten – bei <a href="https://mut-umzug.de/">MUT Umzüge & Transport</a> in Wiesbaden sind Sie genau richtig!',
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
        'Alles über Möbeltransport Mainz',
        [
            'Wenn Sie einen zuverlässigen Möbeltransport Mainz suchen, sind Sie bei MUT Umzüge & Transport aus Wiesbaden genau richtig. Wir bieten Ihnen nicht nur einen einfachen Möbeltransportservice, sondern auch maßgeschneiderte Lösungen für alle Arten von Umzügen und Transporten. Egal, ob Sie einen kleinen Möbeltransport Mainz oder einen groß angelegten Umzug mit vielen schweren Möbeln durchführen möchten – wir sind Ihr Ansprechpartner.',
            'Für den sicheren Transport von Möbeln bieten wir Ihnen auch den Service für Beiladungen an. So können Sie Ihren Transport kostengünstiger gestalten, indem Sie mit anderen Kunden gemeinsam ein Transportfahrzeug nutzen. Sollte der Transport Ihrer Möbel besonders anspruchsvoll sein, zum Beispiel bei sehr schweren Möbeln, kümmern wir uns um den passenden Transport für schwere Möbel. Unsere Umzugstransporter sind dafür bestens geeignet.',
            'Außerdem können Sie bei uns einen Umzugstransporter mieten, wenn Sie den Transport selbst in die Hand nehmen möchten. Wir bieten Ihnen eine flexible Mietdauer und passende Fahrzeuge, die genau Ihren Bedürfnissen entsprechen. Ganz gleich, wie Ihr Umzug aussieht – wir von MUT Umzüge & Transport in Wiesbaden unterstützen Sie bei jedem Schritt!'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-mainz/most-mainz.jpg',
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
        'So funktioniert unser Möbeltransport Mainz',
        [
            'Wenn Sie sich für unseren Möbeltransport Mainz entscheiden, profitieren Sie von einem zuverlässigen und einfachen Ablauf. Zunächst besprechen wir gemeinsam mit Ihnen, welche Möbel und Gegenstände transportiert werden müssen und ob Sie einen klassischen Möbeltransportservice oder vielleicht eine kostengünstige Beiladung bevorzugen. Bei der Beiladung teilen Sie sich das Transportfahrzeug mit anderen Kunden, was Ihnen hilft, Kosten zu sparen.',
            'Für besonders schwere Möbel bieten wir einen spezialisierten Transport für schwere Möbel an, bei dem wir mit geeigneten Fahrzeugen und professionellen Helfern dafür sorgen, dass auch große und schwere Möbel sicher und unbeschädigt transportiert werden. Bei Bedarf können Sie zudem bei uns einen Umzugstransporter mieten, um den Transport selbst durchzuführen – mit flexibler Mietdauer und individuell passenden Fahrzeuggrößen.',
            'Egal, ob es sich um einen privaten Umzug oder einen Geschäfts-Transport handelt, MUT Umzüge & Transport aus Wiesbaden kümmert sich um alles – schnell, sicher und effizient.'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-mainz/function-mainz.png',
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
        'Möbeltransport Mainz: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        [
            'Der Möbeltransport Mainz von MUT Umzüge & Transport ist speziell auf die Bedürfnisse von sowohl Privatkunden als auch Unternehmen ausgerichtet. Wenn Sie privat umziehen oder einfach nur Möbel transportieren möchten, bieten wir Ihnen den passenden Möbeltransportservice, der flexibel und zuverlässig ist. Unsere erfahrenen Mitarbeiter kümmern sich um den sicheren Transport Ihrer Möbel, egal ob es sich um leichte oder besonders schwere Gegenstände handelt. Mit unserem Transport für schwere Möbel garantieren wir auch den sicheren Transport von sperrigen und robusten Möbelstücken.',
            'Für Unternehmen, die Möbel oder Büromaterialien transportieren müssen, bieten wir ebenfalls maßgeschneiderte Lösungen. Unsere Umzugsfahrzeuge sind perfekt geeignet, um größere Mengen an Möbeln effizient und sicher zu transportieren. Wenn Sie nur eine kleinere Menge transportieren müssen, bietet sich auch unsere Beiladung an, bei der Sie sich das Transportfahrzeug mit anderen Kunden teilen können, um Kosten zu sparen. Zusätzlich haben Sie die Möglichkeit, bei uns einen Umzugstransporter mieten zu können, wenn Sie den Transport lieber selbst übernehmen möchten. So stellen wir sicher, dass unsere Dienstleistungen für Sie immer passend und kostengünstig sind.'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-mainz/box-mainz.png',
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
        'Entdecken Sie die Top Vorteile von MUT Umzüge & Transport\'s Möbeltransport Mainz',
        [
            'Der Möbeltransport Mainz von MUT Umzüge & Transport bietet Ihnen zahlreiche Vorteile, die Ihren Umzug oder Transport einfach und stressfrei gestalten. Ein großer Vorteil ist, dass wir Ihnen einen flexiblen Möbeltransportservice anbieten, der individuell auf Ihre Bedürfnisse zugeschnitten ist. Ganz gleich, ob Sie ein kleines Apartment umziehen oder mehrere schwere Möbel transportieren möchten, wir sorgen für einen sicheren und schnellen Transport.',
            'Ein weiterer Vorteil ist unsere kostengünstige Beiladung, bei der Sie sich ein Fahrzeug mit anderen Kunden teilen können, um Ihre Umzugskosten zu senken. Wenn es um besonders schwere Möbel geht, bieten wir Ihnen einen spezialisierten Transport für schwere Möbel, der mit den richtigen Fahrzeugen und Equipment dafür sorgt, dass Ihre Möbel sicher ans Ziel kommen.',
            'Für Kunden, die den Transport lieber selbst organisieren möchten, gibt es die Möglichkeit, einen Umzugstransporter mieten. Sie profitieren von der Flexibilität, den Transport in eigener Regie durchzuführen, während Sie auf den professionellen Service von MUT Umzüge & Transport zählen können. So erhalten Sie immer die passende Lösung für Ihren Möbeltransport in Mainz – zuverlässig und preiswert!'
        ],
        '/assets/images/einzugsgebiete/moebeltransport-mainz/relocare-box-mainz.png',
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
        'FAQ zum Möbeltransport Mainz von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was ist der Möbeltransport Mainz von MUT Umzüge & Transport?',
                'answer' => 'Der Möbeltransport Mainz von MUT Umzüge & Transport bietet Ihnen einen sicheren und zuverlässigen Service für den Transport Ihrer Möbel. Egal, ob es sich um einen Umzug oder den einfachen Möbeltransportservice handelt, wir bringen Ihre Möbel schnell und unbeschädigt ans Ziel.'
            ],
            [
                'question' => 'Wie funktioniert der Möbeltransportservice von MUT Umzüge & Transport?',
                'answer' => 'Unser Möbeltransportservice in Mainz umfasst alles von der Planung bis zum Transport. Wir helfen Ihnen beim sicheren Verladen, Transportieren und Ausladen Ihrer Möbel, auch bei Transport für schwere Möbel, die besondere Vorsicht erfordern.'
            ],
            [
                'question' => 'Kann ich einen Umzugstransporter mieten, um den Möbeltransport selbst durchzuführen?',
                'answer' => 'Ja, Sie können bei uns einen Umzugstransporter mieten. Mit einem passenden Fahrzeug können Sie den Transport Ihrer Möbel selbst übernehmen, während Sie auf unsere Unterstützung zählen können, falls Sie sie benötigen.'
            ],
            [
                'question' => 'Was ist eine Beiladung und wie kann ich diese für meinen Möbeltransport nutzen?',
                'answer' => 'Eine Beiladung bedeutet, dass Sie sich das Transportfahrzeug mit anderen Kunden teilen. Dies ist eine kostengünstige Möglichkeit, wenn Sie nur wenige Möbelstücke transportieren müssen und den gleichen Transportweg teilen können.'
            ],
            [
                'question' => 'Kann ich schwere Möbel mit MUT Umzüge & Transport transportieren lassen?',
                'answer' => 'Ja, wir bieten einen speziellen Transport für schwere Möbel an. Unsere Umzugsprofis haben das nötige Equipment, um auch große und schwere Möbel sicher und ohne Schäden zu transportieren.'
            ],
            [
                'question' => 'Bietet MUT Umzüge & Transport auch einen Service für Unternehmen an?',
                'answer' => 'Ja, wir bieten auch maßgeschneiderte Lösungen für Unternehmen. Ob es um den Möbeltransport Mainz für Büromöbel oder größere Transporte geht, wir passen unseren Möbeltransportservice flexibel an Ihre Unternehmensbedürfnisse an.'
            ],
            [
                'question' => 'Welche Fahrzeuge stehen für den Möbeltransport zur Verfügung?',
                'answer' => 'Für den Möbeltransport Mainz haben wir verschiedene Umzugsfahrzeuge im Angebot, je nach Bedarf und Größe des Umzugs. Sie können bei uns auch einen Umzugstransporter mieten, wenn Sie den Transport selbst durchführen möchten.'
            ],
            [
                'question' => 'Wie kann ich den Möbeltransportservice buchen?',
                'answer' => 'Die Buchung unseres Möbeltransportservice ist einfach. Sie können uns telefonisch oder über unser Kontaktformular erreichen, um Ihren Termin zu vereinbaren und uns die Details für den Transport mitzuteilen.'
            ],
            [
                'question' => 'Kann ich den Möbeltransport auch für kleinere Entfernungen buchen?',
                'answer' => 'Ja, wir bieten den Möbeltransport Mainz sowohl für große als auch für kleinere Distanzen an. Ganz gleich, ob Sie innerhalb von Mainz oder in der Umgebung umziehen, unser Möbeltransportservice ist flexibel und zuverlässig.'
            ],
            [
                'question' => 'Welche Vorteile bietet mir die Beiladung beim Möbeltransport?',
                'answer' => 'Mit einer Beiladung können Sie den Möbeltransport Mainz günstiger gestalten, indem Sie sich das Transportfahrzeug mit anderen Kunden teilen. So sparen Sie Kosten, während Sie dennoch von unserem professionellen Möbeltransportservice profitieren.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <?= FinalCTA::render(
        'Jetzt den perfekten Möbeltransport Mainz buchen!',
        [
            'Möchten Sie einen sicheren, schnellen und kostengünstigen Möbeltransport Mainz? Dann zögern Sie nicht länger und buchen Sie noch heute unseren professionellen Möbeltransportservice! Egal, ob es um den Transport von schweren Möbeln, eine kostengünstige Beiladung oder das Mieten eines Umzugstransporters geht – wir bieten Ihnen die perfekte Lösung. Vertrauen Sie auf die Expertise von MUT Umzüge & Transport in Wiesbaden und lassen Sie uns Ihren Umzug stressfrei gestalten.',
            'Kontaktieren Sie uns jetzt für ein unverbindliches Angebot und profitieren Sie von unserem schnellen Service! Warten Sie nicht länger – Ihr Möbeltransport ist nur einen Klick entfernt!'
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

