<?php
// Определяем корень проекта (3 уровня вверх)
$rootDir = dirname(dirname(dirname(__DIR__)));

// Подключаем компоненты
require_once $rootDir . '/components/Button.php';
require_once $rootDir . '/components/Image.php';
require_once $rootDir . '/components/ProcessSteps.php';
require_once $rootDir . '/components/Advantages.php';
require_once $rootDir . '/components/Reviews.php';
require_once $rootDir . '/components/FAQ.php';

// Мета-теги для этой страницы
$page_title = 'Europa Umzug Wiesbaden – MUT Umzüge & Transport';
$page_description = 'Professioneller Europaweiter Umzug aus Wiesbaden mit MUT Umzüge & Transport. Kompletter Service für Ihren Umzug in die EU-Länder – sicher, zuverlässig und stressfrei.';
$page_keywords = 'Europa Umzug, Europaweiter Umzug, EU-Umzug, Wiesbaden, Umzugsunternehmen';

// Подключаем head и header
require_once $rootDir . '/Layout/head.php';
require_once $rootDir . '/Layout/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="europa-umzug-hero-section">
        <div class="europa-umzug-hero-container">
            <div class="europa-umzug-hero-content">
                <div class="europa-umzug-hero-text-column">
                    <h1 class="europa-umzug-hero-title">Europa Umzug Wiesbaden – Ihr zuverlässiger Partner bei MUT Umzüge & Transport</h1>
                    <div class="europa-umzug-hero-description">
                        <p>Plănuiți o <a href="#" class="text-link">mutare în Europa din Wiesbaden</a>? MUT Umzüge & Transport bietet Ihnen einen professionellen Europäischen Umzugsservice für Ihren Umzug in die EU-Länder. Egal, ob Umzug Europa oder ein spezieller EU-Umzug, wir sorgen für einen reibungslosen Ablauf.</p>
                    </div>
                    <div class="europa-umzug-hero-ratings">
                        <div class="europa-umzug-hero-rating">
                            <?php echo Image::render('/assets/images/main/svg/myhammer-bewertung.svg'); ?>
                        </div>
                        <div class="europa-umzug-hero-rating">
                            <?php echo Image::render('/assets/images/main/svg/google-bewertung.svg'); ?>
                        </div>
                    </div>
                    <div class="europa-umzug-hero-buttons">
                        <?php echo Button::render('Angebot anfragen', '/kontakt/', 'primary'); ?>
                        <?php echo Button::render('Rückruf anfordern', '/kontakt/', 'primary'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="europa-umzug-about-section">
        <div class="container">
            <div class="europa-umzug-about-wrapper">
                <div class="europa-umzug-about-image-column">
                    <?php echo Image::render('/assets/images/main/main-about.jpg'); ?>
                </div>
                <div class="europa-umzug-about-text-column">
                    <h2 class="europa-umzug-section-title">Totul despre relocarea Wiesbaden în Europa</h2>
                    <div class="europa-umzug-about-text">
                        <p>Un <a href="#" class="text-link">Europa Umzug</a> din <a href="#" class="text-link">Wiesbaden</a> este o întreprindere complexă care necesită o planificare atentă. MUT Removals & Transport se ocupă de întregul proces de mutare pentru dumneavoastră, fie că este vorba de o <a href="#" class="text-link">mutare în Europa</a> sau în UE. Oferim un serviciu personalizat de mutare europeană, perfect potrivit atât pentru persoane fizice, cât și pentru companii.</p>
                        <p>Echipa noastră vă asigură că mutarea dumneavoastră într-o țară din UE este rapidă, sigură și fără stres. Ne ocupăm de tot – de la planificare și organizare până la transportul în siguranță al mobilei și bunurilor dumneavoastră personale. Garantăm livrarea la timp și gestionarea profesională a fiecărui detaliu. Aveți încredere în anii noștri de experiență și lăsați-vă convinși de serviciul nostru complet, adaptat nevoilor dumneavoastră specifice. Vă sprijinim la fiecare pas în călătoria dumneavoastră către noua locuință sau birou într-o altă țară europeană.</p>
                    </div>
                    <ul class="europa-umzug-features-list">
                        <li>Soluții individuale pentru fiecare mutare – locală și internațională.</li>
                        <li>Transport în siguranță de mobilier, electronice și obiecte sensibile.</li>
                        <li>Profesioniști în mutări cu experiență, care își cunosc meseria.</li>
                        <li>Flexibilitate pentru solicitări cu preaviz scurt și cerințe speciale.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="europa-umzug-how-section">
        <div class="container">
            <div class="europa-umzug-how-wrapper">
                <div class="europa-umzug-how-text-column">
                    <h2 class="europa-umzug-section-title">Așa funcționează relocarea noastră europeană în Wiesbaden</h2>
                    <div class="europa-umzug-how-text">
                        <p>Mutarea în Europa din Wiesbaden cu MUT Removals & Transport este simplă și fără stres. Oferim un serviciu complet de mutare europeană, adaptat nevoilor dumneavoastră individuale. Fie că este vorba de o mutare în Europa sau de o mutare în UE, echipa noastră experimentată vă va însoți de la început până la sfârșit.</p>
                        <p>Începem cu o consultație detaliată pentru a înțelege dorințele și cerințele dumneavoastră. Împreună, dezvoltăm un plan care acoperă fiecare etapă a mutării dumneavoastră – de la ambalarea în siguranță a mobilei până la transportul acesteia la noua dumneavoastră casă sau birou într-o țară a UE. Pe parcursul întregului proces, prioritizăm fiabilitatea și transparența. Mutătorii noștri profesioniști se asigură că bunurile dumneavoastră ajung în siguranță și la timp la destinație. Datorită anilor noștri de experiență în mutări în țările UE, puteți avea încredere în noi pentru a gestiona orice provocare și a asigura un proces fără probleme.</p>
                    </div>
                </div>
                <div class="europa-umzug-how-image-column">
                    <?php echo Image::render('/assets/images/main/main-services.jpg'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Perfect For Section -->
    <section class="europa-umzug-perfect-section">
        <div class="container">
            <div class="europa-umzug-perfect-wrapper">
                <div class="europa-umzug-perfect-image-column">
                    <?php echo Image::render('/assets/images/main/main-verpack.jpg'); ?>
                </div>
                <div class="europa-umzug-perfect-text-column">
                    <h2 class="europa-umzug-section-title">Mutarea la Wiesbaden, Europa: Perfect adaptate nevoilor clienților privați și companiilor</h2>
                    <div class="europa-umzug-perfect-text">
                        <p>O mutare europeană din Wiesbaden cu MUT Removals & Transport este ideal adaptată nevoilor atât ale persoanelor fizice, cât și ale companiilor. Indiferent dacă vă mutați într-o locuință nouă în UE ca persoană fizică sau planificați o relocare în UE ca și companie - echipa noastră vă oferă un serviciu de mutări europene flexibil și fiabil, care îndeplinește toate cerințele.</p>
                        <p>Pentru clienții privați, facem mutarea fără stres și adaptată nevoilor dumneavoastră, ocupându-ne de tot – de la ambalarea în siguranță până la transportul mobilei dumneavoastră în țările UE. Și companiile beneficiază de serviciile noastre profesionale: asigurăm o relocare rapidă și lină în Europa, astfel încât afacerea dumneavoastră să poată continua fără întreruperi inutile. Cu MUT Moving & Transport, mutarea dumneavoastră într-o țară a UE devine un proces simplu pe care vă puteți baza. Expertiza noastră garantează că mutarea dumneavoastră se desfășoară conform planului și nu lasă nimic de dorit.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="europa-umzug-benefits-section">
        <div class="container">
            <div class="europa-umzug-benefits-wrapper">
                <div class="europa-umzug-benefits-text-column">
                    <h2 class="europa-umzug-section-title">Descoperiți principalele avantaje ale serviciilor de mutări europene oferite de MUT Removals & Transport în Wiesbaden.</h2>
                    <div class="europa-umzug-benefits-text">
                        <p>O mutare în întreaga Europă din Wiesbaden cu MUT Removals & Transport oferă numeroase avantaje care fac mutarea dumneavoastră simplă și fără stres. Cel mai mare avantaj este vasta noastră experiență în relocări europene și în UE. Oferim un serviciu de mutări europene adaptat nevoilor dumneavoastră specifice, fie că este vorba de o mutare privată sau corporativă.</p>
                        <p>Un alt avantaj este planificarea noastră meticuloasă. De la contactul inițial până la livrarea finală, garantăm un proces fără probleme. Experții noștri se ocupă de fiecare detaliu - de la ambalarea în siguranță a mobilei până la transportul fiabil în interiorul UE. Datorită rețelei și resurselor noastre extinse, asigurăm un transport punctual și sigur, indiferent dacă este vorba de o mutare mică sau mare. Aveți încredere în MUT Removals & Transport pentru o relocare profesională și fără stres în interiorul UE.</p>
                    </div>
                </div>
                <div class="europa-umzug-benefits-image-column">
                    <?php echo Image::render('/assets/images/main/main-mission.jpg'); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Advantages Section -->
    <?php
    echo Advantages::render(
        'Avantajele serviciilor noastre',
        null,
        [
            [
                'icon' => '/assets/images/main/svg/delivery.svg',
                'title' => 'Transport profesional',
                'text' => 'Echipa noastră se asigură că mobila dumneavoastră ajunge în siguranță și fără deteriorări. Cu anii noștri de experiență, garantăm cea mai mare grijă.'
            ],
            [
                'icon' => '/assets/images/main/svg/contact.svg',
                'title' => 'Asigurare inclusă',
                'text' => 'Puteți sta liniștiți – vă asigurăm bunurile pe toată durata mutării. În caz de orice problemă, sunteți protejați legal.'
            ],
            [
                'icon' => '/assets/images/main/svg/angebot.svg',
                'title' => 'Mutare fără taxe',
                'text' => 'Soldații NATO și americani beneficiază de servicii de relocare scutite de taxe prin intermediul formularelor de TVA – pentru costuri de relocare mai mici.'
            ]
        ],
        [
            'text' => 'Solicitați o ofertă',
            'href' => '/kontakt/',
            'color' => 'primary'
        ],
        [
            'section_class' => 'advantages-section europa-umzug-advantages-section',
            'background_color' => '#f2f5f7'
        ]
    );
    ?>

    <!-- Reviews Section -->
    <?php
    echo Reviews::render(
        null, // No title
        null, // No description
        [
            [
                'text' => 'Absolut de încredere și profesioniști! Mutarea mea a fost fără stres și perfect organizată. Echipa a fost punctuală, prietenoasă și eficientă. Sunt încântat de acest serviciu!',
                'author' => 'URBS',
            ],
            [
                'text' => 'Serviciu excelent de la început până la sfârșit! Toată mobila mea a fost transportată în siguranță și fără daune. Personalul a fost extrem de amabil și competent. Recomand cu căldură firma de mutări MUT tuturor!',
                'author' => 'FAMILIA ADAMS'
            ],
            [
                'text' => 'De la planificare până la execuție, pur și simplu perfect! Echipa a fost întotdeauna punctuală și mi-a gestionat bunurile cu grijă. Nu am avut absolut niciun motiv de îngrijorare.',
                'author' => 'INCAȘI'
            ]
        ],
        [
            'use_section' => false,
            'background_color' => '#f2f5f7',
            'show_title' => false,
            'show_description' => false,
            'section_style' => 'padding-top: 0;',
            'grid_style' => 'margin-top: 0;'
        ]
    );
    ?>

    <!-- FAQ Section -->
    <?php
    echo FAQ::render(
        'Întrebări frecvente despre relocările la nivel european de la MUT Removals & Transport',
        null,
        [
            [
                'question' => 'Ce este o relocare la nivel european în Wiesbaden și cum funcționează?',
                'answer' => 'O mutare în întreaga Europă din Wiesbaden implică transportul mobilei și bunurilor dumneavoastră din Wiesbaden într-o altă țară din Europa. Noi, cei de la MUT Removals & Transport, asigurăm planificarea și executarea profesională a mutării dumneavoastră, fie că este vorba de o mutare în interiorul Europei sau de o mutare în întreaga UE.',
                'open' => true
            ],
            [
                'question' => 'Oferiți și servicii de relocare în țările UE?',
                'answer' => 'Da, oferim servicii complete de relocare în toate țările membre ale Uniunii Europene. Echipamentul nostru este pregătit pentru a gestiona orice mutare în UE.'
            ],
            [
                'question' => 'Ce țări acoperiți cu serviciul dumneavoastră de mutări europene?',
                'answer' => 'Acoperim toate țările din Europa, inclusiv toate țările membre ale UE și alte destinații europene importante.'
            ],
            [
                'question' => 'Cât costă o mutare în Wiesbaden, în întreaga Europă?',
                'answer' => 'Costurile depind de mai mulți factori, inclusiv distanța, volumul bunurilor și serviciile suplimentare solicitate. Oferim oferte personalizate pentru fiecare mutare.'
            ],
            [
                'question' => 'Cât durează mutarea în Europa?',
                'answer' => 'Durata depinde de destinație și complexitatea mutării. În general, mutările în Europa pot dura de la câteva zile până la câteva săptămâni, în funcție de distanță și volum.'
            ],
            [
                'question' => 'Pot să depozitez mobila într-un depozit din Wiesbaden în timpul mutării mele în Europa?',
                'answer' => 'Da, oferim servicii de depozitare temporară pentru bunurile dumneavoastră în timpul mutării.'
            ],
            [
                'question' => 'Ce pregătiri trebuie să fac pentru mutarea mea în interiorul UE?',
                'answer' => 'Echipa noastră vă va ghida prin toate pregătirile necesare, inclusiv documentația și autorizațiile necesare pentru mutarea în UE.'
            ],
            [
                'question' => 'Pot folosi MUT Removals & Transport și pentru mutări mai mici?',
                'answer' => 'Da, oferim servicii pentru mutări de toate dimensiunile, de la mutări mici până la relocări complete.'
            ],
            [
                'question' => 'Ce polițe de asigurare sunt incluse în relocarea la nivel european din Wiesbaden?',
                'answer' => 'Toate mutările noastre includ asigurare de bază pentru bunurile transportate, cu opțiuni pentru acoperire extinsă disponibilă.'
            ],
            [
                'question' => 'Cum pot rezerva serviciul de mutări europene de la MUT Removals & Transport?',
                'answer' => 'Puteți rezerva serviciul nostru prin completarea formularului de contact sau prin apelarea directă. Echipamentul nostru vă va contacta rapid pentru a discuta detaliile mutării dumneavoastră.'
            ]
        ],
        [
            'section_class' => 'faq-section'
        ]
    );
    ?>

    <!-- Final CTA Section -->
    <section class="europa-umzug-final-cta-section">
        <div class="container">
            <h2 class="europa-umzug-final-cta-title">Planificați-vă acum mutarea în Wiesbaden, în întreaga Europă – contactați-ne astăzi!</h2>
            <div class="europa-umzug-final-cta-content">
                <p>Ești pregătit pentru mutarea ta din Wiesbaden într-o altă țară europeană? Hai să planificăm împreună mutarea ta într-o țară a UE sau orice altă mutare în Europa! MUT Removals & Transport îți oferă un serviciu de mutări europene fiabil și profesional, care ia în considerare dorințele și cerințele tale.</p>
                <p>Nu ezitați și solicitați o ofertă personalizată astăzi. Echipa noastră este gata să vă facă mutarea cât mai ușoară și fără stres posibil. Contactați-ne acum și beneficiați de expertiza și experiența noastră în relocări în UE!</p>
                <p>Sunați-ne sau completați formularul nostru de contact – mutarea dumneavoastră într-o țară din UE vă așteaptă!</p>
            </div>
            <div class="europa-umzug-final-cta-button">
                <?php echo Button::render('Solicitați un apel invers acum', '/kontakt/', 'primary'); ?>
            </div>
        </div>
    </section>
</main>

<?php
require_once $rootDir . '/Layout/footer.php';
?>

