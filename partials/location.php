<?php
/**
 * Novara Healthcare — shared clinic location template.
 * Included by locations-sugar-land.php and locations-gambrills.php, which set $loc.
 * Same design system as the homepage: Tailwind (CDN), Fraunces + Manrope, brand / teal / sand palette.
 * Content from novarahc.com/locations/houston-sugar-land-tx/ and /locations/washington-dc-metro/.
 */

require_once __DIR__ . '/seo-head.php';
$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => '(713) 818-4809',
    'phone_raw' => '+17138184809',
    'email'     => 'info@novarahealthtx.com',
    'logo'      => 'https://novarahc.com/assets/img/novara-logo.png',
    'favicon'   => 'https://novarahc.com/assets/img/favicon-192.png',
];
// Location pages show the clinic's own phone number (header, sticky CTA, footer).
$site['phone'] = $loc['phone'];
$site['phone_raw'] = $loc['phone_raw'];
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

/* Page data comes from the location file that includes this template ($loc). */
$page = [
    'url'      => $site['url'] . $loc['path'],
    'title'    => $loc['title'],
    'desc'     => $loc['desc'],
    'keywords' => $loc['keywords'] ?? ('psychiatry ' . $loc['city'] . ', medication management ' . $loc['city'] . ', depression care ' . $loc['locality'] . ', TRICARE PTSD psychiatry, TMS therapy ' . $loc['city']),
    'image'    => rtrim($site['url'], '/') . $loc['hero'],
];

/* ---------- Structured data ---------- */
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'MedicalWebPage',
            '@id'         => $page['url'] . '#webpage',
            'url'         => $page['url'],
            'name'        => $page['title'],
            'description' => $page['desc'],
            'isPartOf'    => ['@id' => $site['url'] . '#website'],
            'about'       => ['@id' => $page['url'] . '#clinic'],
            'primaryImageOfPage' => $page['image'],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $page['url'] . '#clinic',
            'name'      => 'Novara Healthcare — ' . $loc['city'],
            'parentOrganization' => ['@id' => $site['url'] . '#clinic'],
            'url'       => $page['url'],
            'image'     => array_map(fn($g) => rtrim($site['url'], '/') . $g[0], array_merge($loc['gallery'], $loc['tour'] ?? [])),
            'logo'      => $site['logo'],
            'telephone' => $loc['phone_raw'],
            'email'     => $loc['email'],
            'priceRange'=> 'Free consultation',
            'paymentAccepted' => 'HSA, CareCredit, Credit Card, Debit Card',
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => $loc['street'], 'addressLocality' => $loc['locality'], 'addressRegion' => $loc['region'], 'postalCode' => $loc['zip'], 'addressCountry' => 'US'],
            'geo'       => ['@type' => 'GeoCoordinates', 'latitude' => $loc['geo'][0], 'longitude' => $loc['geo'][1]],
            'hasMap'    => $loc['mapLink'],
            'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => $loc['opens'], 'closes' => $loc['closes']]],
            'areaServed' => array_map(fn($a) => ['@type' => 'Place', 'name' => $a], $loc['areas']),
            'availableService' => [
                ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)'],
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)'],
                ['@type' => 'MedicalTest', 'name' => 'Quantitative EEG (qEEG) brain mapping'],
            ],
            'employee'  => ['@type' => 'Physician', 'name' => 'Gabriel N. Agbanyim, MD', 'jobTitle' => 'Medical Director'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $loc['faqs']),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => $site['url'] . 'contact/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $loc['crumb'], 'item' => $page['url']],
            ],
        ],
    ],
];
$schema = novara_enrich_schema($schema, $page['keywords']);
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
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="<?= e($page['url']) ?>">
<?php novara_seo_meta([
    'keywords'   => $page['keywords'],
    'geo_region' => 'US-' . $loc['region'],
    'geo_place'  => $loc['cityline'],
    'geo_pos'    => $loc['geo'][0] . ';' . $loc['geo'][1],
]); ?>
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
    <link rel="preload" as="image" href="<?= e($loc['hero']) ?>" fetchpriority="high">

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
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Contact' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Contact' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Contact' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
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
            <a href="#consult" class="nav-cta group hidden items-center gap-2 whitespace-nowrap rounded-full py-1.5 pl-5 pr-1.5 text-sm font-bold sm:inline-flex">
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
            <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-bold text-white">Book a Consultation</a>
        </div>
    </div>
</header>

<main id="main">

