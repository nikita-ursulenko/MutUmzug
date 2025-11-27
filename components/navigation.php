<?php
/**
 * Компонент навигационного меню
 * Автоматически создает меню с правильными ссылками на страницы
 */

// Маппинг названий страниц на файлы (с учетом новой структуры папок)
$pageMapping = [
    // Главная
    'Home' => 'index.php',
    
    // Leistungen
    'Lagerhaus' => 'leistungen/lagerhaus2.php',
    'Firmenumzug' => 'leistungen/auslandsumzug-2.php',
    'Europaweiter Umzug' => 'leistungen/umzugsservice-frankfurt-2.php',
    'Internationaler Umzug' => 'leistungen/internationaler-umzug-wiesbaden.php',
    'Küchenumzug' => 'leistungen/kuechenumzug.php',
    'Privatumzug' => 'leistungen/privatumzug.php',
    'Seniorenumzug' => 'leistungen/seniorenumzug.php',
    'Überseeumzug' => 'leistungen/ueberseeumzug-wiesbaden.php',
    'Nationaler Umzug' => 'leistungen/nationaler-umzug-wiesbaden.php',
    'Regionaler und überregionaler Umzug' => 'leistungen/regionaler-und-uberregionaler-umzug.php',
    'Umzug' => 'leistungen/umzug.php',
    
    // Einzugsgebiete
    'Frankfurt' => 'einzugsgebiete/umzugsservice-frankfurt.php',
    'Mainz' => 'einzugsgebiete/umzugsservice-mainz.php',
    'Wiesbaden' => 'einzugsgebiete/umzugsservice-in-wiesbaden.php',
    'Möbeltransport Mainz' => 'einzugsgebiete/einzugsgebiete_moebeltransport-mainz.php',
    'Möbeltransport Wiesbaden' => 'einzugsgebiete/moebeltransport-wiesbaden.php',
    'Umzugsservice Offenbach' => 'einzugsgebiete/umzugsservice-offenbach.php',
    'Umzugsservice Oestrich-Winkel' => 'einzugsgebiete/umzugsservice-oestrich-winkel.php',
    'Umzugsservice Rüdesheim' => 'einzugsgebiete/umzugsservice-rudesheim.php',
    'Umzugsservice Schlangenbad' => 'einzugsgebiete/umzugsservice-schlangenbad.php',
    'Umzugsservice Mainz' => 'einzugsgebiete/umzugsservice-mainz-2.php',
    'Umzugsservice Idstein' => 'einzugsgebiete/einzugsgebiete_umzugsservice-idstein.php',
    'Umzugsservice Groß-Gerau' => 'einzugsgebiete/umzugsservice-gros-gerau.php',
    'Eschborn' => 'einzugsgebiete/eschborn.php',
    'Flörsheim' => 'einzugsgebiete/florsheim.php',
    'Ginsheim-Gustavsburg' => 'einzugsgebiete/ginsheim-gustavsburg.php',
    'Kelkheim' => 'einzugsgebiete/kelkheim.php',
    'Kelsterbach' => 'einzugsgebiete/kelsterbach.php',
    'Mörfelden-Waldorf' => 'einzugsgebiete/morfelden-waldorf.php',
    'Raunheim' => 'einzugsgebiete/raunheim.php',
    'Rüsselsheim' => 'einzugsgebiete/russelsheim.php',
    'Trebur' => 'einzugsgebiete/trebur.php',
    'Nauheim' => 'einzugsgebiete/nauheim.php',
    'Hofheim' => 'einzugsgebiete/hofheim.php',
    
    // Другие страницы
    'Über Uns' => 'ueber-uns.php',
    'Kontakt' => 'kontakt.php'
];

