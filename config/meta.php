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
        'og_title' => 'Umzugsunternehmen Wiesbaden – Ihr Profi für 1A Umzüge',
        'og_description' => 'MUT Umzüge & Transport – Ihr erfahrenes Umzugsunternehmen in Wiesbaden. Professionelle Umzüge, Möbeltransport und Umzugsservices für Privat- und Firmenkunden.'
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

    // Страница "Umzugsservice Oestrich-Winkel" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-oestrich-winkel/' => [
        'title' => 'Umzugsservice Oestrich-Winkel – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Oestrich-Winkel mit MUT Umzüge & Transport. Maßgeschneiderte Lösungen für private und gewerbliche Umzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für einen stressfreien Umzug im Rheingau.',
        'keywords' => 'Umzugsservice Oestrich-Winkel, Umzug Oestrich-Winkel, Umzugsunternehmen Oestrich-Winkel, Privatumzug Oestrich-Winkel, Gewerbeumzug Oestrich-Winkel, Seniorenumzug Oestrich-Winkel, Umzugsplanung Oestrich-Winkel, Umzugspreise Oestrich-Winkel'
    ],

    // Страница "Umzugsservice Rüdesheim" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-rudesheim/' => [
        'title' => 'Umzugsservice Rüdesheim – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Rüdesheim mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Firmenumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für reibungslose Umzüge in Rüdesheim und der Region.',
        'keywords' => 'Umzugsservice Rüdesheim, Umzug Rüdesheim, Umzugsunternehmen Rüdesheim, Privatumzug Rüdesheim, Gewerbeumzug Rüdesheim, Seniorenumzug Rüdesheim, Umzugsplanung Rüdesheim, Umzugspreise Rüdesheim'
    ],

    // Страница "Umzugsservice Schlangenbad" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-schlangenbad/' => [
        'title' => 'Umzugsservice Schlangenbad – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Schlangenbad mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Firmenumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden.',
        'keywords' => 'Umzugsservice Schlangenbad, Umzug Schlangenbad, Umzugsunternehmen Schlangenbad, Privatumzug Schlangenbad, Gewerbeumzug Schlangenbad, Seniorenumzug Schlangenbad, Umzugsplanung Schlangenbad, Umzugspreise Schlangenbad'
    ],

    // Страница "Umzugsservice Mainz-2" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-mainz-2/' => [
        'title' => 'Umzugsservice Mainz – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Mainz mit MUT Umzüge & Transport. Maßgeschneiderte Lösungen für private und gewerbliche Umzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden.',
        'keywords' => 'Umzugsservice Mainz, Umzug Mainz, Umzugsunternehmen Mainz, Privatumzug Mainz, Gewerbeumzug Mainz, Seniorenumzug Mainz, Umzugsplanung Mainz, Umzugspreise Mainz'
    ],

    // Страница "Umzugsservice Idstein" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-idstein/' => [
        'title' => 'Umzugsservice Idstein – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Idstein mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Firmenumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden.',
        'keywords' => 'Umzugsservice Idstein, Umzug Idstein, Umzugsunternehmen Idstein, Privatumzug Idstein, Gewerbeumzug Idstein, Seniorenumzug Idstein, Umzugsplanung Idstein, Umzugspreise Idstein'
    ],

    // Страница "Umzugsservice Groß-Gerau" (Einzugsgebiete)
    '/einzugsgebiete/umzugsservice-gros-gerau/' => [
        'title' => 'Umzugsservice Groß-Gerau – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Groß-Gerau mit MUT Umzüge & Transport. Maßgeschneiderte Lösungen für Privat- und Gewerbeumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für stressfreie Umzüge in Groß-Gerau und Umgebung.',
        'keywords' => 'Umzugsservice Groß-Gerau, Umzug Groß-Gerau, Umzugsunternehmen Groß-Gerau, Privatumzug Groß-Gerau, Gewerbeumzug Groß-Gerau, Seniorenumzug Groß-Gerau, Umzugsplanung Groß-Gerau, Umzugspreise Groß-Gerau'
    ],

    // Страница "Umzugsservice Eschborn" (Einzugsgebiete)
    '/einzugsgebiete/eschborn/' => [
        'title' => 'Umzugsservice Eschborn – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Eschborn mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Gewerbeumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für stressfreie Umzüge in Eschborn.',
        'keywords' => 'Umzugsservice Eschborn, Umzug Eschborn, Umzugsunternehmen Eschborn, Privatumzug Eschborn, Gewerbeumzug Eschborn, Seniorenumzug Eschborn, Umzugsplanung Eschborn, Umzugspreise Eschborn'
    ],

    // Страница "Umzugsservice Flörsheim" (Einzugsgebiete)
    '/einzugsgebiete/florsheim/' => [
        'title' => 'Umzugsservice Flörsheim – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Flörsheim mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Gewerbeumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für sorgenfreie Umzüge in Flörsheim.',
        'keywords' => 'Umzugsservice Flörsheim, Umzug Flörsheim, Umzugsunternehmen Flörsheim, Privatumzug Flörsheim, Gewerbeumzug Flörsheim, Seniorenumzug Flörsheim, Umzugsplanung Flörsheim, Umzugspreise Flörsheim'
    ],

    // Страница "Umzugsservice Ginsheim-Gustavsburg" (Einzugsgebiete)
    '/einzugsgebiete/ginsheim-gustavsburg/' => [
        'title' => 'Umzugsservice Ginsheim-Gustavsburg – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Ginsheim-Gustavsburg mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Gewerbeumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für sorgenfreie Umzüge in Ginsheim-Gustavsburg.',
        'keywords' => 'Umzugsservice Ginsheim-Gustavsburg, Umzug Ginsheim-Gustavsburg, Umzugsunternehmen Ginsheim-Gustavsburg, Privatumzug Ginsheim-Gustavsburg, Gewerbeumzug Ginsheim-Gustavsburg, Seniorenumzug Ginsheim-Gustavsburg, Umzugsplanung Ginsheim-Gustavsburg, Umzugspreise Ginsheim-Gustavsburg'
    ],

    // Страница "Umzugsservice Kelkheim" (Einzugsgebiete)
    '/einzugsgebiete/kelkheim/' => [
        'title' => 'Umzugsservice Kelkheim – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Kelkheim mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Gewerbeumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für stressfreie Umzüge in Kelkheim und Umgebung.',
        'keywords' => 'Umzugsservice Kelkheim, Umzug Kelkheim, Umzugsunternehmen Kelkheim, Privatumzug Kelkheim, Gewerbeumzug Kelkheim, Seniorenumzug Kelkheim, Umzugsplanung Kelkheim, Umzugspreise Kelkheim'
    ],

    // Страница "Umzugsservice Kelsterbach" (Einzugsgebiete)
    '/einzugsgebiete/kelsterbach/' => [
        'title' => 'Umzugsservice Kelsterbach – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Kelsterbach mit MUT Umzüge & Transport. Individuelle Lösungen für Privat- und Gewerbeumzüge. Seniorenumzug, Umzugsplanung und Umzugspreise vergleichen. Professioneller Service aus Wiesbaden für effiziente Umzüge in Kelsterbach.',
        'keywords' => 'Umzugsservice Kelsterbach, Umzug Kelsterbach, Umzugsunternehmen Kelsterbach, Privatumzug Kelsterbach, Gewerbeumzug Kelsterbach, Seniorenumzug Kelsterbach, Umzugsplanung Kelsterbach, Umzugspreise Kelsterbach'
    ],

    // Страница "Umzugsservice Mörfelden-Waldorf" (Einzugsgebiete)
    '/einzugsgebiete/morfelden-waldorf/' => [
        'title' => 'Umzugsservice Mörfelden-Waldorf – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Mörfelden-Waldorf mit MUT Umzüge & Transport. Professionelle Unterstützung für private und gewerbliche Umzüge. Umzugsplanung, Seniorenumzug und Umzugspreise vergleichen. Zuverlässiger Service aus Wiesbaden für effiziente Umzüge in Mörfelden-Waldorf.',
        'keywords' => 'Umzugsservice Mörfelden-Waldorf, Umzug Mörfelden-Waldorf, Umzugsunternehmen Mörfelden-Waldorf, Privatumzug Mörfelden-Waldorf, Gewerbeumzug Mörfelden-Waldorf, Seniorenumzug Mörfelden-Waldorf, Umzugsplanung Mörfelden-Waldorf, Umzugspreise Mörfelden-Waldorf'
    ],

    // Страница "Umzugsservice Raunheim" (Einzugsgebiete)
    '/einzugsgebiete/raunheim/' => [
        'title' => 'Umzugsservice Raunheim – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Raunheim mit MUT Umzüge & Transport. Individuelle Lösungen für private und gewerbliche Umzüge. Seniorenumzug, detaillierte Umzugsplanung und Umzugspreise vergleichen. Zuverlässiger Service aus Wiesbaden für stressfreie Umzüge in Raunheim und Umgebung.',
        'keywords' => 'Umzugsservice Raunheim, Umzug Raunheim, Umzugsunternehmen Raunheim, Privatumzug Raunheim, Gewerbeumzug Raunheim, Seniorenumzug Raunheim, Umzugsplanung Raunheim, Umzugspreise Raunheim'
    ],

    // Страница "Umzugsservice Rüsselsheim" (Einzugsgebiete)
    '/einzugsgebiete/russelsheim/' => [
        'title' => 'Umzugsservice Rüsselsheim – MUT Umzüge & Transport',
        'description' => 'Umzugsservice Rüsselsheim mit MUT Umzüge & Transport. Ihre Experten für stressfreie Umzüge. Individuelle Lösungen für Privatpersonen und Firmenkunden. Professioneller Service aus Wiesbaden für Umzüge in Rüsselsheim und Umgebung.',
        'keywords' => 'Umzugsservice Rüsselsheim, Umzug Rüsselsheim, Umzugsunternehmen Rüsselsheim, Privatumzug Rüsselsheim, Gewerbeumzug Rüsselsheim, Seniorenumzug Rüsselsheim, Umzugsplanung Rüsselsheim, Umzugspreise Rüsselsheim'
    ],
    // Страница "Umzugsservice Trebur" (Einzugsgebiete)
    '/einzugsgebiete/trebur/' => [
        'title' => 'Umzugsservice Trebur – Zuverlässige Umzugshilfe für Privat und Gewerbe | MUT Umzüge & Transport',
        'description' => 'Umzugsservice Trebur mit MUT Umzüge & Transport aus Wiesbaden. Zuverlässige Umzugshilfe für Privat und Gewerbe. Passgenaue Lösungen für Familien, Senioren und Unternehmen. Professionelle Umzugsplanung und sicherer Transport.',
        'keywords' => 'Umzugsservice Trebur, Umzug Trebur, Umzugsunternehmen Trebur, Privatumzug Trebur, Gewerbeumzug Trebur, Seniorenumzug Trebur, Umzugsplanung Trebur, Umzugspreise Trebur'
    ],
];