<!-- ===================== Hero (text on image) ===================== -->
<section class="bg-sand-50 px-3 pb-3 pt-24 sm:px-5 sm:pt-28" aria-labelledby="loc-title">
    <div class="relative isolate mx-auto flex min-h-[640px] max-w-[96rem] flex-col overflow-hidden rounded-[2.5rem] bg-brand-950 text-white lg:min-h-[720px]">
        <img src="<?= e($loc['hero']) ?>" alt="Novara Healthcare clinic, <?= e($loc['city']) ?>" width="1360" height="1020" fetchpriority="high" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover <?= e($loc['heroPos']) ?>">
        <div class="absolute inset-0 -z-10 bg-brand-950/50" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-1/2 bg-gradient-to-t from-brand-950/80 to-transparent" aria-hidden="true"></div>

        <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-5 text-center sm:px-8">
            <nav aria-label="Breadcrumb" class="hero-in flex justify-center pt-8 text-sm text-white/65">
                <ol class="flex flex-wrap items-center justify-center gap-2">
                    <li><a href="/" class="hover:text-white">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="/contact/" class="hover:text-white">Contact</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-semibold text-white"><?= e($loc['crumb']) ?></li>
                </ol>
            </nav>
            <div class="flex flex-1 flex-col items-center justify-center py-14">
                <p class="hero-in inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-200 ring-1 ring-white/20 backdrop-blur [animation-delay:.05s]">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-300" aria-hidden="true"></span>
                    <?= e($loc['eyebrow']) ?>
                </p>
                <h1 id="loc-title" class="hero-in mx-auto mt-7 max-w-5xl text-balance font-display text-[2.6rem] font-normal leading-[1.02] tracking-[-0.03em] [text-shadow:0_2px_30px_rgba(6,26,53,.5)] [animation-delay:.1s] sm:text-6xl lg:text-[5rem]">
                    <?= $loc['h1'] ?>
                </h1>
                <p class="hero-in mx-auto mt-6 max-w-3xl text-lg leading-relaxed text-white/90 [text-shadow:0_1px_16px_rgba(6,26,53,.6)] [animation-delay:.2s] sm:text-xl"><?= e($loc['lead']) ?></p>
                <div class="hero-in mt-9 flex w-full flex-col justify-center gap-3 [animation-delay:.3s] sm:w-auto sm:flex-row">
                    <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2 pl-7 pr-2 font-extrabold text-brand-950 shadow-xl ring-2 ring-white/25 transition hover:bg-white">
                        Book Your Free Consultation
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5 group-hover:bg-brand-700"><?= $arrow ?></span>
                    </a>
                    <a href="tel:<?= e($loc['phone_raw']) ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/15 px-7 py-3.5 font-extrabold ring-1 ring-white/40 backdrop-blur transition hover:bg-white/25">Call <?= e($loc['phone']) ?></a>
                    <a href="#map" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 px-6 py-3.5 font-bold ring-1 ring-white/30 backdrop-blur transition hover:bg-white/20">Interactive Map &darr;</a>
                </div>
                <p class="hero-in mt-4 text-xs font-bold uppercase tracking-[0.16em] text-teal-200/90 [animation-delay:.35s]"><?= e($loc['street']) ?> · Insurance &amp; CareCredit accepted</p>
            </div>

            <dl class="hero-in mb-8 grid grid-cols-2 overflow-hidden rounded-3xl bg-white/10 text-left ring-1 ring-white/15 backdrop-blur-md [animation-delay:.4s] lg:grid-cols-4">
                <?php foreach ([
                    ['Address', $loc['street'], $loc['cityline']],
                    ['Hours', $loc['hoursShort'], 'Sat–Sun closed'],
                    ['Call', $loc['phone'], 'New Patient Coordinator'],
                    ['First visit', 'Free consultation', 'No obligation, just answers'],
                ] as $i => [$label, $big, $small]): ?>
                <div class="px-5 py-5 sm:px-7 <?= $i % 2 ? 'border-l border-white/15' : '' ?> <?= $i >= 2 ? 'border-t border-white/15 lg:border-t-0' : '' ?> <?= $i === 2 ? 'lg:border-l' : '' ?>">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-200/80"><?= e($label) ?></dt>
                    <dd class="mt-1.5 font-display text-lg sm:text-xl"><?= e($big) ?></dd>
                    <dd class="mt-0.5 text-sm text-white/60"><?= e($small) ?></dd>
                </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </div>
</section>

<?php
if (!empty($loc['aeo'])) {
    $aeo = $loc['aeo'];
    include __DIR__ . '/aeo-summary.php';
}
?>

