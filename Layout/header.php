<?php
require_once __DIR__ . '/../components/Image.php';

// Определяем активный пункт меню
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

$isHome     = $currentPath === '/' || $currentPath === '';
$isAbout    = strpos($currentPath, '/ueber-uns/') === 0;
$isServices = strpos($currentPath, '/lagerhaus/') === 0;
$isLocation = strpos($currentPath, '/location/') === 0;
$isKontakt  = strpos($currentPath, '/kontakt/') === 0;

// Функция для вывода класса active
function menu_active($condition) {
    return $condition ? ' active' : '';
}

// Функция для получения списка страниц lagerhaus для меню
function getLagerhausMenuItems() {
    $lagerhausDir = dirname(__DIR__) . '/page/lagerhaus';
    $menuItems = [];
    
    // Всегда добавляем основной пункт SERVICE
    $menuItems[] = [
        'url' => '/lagerhaus/',
        'title' => 'SERVICE',
        'slug' => ''
    ];
    
    if (is_dir($lagerhausDir)) {
        $dirs = scandir($lagerhausDir);
        foreach ($dirs as $dir) {
            if ($dir != '.' && $dir != '..' && is_dir($lagerhausDir . '/' . $dir) && file_exists($lagerhausDir . '/' . $dir . '/index.php')) {
                $slug = $dir;
                $configFile = dirname(__DIR__) . '/config/pages/lagerhaus/' . $slug . '/page-config.json';
                $title = ucfirst(str_replace('-', ' ', $slug)); // Дефолтное название из slug
                
                // Пытаемся загрузить menu_title из конфига
                if (file_exists($configFile)) {
                    $config = json_decode(file_get_contents($configFile), true);
                    if ($config && !empty($config['menu_title'])) {
                        $title = $config['menu_title'];
                    }
                }
                
                $menuItems[] = [
                    'url' => '/lagerhaus/' . $slug . '/',
                    'title' => strtoupper($title),
                    'slug' => $slug
                ];
            }
        }
    }
    
    return $menuItems;
}

$lagerhausMenuItems = getLagerhausMenuItems();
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
                        <li class="menu-item"><a href="/" class="menu-link<?= menu_active($isHome); ?>">HOME</a></li>
                        <li class="menu-item"><a href="/ueber-uns/" class="menu-link<?= menu_active($isAbout); ?>">ÜBER UNS</a></li>
                        <li class="menu-item menu-has-children">
                            <a href="#" class="menu-link services-menu-link<?= menu_active($isServices); ?>">SERVICES <span class="menu-arrow">▼</span></a>
                            <ul class="sub-menu">
                                <?php foreach ($lagerhausMenuItems as $item): ?>
                                    <li><a href="<?= htmlspecialchars($item['url']) ?>" class="<?= menu_active($currentPath === $item['url'] || ($item['slug'] && strpos($currentPath, $item['url']) === 0)); ?>"><?= htmlspecialchars($item['title']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="menu-item"><a href="/location/" class="menu-link<?= menu_active($isLocation); ?>">LOCATION</a></li>
                        <li class="menu-item"><a href="/kontakt/" class="menu-link<?= menu_active($isKontakt); ?>">KONTAKT</a></li>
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
                    <li class="menu-item"><a href="/" class="menu-link<?= menu_active($isHome); ?>">HOME</a></li>
                    <li class="menu-item"><a href="/ueber-uns/" class="menu-link<?= menu_active($isAbout); ?>">ÜBER UNS</a></li>
                    <li class="menu-item menu-has-children">
                        <a href="#" class="menu-link services-menu-link<?= menu_active($isServices); ?>">SERVICES <span class="menu-arrow">▼</span></a>
                        <ul class="sub-menu">
                            <?php foreach ($lagerhausMenuItems as $item): ?>
                                <li><a href="<?= htmlspecialchars($item['url']) ?>" class="<?= menu_active($currentPath === $item['url'] || ($item['slug'] && strpos($currentPath, $item['url']) === 0)); ?>"><?= htmlspecialchars($item['title']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="menu-item"><a href="/location/" class="menu-link<?= menu_active($isLocation); ?>">LOCATION</a></li>
                    <li class="menu-item"><a href="/kontakt/" class="menu-link<?= menu_active($isKontakt); ?>">KONTAKT</a></li>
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

                // Обработка подменю для мобильной версии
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

            // Обработка клика на SERVICES для десктопной версии - не переходить по ссылке, только открывать меню
            const servicesLinks = document.querySelectorAll('.services-menu-link');
            servicesLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // На десктопе меню открывается через hover, поэтому просто предотвращаем переход
                    if (window.innerWidth > 921) {
                        e.preventDefault();
                    }
                });
            });

            // Улучшение работы dropdown меню на десктопе
            const menuItemsWithDropdown = document.querySelectorAll('.menu-has-children');
            menuItemsWithDropdown.forEach(item => {
                let hideTimeout;

                item.addEventListener('mouseenter', function() {
                    clearTimeout(hideTimeout);
                    const subMenu = this.querySelector('.sub-menu');
                    if (subMenu) {
                        subMenu.style.display = 'block';
                        setTimeout(() => {
                            subMenu.style.opacity = '1';
                            subMenu.style.visibility = 'visible';
                        }, 10);
                    }
                });

                item.addEventListener('mouseleave', function() {
                    const subMenu = this.querySelector('.sub-menu');
                    if (subMenu) {
                        subMenu.style.opacity = '0';
                        subMenu.style.visibility = 'hidden';
                        hideTimeout = setTimeout(() => {
                            subMenu.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    </script>

