<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/ProcessSteps.php';
require_once $rootDir . '/components/Advantages.php';
require_once $rootDir . '/components/Reviews.php';
require_once $rootDir . '/components/FAQ.php';

// Мета-теги для этой страницы
$page_title = 'Internationaler Umzug Wiesbaden – MUT Umzüge & Transport';
$page_description = 'Professioneller Internationaler Umzug aus Wiesbaden mit MUT Umzüge & Transport. Kompletter Service für Ihren Umzug ins Ausland – sicher, zuverlässig und stressfrei.';
$page_keywords = 'Internationaler Umzug, Umzug ins Ausland, Auslandstransport, Spedition international, Wiesbaden, Umzugsunternehmen';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="europa-umzug-hero-section">
        <div class="europa-umzug-hero-container">
            <div class="europa-umzug-hero-content">
                <div class="europa-umzug-hero-text-column">
                    <h1 class="europa-umzug-hero-title">Internationaler Umzug Wiesbaden mit MUT Umzüge & Transport</h1>
                    <div class="europa-umzug-hero-description">
                        <p>Planen Sie einen Internationalen Umzug? <a href="/" class="text-link">MUT Umzüge & Transport</a> aus <a href="#" class="text-link">Wiesbaden</a> hilft Ihnen, Ihren Umzug ins Ausland stressfrei zu gestalten. Verlassen Sie sich auf unsere Erfahrung im Auslandstransport und lassen Sie uns Ihren Umzug international sicher und zuverlässig durchführen – mit einer erfahrenen Spedition international an Ihrer Seite.</p>
                    </div>
                    <div class="europa-umzug-hero-ratings">
                        <div class="europa-umzug-hero-rating">
                            <?= Image::render('/assets/images/main/svg/myhammer-bewertung.svg'); ?>
                        </div>
                        <div class="europa-umzug-hero-rating">
                            <?= Image::render('/assets/images/main/svg/google-bewertung.svg'); ?>
                        </div>
                    </div>
                    <div class="europa-umzug-hero-buttons">
                        <?= Button::render('Angebot anfragen', '/kontakt/', 'primary'); ?>
                        <?= Button::render('Rückruf anfordern', '/kontakt/', 'primary'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="europa-umzug-about-section">
        <div class="container">
            <div class="europa-umzug-about-wrapper">
                <div class="europa-umzug-about-image-column">
                    <?= Image::render('/assets/images/lagerhouse/internationaler-umzug-wiesbaden/international.png'); ?>
                </div>
                <div class="europa-umzug-about-text-column">
                    <h2 class="europa-umzug-section-title">Alles über den Internationalen Umzug</h2>
                    <div class="europa-umzug-about-text">
                        <p>Ein Internationaler Umzug ist eine große Herausforderung, die sorgfältige Planung und Organisation erfordert. Wenn Sie sich auf einen Umzug ins Ausland vorbereiten, ist es wichtig, einen zuverlässigen Partner wie MUT Umzüge & Transport aus Wiesbaden an Ihrer Seite zu haben. Mit unserer langjährigen Erfahrung im Bereich Auslandstransport garantieren wir Ihnen einen reibungslosen und sicheren Umzug international.</p>
                        <p>Ganz gleich, ob Sie privat oder als Unternehmen umziehen – wir bieten Ihnen maßgeschneiderte Lösungen für Ihren internationalen Umzug. Unser Team kümmert sich um alle Aspekte, von der Planung bis hin zum sicheren Transport Ihrer Möbel und Habseligkeiten. Als professionelle Spedition international kennen wir uns bestens mit den Anforderungen und Vorschriften verschiedener Länder aus. Vertrauen Sie auf unsere Expertise, um Ihre internationalen Umzugspläne stressfrei umzusetzen. Wir bieten Ihnen den besten Service, damit Ihr Umzug ins Ausland so einfach wie möglich wird.</p>
                    </div>
                    <ul class="europa-umzug-features-list">
                        <li>Individuelle Lösungen für jeden Umzug – lokal und international.</li>
                        <li>Sicherer Transport von Möbeln, Elektronik und empfindlichen Gegenständen.</li>
                        <li>Erfahrene Umzugsprofis, die ihre Arbeit beherrschen.</li>
                        <li>Flexibilität bei kurzfristigen Anfragen und besonderen Anforderungen.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="europa-umzug-how-section">
        <div class="container">
            <div class="europa-umzug-how-wrapper">
                <div class="europa-umzug-how-text-column">
                    <h2 class="europa-umzug-section-title">So funktioniert unser Internationaler Umzug</h2>
                    <div class="europa-umzug-how-text">
                        <p>Ein Internationaler Umzug erfordert eine sorgfältige Planung und präzise Ausführung. MUT Umzüge & Transport aus Wiesbaden begleitet Sie durch den gesamten Prozess, um sicherzustellen, dass Ihr Umzug ins Ausland stressfrei und effizient verläuft. Zunächst beginnen wir mit einer umfassenden Beratung, bei der wir Ihre individuellen Bedürfnisse besprechen und den besten Ablauf für Ihren Auslandstransport planen.</p>
                        <p>Unser Team kümmert sich um alles – vom sicheren Verpacken Ihrer Möbel bis hin zur Auswahl der richtigen Transportmittel. Wir stellen sicher, dass alle erforderlichen Zollformalitäten und gesetzlichen Bestimmungen beachtet werden, damit Ihr Umzug international reibungslos abläuft. Dank unserer Erfahrung als Spedition international wissen wir genau, wie wir Ihren Umzug so schnell und kostengünstig wie möglich gestalten können. Vertrauen Sie auf MUT Umzüge & Transport, um Ihren internationalen Umzug problemlos und sicher zu gestalten.</p>
                    </div>
                </div>
                <div class="europa-umzug-how-image-column">
                    <?= Image::render('/assets/images/lagerhouse/internationaler-umzug-wiesbaden/box.png'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Perfect For Section -->
    <section class="europa-umzug-perfect-section">
        <div class="container">
            <div class="europa-umzug-perfect-wrapper">
                <div class="europa-umzug-perfect-image-column">
                    <?= Image::render('/assets/images/lagerhouse/internationaler-umzug-wiesbaden/relocare.jpg'); ?>
                </div>
                <div class="europa-umzug-perfect-text-column">
                    <h2 class="europa-umzug-section-title">Internationaler Umzug: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen</h2>
                    <div class="europa-umzug-perfect-text">
                        <p>Ein Internationaler Umzug ist für Privatpersonen und Unternehmen eine bedeutende Veränderung, die sorgfältig geplant werden muss. MUT Umzüge & Transport aus Wiesbaden bietet Ihnen maßgeschneiderte Lösungen, die genau auf Ihre Bedürfnisse abgestimmt sind. Ob Umzug ins Ausland für die Familie oder der Auslandstransport für Ihr Unternehmen – wir sorgen dafür, dass alles reibungslos verläuft.</p>
                        <p>Für Privatkunden bieten wir einen persönlichen Service, der sich um alle Details kümmert, damit Ihr Umzug ins Ausland so einfach wie möglich wird. Wir helfen beim Verpacken, Organisieren und Transportieren Ihrer Möbel und persönlichen Gegenstände. Unternehmen hingegen profitieren von unserer Erfahrung im Umzug international, um ihre Büroausstattung und Unternehmensgüter sicher und termingerecht an den neuen Standort zu bringen. Als erfahrene Spedition international bieten wir flexible und effiziente Lösungen für beide Zielgruppen, die höchste Qualität und Zuverlässigkeit garantieren.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="europa-umzug-benefits-section">
        <div class="container">
            <div class="europa-umzug-benefits-wrapper">
                <div class="europa-umzug-benefits-text-column">
                    <h2 class="europa-umzug-section-title">Entdecken Sie die Top Vorteile von MUT Umzüge & Transport's Internationalem Umzug</h2>
                    <div class="europa-umzug-benefits-text">
                        <p>Ein Internationaler Umzug mit MUT Umzüge & Transport aus Wiesbaden bietet zahlreiche Vorteile, die Ihren Umzug ins Ausland deutlich erleichtern. Als erfahrene Spedition international bieten wir Ihnen nicht nur einen sicheren und effizienten Auslandstransport, sondern auch eine maßgeschneiderte Beratung und Unterstützung von Anfang bis Ende.</p>
                        <p>Zu den größten Vorteilen zählt, dass wir den gesamten Umzugsprozess für Sie übernehmen – von der Planung bis zum sicheren Transport Ihrer Möbel und Güter. Wir kümmern uns um alle Formalitäten, einschließlich Zollbestimmungen, und gewährleisten einen reibungslosen Ablauf. Unsere langjährige Erfahrung im Umzug international bedeutet, dass wir mit allen Anforderungen für internationale Umzüge vertraut sind und mögliche Herausforderungen frühzeitig erkennen. Als Experten im Umzug ins Ausland garantieren wir Ihnen einen stressfreien Umzug mit zuverlässigem Service und individueller Betreuung. Vertrauen Sie MUT Umzüge & Transport, um Ihr internationales Umzugsprojekt zu einem vollen Erfolg zu machen.</p>
                    </div>
                </div>
                <div class="europa-umzug-benefits-image-column">
                    <?= Image::render('/assets/images/lagerhouse/internationaler-umzug-wiesbaden/function.png'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Advantages Section -->
    <?php
    echo Advantages::render(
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
    <?php
    echo Reviews::render(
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
    <?php
    echo FAQ::render(
        'FAQ zum Internationaler Umzug von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was genau umfasst ein Internationaler Umzug mit MUT Umzüge & Transport?',
                'answer' => 'Ein Internationaler Umzug mit MUT Umzüge & Transport beinhaltet die vollständige Organisation und Durchführung Ihres Umzugs ins Ausland. Wir kümmern uns um die Planung, das Verpacken, den Auslandstransport sowie die Zollabwicklung, sodass Ihr Umzug international stressfrei verläuft.',
                'open' => true
            ],
            [
                'question' => 'Wie lange dauert ein Internationaler Umzug?',
                'answer' => 'Die Dauer eines Internationalen Umzugs hängt von verschiedenen Faktoren ab, wie der Entfernung, dem Umfang der Umzugsgüter und den spezifischen Anforderungen. Wir erstellen Ihnen gerne eine individuelle Zeitplanung.'
            ],
            [
                'question' => 'Welche Länder deckt MUT Umzüge & Transport für einen Internationalen Umzug ab?',
                'answer' => 'Wir decken weltweit zahlreiche Länder ab. Kontaktieren Sie uns für eine genaue Übersicht über unsere Destinationen.'
            ],
            [
                'question' => 'Was muss ich für einen Internationalen Umzug vorbereiten?',
                'answer' => 'Wir unterstützen Sie bei allen notwendigen Vorbereitungen. Dazu gehören Dokumente, Zollformalitäten und die Koordination des Umzugsablaufs.'
            ],
            [
                'question' => 'Bietet MUT Umzüge & Transport auch einen Auslandstransport für Unternehmen an?',
                'answer' => 'Ja, wir bieten sowohl für Privatpersonen als auch für Unternehmen professionelle Internationale Umzugsservices an.'
            ],
            [
                'question' => 'Muss ich meine Möbel vor einem Internationalen Umzug selbst verpacken?',
                'answer' => 'Nein, unser Team übernimmt die professionelle Verpackung Ihrer Möbel und Güter für den sicheren Transport.'
            ],
            [
                'question' => 'Welche Kosten kommen bei einem Internationalen Umzug auf mich zu?',
                'answer' => 'Die Kosten variieren je nach Umfang, Entfernung und gewählten Services. Wir erstellen Ihnen gerne ein individuelles Angebot.'
            ],
            [
                'question' => 'Welche zusätzlichen Dienstleistungen bietet MUT Umzüge & Transport beim Internationalen Umzug an?',
                'answer' => 'Wir bieten umfassende Services wie Verpackung, Versicherung, Zollabwicklung und Koordination des gesamten Umzugsprozesses.'
            ],
            [
                'question' => 'Wie gehe ich mit Zollbestimmungen beim Umzug ins Ausland um?',
                'answer' => 'Als erfahrene Spedition international kümmern wir uns um alle Zollformalitäten und stellen sicher, dass alle Bestimmungen eingehalten werden.'
            ],
            [
                'question' => 'Kann ich meinen Internationalen Umzug auch kurzfristig planen?',
                'answer' => 'Wir bemühen uns, auch kurzfristige Anfragen zu berücksichtigen. Kontaktieren Sie uns, um die Möglichkeiten zu besprechen.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <section class="europa-umzug-final-cta-section">
        <div class="container">
            <h2 class="europa-umzug-final-cta-title">Jetzt Ihren Internationalen Umzug mit MUT Umzüge & Transport planen!</h2>
            <div class="europa-umzug-final-cta-content">
                <p>Sind Sie bereit für Ihren Internationalen Umzug? Lassen Sie MUT Umzüge & Transport aus Wiesbaden Ihnen helfen, Ihren Umzug ins Ausland schnell, sicher und stressfrei zu gestalten. Unser erfahrenes Team kümmert sich um alle Details – vom Auslandstransport bis hin zum Umzug international, damit Sie sich auf das Wesentliche konzentrieren können: Ihren neuen Start.</p>
                <p>Kontaktieren Sie uns noch heute für ein individuelles Angebot und starten Sie Ihren Umzug ins Ausland mit der Unterstützung einer zuverlässigen Spedition international. Verpassen Sie nicht die Chance, Ihren Umzug professionell und effizient zu gestalten. Vertrauen Sie MUT Umzüge & Transport – wir bringen Ihre Möbel und Ihr Hab und Gut sicher ans Ziel!</p>
            </div>
            <div class="europa-umzug-final-cta-button">
                <?= Button::render('Jetzt Rückruf anfordern', '/kontakt/', 'primary'); ?>
            </div>
        </div>
    </section>
</main>

<?php
require_once $rootDir . '/Layout/footer.php';
?>

