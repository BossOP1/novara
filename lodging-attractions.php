<?php
/**
 * Novara Healthcare — Lodging & attractions in Sugar Land (same URL as the WordPress page)
 * Same design system as the homepage: Tailwind (CDN), Fraunces + Manrope, brand / teal / sand palette.
 * Hotels and attractions from novarahc.com/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/.
 */
require_once __DIR__ . '/partials/seo-head.php';

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => '(713) 818-4809',
    'phone_raw' => '+17138184809',
    'email'     => 'info@novarahealthtx.com',
    'logo'      => 'https://novarahc.com/assets/img/novara-logo.png',
    'favicon'   => 'https://novarahc.com/assets/img/favicon-192.png',
];
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

/** Editorial label row used at the top of each section (same as the homepage). */
function section_label($left, $right = '', $dark = false) {
    $line = $dark ? 'text-white/50' : 'text-slate-500';
    $dot  = $dark ? 'bg-teal-300' : 'bg-teal-500';
    echo '<div class="reveal label-row flex flex-wrap items-center justify-between gap-4 pb-6 text-[11px] font-bold uppercase tracking-[0.24em] ' . $line . '">'
       . '<p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full ' . $dot . '" aria-hidden="true"></span>' . e($left) . '</p>'
       . ($right !== '' ? '<p>' . e($right) . '</p>' : '')
       . '</div>';
}

/** External links (other domains) open in a new tab. */
function link_attrs($href) {
    $ext = preg_match('#^https?://#', $href) && !str_starts_with($href, 'https://novarahc.com');
    return 'href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '');
}

$arrow = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>';

/* Main navigation — mirrors the homepage / novarahc.com */
$nav = [
    ['Home', '/', []],
    ['About', '/about/', []],
    ['Treatments', '/healthcare-services/', [
        ['TMS Therapy', '/healthcare-services/tms-therapy/'],
        ['Magnetic eResonance Therapy (MeRT)', '/healthcare-services/magnetic-eresonance-therapy/'],
        ['ABA and MeRT for Autism', '/aba-and-mert-for-autism/'],
        ['MeRT Plus Therapies', '/healthcare-services/mert-plus-therapies/'],
        ['TRICARE & Insurance Benefits', '/tricare-insurance/'],
    ]],
    ['Conditions', null, [
        ['Depression', '/healthcare-services/depression-therapy/'],
        ['Postpartum Depression (PPD)', '/healthcare-services/postpartum-depression-treatment/'],
        ['PTSD', '/healthcare-services/ptsd-treatment-with-mert/'],
        ['Autism', '/healthcare-services/autism-therapy/', [
            ['Autism and MeRT', '/healthcare-services/autism-therapy/'],
            ['ABA and MeRT for Autism', '/aba-and-mert-for-autism/'],
            ['MeRT Plus Therapies', '/healthcare-services/mert-plus-therapies/'],
        ]],
        ['ADHD', '/healthcare-services/adhd-treatment/'],
        ['Anxiety', '/healthcare-services/anxiety-treatment/'],
        ['OCD', '/healthcare-services/ocd-treatment/'],
        ['Traumatic Brain Injury', '/healthcare-services/traumatic-brain-injury-treatment/'],
        ['Sleep Disorders', '/healthcare-services/sleep-disorders-treatment/'],
        ['Memory & Cognitive Decline', '/healthcare-services/memory-cognitive-decline-treatment/'],
    ]],
    ['Resources', null, [
        ['Blog', '/blog/'],
        ['Research', '/research/'],
        ['Video Resources', '/video-resources/'],
        ['Reviews', '/reviews/'],
        ['FAQ', '/faq/'],
        ['TMS & MeRT Quiz', '/tms-quiz/'],
        ['Events & Specials', '/events-specials/'],
        ['Lodging & Attractions in Sugar Land Texas', '/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/'],
    ]],
    ['Locations', null, [
        ['Houston / Sugar Land, TX (77479)', '/locations/houston-sugar-land-tx/'],
        ['Washington DC Metro / Gambrills, MD (21054)', '/locations/washington-dc-metro/'],
        ['Sugar Land Hotels & Lodging Guide', '/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/'],
    ]],
    ['Contact', '/contact/', []],
    ['Log In', null, [
        ['SimplePractice Patient Portal', 'https://novarahealthcare.clientsecure.me/'],
        ['MeRT Portal', 'https://mymert.health/'],
        ['Apply for CareCredit · Texas', 'https://www.carecredit.com/go/527JCK/'],
        ['Apply for CareCredit · Maryland', 'https://www.carecredit.com/go/586HNV/'],
    ]],
];

$page = [
    'url'   => $site['url'] . 'places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/',
    'title' => 'Hotels & Things to Do Near Novara Healthcare in Sugar Land, TX',
    'desc'  => 'Traveling to Sugar Land, TX for MeRT or TMS? Nearby hotels with prices and distance to our clinic, plus family-friendly attractions around Houston.',
    'image' => $site['url'] . 'assets/img/lodging/sugar-land-memorial-park.jpg',
];
$seoKeywords = 'psychiatry travel guide Sugar Land TX, medication management out of town patients, depression care hotels Sugar Land 77479, TRICARE patient lodging Houston TX, TMS therapy Sugar Land stay';

/* ---------- Content from novarahc.com/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/ ----------
   Prices and distances as listed there; prices change, so the page tells visitors to check before booking. */
$hotels = [
    ['Fairfield Inn & Suites', '3533 FM 1092 Road, Missouri City, TX', 102, 112, 2.2],
    ['Spark by Hilton', '5719 Highway 6, Missouri City, TX', 93, 107, 2.3],
    ['Holiday Inn Express & Suites', '5007 Highway 6, Missouri City, TX', 123, 142, 2.9],
    ['Hampton Inn and Suites', '4909 Highway 6, Missouri City, TX', 85, 124, 3.2],
    ['Heritage Inn Suites Houston Sugar Land', '13770 Southwest Freeway, Sugar Land, TX', 87, 127, 6.7],
    ['La Quinta by Wyndham Houston Stafford Sugar Land', '12727 Southwest Freeway, Stafford, TX', 76, 105, 6.8],
    ['Best Western Sugar Land-Richmond', '6330 East Riverpark Drive, Sugar Land, TX', 99, 107, 8.8],
    ['Candlewood Suites Stafford', '11230 Southwest Freeway, Houston, TX', 74, 80, 8.9],
    ['Holiday Inn Express & Suites', '11303 Westheimer Road, Houston, TX', 98, 124, 17.5],
    ['Sonesta Simply Suites', '10503 Town and Country Way, Houston, TX', 79, 99, 19.9],
];

