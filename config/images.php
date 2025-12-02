<?php
/**
 * Конфигурация Alt-текстов для изображений
 * 
 * Структура:
 * - Ключ массива = путь страницы (например, '/' или '/kontakt/')
 * - Значение = массив с изображениями и их alt-текстами
 * 
 * Использование:
 * - Полный путь к изображению используется как ключ
 * - Значение - это alt-текст для изображения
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

    // Страница контактов
    '/kontakt/' => [
        '/assets/images/main/main-about.jpg' => 'Kontakt – MUT Umzüge & Transport Wiesbaden',
        // Добавьте здесь изображения, которые используются на странице контактов
    ],

    // Страница "Über Uns"
    '/ueber-uns/' => [
        '/assets/images/about/about_background.jpg' => 'Über uns – MUT Umzüge & Transport Hintergrundbild',
        '/assets/images/main/main-about.jpg' => 'Über uns – Unser Team und unsere Erfahrung',
        // Добавьте здесь изображения для страницы "Über Uns"
    ],

    // Общие изображения (используются на всех страницах)
    '*' => [
        '/assets/images/logo-v2.svg' => 'MUT Umzüge & Transport Logo – Umzugsunternehmen Wiesbaden',
        '/assets/images/footer_logo.svg' => 'MUT Umzüge & Transport Logo',
    ],
];