// Структура меню (с учетом новой структуры папок)
$menuStructure = [
    [
        'title' => 'Home',
        'url' => 'index.php'
    ],
    [
        'title' => 'Leistungen',
        'children' => [
            ['title' => 'Lagerhaus', 'url' => 'leistungen/lagerhaus2.php'],
            ['title' => 'Firmenumzug', 'url' => 'leistungen/auslandsumzug-2.php'],
            ['title' => 'Europaweiter Umzug', 'url' => 'leistungen/umzugsservice-frankfurt-2.php'],
            ['title' => 'Internationaler Umzug', 'url' => 'leistungen/internationaler-umzug-wiesbaden.php'],
            ['title' => 'Küchenumzug', 'url' => 'leistungen/kuechenumzug.php'],
            ['title' => 'Privatumzug', 'url' => 'leistungen/privatumzug.php'],
            ['title' => 'Seniorenumzug', 'url' => 'leistungen/seniorenumzug.php'],
            ['title' => 'Überseeumzug', 'url' => 'leistungen/ueberseeumzug-wiesbaden.php'],
            ['title' => 'Nationaler Umzug', 'url' => 'leistungen/nationaler-umzug-wiesbaden.php'],
            ['title' => 'Regionaler und überregionaler Umzug', 'url' => 'leistungen/regionaler-und-uberregionaler-umzug.php'],
            ['title' => 'Umzug', 'url' => 'leistungen/umzug.php']
        ]
    ],
    [
        'title' => 'Einzugsgebiete',
        'children' => [
            ['title' => 'Frankfurt', 'url' => 'einzugsgebiete/umzugsservice-frankfurt.php'],
            ['title' => 'Mainz', 'url' => 'einzugsgebiete/umzugsservice-mainz.php'],
            ['title' => 'Wiesbaden', 'url' => 'einzugsgebiete/umzugsservice-in-wiesbaden.php'],
            ['title' => 'Möbeltransport Mainz', 'url' => 'einzugsgebiete/einzugsgebiete_moebeltransport-mainz.php'],
            ['title' => 'Möbeltransport Wiesbaden', 'url' => 'einzugsgebiete/moebeltransport-wiesbaden.php'],
            ['title' => 'Umzugsservice Offenbach', 'url' => 'einzugsgebiete/umzugsservice-offenbach.php'],
            ['title' => 'Umzugsservice Oestrich-Winkel', 'url' => 'einzugsgebiete/umzugsservice-oestrich-winkel.php'],
            ['title' => 'Umzugsservice Rüdesheim', 'url' => 'einzugsgebiete/umzugsservice-rudesheim.php'],
            ['title' => 'Umzugsservice Schlangenbad', 'url' => 'einzugsgebiete/umzugsservice-schlangenbad.php'],
            ['title' => 'Umzugsservice Mainz', 'url' => 'einzugsgebiete/umzugsservice-mainz-2.php'],
            ['title' => 'Umzugsservice Idstein', 'url' => 'einzugsgebiete/einzugsgebiete_umzugsservice-idstein.php'],
            ['title' => 'Umzugsservice Groß-Gerau', 'url' => 'einzugsgebiete/umzugsservice-gros-gerau.php'],
            ['title' => 'Eschborn', 'url' => 'einzugsgebiete/eschborn.php'],
            ['title' => 'Flörsheim', 'url' => 'einzugsgebiete/florsheim.php'],
            ['title' => 'Ginsheim-Gustavsburg', 'url' => 'einzugsgebiete/ginsheim-gustavsburg.php'],
            ['title' => 'Kelkheim', 'url' => 'einzugsgebiete/kelkheim.php'],
            ['title' => 'Kelsterbach', 'url' => 'einzugsgebiete/kelsterbach.php'],
            ['title' => 'Mörfelden-Waldorf', 'url' => 'einzugsgebiete/morfelden-waldorf.php'],
            ['title' => 'Raunheim', 'url' => 'einzugsgebiete/raunheim.php'],
            ['title' => 'Rüsselsheim', 'url' => 'einzugsgebiete/russelsheim.php'],
            ['title' => 'Trebur', 'url' => 'einzugsgebiete/trebur.php'],
            ['title' => 'Nauheim', 'url' => 'einzugsgebiete/nauheim.php'],
            ['title' => 'Hofheim', 'url' => 'einzugsgebiete/hofheim.php']
        ]
    ],
    [
        'title' => 'Über Uns',
        'url' => 'ueber-uns.php'
    ],
    [
        'title' => 'Kontakt',
        'url' => 'kontakt.php'
    ]
];

// Получаем текущий файл (с учетом структуры папок)
$scriptPath = $_SERVER['PHP_SELF'];
// Убираем начальный слэш
$scriptPath = ltrim($scriptPath, '/');
// Если это корень, используем index.php
if ($scriptPath === '' || $scriptPath === 'index.php') {
    $currentFile = 'index.php';
} else {
    // Сохраняем полный путь относительно корня (например: leistungen/lagerhaus2.php)
    $currentFile = $scriptPath;
}

/**
 * Создает HTML навигационного меню
 */
function createNavigationMenu($menuStructure, $currentFile) {
    $menuHTML = '<ul class="main-header-menu ast-menu-shadow ast-nav-menu ast-flex submenu-with-border astra-menu-animation-slide-down ast-menu-hover-style-underline stack-on-mobile" id="ast-hf-menu-1">';
    
    foreach ($menuStructure as $index => $item) {
        $isActive = isset($item['url']) && $item['url'] === $currentFile;
        $activeClass = $isActive ? 'current-menu-item' : '';
        
        if (isset($item['children'])) {
            // Пункт меню с подменю
            $menuHTML .= '
                <li class="menu-item menu-item-has-children ' . $activeClass . '" id="menu-item-' . $index . '">
                    <a class="menu-link" href="#">' . htmlspecialchars($item['title']) . '</a>
                    <button aria-expanded="false" class="ast-menu-toggle">
                        <span class="screen-reader-text">Menu Toggle</span>
                        <span class="ast-icon icon-arrow"></span>
                    </button>
                    <ul class="sub-menu">';
            
            foreach ($item['children'] as $childIndex => $child) {
                $childActive = $child['url'] === $currentFile;
                $childActiveClass = $childActive ? 'current-menu-item' : '';
                $childUrl = '/' . $child['url'];
                $menuHTML .= '
                        <li class="menu-item ' . $childActiveClass . '" id="menu-item-' . $index . '-' . $childIndex . '">
                            <a class="menu-link" href="' . htmlspecialchars($childUrl) . '">' . htmlspecialchars($child['title']) . '</a>
                        </li>';
            }
            
            $menuHTML .= '
                    </ul>
                </li>';
        } else {
            // Обычный пункт меню
            $itemUrl = '/' . $item['url'];
            $menuHTML .= '
                <li class="menu-item ' . $activeClass . '" id="menu-item-' . $index . '">
                    <a class="menu-link" href="' . htmlspecialchars($itemUrl) . '">' . htmlspecialchars($item['title']) . '</a>
                </li>';
        }
    }
    
    $menuHTML .= '</ul>';
    return $menuHTML;
}

// Выводим меню
echo createNavigationMenu($menuStructure, $currentFile);
?>

