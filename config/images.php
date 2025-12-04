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
    '/ueber-uns' => [
        '/assets/images/about/svg/experience.svg' => 'Langjährige Erfahrung – Jahrzehntelange Expertise in der Umzugsbranche',
        '/assets/images/about/svg/abordare.svg' => 'Kundenzentrierter Ansatz – Fokus auf Ihre individuellen Bedürfnisse',
        '/assets/images/about/svg/service.svg' => 'Vollständiger Service – Von der Planung bis zur Lieferung',
        '/assets/images/about/svg/fursoge.svg' => 'Fürsorge und Sorgfalt – Höchste Qualität und Sicherheit',
        '/assets/images/about/svg/inovation.svg' => 'Innovation und Nachhaltigkeit – Moderne Technologie und Umweltbewusstsein',
        '/assets/images/about/svg/vertrauen.svg' => 'Vertrauen und Zuverlässigkeit – Transparenz und termingerechte Ausführung',
    ],

    // Страница "Lagerhaus"
    '/lagerhaus/lagerhaus2/' => [
        '/assets/images/lagerhouse/lagerhouse2/unsere.png' => 'Lagerhauslösungen – Professionelle Einlagerung für Haushaltsgegenstände, Büromöbel und Archive',
        '/assets/images/lagerhouse/lagerhouse2/sicherheit.png' => 'Sicherheit und Schutz – Modernes Lagerhaus mit Videoüberwachung und Zugangskontrolle',
        '/assets/images/lagerhouse/lagerhouse2/verpackung.png' => 'Verpackung und Schutz – Sorgfältige Verpackung Ihrer Gegenstände mit hochwertigem Verpackungsmaterial',
        '/assets/images/lagerhouse/lagerhouse2/schutz.jpg' => 'Sicherheit und Schutz Ihrer Güter – Professionelle Lagerhausdienstleistungen mit modernen Sicherheitssystemen',
        '/assets/images/lagerhouse/lagerhouse2/sauberkeit.jpg' => 'Sauberkeit und Klimatisierung – Optimale Bedingungen für die Aufbewahrung Ihrer Güter',
        '/assets/images/lagerhouse/lagerhouse2/gruter.jpg' => 'Einfacher Zugriff – Bequemer Zugang zu Ihren eingelagerten Gütern',
    ],

    // Страница "Firmenumzug"
    '/lagerhaus/auslandsumzug-2/' => [
        '/assets/images/lagerhouse/auslandsumzug-2/transport1.jpg' => 'Firmenumzug – Professionelle Planung und Durchführung Ihres Büroumzugs',
        '/assets/images/lagerhouse/auslandsumzug-2/transport2.jpg' => 'Umfassender Firmenumzugsservice – Professionelle Umzugsleistungen für Ihr Unternehmen',
        '/assets/images/lagerhouse/auslandsumzug-2/transport3.jpg' => 'Minimierung von Ausfallzeiten – Termingerechter Firmenumzug für minimale Betriebsunterbrechungen',
    ],

    // Страница "Europaweiter Umzug"
    '/lagerhaus/umzugsservice-frankfurt-2/' => [
        '/assets/images/lagerhouse/umzugsservice-frankfurt-2/total.jpg' => 'Europa Umzug Wiesbaden – Alles über unseren Europäischen Umzugsservice',
        '/assets/images/lagerhouse/umzugsservice-frankfurt-2/function.png' => 'Europa Umzug Wiesbaden – Professioneller Europaweiter Umzugsservice',
        '/assets/images/lagerhouse/umzugsservice-frankfurt-2/mutarea.png' => 'Europa Umzug – Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        '/assets/images/lagerhouse/umzugsservice-frankfurt-2/box.png' => 'Europa Umzug – Top Vorteile unseres Europäischen Umzugsservices',
        '/assets/images/main/svg/delivery.svg' => 'Fachgerechter Transport – Professioneller Transport für Europa Umzüge',
        '/assets/images/main/svg/contact.svg' => 'Versicherungsschutz – Versicherungsschutz für Europa Umzüge',
        '/assets/images/main/svg/angebot.svg' => 'Steuerfrei Umziehen – Steuerfreie Umzugsservices für NATO-Soldaten',
        '/assets/images/main/svg/myhammer-bewertung.svg' => 'MyHammer Bewertung – Bewertungen für unseren Europa Umzugsservice',
        '/assets/images/main/svg/google-bewertung.svg' => 'Google Bewertung – Bewertungen für unseren Europa Umzugsservice',
    ],

    // Страница "Internationaler Umzug Wiesbaden"
    '/lagerhaus/internationaler-umzug-wiesbaden/' => [
        '/assets/images/lagerhouse/internationaler-umzug-wiesbaden/international.png' => 'Internationaler Umzug Wiesbaden – Individuelle Lösungen für internationale Umzüge',
        '/assets/images/lagerhouse/internationaler-umzug-wiesbaden/box.png' => 'Internationaler Umzug – Sicherer und zuverlässiger Umzugsservice für internationale Umzüge ab Wiesbaden',
        '/assets/images/lagerhouse/internationaler-umzug-wiesbaden/relocare.jpg' => 'Internationaler Umzug – Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        '/assets/images/lagerhouse/internationaler-umzug-wiesbaden/function.png' => 'Internationaler Umzug – Umzugsunternehmen spezialisiert auf internationale Umzüge ab Wiesbaden',
        '/assets/images/main/svg/delivery.svg' => 'Fachgerechter Transport – Professioneller Transport für internationale Umzüge',
        '/assets/images/main/svg/contact.svg' => 'Versicherungsschutz – Versicherungsschutz für internationale Umzüge',
        '/assets/images/main/svg/angebot.svg' => 'Steuerfrei Umziehen – Steuerfreie Umzugsservices für NATO-Soldaten',
        '/assets/images/main/svg/myhammer-bewertung.svg' => 'MyHammer Bewertung – Bewertungen für unseren Internationalen Umzugsservice',
        '/assets/images/main/svg/google-bewertung.svg' => 'Google Bewertung – Bewertungen für unseren Internationalen Umzugsservice',
    ],

    // Страница "Küchenumzug"
    '/lagerhaus/kuechenumzug/' => [
        '/assets/images/lagerhouse/kuechenumzug/planificare.jpg' => 'Sorgfältige Planung für Ihren Küchenumzug – Professionelle Umzugsplanung für Ihre Küche',
        '/assets/images/lagerhouse/kuechenumzug/relocare.jpg' => 'Professionelle Demontage und Verpackung – Fachgerechte Demontage und sorgfältige Verpackung Ihrer Küche',
        '/assets/images/lagerhouse/kuechenumzug/transport.jpg' => 'Transport mit modernen Fahrzeugen – Sicherer Transport Ihrer Küche mit modernen Fahrzeugen',
        '/assets/images/lagerhouse/kuechenumzug/montaj.jpg' => 'Fachgerechter Aufbau Ihrer Küche – Professioneller Aufbau Ihrer Küche am neuen Standort',
        '/assets/images/lagerhouse/kuechenumzug/demontage.jpg' => 'Küchenumzug leicht gemacht – Professioneller Küchenumzugsservice für sicheren und effizienten Transport',
    ],

    // Страница "Privatumzug"
    '/lagerhaus/privatumzug/' => [
        '/assets/images/lagerhouse/privatumzug/consult.jpg' => 'Beratung und Planung – Professionelle Umzugsberatung und detaillierte Umzugsplanung',
        '/assets/images/lagerhouse/privatumzug/ambalare.jpg' => 'Sichere Verpackung und Transport – Professionelle Verpackung Ihrer Möbel und persönlichen Gegenstände',
        '/assets/images/lagerhouse/privatumzug/echipe.jpg' => 'Modernste Ausstattung und Fahrzeuge – Moderne Umzugsfahrzeuge mit fortschrittlicher Technologie',
        '/assets/images/lagerhouse/privatumzug/respect.jpg' => 'Zuverlässige Termineinhaltung – Pünktlichkeit und Zuverlässigkeit bei Ihrem Privatumzug',
        '/assets/images/lagerhouse/privatumzug/logistic.jpg' => 'Kundenzufriedenheit steht an erster Stelle – Unser Engagement für exzellenten Service und Kundenbetreuung',
        '/assets/images/lagerhouse/privatumzug/relax.jpg' => 'Entspannt ankommen – Stressfreies Umzugserlebnis mit professioneller Unterstützung',
    ],

    // Страница "Seniorenumzug"
    '/lagerhaus/seniorenumzug/' => [
        '/assets/images/lagerhouse/seniorenumzug/recolate.jpg' => 'Einfühlsamer und professioneller Seniorenumzug – Spezialisiertes Team für stressfreie Umzüge',
        '/assets/images/lagerhouse/seniorenumzug/individual.jpg' => 'Verständnisvoll und individuell – Maßgeschneiderte Umzugsplanung für Senioren',
        '/assets/images/lagerhouse/seniorenumzug/support.jpg' => 'Professionelle Unterstützung in jeder Phase – Begleitung während des gesamten Umzugsprozesses',
    ],

    // Страница "Überseeumzug"
    '/lagerhaus/ueberseeumzug-wiesbaden/' => [
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/map.png' => 'Überseeumzug Wiesbaden – Internationaler Seetransport und Übersee-Umzugsspedition für weltweite Umzüge',
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/function.png' => 'So funktioniert unser Überseeumzug Wiesbaden – Professionelle Planung und Durchführung Ihres Überseeumzugs',
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/wiesbaden.png' => 'Überseeumzug Wiesbaden – Perfekt abgestimmt auf die Bedürfnisse von Privatkunden und Unternehmen',
        '/assets/images/lagerhouse/ueberseeumzug-wiesbaden/primary.jpg' => 'Top Vorteile von MUT Umzüge & Transport\'s Überseeumzug Wiesbaden – Professioneller Service für stressfreie Überseeumzüge',
    ],

    // Страница "Nationaler Umzug"
    '/lagerhaus/nationaler-umzug-wiesbaden/' => [
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/weisbaden.png' => 'Nationaler Umzug Wiesbaden – Historisches Gebäude in Wiesbaden für Ihren Inlandsumzug oder Fernumzug',
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/map.png' => 'Nationaler Umzug Wiesbaden – So funktioniert unser Umzugsservice Deutschland für Inlandsumzug und Fernumzug',
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/barlin.png' => 'Nationaler Umzug Wiesbaden – Brandenburg Gate in Berlin für Umzüge von Privatkunden und Unternehmen',
        '/assets/images/lagerhouse/nationaler-umzug-wiesbaden/house.png' => 'Nationaler Umzug Wiesbaden – Top Vorteile unseres Umzugsservice Deutschland für stressfreie Umzüge',
    ],

    // Страница "Regionaler und überregionaler Umzug"
    '/lagerhaus/regionaler-und-uberregionaler-umzug/' => [
        '/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/umzugsexperte.jpg' => 'Regionale und überregionale Umzüge – Professionelles Umzugsunternehmen mit moderner Flotte und erfahrenem Team',
        '/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/relocate.jpg' => 'Überregionaler Umzug – Komfortabler und sicherer Umzugsservice für Umzüge in andere Städte oder Länder',
        '/assets/images/lagerhouse/regionaler-und-uberregionaler-umzug/vertrauen.jpg' => 'Vertrauen Sie auf unsere Erfahrung – Diskretion und Vertraulichkeit bei Ihrem Umzug',
    ],

    // Страница "Umzug"
    '/lagerhaus/umzug/' => [
        '/assets/images/lagerhouse/umzug/hero-umzug.jpg' => 'Ihr Umzug mit MUT Umzüge & Transport – Professioneller Umzugsservice für stressfreie Umzüge',
        '/assets/images/lagerhouse/umzug/umzug.svg' => 'Umzüge mit MUT Umzüge & Transport – Dekoratives Element',
        '/assets/images/lagerhouse/privatumzug/logistic.jpg' => 'Logistik und Transport – Professionelles Umzugsunternehmen mit moderner Flotte',
        '/assets/images/lagerhouse/umzug/lius.jpg' => 'Luis M. – Kunde aus Köln',
        '/assets/images/lagerhouse/umzug/julia.jpg' => 'Julia F. – Kunde aus Emmerich',
        '/assets/images/lagerhouse/umzug/pentu.jpg' => 'Peter R. – Geschäftsführer aus München',
        '/assets/images/lagerhouse/umzug/harand.jpg' => 'Harald K. – Kunde aus Berlin',
    ],

    '/lagerhaus/umzugsservice-frankfurt/' => [
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/most-frankfurt.png' => 'Frankfurt am Main Skyline am Abend – Panoramablick auf die Mainbrücken und die Skyline',
    ],

    '/einzugsgebiete/umzugsservice-frankfurt/' => [
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/most-frankfurt.png' => 'Frankfurt am Main Skyline am Abend – Panoramablick auf die Mainbrücken und die Skyline',
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/function-most.png' => 'Umzugsservice Frankfurt – Professionelle Umzugsplanung und Organisation',
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/box-frankfurt.png' => 'Umzugsservice Frankfurt – Professionelles Verpacken und Transport',
        '/assets/images/einzugsgebiete/umzugsservice-frankfurt/relocare-box-frankfurt.png' => 'Umzugsservice Frankfurt – Vorteile und Leistungen',
    ],

    '/einzugsgebiete/umzugsservice-mainz/' => [
        '/assets/images/einzugsgebiete/umzugsservice-mainz/most-mainz.png' => 'Professioneller Umzugsservice in Mainz für private und gewerbliche Umzüge',
        '/assets/images/einzugsgebiete/umzugsservice-mainz/function-mainz.png' => 'Zuverlässiger Umzugsservice in Mainz mit erfahrenem Personal und moderner Ausrüstung',
        '/assets/images/einzugsgebiete/umzugsservice-mainz/box-mainz.png' => 'Maßgeschneiderter Umzugsservice in Mainz für Haushalte und Unternehmen',
        '/assets/images/einzugsgebiete/umzugsservice-mainz/relocare-box-mainz.png' => 'Umzugsunternehmen für umfassenden Umzugsservice in Mainz',
    ],

    '/einzugsgebiete/umzugsservice-in-wiesbaden/' => [
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/most-wiesbaden.png' => 'Professioneller Umzugsservice in Wiesbaden für private und geschäftliche Umzüge',
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/function-wiesbaden.png' => 'Maßgeschneiderter Umzugsservice in Wiesbaden für jeden Bedarf',
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/box-wiesbaden.png' => 'Umzugsservice in Wiesbaden mit modernem Equipment und erfahrenem Team',
        '/assets/images/einzugsgebiete/umzugsservice-in-wiesbaden/relocare-box-wiesbaden.png' => 'Zuverlässiger Umzugsservice in Wiesbaden für Haushalte und Unternehmen',
    ],

    '/einzugsgebiete/moebeltransport-mainz/' => [
        '/assets/images/einzugsgebiete/moebeltransport-mainz/most-mainz.jpg' => 'Möbeltransport Mainz – Professioneller Umzugs- und Möbeltransportservice',
        '/assets/images/einzugsgebiete/moebeltransport-mainz/function-mainz.png' => 'Professionelle Dienstleistungen für Möbeltransport in Mainz und Umgebung',
        '/assets/images/einzugsgebiete/moebeltransport-mainz/box-mainz.png' => 'Umzugs- und Möbeltransport-Service in Mainz für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/moebeltransport-mainz/relocare-box-mainz.png' => 'Möbeltransport in Mainz mit höchster Sorgfalt und modernem Equipment',
    ],

    '/einzugsgebiete/moebeltransport-wiesbaden/' => [
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/most-wiesbaden.png' => 'Sicherer und effizienter Möbeltransport in Wiesbaden für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/function-wiesbaden.png' => 'Professionelle Dienstleistungen für Möbeltransport in Wiesbaden und Umgebung',
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/box-wiesbaden.png' => 'Umzugs- und Möbeltransport-Service in Wiesbaden für private und geschäftliche Transporte',
        '/assets/images/einzugsgebiete/moebeltransport-wiesbaden/relocare-box-wiesbaden.png' => 'Möbeltransport in Wiesbaden mit modernem Equipment und erfahrenem Team',
    ],

    '/einzugsgebiete/umzugsservice-offenbach/' => [
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/most-offenbach.jpg' => 'Umzüge in Offenbach – Professioneller Umzugsservice für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/function-offenbach.webp' => 'Umzugsunternehmen Wiesbaden – Professionelle Dienstleistungen für Umzugsservice Offenbach',
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/box-offenbach.jpeg' => 'Umzugsservice Offenbach – Zuverlässiger Service für Privat- und Gewerbeumzüge',
        '/assets/images/einzugsgebiete/umzugsservice-offenbach/relocare-box-offenbach.jpg' => 'Professioneller Umzugsservice in Offenbach mit modernem Equipment und erfahrenem Team',
    ],

    '/einzugsgebiete/umzugsservice-oestrich-winkel/' => [
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/most-oestrich-winkel.jpg' => 'Umzüge in Oestrich-Winkel – Professioneller Umzugsservice für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/function-oestrich-winkel.webp' => 'Umzugsunternehmen Wiesbaden – Professionelle Dienstleistungen für Umzugsservice Oestrich-Winkel',
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/box-oestrich-winkel.webp' => 'Umzugsservice Oestrich-Winkel – Zuverlässiger Service für Privat- und Gewerbeumzüge',
        '/assets/images/einzugsgebiete/umzugsservice-oestrich-winkel/relocare-box-oestrich-winkel.jpg' => 'Professioneller Umzugsservice in Oestrich-Winkel mit modernem Equipment und erfahrenem Team',
    ],

    '/einzugsgebiete/umzugsservice-rudesheim/' => [
        '/assets/images/einzugsgebiete/umzugsservice-rudesheim/most-rudesheim.png' => 'Umzüge in Rüdesheim – Professioneller Umzugsservice für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-rudesheim/function-rudesheim.png' => 'Umzugsunternehmen Wiesbaden – Professionelle Dienstleistungen für Umzugsservice Rüdesheim',
        '/assets/images/einzugsgebiete/umzugsservice-rudesheim/box-rudesheim.png' => 'Umzugsservice Rüdesheim – Zuverlässiger Service für Privat- und Gewerbeumzüge',
        '/assets/images/einzugsgebiete/umzugsservice-rudesheim/relocare-box-rudesheim.png' => 'Professioneller Umzugsservice in Rüdesheim mit modernem Equipment und erfahrenem Team',
    ],

    '/einzugsgebiete/umzugsservice-schlangenbad/' => [
        '/assets/images/einzugsgebiete/umzugsservice-schlangenbad/most-schlangenbad.png' => 'Umzüge in Schlangenbad – Professioneller Umzugsservice für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-schlangenbad/function-schlangenbad.png' => 'Umzugsunternehmen Wiesbaden – Professionelle Dienstleistungen für Umzugsservice Schlangenbad',
        '/assets/images/einzugsgebiete/umzugsservice-schlangenbad/box-schlangenbad.png' => 'Umzugsservice Schlangenbad – Zuverlässiger Service für Privat- und Gewerbeumzüge',
        '/assets/images/einzugsgebiete/umzugsservice-schlangenbad/relocare-box-schlangenbad.png' => 'Professioneller Umzugsservice in Schlangenbad mit modernem Equipment und erfahrenem Team',
    ],

    '/einzugsgebiete/umzugsservice-mainz-2/' => [
        '/assets/images/einzugsgebiete/umzugsservice-mainz-2/most-mainz-2.png' => 'Sicherer und effizienter Möbeltransport in Wiesbaden für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-mainz-2/function-mainz-2.jpg' => 'Professioneller Umzugsservice Mainz – Umzugsplanung und Durchführung',
        '/assets/images/einzugsgebiete/umzugsservice-mainz-2/box-mainz-2.jpg' => 'Umzugsservice Mainz für Privat- und Firmenkunden',
        '/assets/images/einzugsgebiete/umzugsservice-mainz-2/relocare-box-mainz-2.jpg' => 'Top Vorteile des Umzugsservice Mainz',
    ],

    '/einzugsgebiete/umzugsservice-idstein/' => [
        '/assets/images/einzugsgebiete/umzugsservice-idstein/most-idstein.jpg' => 'Umzugsservice Idstein – Professioneller Service für Umzüge in Idstein und Umgebung',
        '/assets/images/einzugsgebiete/umzugsservice-idstein/function-idstein.png' => 'Professionelle Dienstleistungen für Möbeltransport in Mainz und Umgebung',
        '/assets/images/einzugsgebiete/umzugsservice-idstein/box-idstein.png' => 'Umzugs- und Möbeltransport-Service in Mainz für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-idstein/relocare-box-idstein.png' => 'Möbeltransport in Mainz mit höchster Sorgfalt und modernem Equipment',
    ],

    '/einzugsgebiete/umzugsservice-gros-gerau/' => [
        '/assets/images/einzugsgebiete/umzugsservice-gros-gerau/most-gros-gerau.png' => 'Sicherer und effizienter Möbeltransport in Wiesbaden für Privat- und Geschäftskunden',
        '/assets/images/einzugsgebiete/umzugsservice-gros-gerau/function-gros-gerau.png' => 'Professionelle Dienstleistungen für Möbeltransport in Wiesbaden und Umgebung',
        '/assets/images/einzugsgebiete/umzugsservice-gros-gerau/box-gros-gerau.png' => 'Umzugs- und Möbeltransport-Service in Wiesbaden für private und geschäftliche Transporte',
        '/assets/images/einzugsgebiete/umzugsservice-gros-gerau/relocare-box-gros-gerau.png' => 'Möbeltransport in Wiesbaden mit modernem Equipment und erfahrenem Team',
    ],

    '/einzugsgebiete/eschborn/' => [
        '/assets/images/einzugsgebiete/eschborn/most-eschborn.png' => 'Professioneller Umzugsservice in Frankfurt für private und geschäftliche Umzüge',
        '/assets/images/einzugsgebiete/eschborn/function-eschborn.png' => 'Sicherer und effizienter Umzugsservice in Frankfurt mit erfahrenem Team',
        '/assets/images/einzugsgebiete/eschborn/box-eschborn.png' => 'Maßgeschneiderter Umzugsservice in Frankfurt für Haushalte und Unternehmen',
        '/assets/images/einzugsgebiete/eschborn/relocare-box-eschborn.png' => 'Top Vorteile des Umzugsservice Eschborn',
    ],

    '/einzugsgebiete/florsheim/' => [
        '/assets/images/einzugsgebiete/florsheim/most-florsheim.png' => 'Professioneller Umzugsservice in Frankfurt für private und geschäftliche Umzüge',
        '/assets/images/einzugsgebiete/florsheim/function-florsheim.png' => 'Sicherer und effizienter Umzugsservice in Frankfurt mit erfahrenem Team',
        '/assets/images/einzugsgebiete/florsheim/box-florsheim.png' => 'Maßgeschneiderter Umzugsservice in Frankfurt für Haushalte und Unternehmen',
        '/assets/images/einzugsgebiete/florsheim/relocare-box-florsheim.png' => 'Vorteile des Umzugsservice Flörsheim',
    ],

    '/einzugsgebiete/ginsheim-gustavsburg/' => [
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/most-ginsheim-gustavsburg.png' => 'Professioneller Umzugsservice in Frankfurt für private und geschäftliche Umzüge',
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/function-ginsheim-gustavsburg.png' => 'Sicherer und effizienter Umzugsservice in Frankfurt mit erfahrenem Team',
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/box-ginsheim-gustavsburg.png' => 'Maßgeschneiderter Umzugsservice in Frankfurt für Haushalte und Unternehmen',
        '/assets/images/einzugsgebiete/ginsheim-gustavsburg/relocare-box-ginsheim-gustavsburg.png' => 'Umzugsservice Ginsheim-Gustavsburg – Vorteile',
    ],

    '/einzugsgebiete/kelkheim/' => [
        '/assets/images/einzugsgebiete/kelkheim/most-kelkheim.png' => 'Professioneller Umzugsservice in Frankfurt für private und geschäftliche Umzüge',
        '/assets/images/einzugsgebiete/kelkheim/function-kelkheim.png' => 'Sicherer und effizienter Umzugsservice in Frankfurt mit erfahrenem Team',
        '/assets/images/einzugsgebiete/kelkheim/box-kelkheim.png' => 'Maßgeschneiderter Umzugsservice in Frankfurt für Haushalte und Unternehmen',
        '/assets/images/einzugsgebiete/kelkheim/relocare-box-kelkheim.png' => 'Vorteile des Umzugsservice Kelkheim',
    ],

    '/einzugsgebiete/kelsterbach/' => [
        '/assets/images/einzugsgebiete/kelsterbach/most-kelsterbach.png' => 'Professioneller Umzugsservice in Frankfurt für private und geschäftliche Umzüge',
        '/assets/images/einzugsgebiete/kelsterbach/function-kelsterbach.png' => 'Sicherer und effizienter Umzugsservice in Frankfurt mit erfahrenem Team',
        '/assets/images/einzugsgebiete/kelsterbach/box-kelsterbach.png' => 'Maßgeschneiderter Umzugsservice in Frankfurt für Haushalte und Unternehmen',
        '/assets/images/einzugsgebiete/kelsterbach/relocare-box-kelsterbach.png' => 'Vorteile des Umzugsservice Kelsterbach',
    ],

    // Общие изображения (используются на всех страницах)
    '*' => [
        '/assets/images/logo-v2.svg' => 'MUT Umzüge & Transport Logo – Umzugsunternehmen Wiesbaden',
        '/assets/images/footer_logo.svg' => 'MUT Umzüge & Transport Logo',
        '/assets/images/main/svg/arrow-right.svg' => 'Pfeil nach rechts – Weiter',
        '/assets/images/main/svg/phone.svg' => 'Telefon – Rufen Sie uns an für Informationen',
    ],
];