/* [name, address, price note, category] */
$attractions = [
    ['We Rock The Spectrum', '4899 Hwy 6 #205B, Missouri City', 'Child $16', 'play'],
    ['Play Street Museum – Katy', '9910 Gaston Rd Ste 120, Katy', 'Child $14', 'play'],
    ['Children’s Museum Houston', '1500 Binz St, Houston', 'Adult $20, Child $20', 'play'],
    ['Monkey Joe’s', '511-A S Mason Rd, Katy', 'Mon–Thu $10.99, Fri–Sun $15.99', 'play'],
    ['Altitude Trampoline Park', '24952 Katy Ranch Dr, Katy', 'Call for pricing: (281) 394-9221', 'active'],
    ['Main Event', '12626 Fountain Lake Circle, Stafford', 'Call for pricing: (281) 313-7200', 'active'],
    ['PopStroke', '23110 Grand Cir Blvd, Katy', 'Adult $30, Child $19', 'active'],
    ['Dig World', '5000 Katy Mills Cir, Katy', 'Adult and Child $30', 'active'],
    ['Typhoon Texas', '555 Katy Fort Bend Rd, Katy', 'Adult $60, Child $40', 'active'],
    ['Houston Zoo', '6300 Hermann Park Dr, Houston', 'Adult $33, Child $25', 'animals'],
    ['Downtown Aquarium', '410 Bagby St, Houston', 'Adult $25.99, Child $24.99', 'animals'],
    ['Houston Interactive Aquarium & Animal Preserve', '5440 N Sam Houston Pkwy E, Houston', 'Adult $29.95, Child $24.95', 'animals'],
    ['Moody Gardens', '1 Hope Blvd, Galveston', 'Adult $45, Child $40', 'animals'],
    ['Color Factory Houston', '3303 Kirby Dr, Houston', 'Adult and Child $44', 'play'],
    ['Hermann Park', '6001 Fannin St, Houston', 'Free admission', 'free'],
    ['Discovery Green', '1500 McKinney St, Houston', 'Free admission', 'free'],
];
$cats = ['all' => 'All', 'play' => 'Kids’ play & museums', 'active' => 'Active fun', 'animals' => 'Zoos & aquariums', 'free' => 'Free'];

$planning = [
    ['Visit Sugar Land', 'Places to stay, shop and eat, things to do and much more.', 'https://visitsugarlandtx.com/'],
    ['Visitor’s Guide', 'The official downloadable Sugar Land visitor’s guide.', 'https://visitsugarlandtx.com/visitor-guide'],
    ['Tripadvisor', 'Reviews and options for hotels, restaurants and things to do in Sugar Land.', 'https://www.tripadvisor.com/Tourism-g56723-Sugar_Land_Texas-Vacations.html'],
];

$steps = [
    ['Talk with our New Patient Coordinator', 'They’ll explain how it all works, answer your questions, and help you plan your trip.'],
    ['Schedule a qEEG', 'A painless, non-invasive brain scan.'],
    ['Meet our clinician', 'Review your results together and decide, fully informed, whether to move forward with treatment.'],
];

$mapsUrl = fn($q) => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($q);
$clinic = '5501 Cabrera Dr Suite 503, Sugar Land, TX 77479';

$travelFaqs = [
    ['How close are the Sugar Land hotels to Novara Healthcare (77479)?', 'Listed hotels sit approximately 2.2 to 4.5 miles from 5501 Cabrera Dr Suite 503 via Highway 6 South, Sienna Parkway, and I-69/US-59—typically a 6 to 12 minute drive.'],
    ['How long do out-of-town families stay for a MeRT evaluation or cycle?', 'Many visiting patients start with an initial qEEG brain scan and consultation or plan a 2-week outpatient weekday block in Sugar Land, TX. Our coordinator helps match dates before you book lodging.'],
    ['Are sensory-friendly kid activities nearby during a two-week stay?', 'Yes. Families often visit We Rock The Spectrum Sugar Land (all-abilities kids’ gym), Fort Bend Children’s Discovery Center, Memorial Park Sugar Land, and Brazos River Park between sessions.'],
];

/* ---------- Structured data ---------- */
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'WebPage',
            '@id'         => $page['url'] . '#webpage',
            'url'         => $page['url'],
            'name'        => $page['title'],
            'description' => $page['desc'],
            'isPartOf'    => ['@id' => $site['url'] . '#website'],
            'primaryImageOfPage' => $page['image'],
            'about'       => ['@type' => 'City', 'name' => 'Sugar Land, Texas'],
            'hasPart'     => [
                ['@type' => 'ItemList', 'name' => 'Hotels near Novara Healthcare Sugar Land', 'itemListElement' => array_map(fn($h, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'item' => ['@type' => 'Hotel', 'name' => $h[0], 'address' => $h[1], 'priceRange' => '$' . $h[2] . '–$' . $h[3]]], $hotels, array_keys($hotels))],
                ['@type' => 'ItemList', 'name' => 'Things to do near Sugar Land', 'itemListElement' => array_map(fn($a, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'item' => ['@type' => 'TouristAttraction', 'name' => $a[0], 'address' => $a[1]]], $attractions, array_keys($attractions))],
            ],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic',
            'name'      => $site['name'],
            'url'       => $site['url'],
            'telephone' => $site['phone_raw'],
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $travelFaqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Lodging & Attractions in Sugar Land', 'item' => $page['url']],
            ],
        ],
    ],
];
$schema = novara_enrich_schema($schema, $seoKeywords);
?>
<!DOCTYPE html>
<html lang="en-US" class="scroll-smooth scroll-pt-28">
<head>
    <meta charset="UTF-8">
    <!-- Cookie consent: must load before any analytics or ad tags -->
    <script src="/assets/js/consent.js" data-privacy-url="/privacy/#cookies"></script>
