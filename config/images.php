<?php
/**
 * Конфигурация Alt-текстов для изображений
 * 
 * Структура:
 * - Ключ массива = путь страницы (например, '/' или '/ueber-uns/')
 * - Значение = массив с изображениями и их alt-текстами
 * 
 * Использование:
 * - Полный путь к изображению используется как ключ
 * - Значение - это alt-текст для изображения
 * 
 * ВАЖНО: Добавлять только изображения, которые используются через Image::render()
 * НЕ добавлять изображения, используемые как CSS background-image!
 */

return [
    // Главная страница
    '/' => [
        '/assets/images/main/svg/myhammer-bewertung.svg' => 'MyHammer Bewertung – Bewertungen und Erfahrungen unserer Kunden',
        '/assets/images/main/svg/google-bewertung.svg' => 'Google Bewertung – Unsere Kundenbewertungen bei Google',
        '/assets/images/main/main-entsorg.jpg' => 'Umzugsservice Wiesbaden – Professionelle Umzugsleistungen für Privat- und Firmenkunden',
        '/assets/images/main/main-services.jpg' => 'Entsorgungsservice – Professionelle Entsorgung von Möbeln und Gegenständen',
        '/assets/images/main/main-verpack.jpg' => 'Verpackungsservice – Sorgfältige Verpackung Ihrer Möbel und Wertgegenstände',
        '/assets/images/main/main-entrum.jpg' => 'Entrümpelungsservice – Komplette Entrümpelung von Wohnungen und Häusern',
        '/assets/images/main/main-renov.jpg' => 'Renovierungsservice – Unterstützung bei Renovierungsarbeiten',
        '/assets/images/main/main-about.jpg' => 'Über uns – MUT Umzüge & Transport Wiesbaden',
        '/assets/images/main/main-mission.jpg' => 'Unsere Mission – Unser Versprechen an unsere Kunden',
        '/assets/images/main/svg/angebot.svg' => 'Angebot anfragen – Kostenloses Umzugsangebot anfordern',
        '/assets/images/main/svg/contact.svg' => 'Beratungsgespräch – Persönliche Beratung für Ihren Umzug',
        '/assets/images/main/svg/delivery.svg' => 'Ihr Umzug – Professionelle Durchführung Ihres Umzugs',
    ],

    // Страница "Über Uns"
    '/ueber-uns/' => [
        '/assets/images/about/svg/experience.svg' => 'Langjährige Erfahrung – Jahrzehntelange Expertise in der Umzugsbranche',
        '/assets/images/about/svg/abordare.svg' => 'Kundenzentrierter Ansatz – Fokus auf Ihre individuellen Bedürfnisse',
        '/assets/images/about/svg/service.svg' => 'Vollständiger Service – Von der Planung bis zur Lieferung',
        '/assets/images/about/svg/fursoge.svg' => 'Fürsorge und Sorgfalt – Höchste Qualität und Sicherheit',
        '/assets/images/about/svg/inovation.svg' => 'Innovation und Nachhaltigkeit – Moderne Technologie und Umweltbewusstsein',
        '/assets/images/about/svg/vertrauen.svg' => 'Vertrauen und Zuverlässigkeit – Transparenz und termingerechte Ausführung',
    ],

    // Страница "Lagerhaus"
    '/lagerhaus/' => [
        '/assets/images/lagerhouse/hero.jpg' => 'Lagerhaus Dienstleistungen - MUT Umzüge & Transport',
    ],

    // Общие изображения (используются на всех страницах)
    '*' => [
        '/assets/images/logo-v2.svg' => 'MUT Umzüge & Transport Logo – Umzugsunternehmen Wiesbaden',
        '/assets/images/footer_logo.svg' => 'MUT Umzüge & Transport Logo',
        '/assets/images/main/svg/arrow-right.svg' => 'Pfeil nach rechts – Weiter',
        '/assets/images/main/svg/phone.svg' => 'Telefon – Rufen Sie uns an für Informationen',
    ],
];
