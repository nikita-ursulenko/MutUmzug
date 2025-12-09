<?php
require_once __DIR__ . '/../components/Button.php';
require_once __DIR__ . '/../components/Image.php';
?>
<body>
    <header class="site-header ">
        <div class="header-banner container">
            <div class="header-banner-content">
                <div class="site-logo">
                    <a href="/" class="logo-link">
                        <?= Image::render('/assets/images/logo-v2.svg', null, ['class' => 'logo-img']); ?>
                    </a>
                </div>
                <nav class="main-navigation">
                    <ul class="nav-menu">
                        <li class="menu-item"><a href="/" class="menu-link">HOME</a></li>
                        <li class="menu-item"><a href="/ueber-uns/" class="menu-link">ÜBER UNS</a></li>
                        <li class="menu-item"><a href="/lagerhaus/" class="menu-link">SERVICES</a></li>
                        <li class="menu-item menu-has-children">
                            <a href="#" class="menu-link">PAGES <span class="menu-arrow">▼</span></a>
                            <ul class="sub-menu">
                                <li><a href="/lagerhaus/lagerhaus2/">LAGERHAUS</a></li>
                                <li><a href="/lagerhaus/auslandsumzug-2/">FIRMENUMZUG</a></li>
                                <li><a href="/lagerhaus/umzugsservice-frankfurt-2/">EUROPAWEITER UMZUG</a></li>
                                <li><a href="/einzugsgebiete/umzugsservice-frankfurt/">EINZUGSGEBIETE</a></li>
                            </ul>
                        </li>
                        <li class="menu-item"><a href="/kontakt/" class="menu-link">KONTAKT</a></li>
                    </ul>
                </nav>
                <div class="header-cta">
                    <a href="/kontakt/" class="cta-button">KONTAKT AUFNEHMEN</a>
                </div>
                <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
                    <div class="menu-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>
            </div>
            <nav class="main-navigation-mobile">
                <ul class="nav-menu">
                    <li class="menu-item"><a href="/" class="menu-link">HOME</a></li>
                    <li class="menu-item"><a href="/ueber-uns/" class="menu-link">ÜBER UNS</a></li>
                    <li class="menu-item"><a href="/lagerhaus/" class="menu-link">SERVICES</a></li>
                    <li class="menu-item menu-has-children">
                        <a href="#" class="menu-link">PAGES <span class="menu-arrow">▼</span></a>
                        <ul class="sub-menu">
                            <li><a href="/lagerhaus/lagerhaus2/">LAGERHAUS</a></li>
                            <li><a href="/lagerhaus/auslandsumzug-2/">FIRMENUMZUG</a></li>
                            <li><a href="/lagerhaus/umzugsservice-frankfurt-2/">EUROPAWEITER UMZUG</a></li>
                            <li><a href="/einzugsgebiete/umzugsservice-frankfurt/">EINZUGSGEBIETE</a></li>
                        </ul>
                    </li>
                    <li class="menu-item"><a href="/kontakt/" class="menu-link">KONTAKT</a></li>
                </ul>
            </nav>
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
                    menuToggle.classList.toggle('active');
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

