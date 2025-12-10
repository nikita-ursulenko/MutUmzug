<?php
// Подключаем компоненты
require_once __DIR__ . '/components/Button.php';
require_once __DIR__ . '/components/Image.php';
require_once __DIR__ . '/components/ProcessSteps.php';
require_once __DIR__ . '/components/Reviews.php';
require_once __DIR__ . '/components/FAQ.php';
require_once __DIR__ . '/components/FinalCTA.php';
require_once __DIR__ . '/components/ClientLogos.php';
require_once __DIR__ . '/components/TrustedServices.php';
require_once __DIR__ . '/components/MissionSection.php';
require_once __DIR__ . '/components/AboutStatsSection.php';
require_once __DIR__ . '/components/TestimonialsSection.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>

<main class="main-content">
    <section class="hero-section">
        <div class="hero-decoration"></div>
        <div class="hero-container container">
            <div class="hero-content-wrapper ">
                <div class="hero-badge">
                    <span>Umzüge in Wiesbaden</span>
                </div>
                <div class="hero-heading">
                    <div class="hero-heading-inner">
                        <h1 class="hero-title">Ihr zuverlässiges Umzugsunternehmen <strong>Wiesbaden</strong></h1>
                        <div class="hero-ratings">
                            <?= Image::render('/assets/images/main/svg/myhammer-bewertung.svg', null, ['class' => 'rating-image']); ?>
                            <?= Image::render('/assets/images/main/svg/google-bewertung.svg', null, ['class' => 'rating-image']); ?>
                        </div>
                    </div>
                </div>
                <div class="hero-description-wrapper">
                    <div class="hero-description">
                        <p>Verlassen Sie sich auf MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen Wiesbaden. Ob Umzug, Möbeltransport oder umfassender Umzugsservice – wir stehen Ihnen bei jedem Schritt zur Seite und sorgen für einen reibungslosen Ablauf.</p>
                    </div>
                </div>
                <div class="hero-cta-wrapper">
                    <a href="/kontakt/" class="hero-cta-button">JETZT UMZUG PLANEN</a>
                    <a href="/kontakt/" class="hero-secondary-link">
                        <span>RÜCKRUF ANFORDERN</span>
                        <svg width="17" height="12" viewBox="0 0 17 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 6H15M15 6L10.5 1.5M15 6L10.5 10.5" stroke="#0E0E0E" stroke-width="1.5"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="hero-images-wrapper">
                <div class="hero-images-column hero-images-column-left">
                    <div class="hero-image-item">
                        <div class="hero-image" style="background-image: url('/assets/images/hero/colladge.slider1.jpg');"></div>
                        <div class="hero-image-overlay"></div>
                    </div>
                    <div class="hero-image-item">
                        <div class="hero-image" style="background-image: url('/assets/images/hero/colladge.slider2.jpg');"></div>
                        <div class="hero-image-overlay"></div>
                    </div>
                    <div class="hero-image-item">
                        <div class="hero-image" style="background-image: url('/assets/images/hero/colladge.slider3.jpg');"></div>
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
                <div class="hero-images-column hero-images-column-right">
                    <div class="hero-image-item">
                        <div class="hero-image" style="background-image: url('/assets/images/hero/colladge.slider4.jpg');"></div>
                        <div class="hero-image-overlay"></div>
                    </div>
                    <div class="hero-image-item">
                        <div class="hero-image" style="background-image: url('/assets/images/hero/colladge.slider5.jpg');"></div>
                        <div class="hero-image-overlay"></div>
                    </div>
                    <div class="hero-image-item">
                        <div class="hero-image" style="background-image: url('/assets/images/hero/colladge.slider6.jpg');"></div>
                        <div class="hero-image-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?= ClientLogos::render(
        'Schließen Sie sich den 110+ zufriedenen Kunden an, die uns gewählt haben.',
        [
            '/assets/images/client-image/client-image.svg',
            '/assets/images/client-image/client-image2.svg',
            '/assets/images/client-image/client-image3.svg',
            '/assets/images/client-image/client-image4.svg',
            '/assets/images/client-image/client-image.svg',
            '/assets/images/client-image/client-image2.svg',
            '/assets/images/client-image/client-image3.svg',
            '/assets/images/client-image/client-image4.svg'
        ],
        [
            'section_class' => 'client-logos-section'
        ]
    );
    ?>

    <?= TrustedServices::render(
        'Warum uns wählen',
        'Zuverlässige Umzugsunternehmen, die Ihnen Seelenfrieden bieten',
        [
            [
                'title' => '1. Umzugsservice',
                'icon' => '/assets/images/main/mutatori/delivery.svg',
                'description' => 'Unser Umzugsservice stellt sicher, dass Ihre Möbel am alten Ort fachgerecht abgebaut und am neuen Ort wieder aufgebaut werden. Sie können sich entspannen, während wir alles sicher und schnell für Sie erledigen.'
            ],
            [
                'title' => '2. Entsorgung / Entrümpelung',
                'icon' => '/assets/images/main/mutatori/trash.svg',
                'description' => 'Unser Entrümpelungsservice schafft schnell und zuverlässig Platz – wir übernehmen die fachgerechte Sortierung, Entsorgung und den Abtransport von nicht mehr benötigten Gegenständen.'
            ],
            [
                'title' => '3. Verpackungsservice',
                'icon' => '/assets/images/main/mutatori/box.svg',
                'description' => 'Mit unserem Verpackungsservice verpacken wir Ihre Möbel und Gegenstände sicher und professionell für den Umzug. So bleibt alles bestens geschützt, und Sie sparen Zeit und Mühe.'
            ],
            [
                'title' => '4. Wohnungsräumung / Endreinigung',
                'icon' => '/assets/images/main/mutatori/clean.svg',
                'description' => 'Unser Service für Wohnungsräumung und Endreinigung sorgt dafür, dass Ihre alte Wohnung fachgerecht geräumt und gereinigt wird. Wir übernehmen die komplette Entsorgung und Reinigung, damit Sie sich entspannt auf Ihren neuen Lebensabschnitt freuen können.'
            ],
            [
                'title' => '5. Renovierung',
                'icon' => '/assets/images/main/mutatori/painting.svg',
                'description' => 'Egal ob kleinere Ausbesserungen oder umfassende Modernisierungen – wir unterstützen Sie bei Ihrer Renovierung schnell, sauber und zuverlässig. Unser Team sorgt dafür, dass alles bereit für den nächsten Schritt ist.'
            ]
        ],
        [
            'section_class' => 'trusted-services-section'
        ]
    );
    ?>

    <?= MissionSection::render(
        'Was wir bieten',
        'Unsere Mission',
        'Unser Ziel bei MUT Umzüge & Transport ist es, jedem Kunden einen sorgenfreien und angenehmen Umzug zu ermöglichen. Wir wissen, dass ein Umzug viele Herausforderungen mit sich bringt – vom Verpacken der Möbel bis zum Möbeltransport und dem sicheren Ankommen am neuen Ort. Als erfahrene Umzugsfirma legen wir daher besonderen Wert darauf, unseren Kunden eine vollständige Unterstützung zu bieten, die auf Ihre Wünsche abgestimmt ist. Unsere Mission ist es, Ihnen nicht nur durch unseren umfassenden Umzugsservice die Arbeit abzunehmen, sondern auch durch eine transparente, freundliche und respektvolle Zusammenarbeit. Wir sehen uns nicht nur als Umzugsunternehmen Wiesbaden, sondern als zuverlässiger Partner, der Ihnen bei jedem Schritt zur Seite steht – damit Sie entspannt ankommen und sich im neuen Zuhause wohlfühlen können.',
        '/assets/images/main/left-image.jpg',
        [
            'section_class' => 'mission-section'
        ]
    );
    ?>

    <?= AboutStatsSection::render(
        'Über uns',
        'MUT Umzüge & Transport ist Ihr zuverlässiges Umzugsunternehmen Wiesbaden und Partner für stressfreie Umzüge. Mit Sitz in Wiesbaden bieten wir umfassende Umzugsservices, die auf Ihre individuellen Bedürfnisse abgestimmt sind. Egal, ob Sie innerhalb der Stadt oder überregional umziehen – wir sind darauf spezialisiert, Ihnen den Umzug so angenehm wie möglich zu gestalten. Unser Team unterstützt Sie bei allen Aufgaben, vom sorgfältigen Möbeltransport bis hin zur Planung und Durchführung. Dank jahrelanger Erfahrung und einer persönlichen Betreuung sorgen wir dafür, dass Ihr Umzug reibungslos verläuft. Vertrauen Sie auf unsere Expertise und überlassen Sie uns die Arbeit – für einen entspannten und gut organisierten Neuanfang.',
        [
            [
                'label' => 'Umzüge abgeschlossen',
                'value' => '1,500+',
                'description' => 'Von lokalen Wohnungen bis hin zu großen Büroumzügen haben wir erfolgreich Tausende von Kunden umgezogen.',
                'image' => '/assets/images/main/bus-box.png',
                'type' => 'blue'
            ],
            [
                'label' => 'Erfahrung in der Branche',
                'value' => '10+ Jahre',
                'description' => 'Ein Jahrzehnt Expertise bedeutet, dass Sie in sicheren und erfahrenen Händen sind.',
                'image' => '/assets/images/main/smile-box.jpg',
                'type' => 'white'
            ],
            [
                'image' => '/assets/images/main/people-box.jpg'
            ],
            [
                'label' => 'Kundenzufriedenheit',
                'value' => '98%',
                'description' => 'Unsere Kunden schätzen uns für Zuverlässigkeit, Schnelligkeit und stressfreien Service.',
                'avatars' => [
                    ['image' => '/assets/images/main/avatar/black1.jpg', 'type' => 'image'],
                    ['image' => '/assets/images/main/avatar/black2.jpg', 'type' => 'image'],
                    ['image' => '/assets/images/main/avatar/black3.jpg', 'type' => 'image'],
                    ['image' => '/assets/images/main/avatar/bleck4.jpg', 'type' => 'image'],
                    ['type' => 'heart']
                ],
                'type' => 'black'
            ]
        ],
        [
            'section_class' => 'about-stats-section'
        ]
    );
    ?>

    <?= TestimonialsSection::render(
        'Von Kunden vertraut',
        'Vertrauen von Familien und Unternehmen gleichermaßen',
        [
            [
                'text' => 'Ich war besorgt über Schäden, aber jedes Stück kam genau so an, wie es losging. Ich empfehle mit Vertrauen! Die Umzugshelfer waren pünktlich und höflich.',
                'name' => 'Michael Kee',
                'location' => 'Seattle, WA',
                'avatar' => '/assets/images/main/avatar/mihael.png',
                'type' => 'text'
            ],
            [
                'text' => 'Ich hatte Angst vor dem Umzug, aber sie haben es so einfach gemacht. Alles kam sicher und pünktlich an. Das Team war respektvoll und hilfsbereit.',
                'name' => 'Jessica Leo',
                'location' => 'Austin, TX',
                'avatar' => '/assets/images/main/avatar/jessica.png',
                'type' => 'text'
            ],
            [
                'text' => 'Absolut professionell und zuverlässig! Das Team hat unseren gesamten Umzug reibungslos durchgeführt. Alles wurde sorgfältig behandelt und pünktlich geliefert.',
                'name' => 'Derrick Warner',
                'location' => 'New York, NY',
                'avatar' => '/assets/images/main/avatar/derrick.png',
                'video_image' => '/assets/images/main/client.jpg',
                'type' => 'video'
            ],
            [
                'text' => 'Das Team war freundlich, schnell und unglaublich organisiert. Sie haben unsere großen Möbel mit Leichtigkeit bewegt und keinen einzigen Kratzer hinterlassen.',
                'name' => 'Aiden T',
                'location' => 'Boston, MA',
                'avatar' => '/assets/images/main/avatar/aiden.png',
                'type' => 'text'
            ]
        ],
        [
            'section_class' => 'testimonials-section',
            'client_image' => '/assets/images/main/client.jpg'
        ]
    );
    ?>

    <?= ProcessSteps::render(
        'WAS WIR TUN',
        'Bei MUT Umzüge & Transport bieten wir Ihnen als erfahrenes Umzugsunternehmen Wiesbaden alles, was Sie für einen reibungslosen Umzug benötigen. Unser Service reicht von der ersten Planung bis hin zum abschließenden Möbeltransport in Ihr neues Zuhause. Unser engagiertes Team übernimmt jede Phase des Umzugsprozesses – angefangen bei der Verpackung Ihrer Gegenstände bis hin zur Organisation des Transports. Ob kleiner Haushalt oder großer Firmenumzug, wir stellen sicher, dass jedes Detail berücksichtigt wird und Ihre Besitztümer sicher und wohlbehalten ankommen. Zusätzlich zur reinen Transportleistung bieten wir Ihnen verschiedene Umzugsservices, die genau auf Ihre Bedürfnisse zugeschnitten sind. Unsere flexiblen Angebote machen uns zur idealen Umzugsfirma für jeden Umzug. Sie können sicher sein, dass MUT Umzüge & Transport Ihnen den gesamten Ablauf erleichtert, sodass Sie sich entspannt auf Ihren neuen Lebensabschnitt freuen können.',
        [
            [
                'icon' => '/assets/images/main/task.svg',
                'title' => 'Angebot anfragen',
                'description' => 'Füllen Sie in nur 90 Sekunden unser kurzes Formular aus, um ein kostenloses Angebot zu erhalten. Ganz einfach und schnell!'
            ],
            [
                'icon' => '/assets/images/main/phone.svg',
                'title' => 'Beratungsgespräch',
                'description' => 'Wir rufen Sie zurück und besprechen mit Ihnen alle Details für Ihren perfekten Umzug.'
            ],
            [
                'icon' => '/assets/images/main/delivery.svg',
                'title' => 'Ihr Umzug',
                'description' => 'Sobald Sie das Angebot annehmen, kümmern wir uns um alles. Ihr Umzug wird sicher und professionell durchgeführt – darauf können Sie vertrauen.'
            ]
        ],
        [
            'button_text' => 'Angebot anfordern',
            'button_href' => '/kontakt/'
        ]
    );
    ?>

    <?php
    require_once __DIR__ . '/components/ContactForm.php';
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

</main>

<?php
require_once __DIR__ . '/Layout/footer.php';
?>