<!-- ===================== Welcome + gallery ===================== -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="welcome-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label($loc['welcomeLabel'], $loc['cityline']); ?>
        <div class="mt-10 grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 id="welcome-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl"><?= $loc['welcomeTitle'] ?></h2>
                <?php foreach ($loc['welcome'] as $p): ?>
                <p class="reveal mt-5 text-lg leading-relaxed text-slate-600"><?= e($p) ?></p>
                <?php endforeach; ?>
                <ul class="reveal mt-8 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($loc['highlights'] as $h): ?>
                    <li class="flex items-start gap-3 rounded-2xl bg-sand-50 p-4 text-sm font-semibold text-brand-950 ring-1 ring-brand-900/5">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal-300 text-brand-950"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></span>
                        <?= e($h) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php if (!empty($loc['tour'])): [$src, $alt, $w, $h] = $loc['gallery'][0]; ?>
            <!-- Feature photo + link to the tour -->
            <figure class="reveal relative lg:col-span-6 lg:col-start-7" data-anim="wipe">
                <button type="button" data-photo="0" class="group block w-full overflow-hidden rounded-[2rem]" aria-label="Enlarge photo: <?= e($loc['galleryCaption']) ?>">
                    <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" width="<?= $w ?>" height="<?= $h ?>" loading="lazy" decoding="async" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.03] sm:aspect-[5/6] lg:aspect-[4/5]">
                </button>
                <a href="#tour" class="absolute bottom-5 left-5 flex items-center gap-3 rounded-full bg-white/95 py-2 pl-2 pr-5 text-sm font-bold text-brand-950 shadow-soft backdrop-blur transition hover:bg-teal-50">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-700 text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg></span>
                    Tour the clinic · <?= count($loc['tour']) + 1 ?> photos
                </a>
            </figure>
            <?php else: ?>
            <!-- Clinic gallery -->
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:col-span-7" data-stagger>
                <?php foreach ($loc['gallery'] as $i => [$src, $alt, $w, $h]): ?>
                <figure class="reveal <?= $i === 0 ? 'col-span-2' : '' ?> overflow-hidden rounded-[1.5rem] bg-sand-50" data-anim="zoom">
                    <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" width="<?= $w ?>" height="<?= $h ?>" loading="lazy" decoding="async" class="<?= $i === 0 ? 'aspect-[16/9]' : 'aspect-[4/5]' ?> h-full w-full object-cover">
                </figure>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($loc['tour'])): $tourAll = array_merge([[$loc['gallery'][0][0], $loc['gallery'][0][1], $loc['gallery'][0][2], $loc['gallery'][0][3], $loc['galleryCaption'], '']], $loc['tour']); ?>
<!-- ===================== Clinic tour ===================== -->
<section id="tour" class="scroll-mt-24 bg-white pb-20 lg:pb-28" aria-labelledby="tour-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Tour our clinic', $loc['street']); ?>
        <div class="mt-10 grid items-end gap-6 lg:grid-cols-12">
            <h2 id="tour-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:col-span-7">A calm space, <em class="text-teal-600">designed for comfort.</em></h2>
            <p class="reveal text-lg leading-relaxed text-slate-600 lg:col-span-5">Take a look inside before your first visit, from our welcoming lounge to the quiet rooms where treatment happens.</p>
        </div>
        <ul class="mt-12 grid auto-rows-[150px] grid-cols-2 gap-3 sm:auto-rows-[200px] sm:gap-4 lg:grid-cols-4" data-stagger>
            <?php foreach ($loc['tour'] as $i => [$src, $alt, $w, $h, $cap, $span]): ?>
            <li class="reveal <?= e($span) ?>" data-anim="zoom">
                <button type="button" data-photo="<?= $i + 1 ?>" class="group relative block h-full w-full overflow-hidden rounded-[1.5rem] bg-sand-50 text-left" aria-label="Enlarge photo: <?= e($cap) ?>">
                    <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" width="<?= $w ?>" height="<?= $h ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    <span class="absolute inset-0 bg-gradient-to-t from-brand-950/70 via-brand-950/0 to-transparent opacity-80 transition group-hover:opacity-100" aria-hidden="true"></span>
                    <span class="absolute inset-x-4 bottom-4 flex items-center justify-between gap-3 text-white">
                        <span class="font-display text-lg leading-tight sm:text-xl"><?= e($cap) ?></span>
                        <span class="flex h-8 w-8 shrink-0 scale-90 items-center justify-center rounded-full bg-white/20 opacity-0 backdrop-blur transition group-hover:scale-100 group-hover:opacity-100" aria-hidden="true"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg></span>
                    </span>
                </button>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Photo lightbox -->
