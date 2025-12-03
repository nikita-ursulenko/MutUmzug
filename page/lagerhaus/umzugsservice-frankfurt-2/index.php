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
$page_title = 'Europa Umzug Wiesbaden – MUT Umzüge & Transport';
$page_description = 'Professioneller Europaweiter Umzug aus Wiesbaden mit MUT Umzüge & Transport. Kompletter Service für Ihren Umzug in die EU-Länder – sicher, zuverlässig und stressfrei.';
$page_keywords = 'Europa Umzug, Europaweiter Umzug, EU-Umzug, Wiesbaden, Umzugsunternehmen';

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
                    <h1 class="europa-umzug-hero-title">Europa Umzug Wiesbaden – Ihr zuverlässiger Partner bei MUT Umzüge & Transport</h1>
                    <div class="europa-umzug-hero-description">
                        <p>Planen Sie einen Europa Umzug Wiesbaden? MUT Umzüge & Transport bietet Ihnen einen professionellen Europäischen Umzugsservice für Ihren Umzug in die EU-Länder. Egal, ob Umzug Europa oder ein spezieller EU-Umzug, wir sorgen für einen reibungslosen Ablauf.</p>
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
                    <?= Image::render('/assets/images/lagerhouse/umzugsservice-frankfurt-2/total.jpg'); ?>
                </div>
                <div class="europa-umzug-about-text-column">
                    <h2 class="europa-umzug-section-title">Alles über den Europa Umzug Wiesbaden</h2>
                    <div class="europa-umzug-about-text">
                        <p>Ein <a href="#" class="text-link">Europa Umzug Wiesbaden</a> ist eine komplexe Aufgabe, die gut geplant sein will. MUT Umzüge & Transport übernimmt für Sie den gesamten Umzugsprozess, egal ob es sich um einen <a href="#" class="text-link">Umzug Europa</a> oder einen EU-Umzug handelt. Wir bieten Ihnen einen maßgeschneiderten Europäischen Umzugsservice, der sowohl für Privatkunden als auch für Unternehmen perfekt geeignet ist.</p>
                        <p>Unser Team sorgt dafür, dass Ihr Umzug in die EU-Länder schnell, sicher und stressfrei vonstattengeht. Wir kümmern uns um alles – von der Planung und Organisation bis hin zum sicheren Transport Ihrer Möbel und persönlichen Gegenstände. Dabei garantieren wir eine pünktliche Lieferung und professionelle Handhabung jedes Details. Vertrauen Sie auf unsere langjährige Erfahrung und lassen Sie sich von unserem umfassenden Service überzeugen, der auf Ihre speziellen Bedürfnisse zugeschnitten ist. Wir unterstützen Sie bei jedem Schritt auf Ihrem Weg in Ihr neues Zuhause oder Büro im europäischen Ausland.</p>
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
                    <h2 class="europa-umzug-section-title">So funktioniert unser Europa Umzug Wiesbaden</h2>
                    <div class="europa-umzug-how-text">
                        <p>Ein Europa Umzug Wiesbaden mit MUT Umzüge & Transport ist einfach und stressfrei. Wir bieten Ihnen einen kompletten Europäischen Umzugsservice, der auf Ihre individuellen Bedürfnisse abgestimmt ist. Egal, ob es sich um einen Umzug Europa oder einen EU-Umzug handelt, unser erfahrenes Team begleitet Sie von Anfang bis Ende.</p>
                        <p>Zunächst beginnen wir mit einer ausführlichen Beratung, bei der wir Ihre Wünsche und Anforderungen genau aufnehmen. Gemeinsam erarbeiten wir einen Plan, der alle Schritte Ihres Umzugs berücksichtigt – vom sicheren Packen Ihrer Möbel bis hin zum Transport in Ihr neues Zuhause oder Büro in einem EU-Land. Während des gesamten Prozesses setzen wir auf Zuverlässigkeit und Transparenz. Unsere Umzugsprofis sorgen dafür, dass Ihre Habseligkeiten sicher und termingerecht am Zielort ankommen. Dank unserer jahrelangen Erfahrung im Bereich Umzug in die EU-Länder können Sie sich darauf verlassen, dass wir jede Herausforderung meistern und für einen reibungslosen Ablauf sorgen.</p>
                    </div>
                </div>
                <div class="europa-umzug-how-image-column">
                    <?= Image::render('/assets/images/lagerhouse/umzugsservice-frankfurt-2/function.png'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Perfect For Section -->
    <section class="europa-umzug-perfect-section">
        <div class="container">
            <div class="europa-umzug-perfect-wrapper">
                <div class="europa-umzug-perfect-image-column">
                    <?= Image::render('/assets/images/lagerhouse/umzugsservice-frankfurt-2/mutarea.png'); ?>
                </div>
                <div class="europa-umzug-perfect-text-column">
                    <h2 class="europa-umzug-section-title">Europa Umzug Wiesbaden: Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen</h2>
                    <div class="europa-umzug-perfect-text">
                        <p>Ein Europa Umzug Wiesbaden mit MUT Umzüge & Transport ist ideal auf die Bedürfnisse sowohl von Privatkunden als auch von Unternehmen abgestimmt. Ob Sie als Privatperson in ein neues Zuhause innerhalb der EU ziehen oder als Unternehmen einen EU-Umzug planen – unser Team bietet Ihnen einen flexiblen und zuverlässigen Europäischen Umzugsservice, der alle Anforderungen erfüllt.</p>
                        <p>Für Privatkunden gestalten wir den Umzug stressfrei und individuell, indem wir uns um alles kümmern – vom sicheren Verpacken bis hin zum Transport Ihrer Möbel in EU-Länder. Auch Unternehmen profitieren von unserem professionellen Service: Wir sorgen für einen schnellen und reibungslosen Umzug Europa, damit Ihr Geschäft ohne unnötige Unterbrechungen weiterlaufen kann. Mit MUT Umzüge & Transport wird Ihr Umzug in die EU-Länder zu einer unkomplizierten Angelegenheit, bei der Sie sich auf uns verlassen können. Unsere Expertise sorgt dafür, dass Ihr Umzug jederzeit nach Plan verläuft und keine Wünsche offenbleiben.</p>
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
                    <h2 class="europa-umzug-section-title">Entdecken Sie die Top Vorteile von MUT Umzüge & Transport's europa Umzug Wiesbaden</h2>
                    <div class="europa-umzug-benefits-text">
                        <p>Ein Europaweiter Umzug Wiesbaden mit MUT Umzüge & Transport bietet zahlreiche Vorteile, die Ihren Umzug sowohl einfach als auch stressfrei gestalten. Der größte Vorteil ist unsere umfassende Erfahrung im Bereich Umzug Europa und EU-Umzug. Wir bieten Ihnen einen Europäischen Umzugsservice, der auf Ihre speziellen Bedürfnisse zugeschnitten ist, sei es für einen Privatkundenumzug oder einen Unternehmensumzug.</p>
                        <p>Ein weiterer Vorteil ist unsere präzise Planung. Vom ersten Kontakt bis zur letzten Lieferung garantieren wir einen reibungslosen Ablauf. Unsere Experten kümmern sich um jedes Detail – vom sicheren Verpacken Ihrer Möbel bis hin zum zuverlässigen Transport in EU-Länder. Dank unseres umfangreichen Netzwerks und unserer Ressourcen sorgen wir für pünktliche und sichere Transporte, ganz gleich, ob es sich um einen kleinen oder großen Umzug handelt. Vertrauen Sie MUT Umzüge & Transport, um Ihren Umzug in die EU-Länder professionell und stressfrei durchzuführen.</p>
                    </div>
                </div>
                <div class="europa-umzug-benefits-image-column">
                    <?= Image::render('/assets/images/lagerhouse/umzugsservice-frankfurt-2/box.png'); ?>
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
        'FAQ zum Europaweiter Umzug von MUT Umzüge & Transport',
        null,
        [
            [
                'question' => 'Was ist ein Europaweiter Umzug Wiesbaden und wie läuft er ab?',
                'answer' => 'Ein Europaweiter Umzug Wiesbaden umfasst den Transport Ihrer Möbel und Besitztümer von Wiesbaden in ein anderes Land innerhalb Europas. Wir von MUT Umzüge & Transport sorgen für eine professionelle Planung und Durchführung Ihres Umzugs, sei es ein Umzug Europa oder ein EU-Umzug.',
                'open' => true
            ],
            [
                'question' => 'Bieten Sie auch einen Umzug in die EU-Länder an?',
                'answer' => 'Ja, MUT Umzüge & Transport spezialisiert sich auf den Umzug in die EU-Länder. Mit unserem Europäischen Umzugsservice garantieren wir einen sicheren und pünktlichen Transport Ihrer Sachen, egal wohin innerhalb der EU.'
            ],
            [
                'question' => 'Welche Länder decken Sie mit Ihrem Europäischen Umzugsservice ab?',
                'answer' => 'Unser Europäischer Umzugsservice umfasst alle EU-Länder sowie viele europäische Länder außerhalb der EU. Wir kümmern uns um Ihren Umzug Europa, egal, ob Sie nach Frankreich, Spanien oder in ein anderes EU-Land ziehen.'
            ],
            [
                'question' => 'Was kostet ein Europaweiter Umzug Wiesbaden?',
                'answer' => 'Die Kosten für einen Europaweiten Umzug Wiesbaden hängen von verschiedenen Faktoren ab, wie dem Zielort, der Menge der zu transportierenden Güter und den speziellen Anforderungen. Kontaktieren Sie uns für ein individuelles Angebot, das auf Ihren EU-Umzug zugeschnitten ist.'
            ],
            [
                'question' => 'Wie lange dauert ein Umzug Europa?',
                'answer' => 'Die Dauer eines Umzugs Europa variiert je nach Entfernung und Umfang. Für einen EU-Umzug können Sie mit einer Dauer von wenigen Tagen bis zu einer Woche rechnen. Wir von MUT Umzüge & Transport stellen sicher, dass alles pünktlich und sicher ankommt.'
            ],
            [
                'question' => 'Kann ich während des Europaweiten Umzugs Wiesbaden meine Möbel in einem Lager aufbewahren?',
                'answer' => 'Ja, wir bieten Ihnen auch die Möglichkeit, Ihre Möbel während des Umzugs in einem sicheren Lager aufzubewahren. Dies ist besonders praktisch, wenn Ihr Zielort noch nicht bereit ist. Wir kümmern uns um den sicheren Transport in die EU-Länder und die Lagerung.'
            ],
            [
                'question' => 'Welche Vorbereitungen muss ich für meinen EU-Umzug treffen?',
                'answer' => 'Vor Ihrem EU-Umzug sollten Sie Ihre Sachen sorgfältig verpacken und uns alle notwendigen Informationen zum Zielort bereitstellen. Wir von MUT Umzüge & Transport unterstützen Sie bei der Planung und Durchführung, um einen reibungslosen Ablauf zu gewährleisten.'
            ],
            [
                'question' => 'Kann ich auch kleinere Umzüge mit MUT Umzüge & Transport durchführen?',
                'answer' => 'Ja, auch kleinere Umzüge Europa bieten wir Ihnen an. Wir passen unseren Europäischen Umzugsservice an die Größe Ihres Umzugs an, um sicherzustellen, dass alles schnell und kostengünstig erledigt wird.'
            ],
            [
                'question' => 'Welche Versicherungen sind beim Europaweiten Umzug Wiesbaden enthalten?',
                'answer' => 'Bei einem Europaweiten Umzug Wiesbaden bieten wir Ihnen verschiedene Versicherungsoptionen an, um Ihre Möbel und Güter während des Transports abzusichern. Unsere Versicherung deckt sowohl den Umzug in die EU-Länder als auch den gesamten EU-Umzug ab.'
            ],
            [
                'question' => 'Wie kann ich den Europäischen Umzugsservice von MUT Umzüge & Transport buchen?',
                'answer' => 'Die Buchung eines Europäischen Umzugsservice bei MUT Umzüge & Transport ist ganz einfach. Kontaktieren Sie uns über unser Kontaktformular oder telefonisch, und wir erstellen Ihnen ein individuelles Angebot für Ihren Europaweiten Umzug Wiesbaden.'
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
            <h2 class="europa-umzug-final-cta-title">Jetzt Ihren Europaweiten Umzug Wiesbaden planen – Kontaktieren Sie uns noch heute!</h2>
            <div class="europa-umzug-final-cta-content">
                <p>Sind Sie bereit für Ihren Europaweiten Umzug Wiesbaden? Lassen Sie uns gemeinsam Ihren Umzug in die EU-Länder oder einen anderen Umzug Europa planen! MUT Umzüge & Transport bietet Ihnen einen zuverlässigen, professionellen Europäischen Umzugsservice, der Ihre Wünsche und Anforderungen berücksichtigt.</p>
                <p>Zögern Sie nicht und sichern Sie sich noch heute ein individuelles Angebot. Unser Team steht bereit, um Ihnen den Umzug so einfach und stressfrei wie möglich zu machen. Kontaktieren Sie uns jetzt und profitieren Sie von unserem Expertenwissen und unserer Erfahrung im EU-Umzug!</p>
                <p>Rufen Sie uns an oder füllen Sie unser Kontaktformular aus – Ihr Umzug in die EU-Länder wartet!</p>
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

