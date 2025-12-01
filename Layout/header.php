<?php
require_once __DIR__ . '/../components/Button.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.min.css">
</head>
<body>
    <header class="site-header">
        <div class="header-top">
            <div class="container">
                <div class="header-top-row">
                    <div class="header-contact-phone">
                        <p>RUFEN SIE UNS AN - +49 61113702579</p>
                    </div>
                    <div class="header-contact-email">
                        <ul>
                            <li>Schreiben Sie uns: <a href="mailto:info@mut-umzug.de">info@mut-umzug.de</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-main">
            <div class="">
                <div class="header-main-row container">
                    <div class="site-logo">
                        <a href="/" class="logo-link">
                            <img src="/assets/images/logo-v2.svg" alt="MUT Umzüge Logo" class="logo-img">
                        </a>
                    </div>
                    <nav class="main-navigation">
                        <ul class="nav-menu">
                            <li class="menu-item"><a href="/" class="menu-link">Home</a></li>
                            <li class="menu-item menu-has-children">
                                <a href="#" class="menu-link">Leistungen</a>
                                <ul class="sub-menu">
                                    <li><a href="/lagerhaus2/">Lagerhaus</a></li>
                                    <li><a href="/auslandsumzug-2/">Firmenumzug</a></li>
                                    <li><a href="/umzugsservice-frankfurt-2/">Europaweiter Umzug</a></li>
                                    <li><a href="/internationaler-umzug-wiesbaden/">Internationaler Umzug</a></li>
                                    <li><a href="/kuechenumzug/">Küchenumzug</a></li>
                                    <li><a href="/privatumzug/">Privatumzug</a></li>
                                    <li><a href="/seniorenumzug/">Seniorenumzug</a></li>
                                    <li><a href="/ueberseeumzug-wiesbaden/">Überseeumzug</a></li>
                                    <li><a href="/nationaler-umzug-wiesbaden/">Nationaler Umzug</a></li>
                                    <li><a href="/regionaler-und-uberregionaler-umzug/">Regionaler und überregionaler Umzug</a></li>
                                    <li><a href="/umzug/">Umzug</a></li>
                                </ul>
                            </li>
                            <li class="menu-item menu-has-children">
                                <a href="#" class="menu-link">Einzugsgebiete</a>
                                <ul class="sub-menu">
                                    <li><a href="/umzugsservice-frankfurt/">Frankfurt</a></li>
                                    <li><a href="/umzugsservice-mainz/">Mainz</a></li>
                                    <li><a href="/umzugsservice-in-wiesbaden/">Wiesbaden</a></li>
                                    <li><a href="/umzuege-in-wiesbaden-2-2/moebeltransport-mainz/">Möbeltransport Mainz</a></li>
                                    <li><a href="/moebeltransport-wiesbaden/">Möbeltransport Wiesbaden</a></li>
                                    <li><a href="/umzugsservice-offenbach/">Umzugsservice Offenbach</a></li>
                                    <li><a href="/umzugsservice-oestrich-winkel/">Umzugsservice Oestrich-Winkel</a></li>
                                    <li><a href="/umzugsservice-rudesheim/">Umzugsservice Rüdesheim</a></li>
                                    <li><a href="/umzugsservice-schlangenbad/">Umzugsservice Schlangenbad</a></li>
                                    <li><a href="/umzugsservice-mainz-2/">Umzugsservice Mainz</a></li>
                                    <li><a href="/umzuege-in-wiesbaden-2-2/umzugsservice-idstein/">Umzugsservice Idstein</a></li>
                                    <li><a href="/umzugsservice-gros-gerau/">Umzugsservice Groß-Gerau</a></li>
                                    <li><a href="/eschborn/">Eschborn</a></li>
                                    <li><a href="/florsheim/">Flörsheim</a></li>
                                    <li><a href="/ginsheim-gustavsburg/">Ginsheim-Gustavsburg</a></li>
                                    <li><a href="/kelkheim/">Kelkheim</a></li>
                                    <li><a href="/kelsterbach/">Kelsterbach</a></li>
                                    <li><a href="/morfelden-waldorf/">Mörfelden-Waldorf</a></li>
                                    <li><a href="/raunheim/">Raunheim</a></li>
                                    <li><a href="/russelsheim/">Rüsselsheim</a></li>
                                    <li><a href="/trebur/">Trebur</a></li>
                                </ul>
                            </li>
                            <li class="menu-item"><a href="/nauheim/" class="menu-link">Nauheim</a></li>
                            <li class="menu-item"><a href="/hofheim/" class="menu-link">Hofheim</a></li>
                            <li class="menu-item"><a href="/ueber-uns/" class="menu-link">Über Uns</a></li>
                            <li class="menu-item"><a href="/kontakt/" class="menu-link">Kontakt</a></li>
                        </ul>
                    </nav>
                    <div class="header-button">
                        <?php echo Button::render('Kontakt', '/kontakt/', 'accent'); ?>
                    </div>
                    <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
                <nav class="main-navigation-mobile">
                    <ul class="nav-menu">
                        <li class="menu-item"><a href="/" class="menu-link">Home</a></li>
                        <li class="menu-item menu-has-children">
                            <a href="#" class="menu-link">Leistungen</a>
                            <ul class="sub-menu">
                                <li><a href="/lagerhaus2/">Lagerhaus</a></li>
                                <li><a href="/auslandsumzug-2/">Firmenumzug</a></li>
                                <li><a href="/umzugsservice-frankfurt-2/">Europaweiter Umzug</a></li>
                                <li><a href="/internationaler-umzug-wiesbaden/">Internationaler Umzug</a></li>
                                <li><a href="/kuechenumzug/">Küchenumzug</a></li>
                                <li><a href="/privatumzug/">Privatumzug</a></li>
                                <li><a href="/seniorenumzug/">Seniorenumzug</a></li>
                                <li><a href="/ueberseeumzug-wiesbaden/">Überseeumzug</a></li>
                                <li><a href="/nationaler-umzug-wiesbaden/">Nationaler Umzug</a></li>
                                <li><a href="/regionaler-und-uberregionaler-umzug/">Regionaler und überregionaler Umzug</a></li>
                                <li><a href="/umzug/">Umzug</a></li>
                            </ul>
                        </li>
                        <li class="menu-item menu-has-children">
                            <a href="#" class="menu-link">Einzugsgebiete</a>
                            <ul class="sub-menu">
                                <li><a href="/umzugsservice-frankfurt/">Frankfurt</a></li>
                                <li><a href="/umzugsservice-mainz/">Mainz</a></li>
                                <li><a href="/umzugsservice-in-wiesbaden/">Wiesbaden</a></li>
                                <li><a href="/umzuege-in-wiesbaden-2-2/moebeltransport-mainz/">Möbeltransport Mainz</a></li>
                                <li><a href="/moebeltransport-wiesbaden/">Möbeltransport Wiesbaden</a></li>
                                <li><a href="/umzugsservice-offenbach/">Umzugsservice Offenbach</a></li>
                                <li><a href="/umzugsservice-oestrich-winkel/">Umzugsservice Oestrich-Winkel</a></li>
                                <li><a href="/umzugsservice-rudesheim/">Umzugsservice Rüdesheim</a></li>
                                <li><a href="/umzugsservice-schlangenbad/">Umzugsservice Schlangenbad</a></li>
                                <li><a href="/umzugsservice-mainz-2/">Umzugsservice Mainz</a></li>
                                <li><a href="/umzuege-in-wiesbaden-2-2/umzugsservice-idstein/">Umzugsservice Idstein</a></li>
                                <li><a href="/umzugsservice-gros-gerau/">Umzugsservice Groß-Gerau</a></li>
                                <li><a href="/eschborn/">Eschborn</a></li>
                                <li><a href="/florsheim/">Flörsheim</a></li>
                                <li><a href="/ginsheim-gustavsburg/">Ginsheim-Gustavsburg</a></li>
                                <li><a href="/kelkheim/">Kelkheim</a></li>
                                <li><a href="/kelsterbach/">Kelsterbach</a></li>
                                <li><a href="/morfelden-waldorf/">Mörfelden-Waldorf</a></li>
                                <li><a href="/raunheim/">Raunheim</a></li>
                                <li><a href="/russelsheim/">Rüsselsheim</a></li>
                                <li><a href="/trebur/">Trebur</a></li>
                            </ul>
                        </li>
                        <li class="menu-item"><a href="/nauheim/" class="menu-link">Nauheim</a></li>
                        <li class="menu-item"><a href="/hofheim/" class="menu-link">Hofheim</a></li>
                        <li class="menu-item"><a href="/ueber-uns/" class="menu-link">Über Uns</a></li>
                        <li class="menu-item"><a href="/kontakt/" class="menu-link">Kontakt</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            const navigation = document.querySelector('.main-navigation-mobile');

            if (menuToggle && navigation) {
                menuToggle.addEventListener('click', function() {
                    const isOpen = navigation.classList.toggle('menu-open');
                    menuToggle.setAttribute('aria-expanded', isOpen);
                });

                // Обработка подменю
                const menuItemsWithChildren = navigation.querySelectorAll('.menu-has-children > .menu-link');
                menuItemsWithChildren.forEach(link => {
                    link.addEventListener('click', function(e) {
                        if (window.innerWidth <= 921) {
                            e.preventDefault();
                            const parent = this.parentElement;
                            const isActive = parent.classList.contains('active');
                            
                            // Закрываем все другие подменю
                            navigation.querySelectorAll('.menu-has-children').forEach(item => {
                                item.classList.remove('active');
                            });
                            
                            // Открываем/закрываем текущее подменю
                            if (!isActive) {
                                parent.classList.add('active');
                            }
                        }
                    });
                });
            }
        });
    </script>

