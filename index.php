<?php
// Подключаем компоненты
require_once __DIR__ . '/components/Button.php';
require_once __DIR__ . '/components/Image.php';

// Мета-теги для этой страницы (можно переопределить)
$page_title = 'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge';
$page_description = 'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen in Wiesbaden. Professionelle Umzüge, Möbeltransport und Umzugsservices für Privat- und Firmenkunden.';

// Подключаем head и header
require_once __DIR__ . '/Layout/head.php';
require_once __DIR__ . '/Layout/header.php';
?>

<main class="main-content">
    <section class="hero-section">
        <div class="hero-background-overlay"></div>
        <div class="hero-wrapper">
            <div class="hero-content">
                <div class="hero-left">
                    <h2 class="hero-small-title">Umzüge in Wiesbaden</h2>
                    <h1 class="hero-main-title">Ihr zuverlässiges Umzugsunternehmen <strong>Wiesbaden</strong></h1>
                    <div class="hero-description">
                        <p>Verlassen Sie sich auf MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen <a href="#" class="hero-link">Wiesbaden</a>. Ob <a href="#" class="hero-link">Umzug</a>, <a href="#" class="hero-link">Möbeltransport</a> oder umfassender Umzugsservice – wir stehen Ihnen bei jedem Schritt zur Seite und sorgen für einen reibungslosen Ablauf.</p>
                    </div>
                    <div class="hero-ratings">
                        <div class="rating-image">
                            <?php echo Image::render('/assets/images/main/svg/myhammer-bewertung.svg'); ?>
                        </div>
                        <div class="rating-image">
                            <?php echo Image::render('/assets/images/main/svg/google-bewertung.svg'); ?>
                        </div>
                    </div>
                    <div class="hero-buttons">
                        <?php echo Button::render('JETZT UMZUG PLANEN', '/kontakt/', 'accent'); ?>
                        <?php echo Button::render('RÜCKRUF ANFORDERN', '/kontakt/', 'primary'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section">
        <div class="container">
            <h2 class="section-title">Umzugsunternehmen Wiesbaden <br> <strong>Unsere Leistungen</strong></h2>
            <p class="section-description">Unsere umfassenden Leistungen sorgen dafür, dass Ihr Umzug von der Verpackung bis zur internationalen Logistik reibungslos und stressfrei für Sie abläuft.</p>
            
            <div class="services-grid">
                <div class="service-card">
                    <figure class="service-image">
                        <?php echo Image::render('/assets/images/main/main-entsorg.jpg'); ?>
                    </figure>
                    <div class="service-content">
                        <h3 class="service-title">Umzugsservice</h3>
                        <p class="service-description">Unser Umzugsservice sorgt dafür, dass Ihre Möbel am neuen Ort fachgerecht ab- und wieder aufgebaut werden. Sie können sich entspannt zurücklehnen, während wir alles sicher und schnell für Sie erledigen.</p>
                        <?php echo Button::render('JETZT ANFRAGEN!', '/kontakt/', 'primary'); ?>
                    </div>
                </div>

                <div class="service-card">
                    <figure class="service-image">
                        <?php echo Image::render('/assets/images/main/main-services.jpg'); ?>
                    </figure>
                    <div class="service-content">
                        <h3 class="service-title">Entsorgung</h3>
                        <p class="service-description">Unser Entrümpelungsservice schafft schnell und zuverlässig Platz – Wir übernehmen die fachgerechte Sortierung, Entsorgung und den Abtransport von nicht mehr benötigten Gegenständen.</p>
                        <?php echo Button::render('JETZT ANFRAGEN!', '/kontakt/', 'accent'); ?>
                    </div>
                </div>

                <div class="service-card">
                    <figure class="service-image">
                        <?php echo Image::render('/assets/images/main/main-verpack.jpg'); ?>
                    </figure>
                    <div class="service-content">
                        <h3 class="service-title">Verpackungsservice</h3>
                        <p class="service-description">Mit unserem Verpackungsservice verpacken wir Ihre Möbel und Gegenstände sicher und professionell für den Umzug. So sind all Ihre Sachen bestens geschützt, und Sie sparen Zeit und Mühe.</p>
                        <?php echo Button::render('JETZT ANFRAGEN!', '/kontakt/', 'primary'); ?>
                    </div>
                </div>

                <div class="service-card">
                    <figure class="service-image">
                        <?php echo Image::render('/assets/images/main/main-entrum.jpg'); ?>
                    </figure>
                    <div class="service-content">
                        <h3 class="service-title">Entrümpelung</h3>
                        <p class="service-description">Mit unserem Entrümpelungsservice schaffen wir schnell und zuverlässig Ordnung. Ob alte Möbel, Elektrogeräte oder sonstiger Hausrat – wir kümmern uns um die fachgerechte Sortierung und Entsorgung.</p>
                        <?php echo Button::render('JETZT ANFRAGEN!', '/kontakt/', 'primary'); ?>
                    </div>
                </div>

                <div class="service-card">
                    <figure class="service-image">
                        <?php echo Image::render('/assets/images/main/main-renov.jpg'); ?>
                    </figure>
                    <div class="service-content">
                        <h3 class="service-title">Renovierung</h3>
                        <p class="service-description">Egal ob kleinere Ausbesserungen oder umfassende Modernisierungen – wir unterstützen Sie bei Ihrer Renovierung schnell, sauber und zuverlässig. Unser Team sorgt dafür, dass alles bereit für den nächsten Schritt ist.</p>
                        <?php echo Button::render('JETZT ANFRAGEN!', '/kontakt/', 'accent'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-wrapper">
                <div class="cta-background-overlay"></div>
                <div class="cta-content">
                    <h2 class="cta-title">NEUES ZUHAUSE, LEICHT GEMACHT! ANGEBOT EINHOLEN!</h2>
                    <div class="cta-button-wrapper">
                        <?php echo Button::render('UMZUG ANFRAGEN', '/kontakt/', 'accent'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <?php echo Image::render('/assets/images/main/main-about.jpg'); ?>
                </div>
                <div class="about-text">
                    <h2 class="section-title">Über uns</h2>
                    <p>MUT Umzüge & Transport ist Ihr zuverlässiges Umzugsunternehmen Wiesbaden und Partner für stressfreie Umzüge. Mit Sitz in Wiesbaden bieten wir umfassende Umzugsservices, die auf Ihre individuellen Bedürfnisse abgestimmt sind. Egal, ob Sie innerhalb der Stadt oder überregional umziehen – wir sind darauf spezialisiert, Ihnen den Umzug so angenehm wie möglich zu gestalten.</p>
                    <p>Unser Team unterstützt Sie bei allen Aufgaben, vom sorgfältigen Möbeltransport bis hin zur Planung und Durchführung. Dank jahrelanger Erfahrung und einer persönlichen Betreuung sorgen wir dafür, dass Ihr Umzug reibungslos verläuft. Vertrauen Sie auf unsere Expertise und überlassen Sie uns die Arbeit – für einen entspannten und gut organisierten Neuanfang.</p>
                    <?php echo Button::render('MEHR ERFAHREN', '/ueber-uns/', 'primary'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-section">
        <div class="mission-wrapper">
            <div class="container">
                <div class="mission-content">
                    <div class="mission-image">
                        <?php echo Image::render('/assets/images/main/main-mission.jpg'); ?>
                    </div>
                    <div class="mission-text">
                        <h2 class="mission-title">Unsere Mission</h2>
                        <div class="mission-description">
                            <p>Unser Ziel bei MUT Umzüge & Transport ist es, jedem Kunden einen sorgenfreien und angenehmen Umzug zu ermöglichen. Wir wissen, dass ein Umzug viele Herausforderungen mit sich bringt – vom Verpacken der Möbel bis zum Möbeltransport und dem sicheren Ankommen am neuen Ort. Als erfahrene Umzugsfirma legen wir daher besonderen Wert darauf, unseren Kunden eine vollständige Unterstützung zu bieten, die auf Ihre Wünsche abgestimmt ist.</p>
                            <p>Unsere Mission ist es, Ihnen nicht nur durch unseren umfassenden Umzugsservice die Arbeit abzunehmen, sondern auch durch eine transparente, freundliche und respektvolle Zusammenarbeit. Wir sehen uns nicht nur als Umzugsunternehmen Wiesbaden, sondern als zuverlässiger Partner, der Ihnen bei jedem Schritt zur Seite steht – damit Sie entspannt ankommen und sich im neuen Zuhause wohlfühlen können.</p>
                        </div>
                        <div class="mission-button-wrapper">
                            <?php echo Button::render('MEHR ERFAHREN', '/kontakt/', 'accent'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews-section">
        <div class="container">
            <h2 class="section-title">Rezensionen</h2>
            <p class="section-description">Lesen Sie, was unsere Kunden über ihren Umzug mit MUT Umzüge berichten, und überzeugen Sie sich von unserem zuverlässigen Service.</p>
            
            <div class="reviews-grid">
                <div class="review-card">
                    <p class="review-text">Absolut zuverlässig und professionell!<br>Mein Umzug war stressfrei und perfekt organisiert. Das Team war pünktlich, freundlich und effizient. Ich bin begeistert von diesem Service!</p>
                    <h4 class="review-author">URBS</h4>
                </div>

                <div class="review-card">
                    <p class="review-text">Hervorragender Service von Anfang bis Ende!<br>Alle meine Möbel wurden sicher und ohne Schäden transportiert.<br>Die Mitarbeiter waren äußerst hilfsbereit und kompetent.<br>Ich empfehle MUT Umzüge jedem weiter!</p>
                    <h4 class="review-author">FAM. ADAMS</h4>
                </div>

                <div class="review-card">
                    <p class="review-text">Von der Planung bis zur Umsetzung einfach perfekt!<br>Das Team war stets pünktlich und sorgfältig im Umgang mit meinen Sachen.<br>Ich hatte keinen Grund zur Sorge.</p>
                    <h4 class="review-author">INKA</h4>
                </div>
            </div>
        </div>
    </section>

    <section class="process-section">
        <div class="container">
            <h2 class="section-title">Was wir tun</h2>
            <p class="section-description">Bei MUT Umzüge & Transport bieten wir Ihnen als erfahrenes Umzugsunternehmen Wiesbaden alles, was Sie für einen reibungslosen Umzug benötigen. Unser Service reicht von der ersten Planung bis hin zum abschließenden Möbeltransport in Ihr neues Zuhause. Unser engagiertes Team übernimmt jede Phase des Umzugsprozesses – angefangen bei der Verpackung Ihrer Gegenstände bis hin zur Organisation des Transports. Ob kleiner Haushalt oder großer Firmenumzug, wir stellen sicher, dass jedes Detail berücksichtigt wird und Ihre Besitztümer sicher und wohlbehalten ankommen. 
            <br><br> Zusätzlich zur reinen Transportleistung bieten wir Ihnen verschiedene Umzugsservices, die genau auf Ihre Bedürfnisse zugeschnitten sind. Unsere flexiblen Angebote machen uns zur idealen Umzugsfirma für jeden Umzug. Sie können sicher sein, dass MUT Umzüge & Transport Ihnen den gesamten Ablauf erleichtert, sodass Sie sich entspannt auf Ihren neuen Lebensabschnitt freuen können. </p>
            
            <div class="process-steps">
                <div class="process-step">
                    <div class="process-icon"><?php echo Image::render('/assets/images/main/svg/angebot.svg'); ?></div>
                    <h3 class="process-title">Angebot anfragen</h3>
                    <p class="process-description">Füllen Sie in nur 90 Sekunden unser kurzes Formular aus, um ein kostenloses Angebot zu erhalten. Ganz einfach und schnell!</p>
                </div>
                <div class="process-step">
                    <div class="process-icon"><?php echo Image::render('/assets/images/main/svg/contact.svg'); ?></div>
                    <h3 class="process-title">Beratungsgespräch</h3>
                    <p class="process-description">Wir rufen Sie zurück und besprechen mit Ihnen alle Details für Ihren perfekten Umzug.</p>
                </div>
                <div class="process-step">
                    <div class="process-icon"><?php echo Image::render('/assets/images/main/svg/delivery.svg'); ?></div>
                    <h3 class="process-title">Ihr Umzug</h3>
                    <p class="process-description">Sobald Sie das Angebot annehmen, kümmern wir uns um alles. Ihr Umzug wird sicher und professionell durchgeführt – darauf können Sie vertrauen.</p>
                </div>
            </div>
            
            <div class="process-cta">
                <?php echo Button::render('ANGEBOT ANFRAGEN', '/kontakt/', 'accent'); ?>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <h2 class="section-title">Umzüge in <strong>Wiesbaden</strong></h2>
            <p class="section-description">Bei MUT Umzüge & Transport stehen Qualität, Zuverlässigkeit und Vertrauen an erster Stelle. Als Umzugsunternehmen Wiesbaden ist es uns wichtig, dass jeder Umzug mit höchster Sorgfalt und Effizienz durchgeführt wird. Unsere Werte basieren darauf, dass wir Ihnen ein positives und entspanntes Umzugserlebnis bieten. Wir legen großen Wert darauf, Ihre individuellen Wünsche zu berücksichtigen und jeden Auftrag mit Respekt zu behandeln – sei es beim Möbeltransport oder im umfassenden Umzugsservice. Transparente Kommunikation und Zuverlässigkeit prägen unsere Arbeit, sodass Sie sicher sein können, dass Ihre Besitztümer bei uns in guten Händen sind. Unser Ziel ist es, Ihr Vertrauen zu gewinnen und Ihnen die Gewissheit zu geben, dass Sie sich in allen Umzugsfragen auf uns verlassen können.</p>
            <?php echo Button::render('MEHR ERFAHREN', '/kontakt/', 'secondary'); ?>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">FAQ - Häufig gestellte Fragen</h2>
            <p class="section-description">Hier finden Sie Antworten auf die häufigsten Fragen rund um unseren Umzugsservice, damit Ihr Umzug so reibungslos wie möglich verläuft.</p>
            
            <div class="faq-list">
                <details class="faq-item" open>
                    <summary class="faq-question">Was kostet ein Umzug mit MUT Umzüge & Transport?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Die Kosten für Ihren Umzug hängen von Faktoren wie der Entfernung, dem Umfang des Möbeltransports und den benötigten Umzugsservices ab. Unser Team erstellt Ihnen gerne ein unverbindliches Angebot für Ihren Umzug mit dem Umzugsunternehmen Wiesbaden.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Bietet MUT Umzüge & Transport auch internationale Umzüge an?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Ja, wir organisieren internationale Umzüge und übernehmen die gesamte Planung und den sicheren Möbeltransport für Sie. Egal, ob innerhalb Europas oder Übersee – MUT Umzüge & Transport ist Ihr zuverlässiger Partner.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Welche Leistungen bietet Ihr Umzugsservice in Wiesbaden an?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Unser Umzugsservice Wiesbaden umfasst alles, was Sie für einen reibungslosen Umzug benötigen, von der Verpackung bis zum Möbeltransport. MUT Umzüge & Transport passt den Service individuell an Ihre Bedürfnisse an.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Kann ich den Umzug auch nur für bestimmte Möbel buchen?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Selbstverständlich können Sie auch nur den Möbeltransport für einzelne Stücke buchen. MUT Umzüge & Transport bietet flexible Lösungen, sodass Sie nur die Leistungen nutzen, die Sie wirklich benötigen.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Kümmert sich MUT Umzüge & Transport um den Umzug innerhalb von Frankfurt?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Ja, wir übernehmen gerne Ihren Umzug Frankfurt und sorgen für einen sicheren Möbeltransport in die neue Wohnung oder das Büro. Unsere Umzugsfirma ist auch in Frankfurt für Sie da.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Bietet MUT Umzüge & Transport auch Verpackungsmaterial und Hilfe beim Packen an?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Ja, wir stellen Ihnen auf Wunsch Verpackungsmaterial zur Verfügung und helfen Ihnen beim sicheren Packen Ihrer Möbel. So bleibt Ihr Umzug mit MUT Umzüge & Transport sicher und stressfrei.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Wie lange im Voraus sollte ich meinen Umzug bei MUT Umzüge & Transport buchen?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Für einen reibungslosen Ablauf empfehlen wir, Ihren Umzug so früh wie möglich zu buchen. Besonders in der Hauptsaison ist unser Umzugsservice Wiesbaden schnell ausgebucht.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Kann MUT Umzüge & Transport auch meinen Umzug in Mainz übernehmen?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Ja, wir bieten Ihnen einen umfassenden Umzug Mainz-Service und übernehmen den gesamten Möbeltransport bis zu Ihrer neuen Adresse in Mainz oder Umgebung. Vertrauen Sie auf unsere Erfahrung in der Region.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Übernimmt MUT Umzüge & Transport auch Firmenumzüge?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>Ja, wir haben viel Erfahrung mit Firmenumzügen und bieten eine umfassende Unterstützung. Unser Umzugsservice sorgt dafür, dass der Möbeltransport und die Einrichtung Ihrer Büros reibungslos verlaufen.</p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-question">Kann ich meinen Umzug auch ins europäische Ausland buchen?<span class="faq-indicator"></span></summary>
                    <div class="faq-answer">
                        <p>MUT Umzüge & Transport bietet einen zuverlässigen europaweiten Umzug-Service. Wir übernehmen die gesamte Organisation und den sicheren Möbeltransport, sodass Ihr Umzug innerhalb Europas stressfrei verläuft.</p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <section class="final-cta-section">
        <div class="container">
            <h2 class="section-title">JETZT UMZUG IN WIESBADEN PLANEN UND ENTSPANNT ANKOMMEN!</h2>
            <p>Sind Sie bereit für einen stressfreien Umzug mit MUT Umzüge & Transport? Vertrauen Sie auf unser erfahrenes Umzugsunternehmen Wiesbaden und lassen Sie uns Ihren Möbeltransport und Umzug ganz nach Ihren Wünschen organisieren. Kontaktieren Sie uns noch heute, um Ihr individuelles Angebot zu erhalten und Ihren Umzug oder Transport so schnell wie möglich zu planen. Starten Sie jetzt – und freuen Sie sich auf einen reibungslosen Neuanfang mit uns an Ihrer Seite!</p>
            <?php echo Button::render('JETZT RÜCKRUF ANFORDERN', '/kontakt/', 'accent'); ?>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/Layout/footer.php';
?>