<dialog id="photo-dialog" class="m-auto max-h-[94vh] w-[min(94vw,72rem)] max-w-none overflow-visible bg-transparent p-0 backdrop:bg-brand-950/90" aria-label="Clinic photos">
    <figure class="relative">
        <img id="photo-img" src="" alt="Location photo" class="mx-auto max-h-[82vh] w-auto rounded-2xl object-contain">
        <figcaption class="mt-4 flex items-center justify-between gap-4 text-white">
            <span id="photo-cap" class="font-display text-xl"></span>
            <span id="photo-count" class="text-sm text-white/60"></span>
        </figcaption>
    </figure>
    <button type="button" id="photo-prev" class="absolute left-2 top-[41vh] flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-brand-950 shadow-lg hover:bg-white sm:-left-16" aria-label="Previous photo"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg></button>
    <button type="button" id="photo-next" class="absolute right-2 top-[41vh] flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-brand-950 shadow-lg hover:bg-white sm:-right-16" aria-label="Next photo"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></button>
    <button type="button" id="photo-close" class="absolute -top-14 right-0 flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white ring-1 ring-white/25 hover:bg-white/25" aria-label="Close">✕</button>
    <script type="application/json" id="photo-data"><?= json_encode(array_map(fn($t) => ['src' => $t[0], 'alt' => $t[1], 'cap' => $t[4]], $tourAll), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</dialog>
<?php endif; ?>

<!-- ===================== Services ===================== -->
<section class="bg-sand-50 py-20 lg:py-28" aria-labelledby="services-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Healthcare services', $loc['city']); ?>
        <div class="mt-10 grid items-end gap-6 lg:grid-cols-12">
            <h2 id="services-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:col-span-7"><?= $loc['servicesTitle'] ?></h2>
            <p class="reveal text-lg leading-relaxed text-slate-600 lg:col-span-5">We combine compassion with cutting-edge technology to provide comprehensive, accessible healthcare designed to meet the unique needs of each individual.</p>
        </div>
        <ul class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-<?= count($loc['services']) ?>" data-stagger>
            <?php foreach ($loc['services'] as [$t, $d, $h]): ?>
            <li class="reveal">
                <a href="<?= e($h) ?>" class="group flex h-full flex-col rounded-[1.75rem] bg-white p-7 ring-1 ring-brand-900/5 transition hover:-translate-y-1 hover:shadow-soft">
                    <span class="font-display text-2xl text-brand-950"><?= e($t) ?></span>
                    <span class="mt-3 text-sm leading-relaxed text-slate-600"><?= e($d) ?></span>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-bold text-brand-700 group-hover:text-teal-600">Learn more <?= $arrow ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php if (!empty($loc['journey'])): ?>
<!-- ===================== Journey ===================== -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="journey-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Your treatment journey', count($loc['journey']) . ' steps'); ?>
        <h2 id="journey-title" class="reveal mt-10 max-w-3xl text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">What to expect at <em class="text-teal-600"><?= e($loc['journeyName']) ?>.</em></h2>
        <ol class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
            <?php foreach ($loc['journey'] as $i => [$t, $d]): ?>
            <li class="reveal relative rounded-[1.75rem] bg-sand-50 p-7 ring-1 ring-brand-900/5">
                <span class="font-display text-5xl text-teal-500/80">0<?= $i + 1 ?></span>
                <p class="mt-5 font-display text-2xl text-brand-950"><?= e($t) ?></p>
                <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= e($d) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<!-- ===================== Conditions ===================== -->
<section class="relative overflow-hidden bg-brand-950 py-20 text-white lg:py-28" aria-labelledby="cond-title">
    <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-teal-500/15 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Conditions treated', count($loc['conditions']) . ' conditions', true); ?>
        <div class="mt-10 grid items-end gap-6 lg:grid-cols-12">
            <h2 id="cond-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] sm:text-5xl lg:col-span-7"><?= $loc['condTitle'] ?></h2>
            <p class="reveal text-lg leading-relaxed text-brand-100/70 lg:col-span-5"><?= e($loc['condLead']) ?></p>
        </div>
        <ul class="mt-12 flex flex-wrap gap-3" data-stagger>
            <?php foreach ($loc['conditions'] as [$c, $href]): ?>
            <li class="reveal">
                <?php if ($href): ?>
                <a href="<?= e($href) ?>" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 font-semibold text-brand-950 transition hover:bg-teal-100"><?= e($c) ?> <span class="text-brand-700" aria-hidden="true">→</span></a>
                <?php else: ?>
                <span class="inline-flex rounded-full px-5 py-3 font-semibold text-white/85 ring-1 ring-white/20"><?= e($c) ?></span>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
        <p class="reveal mt-8 text-xs leading-relaxed text-white/45">TMS is FDA-cleared for major depressive disorder and OCD; other uses are off-label. Results vary from person to person.</p>
        <?php
        require_once __DIR__ . '/condloc-data.php';
        $clHubKey = $loc['region'] === 'TX' ? 'tx' : 'md';
        $clList = array_filter($condLocPages, fn($v) => $v['hub'] === $clHubKey);
        ?>
        <div class="reveal mt-10 border-t border-white/10 pt-8">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-teal-300"><?= e($loc['city']) ?> Specialty Condition Pages</p>
            <ul class="mt-4 grid gap-2.5 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($clList as $clItem): ?>
                <li><a href="/<?= e($clItem['path']) ?>" class="flex items-center justify-between rounded-xl bg-white/10 px-4 py-2.5 font-semibold text-white ring-1 ring-white/15 transition hover:bg-teal-300 hover:text-brand-950"><span><?= e($clItem['cond']['short']) ?> in <?= e($loc['short']) ?></span><span aria-hidden="true">&rarr;</span></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<?php if (!empty($loc['apollo'])): ?>
<!-- ===================== Apollo ===================== -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="apollo-title">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12">
        <figure class="reveal overflow-hidden rounded-[2rem] bg-sand-50 lg:col-span-6" data-anim="wipe">
            <img src="/assets/img/apollo/apollo-patient-coil-800.jpg" alt="Patient seated in the Apollo TMS chair with the treatment coil positioned" width="800" height="533" loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover">
        </figure>
        <div class="lg:col-span-6">
            <?php section_label('Our technology', 'neurocare Apollo'); ?>
            <h2 id="apollo-title" class="reveal mt-8 text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">German-engineered <em class="text-teal-600">precision.</em></h2>
            <p class="reveal mt-5 text-lg leading-relaxed text-slate-600">We use neurocare’s patented Apollo TMS therapy system, engineered in Germany to deliver precise, non-invasive brain stimulation: a non-pharmacological approach to treating depression, autism spectrum disorder, and other neurological conditions.</p>
            <ul class="reveal mt-7 grid gap-2.5 sm:grid-cols-2">
                <?php foreach (['Precise, personalized brain stimulation', 'Non-invasive and non-pharmacological', 'FDA-cleared equipment', 'Engineered for patient comfort', 'Advanced EEG-guided protocols'] as $f): ?>
                <li class="flex gap-2.5 text-slate-700"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-teal-500" aria-hidden="true"></span><?= e($f) ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="reveal mt-6 text-xs text-slate-500">Treatment recommendations are personalized according to each patient’s assessment and clinical requirements.</p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===================== Medical director ===================== -->
<section class="bg-sand-50 py-20 lg:py-28" aria-labelledby="dir-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our medical director', 'Board-certified physician'); ?>
        <div class="mt-10 grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 id="dir-title" class="reveal font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">Gabriel N. Agbanyim, <em class="text-teal-600">MD</em></h2>
                <p class="reveal mt-3 font-semibold text-teal-700">Board-Certified Physician · Medical Director</p>
                <p class="reveal mt-2 text-sm font-semibold text-slate-500">Page medically reviewed by Gabriel N. Agbanyim, MD · Updated <time datetime="<?= NOVARA_UPDATED ?>"><?= date('M j, Y', strtotime(NOVARA_UPDATED)) ?></time></p>
                <blockquote class="reveal mt-8 rounded-[1.75rem] bg-brand-950 p-7 text-white">
                    <p class="font-display text-xl leading-relaxed">“Watching a nonverbal child speak their parent’s name for the first time — those are the moments that remind me why I do this work. It’s about more than improvement. It’s about hope.”</p>
                </blockquote>
            </div>
            <div class="space-y-5 text-lg leading-relaxed text-slate-600 lg:col-span-6 lg:col-start-7">
                <p class="reveal">A graduate of Wayne State University School of Medicine who completed his residency at Louisiana State University, Dr. Agbanyim brings both professional excellence and deeply personal experience to his work at Novara Healthcare.</p>
                <p class="reveal">After years of practicing medicine, it was his own son who led him to MeRT. Diagnosed with autism at the age of two, his son made slow gains with conventional therapies. When MeRT was introduced, eye contact, speech, and emotional engagement began to emerge in ways he had only hoped for.</p>
                <p class="reveal">Today, Dr. Agbanyim and his team offer MeRT for children and adults with a wide range of neurological and developmental conditions, including autism, ADHD, anxiety, depression, PTSD, OCD, traumatic brain injury, and more.</p>
                <a href="/about/" class="reveal inline-flex items-center gap-2 font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-8 hover:text-brand-900">Read our story</a>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($loc['stories'])): ?>
