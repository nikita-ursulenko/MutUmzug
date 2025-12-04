<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/HeroSectionWhite.php';

// Мета-теги автоматически загружаются из config/meta.php

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <?= HeroSectionWhite::render(
        'Umzugsservice Mainz – Ihr zuverlässiger Umzugsservice in Mainz',
        'Suchen Sie einen professionellen Umzugsservice in Mainz? Bei MUT Umzüge & Transport bieten wir Ihnen schnelle und stressfreie Lösungen für Ihren Privatumzug, Büroumzug und mehr. Vertrauen Sie auf unser erfahrenes Team und lassen Sie sich die Umzugskosten berechnen – so wissen Sie genau, was auf Sie zukommt. Machen Sie jetzt den Umzugsunternehmen Vergleich und entscheiden Sie sich für den besten Service!',
        [
            'ratings' => [
                '/assets/images/main/svg/myhammer-bewertung.svg',
                '/assets/images/main/svg/google-bewertung.svg'
            ],
            'buttons' => [
                ['text' => 'Angebot anfragen', 'href' => '/kontakt/', 'color' => 'primary'],
                ['text' => 'Rückruf anfordern', 'href' => '/kontakt/', 'color' => 'primary']
            ]
        ]
    ); ?>
</main>

<?php
require_once $rootDir . '/Layout/footer.php';
?>

