<?php
/**
 * Конфигурация мета-тегов (title, description, keywords, Open Graph, Twitter) для страниц
 * 
 * Структура:
 * - Ключ массива = путь страницы (например, '/' или '/ueber-uns/')
 * - Значение = массив с мета-тегами:
 *   - 'title' => заголовок страницы (обязательно)
 *   - 'description' => описание страницы (обязательно)
 *   - 'keywords' => ключевые слова (опционально)
 *   - 'og_title' => Open Graph title (опционально, по умолчанию = title)
 *   - 'og_description' => Open Graph description (опционально, по умолчанию = description)
 * 
 * Использование:
 * - Мета-теги автоматически загружаются из этого файла в Layout/head.php
 * - Мета-теги на странице имеют приоритет над конфигом (можно переопределить)
 * - Open Graph image (og_image) задается глобально в Layout/head.php
 * 
 * Путь страницы должен соответствовать URL (например, '/ueber-uns/')
 */

return [
    // Главная страница
    '/' => [
        'title' => 'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge',
        'description' => 'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen in Wiesbaden. Professionelle Umzüge, Möbeltransport und Umzugsservices für Privat- und Firmenkunden.',
        'keywords' => 'Umzug, Umzugsunternehmen, Wiesbaden, Möbeltransport, Umzugsservice',
        // Open Graph и Twitter мета-теги
        'og_title' => 'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge',
        'og_description' => 'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen in Wiesbaden. Professionelle Umzüge, Möbeltransport und Umzugsservices für Privat- und Firmenkunden.'
    ],

    // Страница "Über Uns"
    '/ueber-uns/' => [
        'title' => 'Über Uns - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Erfahren Sie mehr über MUT Umzüge & Transport – Ihr zuverlässiges Umzugsunternehmen in Wiesbaden. Langjährige Erfahrung, kundenorientierter Ansatz und professionelle Umzugsservices.',
        'keywords' => 'Über uns, Umzugsunternehmen Wiesbaden, Erfahrung, Team, Qualität'
    ],
];