<!-- ===================== Stories ===================== -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="stories-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Patient stories', 'In their words'); ?>
        <h2 id="stories-title" class="reveal mt-10 max-w-2xl text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">Real results from <em class="text-teal-600">real families.</em></h2>
        <ul class="mt-12 grid gap-4 md:grid-cols-2" data-stagger>
            <?php foreach ($loc['stories'] as [$q, $who]): ?>
            <li class="reveal">
                <figure class="flex h-full flex-col rounded-[1.75rem] bg-sand-50 p-7 ring-1 ring-brand-900/5 sm:p-8">
                    <span class="text-amber-400" aria-label="5 out of 5 stars">★★★★★</span>
                    <blockquote class="mt-4 flex-1 font-display text-xl leading-relaxed text-brand-950">“<?= e($q) ?>”</blockquote>
                    <figcaption class="mt-5 text-sm font-semibold text-slate-500"><?= e($who) ?></figcaption>
                </figure>
            </li>
            <?php endforeach; ?>
        </ul>
        <p class="reveal mt-6 text-xs text-slate-500">Individual experiences. Results vary, and MeRT doesn’t work for everyone.</p>
    </div>
</section>
<?php endif; ?>

<!-- ===================== Interactive Clinic Map & Directions ===================== -->
<section id="map" class="scroll-mt-24 bg-sand-50 py-16 lg:py-24" aria-labelledby="map-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Location & interactive map', $loc['street'] . ' · ' . $loc['cityline']); ?>
        <div class="mt-8 grid items-stretch gap-8 lg:grid-cols-12">
            <div class="flex flex-col justify-between rounded-[2rem] bg-white p-7 shadow-soft ring-1 ring-brand-900/10 sm:p-9 lg:col-span-5">
                <div>
                    <h2 id="map-title" class="font-display text-3xl font-normal leading-tight text-brand-950 sm:text-4xl">Visit our <em class="text-teal-600"><?= e($loc['short']) ?> clinic.</em></h2>
                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="border-b border-brand-900/10 pb-3">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700">Clinic Address</dt>
                            <dd class="mt-1 font-semibold text-brand-950"><?= e($loc['street']) ?>, <?= e($loc['cityline']) ?></dd>
                        </div>
                        <div class="border-b border-brand-900/10 pb-3">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700">Direct Phone &amp; Hours</dt>
                            <dd class="mt-1 font-semibold text-brand-950"><a href="tel:<?= e($loc['phone_raw']) ?>" class="text-brand-700 hover:underline"><?= e($loc['phone']) ?></a> &middot; <?= e($loc['hours']) ?></dd>
                        </div>
                        <?php if (!empty($loc['corridors'])): ?>
                        <div class="border-b border-brand-900/10 pb-3">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700">Major Highway Corridors</dt>
                            <dd class="mt-1 text-slate-600"><?= e($loc['corridors']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($loc['parking'])): ?>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700">Parking &amp; Landmarks</dt>
                            <dd class="mt-1 text-slate-600"><?= e($loc['parking']) ?> <?= e($loc['landmarks'] ?? '') ?></dd>
                        </div>
                        <?php endif; ?>
                    </dl>
                </div>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="<?= e($loc['mapLink']) ?>" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-full bg-brand-700 px-6 py-3 text-sm font-extrabold text-white shadow-soft transition hover:bg-brand-800">Open Google Maps Directions &nearr;</a>
                    <a href="#consult" class="inline-flex items-center justify-center rounded-full bg-teal-300 px-5 py-3 text-sm font-extrabold text-brand-950 transition hover:bg-teal-200">Book Visit &rarr;</a>
                </div>
            </div>

            <div class="relative min-h-[380px] overflow-hidden rounded-[2rem] bg-brand-950 shadow-soft ring-1 ring-brand-900/10 lg:col-span-7">
                <iframe
                    src="<?= e($loc['mapEmbed']) ?>"
                    title="Google Map of Novara Healthcare <?= e($loc['city']) ?> clinic at <?= e($loc['street']) ?>"
                    class="absolute inset-0 h-full w-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Areas served ===================== -->
