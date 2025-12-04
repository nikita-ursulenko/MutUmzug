<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSection.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content" style="background-color: #F2F5F7;">
    <!-- Custom Hero Section -->
    <section class="umzug-hero-section" style="background-image: url('/assets/images/lagerhouse/umzug/hero-umzug.jpg');">
        <div class="umzug-hero-overlay"></div>
        <div class="container">
            <div class="umzug-hero-wrapper">
                <div class="umzug-hero-content">
                    <h1 class="umzug-hero-title">IHR UMZUG MIT MUT UMZÜGE & TRANSPORT</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Advantages Cards Section -->
    <section class="umzug-advantages-section">
        <div class="container">
            <div class="umzug-advantages-wrapper">
                <div class="umzug-advantage-card">
                    <div class="umzug-card-background">
                        <div class="umzug-card-content">
                            <div class="umzug-card-inner">
                                <div class="umzug-card-icon-wrapper">
                                    <div class="umzug-card-icon">
                                        <?= Image::render('/assets/images/about/svg/experience.svg'); ?>
                                    </div>
                                </div>
                                <div class="umzug-card-text-wrapper">
                                    <h3 class="umzug-card-title">LANGJÄHRIGE ERFAHRUNG</h3>
                                    <div class="umzug-card-text-container">
                                        <p class="umzug-card-text">Mit jahrzehntelanger Erfahrung in der Umzugs- und Transportbranche sind wir Ihr verlässlicher Partner. Unsere Expertise garantiert einen reibungslosen Umzug, ganz gleich, wohin Ihre Reise geht. Vertrauen Sie auf unsere Erfahrung für Ihren Erfolg.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="umzug-advantage-card">
                    <div class="umzug-card-background">
                        <div class="umzug-card-content">
                            <div class="umzug-card-inner">
                                <div class="umzug-card-icon-wrapper">
                                    <div class="umzug-card-icon">
                                        <?= Image::render('/assets/images/about/svg/vertrauen.svg'); ?>
                                    </div>
                                </div>
                                <div class="umzug-card-text-wrapper">
                                    <h3 class="umzug-card-title">KOMPETENTES TEAM</h3>
                                    <div class="umzug-card-text-container">
                                        <p class="umzug-card-text">Unser Team besteht aus hochqualifizierten und engagierten Fachleuten. Jeder in unserem Team bringt einzigartige Fähigkeiten und Erfahrungen ein, um sicherzustellen, dass Ihr Umzug oder Transportprojekt reibungslos verläuft. Wir arbeiten eng zusammen, um Ihnen den bestmöglichen Service zu bieten. Ihr Vertrauen ist unsere Motivation.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="umzug-advantage-card">
                    <div class="umzug-card-background">
                        <div class="umzug-card-content">
                            <div class="umzug-card-inner">
                                <div class="umzug-card-icon-wrapper">
                                    <div class="umzug-card-icon">
                                        <?= Image::render('/assets/images/about/svg/service.svg'); ?>
                                    </div>
                                </div>
                                <div class="umzug-card-text-wrapper">
                                    <h3 class="umzug-card-title">FULL SERVICE FÜR SIE</h3>
                                    <div class="umzug-card-text-container">
                                        <p class="umzug-card-text">Unsere Full-Service-Lösungen decken alle Ihre Bedürfnisse ab. Von der Planung bis zur Ausführung kümmern wir uns um jeden Aspekt Ihres Projekts. Ihr Komfort und Ihre Zufriedenheit sind unsere oberste Priorität. Verlassen Sie sich auf uns für einen umfassenden Service, der Ihre Erwartungen übertrifft.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="umzug-content-section" style="padding-bottom: 0;">
        <div class="container">
            <div class="umzug-content-wrapper">
                <h2 class="umzug-content-title">Umzüge mit MUT Umzüge & Transport</h2>
                <p class="umzug-content-description">Unsere Umzugsservices sind darauf ausgerichtet, Ihren Umzug so reibungslos und stressfrei wie möglich zu gestalten. Egal, ob es sich um einen Privatumzug, einen Geschäftsumzug oder einen internationalen Umzug handelt, wir sind Ihr vertrauenswürdiger Partner für Veränderungen. Unsere langjährige Erfahrung, unser kompetentes Team und unser Full-Service-Ansatz garantieren, dass Ihr Umzug reibungslos verläuft. Entdecken Sie die Welt der Umzüge mit uns.</p>
            </div>
        </div>
    </section>

    <!-- SVG Image Section -->
    <section class="umzug-svg-section">
        <div class="container">
            <div class="umzug-content-image">
                <?= Image::render('/assets/images/lagerhouse/umzug/umzug.svg'); ?>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="umzug-process-section">
        <div class="container">
            <div class="umzug-process-header">
                <div class="umzug-process-header-wrapper">
                    <h2 class="umzug-process-title">"Erfahren Sie, wie unser Profi-Team Ihren Umzug mühelos gestaltet!"</h2>
                    <p class="umzug-process-description">Unser professionelles Team steht Ihnen zur Verfügung, um all Ihre Fragen zu beantworten und Ihren Umzug oder Transport zu planen. Wir verstehen, dass jeder Auftrag einzigartig ist, und wir sind hier, um auf Ihre individuellen Anforderungen einzugehen. Nehmen Sie noch heute Kontakt auf, um den ersten Schritt in Richtung eines reibungslosen und erfolgreichen Umzugs oder Transports zu machen. Ihr Vertrauen ist unsere Verpflichtung.</p>
                </div>
            </div>
            <div class="umzug-process-content">
                <div class="umzug-process-wrapper">
                    <div class="umzug-process-image-column">
                        <div class="umzug-process-image-wrapper">
                            <figure class="umzug-process-figure">
                                <?= Image::render('/assets/images/lagerhouse/privatumzug/logistic.jpg'); ?>
                            </figure>
                        </div>
                    </div>
                    <div class="umzug-process-accordion-column">
                        <div class="umzug-process-accordion-wrapper">
                            <div class="umzug-process-accordion-background">
                                <div class="umzug-process-accordion-inner">
                                    <details class="umzug-process-accordion-item" open>
                                        <summary class="umzug-process-accordion-button">
                                            <div class="umzug-process-accordion-icon">
                                                <svg width="16" height="16" viewBox="0 0 192 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M0 384.662V127.338c0-17.818 21.543-26.741 34.142-14.142l128.662 128.662c7.81 7.81 7.81 20.474 0 28.284L34.142 398.804C21.543 411.404 0 402.48 0 384.662z" fill="#3A3A3A"/>
                                                </svg>
                                            </div>
                                            <a class="umzug-process-accordion-link">1. Vorbereitung und Bedarfsermittlung:</a>
                                        </summary>
                                        <div class="umzug-process-accordion-region">
                                            <p class="umzug-process-accordion-text">Klären Sie zunächst Ihre Bedürfnisse und Anforderungen. Definieren Sie, was genau Sie benötigen, sei es ein Umzugsservice, ein Transportauftrag oder eine andere Dienstleistung. Legen Sie den Umfang des Projekts fest, den Zeitrahmen und alle besonderen Anforderungen.</p>
                                        </div>
                                    </details>

                                    <details class="umzug-process-accordion-item">
                                        <summary class="umzug-process-accordion-button">
                                            <div class="umzug-process-accordion-icon">
                                                <svg width="16" height="16" viewBox="0 0 192 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M0 384.662V127.338c0-17.818 21.543-26.741 34.142-14.142l128.662 128.662c7.81 7.81 7.81 20.474 0 28.284L34.142 398.804C21.543 411.404 0 402.48 0 384.662z" fill="#3A3A3A"/>
                                                </svg>
                                            </div>
                                            <a class="umzug-process-accordion-link">2. Unsere Dienstleistungen kennenlernen</a>
                                        </summary>
                                        <div class="umzug-process-accordion-region">
                                            <p class="umzug-process-accordion-text">Wir sind Ihr erster Ansprechpartner. Informieren Sie sich über unsere umfassenden Dienstleistungen, unser erfahrenes Team und unsere Erfolgsbilanz. Besuchen Sie unsere Website, um mehr über unsere Angebote, Referenzen und Qualifikationen zu erfahren. Wenn Sie von unserem Angebot überzeugt sind, nehmen Sie direkt Kontakt mit uns auf. Wir stehen bereit, um Ihre Anforderungen zu besprechen und ein maßgeschneidertes Angebot für Ihren Umzug oder Transport zu erstellen.</p>
                                        </div>
                                    </details>

                                    <details class="umzug-process-accordion-item">
                                        <summary class="umzug-process-accordion-button">
                                            <div class="umzug-process-accordion-icon">
                                                <svg width="16" height="16" viewBox="0 0 192 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M0 384.662V127.338c0-17.818 21.543-26.741 34.142-14.142l128.662 128.662c7.81 7.81 7.81 20.474 0 28.284L34.142 398.804C21.543 411.404 0 402.48 0 384.662z" fill="#3A3A3A"/>
                                                </svg>
                                            </div>
                                            <a class="umzug-process-accordion-link">3. Kontaktaufnahme und Angebotsanfrage:</a>
                                        </summary>
                                        <div class="umzug-process-accordion-region">
                                            <p class="umzug-process-accordion-text">Kontaktieren Sie uns direkt, um ein maßgeschneidertes Angebot für Ihren Umzug oder Transport anzufordern. Unsere Experten stehen Ihnen zur Verfügung, um Ihre Anforderungen im Detail zu besprechen und sicherzustellen, dass wir alle Ihre Bedürfnisse berücksichtigen. Nach der Anfrage erhalten Sie von uns ein detailliertes Angebot, das den Umfang der Dienstleistungen, die Kosten, den Zeitplan und alle anderen relevanten Informationen enthält. Wir sind bestrebt, Ihre Anfrage so schnell wie möglich zu bearbeiten und sicherzustellen, dass Sie alle erforderlichen Informationen haben, um eine fundierte Entscheidung zu treffen.</p>
                                        </div>
                                    </details>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="umzug-reviews-section">
        <div class="container">
            <div class="umzug-reviews-header">
                <div class="umzug-reviews-header-wrapper">
                    <h2 class="umzug-reviews-title">Was Unsere Kunden über Uns sagen</h2>
                </div>
            </div>
            <div class="umzug-reviews-content">
                <div class="umzug-reviews-wrapper">
                    <div class="umzug-reviews-grid">
                        <!-- Review 1 -->
                        <div class="umzug-review-card">
                            <div class="umzug-review-card-background">
                                <div class="umzug-review-card-content">
                                    <p class="umzug-review-text">"Top-Service für unseren Umzug! Das Team von MUT Umzüge & Transport war professionell, pünktlich und äußerst zuvorkommend. Sie haben uns den Umzug wirklich erleichtert. Sehr empfehlenswert, das gesamte Team!"</p>
                                    <div class="umzug-review-meta">
                                        <div class="umzug-review-avatar">
                                            <?= Image::render('/assets/images/lagerhouse/umzug/lius.jpg'); ?>
                                        </div>
                                        <div class="umzug-review-details">
                                            <div class="umzug-review-name">Luis M.</div>
                                            <div class="umzug-review-job">Aus Köln, Deutschland</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div class="umzug-review-card">
                            <div class="umzug-review-card-background">
                                <div class="umzug-review-card-content">
                                    <p class="umzug-review-text">"Wir hatten einen internationalen Umzug und waren besorgt über den reibungslosen Ablauf. MUT Umzüge & Transport hat alles perfekt organisiert. Von der Abholung bis zur Auslieferung waren sie unschlagbar. Danke für einen stressfreien Umzug!"</p>
                                    <div class="umzug-review-meta">
                                        <div class="umzug-review-avatar">
                                            <?= Image::render('/assets/images/lagerhouse/umzug/julia.jpg'); ?>
                                        </div>
                                        <div class="umzug-review-details">
                                            <div class="umzug-review-name">Julia F.</div>
                                            <div class="umzug-review-job">Aus Emmerich, Deutschland</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review 3 -->
                        <div class="umzug-review-card">
                            <div class="umzug-review-card-background">
                                <div class="umzug-review-card-content">
                                    <p class="umzug-review-text">"Unsere Firma hat MUT Umzüge & Transport für einen Geschäftsumzug engagiert. Die professionelle Herangehensweise und die termingerechte Ausführung haben uns beeindruckt. Wir werden sie definitiv wieder in Anspruch nehmen."</p>
                                    <div class="umzug-review-meta">
                                        <div class="umzug-review-avatar">
                                            <?= Image::render('/assets/images/lagerhouse/umzug/pentu.jpg'); ?>
                                        </div>
                                        <div class="umzug-review-details">
                                            <div class="umzug-review-name">Peter R.</div>
                                            <div class="umzug-review-job">Geschäftsführer einer Firma aus München</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review 4 -->
                        <div class="umzug-review-card">
                            <div class="umzug-review-card-background">
                                <div class="umzug-review-card-content">
                                    <p class="umzug-review-text">"Ich hatte einen Seniorenumzug und war sehr besorgt. Das Team von MUT Umzüge & Transport war äußerst einfühlsam und fürsorglich. Sie haben alles getan, um mir den Übergang so sanft wie möglich zu gestalten. Ich bin wirklich dankbar."</p>
                                    <div class="umzug-review-meta">
                                        <div class="umzug-review-avatar">
                                            <?= Image::render('/assets/images/lagerhouse/umzug/harand.jpg'); ?>
                                        </div>
                                        <div class="umzug-review-details">
                                            <div class="umzug-review-name">Harald K.</div>
                                            <div class="umzug-review-job">Aus Berlin, Deutschland</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once $rootDir . '/Layout/footer.php';
?>