<?php novara_google_tag(); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(novara_fit_title($page['title'])) ?></title>
    <meta name="description" content="<?= e(novara_fit_desc($page['desc'])) ?>">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="<?= e($page['url']) ?>">
    <?php novara_seo_meta(['keywords' => $seoKeywords, 'geo_region' => 'US-TX', 'geo_place' => 'Sugar Land, Texas', 'geo_pos' => '29.5912;-95.6377']); ?>
    <meta name="theme-color" content="#061a35">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="<?= e(novara_fit_title($page['title'])) ?>">
    <meta property="og:description" content="<?= e(novara_fit_desc($page['desc'])) ?>">
    <meta property="og:url" content="<?= e($page['url']) ?>">
    <meta property="og:image" content="<?= e($page['image']) ?>">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e(novara_fit_title($page['title'])) ?>">
    <meta name="twitter:description" content="<?= e(novara_fit_desc($page['desc'])) ?>">
    <meta name="twitter:image" content="<?= e($page['image']) ?>">

    <link rel="icon" href="<?= e($site['favicon']) ?>" sizes="192x192">
    <link rel="apple-touch-icon" href="https://novarahc.com/assets/img/favicon-180.png">
    <link rel="preload" as="image" href="/assets/img/lodging/sugar-land-memorial-park.jpg" fetchpriority="high">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50:'#eef5fd', 100:'#d6e6f8', 200:'#aecdf1', 400:'#4b8fd9', 500:'#1f6fc4', 600:'#165aa8', 700:'#0f4c9a', 800:'#0c3a75', 900:'#0a2b55', 950:'#061a35' },
                        teal:  { 50:'#ecfbf8', 100:'#cff5ee', 200:'#a2eadd', 300:'#6cd9c8', 400:'#3ec4b2', 500:'#22a998', 600:'#17887c', 700:'#156d65' },
                        sand:  { 50:'#faf8f4', 100:'#f3efe7' },
                    },
                    fontFamily: {
                        display: ['Fraunces', 'Georgia', 'serif'],
                        sans: ['Manrope', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        soft: '0 20px 60px -20px rgba(15, 76, 154, 0.25)',
                    },
                },
            },
        };
    </script>
    <style>
        .text-balance { text-wrap: balance; }
        details > summary::-webkit-details-marker { display: none; }
        /* Navbar: this page has a light hero, so the header renders solid (.is-solid) from the start */
        .nav-shell { background: rgba(6,26,53,.32); box-shadow: inset 0 0 0 1px rgba(255,255,255,.18); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); transition: background-color .35s ease, box-shadow .35s ease; }
        .nav-logo { filter: brightness(0) invert(1); transition: filter .35s ease; }
        .nav-link { color: #fff; transition: background-color .2s ease, color .35s ease; }
        .nav-link:hover { background: rgba(255,255,255,.14); }
        .nav-cta { background: #fff; color: #061a35; transition: background-color .35s ease, color .35s ease; }
        .nav-cta-dot { background: #0f4c9a; color: #fff; }
        .nav-cta:hover { background: #cff5ee; }
        #site-header.is-solid .nav-shell { background: rgba(255,255,255,.9); box-shadow: 0 12px 40px -14px rgba(10,43,85,.28), inset 0 0 0 1px rgba(15,76,154,.08); }
        #site-header.is-solid .nav-logo { filter: none; }
        #site-header.is-solid .nav-link { color: #0a2b55; }
        #site-header.is-solid .nav-link:hover { background: #eef5fd; }
        #site-header.is-solid .nav-cta { background: #0f4c9a; color: #fff; }
        #site-header.is-solid .nav-cta-dot { background: rgba(255,255,255,.18); }
        #site-header.is-solid .nav-cta:hover { background: #0c3a75; }
        .hero-in { opacity: 0; animation: heroIn 1s cubic-bezier(.2,.7,.2,1) forwards; }
        @keyframes heroIn { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        /* Scroll animations (same system as the homepage) */
        .reveal { opacity: 0; transform: translateY(32px); transition: opacity .9s cubic-bezier(.2,.7,.2,1), transform .9s cubic-bezier(.2,.7,.2,1); }
        .reveal[data-anim="left"] { transform: translateX(-36px); }
        .reveal[data-anim="right"] { transform: translateX(36px); }
        .reveal[data-anim="zoom"] { transform: scale(.94); }
        .reveal.is-visible { opacity: 1; transform: none; }
        .reveal[data-anim="wipe"] { opacity: 1; transform: none; position: relative; }
        .reveal[data-anim="wipe"]::after { content: ""; position: absolute; inset: -1px; z-index: 5; pointer-events: none; border-radius: inherit; background: var(--wipe, #ffffff); transform-origin: top; transition: transform 1.15s cubic-bezier(.7,0,.2,1); transition-delay: inherit; }
        .reveal[data-anim="wipe"].is-visible::after { transform: scaleY(0); }
        .reveal[data-anim="wipe"] img { scale: 1.12; transition: scale 1.8s cubic-bezier(.2,.7,.2,1), transform 1.2s ease-out; }
        .reveal[data-anim="wipe"].is-visible img { scale: 1; }
        @media (prefers-reduced-motion: reduce) {
            .reveal, .reveal[data-anim] { opacity: 1; transform: none; transition: none; }
            .reveal[data-anim="wipe"]::after { display: none; }
            .reveal[data-anim="wipe"] img { scale: 1; }
                .hero-in { opacity: 1; animation: none; }
        }
        .label-row { position: relative; }
        .label-row::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 1px; background: currentColor; opacity: .35; transform: scaleX(0); transform-origin: left; transition: transform 1.4s cubic-bezier(.7,0,.2,1) .15s; }
        .label-row.is-visible::after { transform: scaleX(1); }
        .eeg-path { stroke-dasharray: 2600; stroke-dashoffset: 2600; animation: eegDraw 7s ease-in-out infinite; }
        @keyframes eegDraw { 0% { stroke-dashoffset: 2600; } 55% { stroke-dashoffset: 0; } 100% { stroke-dashoffset: -2600; } }
        @media (prefers-reduced-motion: reduce) {
            .label-row::after { transform: none; transition: none; }
            .eeg-path { animation: none; stroke-dashoffset: 0; }
        }
        .filter-btn[aria-pressed="true"] { background: #061a35; color: #fff; box-shadow: none; }
        .filter-btn[aria-pressed="true"] span { background: rgba(255,255,255,.15); color: #fff; }
        .sort-btn[aria-pressed="true"] { background: #fff; box-shadow: 0 1px 3px rgba(10,43,85,.15); }
    </style>

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="bg-sand-50 font-sans text-slate-700 antialiased selection:bg-teal-200 selection:text-brand-900">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand-800 focus:shadow">Skip to content</a>

<!-- ===================== Header ===================== -->
<?php $chev = '<svg class="h-3.5 w-3.5 opacity-70 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>'; $navLive = fn($h) => (bool) preg_match('#^(/|/about/|/tms-quiz/|/referral/|/blog/|/healthcare-services/|/healthcare-services/depression-therapy/|/healthcare-services/postpartum-depression-treatment/|/healthcare-services/ptsd-treatment-with-mert/|/healthcare-services/autism-therapy/|/healthcare-services/adhd-treatment/|/healthcare-services/anxiety-treatment/|/healthcare-services/ocd-treatment/|/healthcare-services/traumatic-brain-injury-treatment/|/healthcare-services/sleep-disorders-treatment/|/healthcare-services/memory-cognitive-decline-treatment/|/healthcare-services/tms-therapy/|/healthcare-services/magnetic-eresonance-therapy/|/tricare-insurance/|/aba-and-mert-for-autism/|/healthcare-services/mert-plus-therapies/|/research/|/video-resources/|/reviews/|/faq/|/events-specials/|/locations/houston-sugar-land-tx/|/locations/washington-dc-metro/|/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/|/contact/(\#.*)?|tel:.*|https://novarahealthcare\.clientsecure\.me/|https://mymert\.health/|https://www\.carecredit\.com/go/(527JCK|586HNV)/)$#', (string) $h); ?>
<header id="site-header" class="is-solid fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="nav-logo h-11 w-auto sm:h-12">
        </a>

        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as $n => [$label, $href, $items]): $alignRight = $n >= count($nav) - 2; ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Resources' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Resources' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Resources' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
                <?php endif; ?>
                <?php
                /* Dropdown panel: icon + one-line description per item; Conditions is a 2-column grid. */
                if (!isset($navMeta)) {
                    $navIcon = [
                        'bolt'   => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
                        'wave'   => 'M2.25 12h3l2.25-6 4.5 12 3-9 2.25 3h4.5',
                        'puzzle' => 'M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 01-.657.643 48.39 48.39 0 01-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 01-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 00-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 01-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 00.657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 01-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 005.427-.63 48.05 48.05 0 00.582-4.717.532.532 0 00-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 00.658-.663 48.422 48.422 0 00-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 01-.61-.58v0z',
                        'spark'  => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z',
                        'book'   => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
                        'play'   => 'M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z',
                        'star'   => 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z',
                        'help'   => 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z',
                        'cal'    => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
                        'card'   => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
                        'home'   => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
                        'chat'   => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
                        'clip'   => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
                        'pin'    => 'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z',
                        'lock'   => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
                    ];
                    $navMeta = [
                        '/healthcare-services/tms-therapy/' => ['FDA-cleared treatment for depression', 'bolt'],
                        '/healthcare-services/magnetic-eresonance-therapy/' => ['Personalized by your qEEG brain map', 'wave'],
                        '/aba-and-mert-for-autism/' => ['Two therapies working together', 'puzzle'],
                        '/healthcare-services/mert-plus-therapies/' => ['MeRT with complementary therapies', 'spark'],
                        '/tricare-insurance/' => ['TRICARE & military benefits verification', 'card'],
                        '/healthcare-services/depression-therapy/' => ['Including treatment-resistant depression', ''],
                        '/healthcare-services/postpartum-depression-treatment/' => ['A non-medication option for new mothers', ''],
                        '/healthcare-services/ptsd-treatment-with-mert/' => ['Veterans, first responders & survivors', ''],
                        '/healthcare-services/autism-therapy/' => ['EEG-guided support for children & adults', ''],
                        '/healthcare-services/adhd-treatment/' => ['Focus and impulse control', ''],
                        '/healthcare-services/anxiety-treatment/' => ['When worry won’t switch off', ''],
                        '/healthcare-services/ocd-treatment/' => ['Intrusive thoughts and compulsions', ''],
                        '/healthcare-services/traumatic-brain-injury-treatment/' => ['Lingering concussion symptoms', ''],
                        '/healthcare-services/sleep-disorders-treatment/' => ['Insomnia and poor sleep', ''],
                        '/healthcare-services/memory-cognitive-decline-treatment/' => ['Memory loss, MCI and early dementia', ''],
                        '/blog/' => ['Articles and updates from our team', 'chat'],
                        '/research/' => ['Studies and articles, every source linked', 'book'],
                        '/video-resources/' => ['Patient stories and explainers', 'play'],
                        '/reviews/' => ['What patients and families say', 'star'],
                        '/faq/' => ['Answers about MeRT and TMS', 'help'],
                        '/tms-quiz/' => ['See if TMS or MeRT may suit you', 'clip'],
                        '/events-specials/' => ['Open houses, webinars and offers', 'cal'],
                        'https://www.carecredit.com/apply/' => ['Flexible healthcare financing', 'card'],
                        '/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/' => ['Hotels and things to do nearby', 'home'],
                        '/contact/' => ['Call, email or send a message', 'chat'],
                        '/referral/' => ['For physicians and care teams', 'clip'],
                        '/locations/houston-sugar-land-tx/' => ['5501 Cabrera Dr, Sugar Land', 'pin'],
                        '/locations/washington-dc-metro/' => ['2401 Brandermill Blvd, Gambrills', 'pin'],
                        'https://novarahealthcare.clientsecure.me/' => ['Forms, appointments and messages', 'lock'],
                        'https://mymert.health/' => ['Your MeRT treatment portal', 'lock'],
                        'https://www.carecredit.com/go/527JCK/' => ['Financing for the Sugar Land clinic', 'card'],
                        'https://www.carecredit.com/go/586HNV/' => ['Financing for the Gambrills clinic', 'card'],
                    ];
                }
                $isGrid  = $label === 'Conditions';
                $isWide  = count($items) >= 4 && $label !== 'Log In';
                $panelW  = $isGrid ? 'w-[40rem]' : ($isWide ? 'w-[36rem]' : 'w-[24rem]');
                $footer  = [
                    'Treatments' => ['Not sure which is right for you?', 'Book a free consultation', '/contact/#consult'],
                    'Conditions' => ['Not sure where to start?', 'Talk to our team', '/contact/'],
                    'Resources'  => ['Have a question?', 'Talk to our team', '/contact/'],
                    'Locations'  => ['Texas (77479) & Maryland (21054)', 'Contact our team', '/contact/'],
                    'Contact Us' => ['New Patient Coordinator', $site['phone'], 'tel:' . $site['phone_raw']],
                ][$label] ?? null;
                if ($footer && !$navLive($footer[2])) $footer = null;
                ?>
                <div class="invisible absolute top-full translate-y-2 pt-4 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 <?= $panelW ?> <?= $alignRight ? 'right-0' : 'left-1/2 -translate-x-1/2' ?>">
                    <div class="overflow-hidden rounded-[1.75rem] bg-white text-brand-950 shadow-[0_30px_70px_-20px_rgba(6,26,53,.35)] ring-1 ring-brand-900/5">
                        <ul class="p-2.5 <?= $isGrid ? 'columns-2 gap-1 [&>li]:break-inside-avoid' : ($isWide ? 'grid grid-cols-2 gap-1' : 'grid gap-1') ?>">
                            <?php foreach ($items as $item): [$t, $h] = $item; $kids = $item[2] ?? []; [$desc, $ico] = $navMeta[$h] ?? ['', '']; $ext = str_contains(link_attrs($h), '_blank'); ?>
                            <li>
                                <<?= $navLive($h) ? 'a ' . link_attrs($h) : 'span aria-disabled="true"' ?> class="group/item flex items-start gap-3.5 rounded-2xl px-3.5 py-3 transition <?= $navLive($h) ? 'hover:bg-sand-50' : 'pointer-events-none' ?>">
                                    <?php if ($ico): ?>
                                    <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700 ring-1 ring-teal-100 transition group-hover/item:bg-brand-700 group-hover/item:text-white group-hover/item:ring-brand-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $navIcon[$ico] ?>"/></svg></span>
                                    <?php else: ?>
                                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-teal-300 transition group-hover/item:scale-125 group-hover/item:bg-brand-700" aria-hidden="true"></span>
                                    <?php endif; ?>
                                    <span class="min-w-0">
                                        <span class="flex items-center gap-1.5 text-[15px] font-bold leading-snug transition group-hover/item:text-brand-700"><?= e($t) ?><?php if ($ext): ?><span class="text-xs font-semibold text-slate-400" aria-hidden="true">↗</span><?php endif; ?></span>
                                        <?php if ($desc): ?><span class="mt-0.5 block text-[13px] font-medium leading-snug text-slate-500"><?= e($desc) ?></span><?php endif; ?>
                                    </span>
                                </<?= $navLive($h) ? 'a' : 'span' ?>>
                                <?php if ($kids): ?>
                                <ul class="-mt-1 mb-1 ml-[2.15rem] flex flex-wrap gap-1.5 pb-1">
                                    <?php foreach ($kids as [$kt, $kh]): if ($kh === $h) continue; ?>
                                    <li><?php if ($navLive($kh)): ?><a <?= link_attrs($kh) ?> class="inline-flex rounded-full bg-sand-50 px-3 py-1 text-xs font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:bg-brand-700 hover:text-white hover:ring-brand-700"><?= e($kt) ?></a><?php else: ?><span class="inline-flex rounded-full bg-sand-50 px-3 py-1 text-xs font-bold text-brand-800 ring-1 ring-brand-900/10"><?= e($kt) ?></span><?php endif; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if ($footer): ?>
                        <a href="<?= e($footer[2]) ?>" class="group/foot flex items-center justify-between gap-4 border-t border-brand-900/5 bg-sand-50 px-6 py-4 text-sm transition hover:bg-teal-50">
                            <span class="text-slate-500"><?= e($footer[0]) ?></span>
                            <span class="inline-flex items-center gap-2 font-bold text-brand-700"><?= e($footer[1]) ?> <span class="transition group-hover/foot:translate-x-0.5"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg></span></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>

        <div class="flex items-center gap-1.5">
            <a href="tel:<?= e($site['phone_raw']) ?>" class="nav-link hidden h-11 w-11 items-center justify-center rounded-full sm:flex xl:hidden 2xl:flex" aria-label="Call <?= e($site['phone']) ?>" title="<?= e($site['phone']) ?>">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
            </a>
            <a href="#consult" class="nav-cta group hidden items-center gap-2 whitespace-nowrap rounded-full py-1.5 pl-5 pr-1.5 text-sm font-extrabold sm:inline-flex">
                <span class="xl:hidden 2xl:inline">Book a Consultation</span><span class="hidden xl:inline 2xl:hidden">Book Now</span>
                <span class="nav-cta-dot flex h-8 w-8 items-center justify-center rounded-full transition group-hover:translate-x-0.5"><?= $arrow ?></span>
            </a>
            <button id="menu-btn" type="button" class="nav-link inline-flex h-11 w-11 items-center justify-center rounded-full xl:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 8h16M4 16h16"/></svg>
            </button>
        </div>
    </nav>

    <div id="mobile-menu" class="mx-auto mt-2 hidden max-h-[calc(100svh-6rem)] max-w-[88rem] overflow-y-auto rounded-3xl bg-white p-2 shadow-soft ring-1 ring-brand-900/5 xl:hidden">
        <ul class="grid gap-0.5 text-base font-semibold text-brand-950">
            <?php foreach ($nav as [$label, $href, $items]): ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="block rounded-2xl px-4 py-3 hover:bg-brand-50"><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-2xl px-4 py-3 hover:bg-brand-50">
                        <?= e($label) ?>
                        <svg class="h-4 w-4 text-slate-400 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </summary>
                    <ul class="mb-2 ml-4 border-l border-brand-100 pl-2 text-[15px] font-medium text-slate-600">
                        <?php foreach ($items as $item): [$t, $h] = $item; $kids = $item[2] ?? []; ?>
                        <li><?php if ($navLive($h)): ?><a class="block rounded-xl px-4 py-2.5 hover:bg-brand-50 hover:text-brand-800" <?= link_attrs($h) ?>><?= e($t) ?></a><?php else: ?><span class="block px-4 py-2.5"><?= e($t) ?></span><?php endif; ?>
                            <?php if ($kids): ?>
                            <ul class="mb-1 ml-4 border-l border-brand-100 pl-2 text-[14px]">
                                <?php foreach ($kids as [$kt, $kh]): ?>
                                <li><?php if ($navLive($kh)): ?><a class="block rounded-xl px-4 py-2 text-slate-500 hover:bg-brand-50 hover:text-brand-800" <?= link_attrs($kh) ?>><?= e($kt) ?></a><?php else: ?><span class="block px-4 py-2 text-slate-500"><?= e($kt) ?></span><?php endif; ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </li>
            <?php endforeach; ?>
        </ul>
        <div class="mt-2 grid grid-cols-2 gap-2 border-t border-brand-100 p-2 pt-4">
            <a href="tel:<?= e($site['phone_raw']) ?>" class="rounded-full border border-brand-200 py-3 text-center text-sm font-bold text-brand-800">Call <?= e($site['phone']) ?></a>
            <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-extrabold text-white">Book a Consultation</a>
        </div>
    </div>
</header>

<main id="main">

<!-- ===================== Hero (text on image) ===================== -->
<section class="bg-sand-50 px-3 pb-3 pt-24 sm:px-5 sm:pt-28" aria-labelledby="lod-title">
    <div class="relative isolate mx-auto flex min-h-[600px] max-w-[96rem] flex-col overflow-hidden rounded-[2.5rem] bg-brand-950 text-white lg:min-h-[680px]">
        <img src="/assets/img/lodging/sugar-land-memorial-park.jpg" alt="Lake at Sugar Land Memorial Park, Sugar Land, Texas" width="1024" height="539" fetchpriority="high" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
        <div class="absolute inset-0 -z-10 bg-brand-950/45" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-1/2 bg-gradient-to-t from-brand-950/75 to-transparent" aria-hidden="true"></div>

        <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-5 text-center sm:px-8">
            <div class="flex flex-1 flex-col items-center justify-center py-16">
                <p class="hero-in inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-200 ring-1 ring-white/20 backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-300" aria-hidden="true"></span>
                    Traveling for treatment
                </p>
                <h1 id="lod-title" class="hero-in mx-auto mt-7 max-w-5xl text-balance font-display text-[2.6rem] font-normal leading-[1.02] tracking-[-0.03em] [text-shadow:0_2px_30px_rgba(6,26,53,.5)] [animation-delay:.1s] sm:text-6xl lg:text-[5rem]">
                    Places to stay &amp; things to do in <em class="text-teal-200">Sugar Land, Texas</em>
                </h1>
                <p class="hero-in mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-white/90 [text-shadow:0_1px_16px_rgba(6,26,53,.6)] [animation-delay:.2s] sm:text-xl">
                    Many families travel to our Sugar Land clinic for MeRT and TMS. Here’s where to stay nearby, and how to enjoy your downtime between sessions.
                </p>
                <div class="hero-in mt-9 flex w-full flex-col justify-center gap-3 [animation-delay:.3s] sm:w-auto sm:flex-row">
                    <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2.5 pl-7 pr-2.5 font-extrabold text-brand-950 shadow-soft transition hover:bg-white">
                        Plan Your Visit &amp; Free Consultation
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                    </a>
                    <a href="#hotels" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/15 px-7 py-3.5 font-bold ring-1 ring-white/30 backdrop-blur transition hover:bg-white/25">Find a nearby hotel</a>
                    <a href="#things-to-do" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 px-7 py-3.5 font-bold ring-1 ring-white/25 backdrop-blur transition hover:bg-white/20">Things to do</a>
                </div>
            </div>

            <dl class="hero-in mb-6 grid grid-cols-2 overflow-hidden rounded-3xl bg-white/10 text-left ring-1 ring-white/15 backdrop-blur-md [animation-delay:.4s] lg:grid-cols-4">
                <?php foreach ([
                    [count($hotels) . ' hotels', 'from $' . min(array_column($hotels, 2)) . ' a night'],
                    [min(array_column($hotels, 4)) . ' miles', 'closest hotel to our clinic'],
                    [count($attractions) . ' attractions', 'for adults and kids'],
                    ['2 free', 'parks in Houston'],
                ] as $i => [$big, $small]): ?>
                <div class="px-5 py-5 sm:px-7 <?= $i % 2 ? 'border-l border-white/15' : '' ?> <?= $i >= 2 ? 'border-t border-white/15 lg:border-t-0' : '' ?> <?= $i === 2 ? 'lg:border-l' : '' ?>">
                    <dt class="font-display text-xl sm:text-2xl"><?= e($big) ?></dt>
                    <dd class="mt-1 text-sm text-white/65"><?= e($small) ?></dd>
                </div>
                <?php endforeach; ?>
            </dl>
            <p class="mb-4 text-right text-[11px] text-white/45">Photo: “Sugar Land Memorial Park” by <a href="https://www.flickr.com/photos/78147607@N00/29982498377" target="_blank" rel="noopener" class="underline">euthman</a>, <a href="https://creativecommons.org/licenses/by/2.0/" target="_blank" rel="noopener" class="underline">CC BY 2.0</a></p>
        </div>
    </div>
</section>
<?php
$aeoSummary = [
    'eyebrow' => 'Out-of-town patient guide',
    'title' => 'Visiting Sugar Land, Texas for MeRT or TMS Therapy',
    'summary' => 'Families regularly travel from across Texas and out of state to Novara Healthcare in Sugar Land (5501 Cabrera Dr Suite 503, Sugar Land, TX 77479). Weekday treatment cycles typically run Monday through Friday for 2 to 6 weeks, with hotels starting 2.2 miles from the clinic.',
    'facts' => [
        ['Clinic Address', '5501 Cabrera Dr Suite 503, Sugar Land, TX 77479'],
        ['Closest Lodging', 'Fairfield Inn & Suites (2.2 mi) & Spark by Hilton (2.3 mi)'],
        ['Treatment Hours', 'Monday–Friday, 9:00 AM – 5:00 PM'],
        ['Travel Help', 'Our coordinator helps schedule qEEG before you travel'],
    ],
    'primaryCta' => ['#consult', 'Schedule Pre-Travel Consultation'],
    'secondaryCta' => ['/locations/houston-sugar-land-tx/', 'View Sugar Land Clinic Details'],
];
include __DIR__ . '/partials/aeo-summary.php';
?>

<!-- ===================== Hotels ===================== -->
<section id="hotels" class="scroll-mt-24 bg-white py-20 lg:py-28" aria-labelledby="hotels-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Places to stay', 'Sorted by distance to our clinic'); ?>
        <div class="mt-10 grid items-end gap-6 lg:grid-cols-12">
            <h2 id="hotels-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:col-span-7">Hotels near <em class="text-teal-600">our clinic.</em></h2>
            <div class="reveal lg:col-span-5">
                <p class="leading-relaxed text-slate-600">Nearby options with their nightly price range and driving distance to Novara Healthcare at <?= e($clinic) ?>.</p>
                <div class="mt-4 inline-flex rounded-full bg-sand-50 p-1 ring-1 ring-brand-900/10" role="group" aria-label="Sort hotels">
                    <button type="button" data-sort="distance" aria-pressed="true" class="sort-btn rounded-full px-4 py-2 text-sm font-bold text-brand-800 transition">Closest first</button>
                    <button type="button" data-sort="price" aria-pressed="false" class="sort-btn rounded-full px-4 py-2 text-sm font-bold text-brand-800 transition">Lowest price</button>
                </div>
            </div>
        </div>

        <ol id="hotel-list" class="mt-12 grid gap-4 md:grid-cols-2">
            <?php foreach ($hotels as $i => [$name, $addr, $lo, $hi, $mi]): ?>
            <li class="hotel" data-distance="<?= $mi ?>" data-price="<?= $lo ?>" data-order="<?= $i ?>">
                <article class="flex h-full items-start gap-5 rounded-[1.75rem] bg-sand-50 p-6 ring-1 ring-brand-900/5 transition hover:bg-white hover:shadow-soft sm:p-7">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-2xl <?= $mi < 5 ? 'bg-brand-950 text-white' : 'bg-white text-brand-950 ring-1 ring-brand-900/10' ?>">
                        <span class="font-display text-xl leading-none"><?= e($mi) ?></span>
                        <span class="mt-1 text-[10px] font-bold uppercase tracking-wider <?= $mi < 5 ? 'text-teal-300' : 'text-slate-400' ?>">miles</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-1">
                            <h3 class="font-display text-xl leading-snug text-brand-950"><?= e($name) ?></h3>
                            <p class="whitespace-nowrap font-bold text-brand-800">$<?= $lo ?>–$<?= $hi ?><span class="text-xs font-semibold text-slate-400"> /night</span></p>
                        </div>
                        <p class="mt-1 text-sm text-slate-600"><?= e($addr) ?></p>
                        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm font-bold">
                            <a href="<?= e($mapsUrl($name . ', ' . $addr)) ?>" target="_blank" rel="noopener" class="text-brand-700 hover:text-teal-600">View on map ↗</a>
                            <a href="https://www.google.com/maps/dir/?api=1&amp;origin=<?= e(rawurlencode($name . ', ' . $addr)) ?>&amp;destination=<?= e(rawurlencode($clinic)) ?>" target="_blank" rel="noopener" class="text-brand-700 hover:text-teal-600">Route to clinic ↗</a>
                        </div>
                    </div>
                </article>
            </li>
            <?php endforeach; ?>
        </ol>
        <p class="mt-8 text-xs leading-relaxed text-slate-500">Prices are approximate and change with dates and availability, so please check with the hotel before booking. Novara Healthcare isn’t affiliated with these hotels.</p>
    </div>
</section>

<!-- ===================== Things to do ===================== -->
<section id="things-to-do" class="scroll-mt-24 bg-sand-50 py-20 lg:py-28" aria-labelledby="todo-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Things to see & do', 'For adults and kiddos'); ?>
        <div class="mt-10 grid items-end gap-6 lg:grid-cols-12">
            <h2 id="todo-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:col-span-6">Make time for <em class="text-teal-600">some fun.</em></h2>
            <div class="reveal flex flex-wrap gap-2 lg:col-span-6 lg:justify-end" role="group" aria-label="Filter attractions">
                <?php foreach ($cats as $key => $name): $n = $key === 'all' ? count($attractions) : count(array_filter($attractions, fn($a) => $a[3] === $key)); ?>
                <button type="button" data-filter="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>" class="filter-btn inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:ring-brand-700">
                    <?= e($name) ?> <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs text-brand-700"><?= $n ?></span>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($attractions as [$name, $addr, $price, $cat]): ?>
            <li class="attraction" data-cat="<?= e($cat) ?>">
                <a href="<?= e($mapsUrl($name . ', ' . $addr . ', TX')) ?>" target="_blank" rel="noopener" class="group flex h-full flex-col rounded-[1.5rem] bg-white p-6 ring-1 ring-brand-900/5 transition hover:-translate-y-1 hover:shadow-soft">
                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] <?= $cat === 'free' ? 'text-teal-600' : 'text-slate-400' ?>"><?= e($cats[$cat]) ?></span>
                    <span class="mt-3 font-display text-xl leading-snug text-brand-950"><?= e($name) ?></span>
                    <span class="mt-2 text-sm text-slate-500"><?= e($addr) ?></span>
                    <span class="mt-auto pt-5">
                        <span class="block text-sm font-semibold <?= $cat === 'free' ? 'text-teal-700' : 'text-brand-900' ?>"><?= e($price) ?></span>
                        <span class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-brand-700 group-hover:text-teal-600">Open in Maps ↗</span>
                    </span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <p class="mt-8 text-xs leading-relaxed text-slate-500">Ticket prices are approximate and may have changed, so check before you go. We Rock The Spectrum, where we hosted our <a href="/events-specials/" class="underline underline-offset-2">open play day</a>, is a kids’ gym for children of all abilities.</p>
    </div>
</section>

<!-- ===================== Plan your trip ===================== -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="plan-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Plan your trip', 'Helpful resources'); ?>
        <div class="mt-10 grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 id="plan-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">Everything else <em class="text-teal-600">you’ll need.</em></h2>
                <ul class="mt-8 space-y-3" data-stagger>
                    <?php foreach ($planning as [$t, $d, $h]): ?>
                    <li class="reveal">
                        <a href="<?= e($h) ?>" target="_blank" rel="noopener" class="group flex items-center justify-between gap-4 rounded-[1.5rem] bg-sand-50 p-5 ring-1 ring-brand-900/5 transition hover:bg-brand-50">
                            <span>
                                <span class="block font-display text-xl text-brand-950"><?= e($t) ?></span>
                                <span class="mt-1 block text-sm text-slate-600"><?= e($d) ?></span>
                            </span>
                            <span class="text-brand-700 transition group-hover:translate-x-0.5" aria-hidden="true">↗</span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- First steps -->
            <div class="reveal rounded-[2rem] bg-brand-950 p-8 text-white sm:p-10 lg:col-span-7">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Before you travel</p>
                <h3 class="mt-4 font-display text-3xl sm:text-4xl">No decisions needed yet.</h3>
                <p class="mt-4 max-w-xl leading-relaxed text-brand-100/75">You don’t need to decide now whether MeRT is the right therapy. There are a few steps to find out first.</p>
                <ol class="mt-8 space-y-5">
                    <?php foreach ($steps as $i => [$t, $d]): ?>
                    <li class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 font-display text-lg text-teal-300 ring-1 ring-white/15"><?= $i + 1 ?></span>
                        <div><p class="font-semibold"><?= e($t) ?></p><p class="mt-1 text-sm leading-relaxed text-brand-100/65"><?= e($d) ?></p></div>
                    </li>
                    <?php endforeach; ?>
                </ol>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2 pl-6 pr-2 font-extrabold text-brand-950 transition hover:bg-white">
                        Talk to our coordinator
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                    </a>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center rounded-full bg-white/10 px-6 py-3.5 font-semibold ring-1 ring-white/25 transition hover:bg-white/20"><?= e($site['phone']) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php novara_render_faq_section($travelFaqs, 'Out-of-town patient stay FAQ.', 'Travel & Stay FAQ', 'bg-white'); ?>

<?php
$consultCfg = [
    'bg' => 'bg-sand-50',
    'eyebrow' => 'Travel planning & consultation',
    'title' => 'Planning a visit to <em class="text-teal-300">Sugar Land?</em>',
    'text' => 'Request a free pre-travel consultation below. Our New Patient Coordinator can walk you through qEEG scheduling, timelines, and CareCredit financing before you book lodging.',
];
include __DIR__ . '/partials/consult-form.php';
?>

</main>

<!-- ===================== Footer ===================== -->
<footer class="relative overflow-hidden bg-sand-50 pt-14 text-slate-600">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-12 border-b border-brand-900/10 pb-14 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="/" class="inline-block" aria-label="Novara Healthcare home">
                    <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare" width="300" height="233" loading="lazy" class="h-20 w-auto">
                </a>
                <p class="mt-6 max-w-xs leading-relaxed">Empowering minds, reshaping lives. Personalized MeRT and TMS therapy in Houston &amp; Sugar Land, TX and the Washington DC Metro.</p>
                <div class="mt-6 flex gap-2">
                    <?php foreach ([
                        ['Facebook', 'https://www.facebook.com/people/Novara-Health-Care-Brain-Treatment-Center/61570570193895/', '<path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.3H8v3h2.6V21h2.9z" fill="currentColor"/>'],
                        ['Instagram', 'https://www.instagram.com/novarahealthcare/', '<rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>'],
                        ['YouTube', 'https://www.youtube.com/channel/UCRsvjw4q4qIRSTEjH_bNqHg', '<path d="M21.6 7.2a2.5 2.5 0 00-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 002.4 7.2 26 26 0 002 12a26 26 0 00.4 4.8 2.5 2.5 0 001.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 001.8-1.8A26 26 0 0022 12a26 26 0 00-.4-4.8zM10 15V9l5.2 3L10 15z" fill="currentColor"/>'],
                    ] as [$n, $h, $svg]): ?>
                    <a href="<?= e($h) ?>" target="_blank" rel="noopener" aria-label="<?= $n ?>" class="flex h-11 w-11 items-center justify-center rounded-full text-brand-800 ring-1 ring-brand-900/15 transition hover:bg-brand-700 hover:text-white hover:ring-brand-700"><svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true"><?= $svg ?></svg></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <nav aria-label="Treatments" class="lg:col-span-2 lg:col-start-6">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Treatments</h2>
                <ul class="mt-5 space-y-3 font-medium text-brand-950">
                    <li><a class="hover:text-teal-600" href="/healthcare-services/magnetic-eresonance-therapy/">MeRT Therapy</a></li>
                    <li><a class="hover:text-teal-600" href="/healthcare-services/tms-therapy/">TMS Therapy</a></li>
                    <li><a class="hover:text-teal-600" href="/healthcare-services/autism-therapy/">Autism Therapy</a></li>
                    <li><a class="hover:text-teal-600" href="/healthcare-services/depression-therapy/">Depression Therapy</a></li>
                    <li><a class="hover:text-teal-600" href="/healthcare-services/ptsd-treatment-with-mert/">PTSD Treatment</a></li>
                </ul>
            </nav>
            <nav aria-label="Quick links" class="lg:col-span-2">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Novara</h2>
                <ul class="mt-5 space-y-3 font-medium text-brand-950">
                    <li><a class="hover:text-teal-600" href="/about/">About us</a></li>
                    <li><a class="hover:text-teal-600" href="/research/">Research</a></li>
                    <li><a class="hover:text-teal-600" href="/video-resources/">Video resources</a></li>
                    <li><a class="hover:text-teal-600" href="/events-specials/">Events &amp; specials</a></li>
                    <li><a class="hover:text-teal-600" href="/contact/">Contact us</a></li>
                    <li><a class="hover:text-teal-600" href="/referral/">Referral form</a></li>
                </ul>
            </nav>
            <div class="lg:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Visit</h2>
                <address class="mt-5 space-y-4 not-italic text-brand-950">
                    <p>5501 Cabrera Dr Suite 503<br>Sugar Land, TX 77479<br><a href="tel:+17138184809" class="font-bold text-brand-700 hover:underline">(713) 818-4809</a></p>
                    <p>2401 Brandermill Suite 330<br>Gambrills, MD 21054<br><a href="tel:+13014791341" class="font-bold text-brand-700 hover:underline">(301) 479-1341</a></p>
                </address>
                <a href="https://www.carecredit.com/apply/" target="_blank" rel="noopener" class="mt-6 inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:bg-brand-700 hover:text-white">Apply for CareCredit &rarr;</a>
            </div>
        </div>

        <?php include __DIR__ . '/partials/footer-areas.php'; ?>

        <div class="flex flex-col items-center justify-between gap-3 py-6 text-sm sm:flex-row">
            <p>&copy; <?= date('Y') ?> Novara Healthcare. All rights reserved.</p>
            <ul class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                <li><a class="hover:text-brand-900" href="/disclaimer/">Disclaimer</a></li>
                <li><a class="hover:text-brand-900" href="/privacy/">Privacy</a></li>
                <li><a class="hover:text-brand-900" href="/terms/">Terms</a></li>
                <li><a class="nv-consent-open hover:text-brand-900" href="/privacy/#cookies">Do Not Sell or Share My Personal Information</a></li>
            </ul>
        </div>
    </div>
    <p class="pointer-events-none select-none text-center font-display text-[24vw] font-normal leading-[.72] tracking-[-0.04em] text-brand-900/[.06]" aria-hidden="true">Novara</p>
</footer>

<!-- Mobile sticky CTA -->
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-2 border-t border-brand-100 bg-white/95 p-3 backdrop-blur sm:hidden">
    <a href="tel:<?= e($site['phone_raw']) ?>" class="rounded-full border border-brand-200 py-3 text-center text-sm font-bold text-brand-800">Call Now</a>
    <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-extrabold text-white">Free Consultation</a>
</div>
<div class="h-20 sm:hidden" aria-hidden="true"></div>

<script>
    // Mobile menu
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open);
    });
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { menu.classList.add('hidden'); btn.setAttribute('aria-expanded', 'false'); }));

    // Reveal on scroll (children of [data-stagger] enter one after another)
    document.querySelectorAll('[data-stagger]').forEach(group => {
        group.querySelectorAll(':scope > .reveal, :scope > li > .reveal').forEach((el, i) => {
            if (!el.style.transitionDelay) el.style.transitionDelay = (i * 110) + 'ms';
        });
    });
    const io = new IntersectionObserver((entries) => {
        entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
    // Hotels: sort by distance or price
    const hotelList = document.getElementById('hotel-list');
    document.querySelectorAll('.sort-btn').forEach(b => b.addEventListener('click', () => {
        document.querySelectorAll('.sort-btn').forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
        const key = b.dataset.sort;
        [...hotelList.children].sort((x, y) => (+x.dataset[key] - +y.dataset[key]) || (+x.dataset.order - +y.dataset.order)).forEach(li => hotelList.appendChild(li));
    }));

    // Attractions: filter by category
    const aBtns = document.querySelectorAll('.filter-btn');
    aBtns.forEach(b => b.addEventListener('click', () => {
        aBtns.forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
        document.querySelectorAll('.attraction').forEach(li => li.hidden = b.dataset.filter !== 'all' && li.dataset.cat !== b.dataset.filter);
    }));
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