<section class="bg-white py-20 lg:py-24 <?= empty($loc['stories']) ? '' : 'pt-0 lg:pt-0' ?>" aria-labelledby="areas-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php
        require __DIR__ . '/areas-data.php';
        $hubKey = $loc['region'] === 'TX' ? 'tx' : 'md';
        $hubServedList = array_filter($areasServed, fn($a) => $a['hub'] === $hubKey);
        ?>
        <div class="reveal rounded-[2rem] bg-sand-50 p-8 ring-1 ring-brand-900/5 sm:p-12">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Areas we serve from <?= e($loc['zip']) ?></p>
                    <h2 id="areas-title" class="mt-4 font-display text-3xl text-brand-950 sm:text-4xl"><?= $loc['areasTitle'] ?></h2>
                    <p class="mt-4 leading-relaxed text-slate-600"><?= e($loc['areasLead']) ?></p>
                </div>
                <ul class="flex flex-wrap gap-2 lg:col-span-7">
                    <?php foreach ($loc['areas'] as $a): ?>
                    <li class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-sm font-semibold text-brand-900 ring-1 ring-brand-900/10"><svg class="h-3.5 w-3.5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg><?= e($a) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="mt-10 border-t border-brand-900/10 pt-8">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-slate-500">Nearby ZIP Codes &amp; Driving Directions to <?= e($loc['short']) ?> (<?= e($loc['zip']) ?>)</p>
                <ul class="mt-4 grid gap-2.5 text-sm sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($hubServedList as $aSlug => $aInfo): ?>
                    <li>
                        <a href="/areas-served/<?= e($aSlug) ?>/" class="flex items-center justify-between rounded-xl bg-white px-4 py-2.5 font-semibold text-brand-950 ring-1 ring-brand-900/10 transition hover:bg-brand-700 hover:text-white">
                            <span><?= e($aInfo['city']) ?> (<?= e($aInfo['zip']) ?>)</span>
                            <span class="text-xs opacity-70"><?= e($aInfo['distance']) ?> &rarr;</span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Insurance + online booking ===================== -->
