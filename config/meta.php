<?php
/**
 * Конфигурация мета-тегов (title, description, keywords, Open Graph, Twitter) для страниц
 * 
 * Структура:
 * - Ключ массива = путь страницы (например, '/' или '/kontakt/')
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
 * Путь страницы должен соответствовать URL (например, '/lagerhaus/auslandsumzug-2/')
 */

return [
    // Главная страница
    '/' => [
        'title' => 'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge',
        'description' => 'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen in Wiesbaden. Professionelle Umzüge, Möbeltransport und Umzugsservices für Privat- und Firmenkunden.',
        'keywords' => 'Umzug, Umzugsunternehmen, Wiesbaden, Möbeltransport, Umzugsservice',
        // Open Graph и Twitter мета-теги
        'og_title' => 'Тестовое OG TITTLE',
        'og_description' => 'Тестовое OG TITTLE'
    ],

    // Страница "Über Uns"
    '/ueber-uns/' => [
        'title' => 'Über Uns - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Erfahren Sie mehr über MUT Umzüge & Transport – Ihr zuverlässiges Umzugsunternehmen in Wiesbaden. Langjährige Erfahrung, kundenorientierter Ansatz und professionelle Umzugsservices.',
        'keywords' => 'Über uns, Umzugsunternehmen Wiesbaden, Erfahrung, Team, Qualität'
    ],

    // Страница "Kontakt"
    '/kontakt/' => [
        'title' => 'Kontakt - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Kontaktieren Sie MUT Umzüge & Transport in Wiesbaden. Rufen Sie uns an unter +49 61113702579 oder senden Sie uns eine Nachricht über unser Kontaktformular.',
        'keywords' => 'Kontakt, Umzugsunternehmen Wiesbaden, Anfrage, Beratung'
    ],

    // Страница "Lagerhaus"
    '/lagerhaus/lagerhaus2/' => [
        'title' => 'Lagerhaus und Einlagerung - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Professionelle Lagerhausdienstleistungen von MUT Umzüge & Transport. Sicher, komfortabel und flexibel – Ihre Güter in sicheren Händen.',
        'keywords' => 'Lagerhaus, Einlagerung, Lager, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Firmenumzug"
    '/lagerhaus/auslandsumzug-2/' => [
        'title' => 'Firmenumzug - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Professioneller Firmenumzug mit MUT Umzüge & Transport. Für einen reibungslosen Neustart – Planung, Transport und Umsetzung Ihres Firmenumzugs.',
        'keywords' => 'Firmenumzug, Büroumzug, Firmenumzugsservice, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Europa Umzug"
    '/lagerhaus/umzugsservice-frankfurt-2/' => [
        'title' => 'Europa Umzug Wiesbaden – MUT Umzüge & Transport',
        'description' => 'Professioneller Europaweiter Umzug aus Wiesbaden mit MUT Umzüge & Transport. Kompletter Service für Ihren Umzug in die EU-Länder – sicher, zuverlässig und stressfrei.',
        'keywords' => 'Europa Umzug, Europaweiter Umzug, EU-Umzug, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Internationaler Umzug"
    '/lagerhaus/internationaler-umzug-wiesbaden/' => [
        'title' => 'Internationaler Umzug Wiesbaden – MUT Umzüge & Transport',
        'description' => 'Professioneller Internationaler Umzug aus Wiesbaden mit MUT Umzüge & Transport. Kompletter Service für Ihren Umzug ins Ausland – sicher, zuverlässig und stressfrei.',
        'keywords' => 'Internationaler Umzug, Umzug ins Ausland, Auslandstransport, Spedition international, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Küchenumzug"
    '/lagerhaus/kuechenumzug/' => [
        'title' => 'Küchenumzug - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Professioneller Küchenumzug mit MUT Umzüge & Transport. Ihre Küche sicher und effizient transportiert – mit Fachkompetenz und Sorgfalt.',
        'keywords' => 'Küchenumzug, Küchenmöbel Transport, Küchengeräte Umzug, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Privatumzug"
    '/lagerhaus/privatumzug/' => [
        'title' => 'Privatumzug - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Professioneller Privatumzug mit MUT Umzüge & Transport. Ihr Umzug in sicheren Händen – stressfrei und zuverlässig von A nach B.',
        'keywords' => 'Privatumzug, Umzug, Umzugsunternehmen, Wiesbaden, Umzugsservice'
    ],

    // Страница "Seniorenumzug"
    '/lagerhaus/seniorenumzug/' => [
        'title' => 'Seniorenumzug - MUT Umzüge & Transport Wiesbaden',
        'description' => 'Einfühlsamer und professioneller Seniorenumzug mit MUT Umzüge & Transport. Wir begleiten Senioren bei ihrem Umzug mit viel Verständnis und Fürsorge.',
        'keywords' => 'Seniorenumzug, Umzug für Senioren, Umzugsunternehmen, Wiesbaden, Umzugsservice'
    ],

    // Страница "Überseeumzug"
    '/lagerhaus/ueberseeumzug-wiesbaden/' => [
        'title' => 'Überseeumzug Wiesbaden – MUT Umzüge & Transport',
        'description' => 'Professioneller Überseeumzug aus Wiesbaden mit MUT Umzüge & Transport. Internationaler Seetransport, Übersee-Umzugsspedition und Fernumzug Übersee – sicher und zuverlässig.',
        'keywords' => 'Überseeumzug, Übersee-Umzug, Internationaler Seetransport, Fernumzug Übersee, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Nationaler Umzug"
    '/lagerhaus/nationaler-umzug-wiesbaden/' => [
        'title' => 'Nationaler Umzug Wiesbaden – MUT Umzüge & Transport',
        'description' => 'Professioneller nationaler Umzug aus Wiesbaden mit MUT Umzüge & Transport. Umzugsservice Deutschland für Ihren Inlandsumzug oder Fernumzug – sicher, zuverlässig und stressfrei.',
        'keywords' => 'Nationaler Umzug, Inlandsumzug, Fernumzug, Umzugsservice Deutschland, Wiesbaden, Umzugsunternehmen'
    ],

    // Страница "Umzugsservice Frankfurt"
    '/lagerhaus/umzugsservice-frankfurt/' => [
        'title' => 'Umzugsservice Frankfurt – MUT Umzüge & Transport',
        'description' => 'Professioneller Umzugsservice Frankfurt mit MUT Umzüge & Transport. Maßgeschneiderte Lösungen für Privat- und Gewerbeumzüge, Seniorenumzug und Umzugsplanung – zuverlässig und professionell.',
        'keywords' => 'Umzugsservice Frankfurt, Umzug Frankfurt, Umzugsunternehmen Frankfurt, Umzugsplanung, Seniorenumzug Frankfurt'
    ],

    // Страница "Umzugsservice Frankfurt" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-frankfurt/' => [
        'title' => 'Umzugsservice Frankfurt – MUT Umzüge & Transport',
        'description' => 'Professioneller Umzugsservice Frankfurt mit MUT Umzüge & Transport. Maßgeschneiderte Lösungen für Privat- und Gewerbeumzüge, Seniorenumzug und Umzugsplanung – zuverlässig und professionell.',
        'keywords' => 'Umzugsservice Frankfurt, Umzug Frankfurt, Umzugsunternehmen Frankfurt, Umzugsplanung, Seniorenumzug Frankfurt'
    ],

    // Страница "Umzugsservice Mainz" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-mainz/' => [
        'title' => 'Umzugsservice Mainz – MUT Umzüge & Transport',
        'description' => 'Professioneller Umzugsservice Mainz mit MUT Umzüge & Transport. Schnelle und stressfreie Lösungen für Privatumzug, Büroumzug und mehr. Lassen Sie sich die Umzugskosten berechnen und vergleichen Sie Umzugsunternehmen.',
        'keywords' => 'Umzugsservice Mainz, Umzug Mainz, Umzugsunternehmen Mainz, Privatumzug Mainz, Büroumzug Mainz, Umzugskosten Mainz'
    ],

    // Страница "Umzugsservice in Wiesbaden" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-in-wiesbaden/' => [
        'title' => 'Umzugsservice in Wiesbaden – MUT Umzüge & Transport',
        'description' => 'Ihr zuverlässiger Umzugsservice in Wiesbaden. Ob Privatumzug oder Firmenumzug – MUT Umzüge & Transport bietet professionelle Umzugshilfe für jeden Bedarf. Transparente Umzugskosten und reibungsloser Ablauf.',
        'keywords' => 'Umzugsservice Wiesbaden, Umzug Wiesbaden, Umzugsunternehmen Wiesbaden, Privatumzug Wiesbaden, Firmenumzug Wiesbaden, Umzugskosten Wiesbaden, Umzugshilfe Wiesbaden'
    ],

    // Страница "Möbeltransport Mainz" (Einzugsgebiete)
    '/einzugsgebiete/moebeltransport-mainz/' => [
        'title' => 'Möbeltransport Mainz – MUT Umzüge & Transport',
        'description' => 'Möbeltransport Mainz mit MUT Umzüge & Transport. Zuverlässiger Möbeltransportservice für schwere Möbel, Beiladungen oder Umzugstransporter mieten. Professioneller Service aus Wiesbaden.',
        'keywords' => 'Möbeltransport Mainz, Möbeltransportservice Mainz, Transport schwere Möbel, Beiladung Mainz, Umzugstransporter mieten Mainz, Umzugsunternehmen Mainz'
    ],

    // Страница "Möbeltransport Wiesbaden" (Einzugsgebiete)
    '/einzugsgebiete/moebeltransport-wiesbaden/' => [
        'title' => 'Möbeltransport Wiesbaden – MUT Umzüge & Transport',
        'description' => 'Möbeltransport Wiesbaden mit MUT Umzüge. Zuverlässiger Partner für Umzüge mit Transportservice, Möbelspedition, Spezialtransporte und Expressversand. Professioneller Service aus Wiesbaden.',
        'keywords' => 'Möbeltransport Wiesbaden, Möbeltransportservice Wiesbaden, Möbelspedition Wiesbaden, Spezialtransport Wiesbaden, Expressversand Wiesbaden, Umzugsunternehmen Wiesbaden'
    ],

    // Страница "Umzugsservice Offenbach" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-offenbach/' => [
        'title' => 'Umzugsservice Offenbach – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Offenbach mit MUT Umzüge & Transport. Maßgeschneiderte Lösungen für private und gewerbliche Umzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden.',
        'keywords' => 'Umzugsservice Offenbach, Umzug Offenbach, Umzugsunternehmen Offenbach, Privatumzug Offenbach, Gewerbeumzug Offenbach, Seniorenumzug Offenbach, Umzugsplanung Offenbach, Umzugspreise Offenbach'
    ],
];

