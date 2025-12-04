<?php
require_once __DIR__ . '/../components/Button.php';
require_once __DIR__ . '/../components/Image.php';
?>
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
                            <?= Image::render('/assets/images/logo-v2.svg', null, ['class' => 'logo-img']); ?>
                        </a>
                    </div>
                    <nav class="main-navigation">
                        <ul class="nav-menu">
                            <li class="menu-item"><a href="/" class="menu-link">HOME</a></li>
                            <li class="menu-item menu-has-children">
                                <a href="#" class="menu-link">LEISTUNGEN</a>
                                <ul class="sub-menu">
                                    <li><a href="/lagerhaus/lagerhaus2/">LAGERHAUS</a></li>
                                    <li><a href="/lagerhaus/auslandsumzug-2/">FIRMENUMZUG</a></li>
                                    <li><a href="/lagerhaus/umzugsservice-frankfurt-2/">EUROPAWEITER UMZUG</a></li>
                                    <li><a href="/lagerhaus/internationaler-umzug-wiesbaden/">INTERNATIONALER UMZUG</a></li>
                                    <li><a href="/lagerhaus/kuechenumzug/">KÜCHENUMZUG</a></li>
                                    <li><a href="/lagerhaus/privatumzug/">PRIVATUMZUG</a></li>
                                    <li><a href="/lagerhaus/seniorenumzug/">SENIORENUMZUG</a></li>
                                    <li><a href="/lagerhaus/ueberseeumzug-wiesbaden/">ÜBERSEEUMZUG</a></li>
                                    <li><a href="/lagerhaus/nationaler-umzug-wiesbaden/">NATIONALER UMZUG</a></li>
                                    <li><a href="/lagerhaus/regionaler-und-uberregionaler-umzug/">REGIONALER UND ÜBERREGIONALER UMZUG</a></li>
                                    <li><a href="/lagerhaus/umzug/">UMZUG</a></li>
                                </ul>
                            </li>
                            <li class="menu-item menu-has-children">
                                <a href="#" class="menu-link">EINZUGSGEBIETE</a>
                                <ul class="sub-menu">
                                    <li><a href="/einzugsgebiete/umzugsservice-frankfurt/">FRANKFURT</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-mainz/">MAINZ</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-in-wiesbaden/">WIESBADEN</a></li>
                                    <li><a href="/einzugsgebiete/umzuege-in-wiesbaden-2-2/moebeltransport-mainz/">MÖBELTRANSPORT MAINZ</a></li>
                                    <li><a href="/einzugsgebiete/moebeltransport-wiesbaden/">MÖBELTRANSPORT WIESBADEN</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-offenbach/">UMZUGSSERVICE OFFENBACH</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-oestrich-winkel/">UMZUGSSERVICE OESTRICH-WINKEL</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-rudesheim/">UMZUGSSERVICE RÜDESHEIM</a></li>
                                    <li><a href="/umzugsservice-schlangenbad/">UMZUGSSERVICE SCHLANGENBAD</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-mainz-2/">UMZUGSSERVICE MAINZ</a></li>
                                    <li><a href="/einzugsgebiete/umzuege-in-wiesbaden-2-2/umzugsservice-idstein/">UMZUGSSERVICE IDSTEIN</a></li>
                                    <li><a href="/einzugsgebiete/umzugsservice-gros-gerau/">UMZUGSSERVICE GROSS-GERAU</a></li>
                                    <li><a href="/einzugsgebiete/eschborn/">ESCHBORN</a></li>
                                    <li><a href="/einzugsgebiete/florsheim/">FLÖRSHEIM</a></li>
                                    <li><a href="/einzugsgebiete/ginsheim-gustavsburg/">GINSHEIM-GUSTAVSBURG</a></li>
                                    <li><a href="/einzugsgebiete/kelkheim/">KELKHEIM</a></li>
                                    <li><a href="/einzugsgebiete/kelsterbach/">KELSTERBACH</a></li>
                                    <li><a href="/einzugsgebiete/morfelden-waldorf/">MÖRFELDEN-WALDORF</a></li>
                                    <li><a href="/einzugsgebiete/raunheim/">RAUNHEIM</a></li>
                                    <li><a href="/einzugsgebiete/russelsheim/">RÜSSELSHEIM</a></li>
                                    <li><a href="/einzugsgebiete/trebur/">TREBUR</a></li>
                                </ul>
                            </li>
                            <li class="menu-item"><a href="/nauheim/" class="menu-link">NAUHEIM</a></li>
                            <li class="menu-item"><a href="/hofheim/" class="menu-link">HOFHEIM</a></li>
                            <li class="menu-item"><a href="/ueber-uns/" class="menu-link">ÜBER UNS</a></li>
                            <li class="menu-item"><a href="/kontakt/" class="menu-link">KONTAKT</a></li>
                        </ul>
                    </nav>
                    <div class="header-button">
                        <?= Button::render('KONTAKT', '/kontakt/', 'accent'); ?>
                    </div>
                    <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
                <nav class="main-navigation-mobile">
                    <ul class="nav-menu">
                        <li class="menu-item"><a href="/" class="menu-link">HOME</a></li>
                        <li class="menu-item menu-has-children">
                            <a href="#" class="menu-link">LEISTUNGEN</a>
                            <ul class="sub-menu">
                                <li><a href="/lagerhaus/lagerhaus2/">LAGERHAUS</a></li>
                                <li><a href="/lagerhaus/auslandsumzug-2/">FIRMENUMZUG</a></li>
                                <li><a href="/lagerhaus/umzugsservice-frankfurt-2/">EUROPAWEITER UMZUG</a></li>
                                <li><a href="/lagerhaus/internationaler-umzug-wiesbaden/">INTERNATIONALER UMZUG</a></li>
                                <li><a href="/lagerhaus/kuechenumzug/">KÜCHENUMZUG</a></li>
                                <li><a href="/lagerhaus/privatumzug/">PRIVATUMZUG</a></li>
                                <li><a href="/lagerhaus/seniorenumzug/">SENIORENUMZUG</a></li>
                                <li><a href="/lagerhaus/ueberseeumzug-wiesbaden/">ÜBERSEEUMZUG</a></li>
                                <li><a href="/lagerhaus/nationaler-umzug-wiesbaden/">NATIONALER UMZUG</a></li>
                                <li><a href="/lagerhaus/regionaler-und-uberregionaler-umzug/">REGIONALER UND ÜBERREGIONALER UMZUG</a></li>
                                <li><a href="/lagerhaus/umzug/">UMZUG</a></li>
                            </ul>
                        </li>
                        <li class="menu-item menu-has-children">
                            <a href="#" class="menu-link">EINZUGSGEBIETE</a>
                            <ul class="sub-menu">
                                <li><a href="/einzugsgebiete/umzugsservice-frankfurt/">FRANKFURT</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-mainz/">MAINZ</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-in-wiesbaden/">WIESBADEN</a></li>
                                <li><a href="/einzugsgebiete/umzuege-in-wiesbaden-2-2/moebeltransport-mainz/">MÖBELTRANSPORT MAINZ</a></li>
                                <li><a href="/einzugsgebiete/moebeltransport-wiesbaden/">MÖBELTRANSPORT WIESBADEN</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-offenbach/">UMZUGSSERVICE OFFENBACH</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-oestrich-winkel/">UMZUGSSERVICE OESTRICH-WINKEL</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-rudesheim/">UMZUGSSERVICE RÜDESHEIM</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-schlangenbad/">UMZUGSSERVICE SCHLANGENBAD</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-mainz-2/">UMZUGSSERVICE MAINZ</a></li>
                                <li><a href="/einzugsgebiete/umzuege-in-wiesbaden-2-2/umzugsservice-idstein/">UMZUGSSERVICE IDSTEIN</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-gros-gerau/">UMZUGSSERVICE GROSS-GERAU</a></li>
                                <li><a href="/einzugsgebiete/eschborn/">ESCHBORN</a></li>
                                <li><a href="/einzugsgebiete/florsheim/">FLÖRSHEIM</a></li>
                                <li><a href="/einzugsgebiete/ginsheim-gustavsburg/">GINSHEIM-GUSTAVSBURG</a></li>
                                <li><a href="/einzugsgebiete/kelkheim/">KELKHEIM</a></li>
                                <li><a href="/einzugsgebiete/kelsterbach/">KELSTERBACH</a></li>
                                <li><a href="/einzugsgebiete/morfelden-waldorf/">MÖRFELDEN-WALDORF</a></li>
                                <li><a href="/einzugsgebiete/raunheim/">RAUNHEIM</a></li>
                                <li><a href="/einzugsgebiete/russelsheim/">RÜSSELSHEIM</a></li>
                                <li><a href="/einzugsgebiete/trebur/">TREBUR</a></li>
                            </ul>
                        </li>
                        <li class="menu-item"><a href="/nauheim/" class="menu-link">NAUHEIM</a></li>
                        <li class="menu-item"><a href="/hofheim/" class="menu-link">HOFHEIM</a></li>
                        <li class="menu-item"><a href="/ueber-uns/" class="menu-link">ÜBER UNS</a></li>
                        <li class="menu-item"><a href="/kontakt/" class="menu-link">KONTAKT</a></li>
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