<section id="book" class="scroll-mt-24 bg-white py-20 lg:py-24" aria-labelledby="ins-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-5 lg:grid-cols-12">
            <div class="reveal rounded-[2rem] bg-sand-50 p-8 ring-1 ring-brand-900/5 sm:p-10 lg:col-span-7">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Insurance we accept</p>
                <h2 id="ins-title" class="mt-4 font-display text-3xl text-brand-950 sm:text-4xl">Accepted at our <em class="text-teal-600"><?= e($loc['short']) ?> clinic.</em></h2>
                <ul class="mt-7 flex flex-wrap gap-2">
                    <?php foreach ($loc['insurance'] as $plan): ?>
                    <li class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2.5 text-sm font-bold text-brand-900 ring-1 ring-brand-900/10"><svg class="h-4 w-4 text-teal-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg><?= e($plan) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-6 leading-relaxed text-slate-600">Coverage depends on your plan, your condition and the treatment. Our team will verify your benefits before you start. We also accept HSA, CareCredit, and credit and debit cards.</p>
                <a href="<?= e($loc['carecredit']) ?>" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-8 hover:text-brand-900">Apply for CareCredit ↗</a>
            </div>
            <div class="reveal flex flex-col rounded-[2rem] bg-brand-950 p-8 text-white sm:p-10 lg:col-span-5">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Book online</p>
                <h2 class="mt-4 font-display text-3xl sm:text-4xl">Schedule a <em class="text-teal-300">free consultation.</em></h2>
                <p class="mt-3 leading-relaxed text-brand-100/70">Pick a time that suits you at our <?= e($loc['city']) ?> clinic.</p>
                <div class="mt-auto grid gap-3 pt-8">
                    <?php foreach ($loc['book'] as $i => [$label, $url]): ?>
                    <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="group flex items-center justify-between gap-3 rounded-full py-2 pl-6 pr-2 font-bold transition <?= $i === 0 ? 'bg-white text-brand-950 hover:bg-teal-100' : 'bg-white/10 ring-1 ring-white/25 hover:bg-white/20' ?>">
                        Book a <?= e($label) ?>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full <?= $i === 0 ? 'bg-brand-700 text-white' : 'bg-white/15' ?> transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="bg-white pb-20 lg:pb-28" aria-labelledby="faq-title">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <?php section_label('FAQ'); ?>
            <h2 id="faq-title" class="reveal mt-8 text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950">Questions about our <em class="text-teal-600"><?= e($loc['short']) ?> clinic.</em></h2>
            <a href="/faq/" class="reveal mt-6 inline-flex items-center gap-2 font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-8 hover:text-brand-900">See all FAQs</a>
        </div>
        <div class="divide-y divide-brand-900/10 border-y border-brand-900/10 lg:col-span-8">
            <?php foreach ($loc['faqs'] as [$q, $a]): ?>
            <details class="reveal group py-1">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-semibold text-brand-950 transition hover:text-teal-700">
                    <?= e($q) ?>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition group-open:rotate-45 group-open:bg-brand-700 group-open:text-white" aria-hidden="true">+</span>
                </summary>
                <p class="max-w-2xl pb-6 leading-relaxed text-slate-600"><?= e($a) ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Visit + form ===================== -->
<section id="consult" class="scroll-mt-24 bg-white px-3 pb-3 sm:px-5 sm:pb-5" aria-labelledby="visit-title">
    <div class="relative isolate mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-brand-950 px-4 py-16 text-white sm:px-6 lg:py-24">
        <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto grid max-w-7xl items-start gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <p class="reveal text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Visit our clinic</p>
                <h2 id="visit-title" class="reveal mt-5 text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] sm:text-5xl">Ready to begin <em class="text-teal-300">your journey?</em></h2>
                <p class="reveal mt-5 max-w-lg text-lg leading-relaxed text-brand-100/75"><?= e($loc['ctaLead']) ?></p>
                <dl class="reveal mt-8 divide-y divide-white/10 border-y border-white/10">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Call</dt><dd><a href="tel:<?= e($loc['phone_raw']) ?>" class="font-display text-2xl hover:text-teal-300"><?= e($loc['phone']) ?></a></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Email</dt><dd><a href="mailto:<?= e($loc['email']) ?>" class="text-lg hover:text-teal-300"><?= e($loc['email']) ?></a></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Hours</dt><dd class="text-right text-lg"><?= e($loc['hours']) ?><span class="block text-sm text-white/50">Sat–Sun closed</span></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Address</dt><dd class="text-right text-lg"><address class="not-italic"><?= e($loc['street']) ?><br><?= e($loc['cityline']) ?></address></dd></div>
                </dl>
                <!-- Live clinic map -->
                <div class="reveal relative mt-6 aspect-[16/9] overflow-hidden rounded-[1.5rem] bg-white/5 ring-1 ring-white/15">
                    <iframe src="<?= e($loc['mapEmbed']) ?>" title="Map of Novara Healthcare <?= e($loc['city']) ?>" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
                <a href="<?= e($loc['mapLink']) ?>" target="_blank" rel="noopener" class="reveal mt-4 inline-flex items-center gap-2 font-bold text-teal-300 hover:text-white">Get directions ↗</a>
                <p class="reveal mt-6 text-xs text-white/45">In crisis? Call or text <a href="tel:988" class="font-bold text-white/75 underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline, 24/7).</p>
            </div>

            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-[2rem] bg-white text-slate-700 shadow-soft ring-1 ring-brand-900/10">
                    <div class="bg-brand-700 px-6 py-5 text-white sm:px-8">
                        <p class="font-display text-2xl">Request your free consultation</p>
                        <p class="mt-1 text-sm text-white/70"><?= e($loc['city']) ?> · No obligation, just answers</p>
                    </div>
                    <div class="relative min-h-[560px] p-3 sm:p-4">
                        <p class="absolute inset-x-0 top-24 flex items-center justify-center gap-2 text-sm font-semibold text-slate-400" aria-hidden="true">
                            <span class="h-4 w-4 animate-spin rounded-full border-2 border-slate-200 border-t-teal-500"></span> Loading form…
                        </p>
                        <iframe
                            src="https://api.leadconnectorhq.com/widget/form/y1YRU5i5TlWvJkSP3laM"
                            style="width:100%;height:100%;min-height:847px;border:none;border-radius:8px"
                            id="inline-y1YRU5i5TlWvJkSP3laM"
                            data-layout="{'id':'INLINE'}"
                            data-trigger-type="alwaysShow"
                            data-trigger-value=""
                            data-activation-type="alwaysActivated"
                            data-activation-value=""
                            data-deactivation-type="neverDeactivate"
                            data-deactivation-value=""
                            data-form-name="new-website-form"
                            data-height="847"
                            data-layout-iframe-id="inline-y1YRU5i5TlWvJkSP3laM"
                            data-form-id="y1YRU5i5TlWvJkSP3laM"
                            data-cookie-consent="true"
                            data-cookie-consent-provider="auto"
                            title="Request a free consultation: contact form">
                        </iframe>
                        <script src="https://link.msgsndr.com/js/form_embed.js"></script>
                    </div>
                </div>
                <a href="<?= e($loc['other'][1]) ?>" class="group mt-5 flex items-center justify-between gap-4 rounded-[1.5rem] bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <span><span class="block text-xs font-bold uppercase tracking-[0.2em] text-white/45">Our other clinic</span><span class="mt-1 block font-display text-xl"><?= e($loc['other'][0]) ?></span></span>
                    <span class="text-teal-300 transition group-hover:translate-x-1"><?= $arrow ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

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
                <a href="<?= e($loc['carecredit']) ?>" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-extrabold text-brand-800 ring-1 ring-brand-900/15 transition hover:bg-brand-700 hover:text-white">Apply for CareCredit ↗</a>
            </div>
        </div>

        <?php include __DIR__ . '/footer-areas.php'; ?>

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
    <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-bold text-white">Free Consultation</a>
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
    // Clinic map loads on click
    document.querySelectorAll('[data-map]').forEach(box => box.querySelector('button').addEventListener('click', () => {
        box.innerHTML = '<iframe src="' + box.dataset.map + '" title="' + box.dataset.title + '" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>';
    }));
    // Clinic photo lightbox with previous / next
    const pd = document.getElementById('photo-dialog');
    if (pd) {
        const photos = JSON.parse(document.getElementById('photo-data').textContent);
        const img = document.getElementById('photo-img'), cap = document.getElementById('photo-cap'), cnt = document.getElementById('photo-count');
        let cur = 0;
        const show = i => { cur = (i + photos.length) % photos.length; img.src = photos[cur].src; img.alt = photos[cur].alt; cap.textContent = photos[cur].cap; cnt.textContent = (cur + 1) + ' / ' + photos.length; };
        document.querySelectorAll('[data-photo]').forEach(b => b.addEventListener('click', () => { show(+b.dataset.photo); pd.showModal(); }));
        document.getElementById('photo-prev').addEventListener('click', () => show(cur - 1));
        document.getElementById('photo-next').addEventListener('click', () => show(cur + 1));
        document.getElementById('photo-close').addEventListener('click', () => pd.close());
        pd.addEventListener('click', e => { if (e.target === pd) pd.close(); });
        pd.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') show(cur - 1); if (e.key === 'ArrowRight') show(cur + 1); });
    }
</script>
<?php include __DIR__ . '/booking.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
