<?php
/**
 * Shared hyperlocal "Areas We Serve" template.
 * Including files under areas/<slug>.php set $areaSlug before requiring this file.
 * Strictly communicates that Novara Healthcare serves patients from its nearby primary clinic (77479 TX or 21054 MD),
 * providing accurate distance, highway directions, local FAQs, bold CTAs, and an embedded #consult form.
 */
require_once __DIR__ . '/seo-head.php';
require __DIR__ . '/areas-data.php';

$area = $areasServed[$areaSlug] ?? null;
if (!$area) {
    http_response_code(404);
    exit('Area not found.');
}
$hub = $areaHubs[$area['hub']];

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => $hub['phone'],
    'phone_raw' => $hub['phone_raw'],
    'email'     => $area['hub'] === 'tx' ? 'info@novarahealthtx.com' : 'info@novarahealthmd.com',
    'logo'      => 'https://novarahc.com/assets/img/novara-logo.png',
    'favicon'   => 'https://novarahc.com/assets/img/favicon-192.png',
];

function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

function section_label($left, $right = '', $dark = false) {
    $line = $dark ? 'text-white/50' : 'text-slate-500';
    $dot  = $dark ? 'bg-teal-300' : 'bg-teal-500';
    echo '<div class="reveal label-row flex flex-wrap items-center justify-between gap-4 pb-6 text-[11px] font-bold uppercase tracking-[0.24em] ' . $line . '">'
       . '<p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full ' . $dot . '" aria-hidden="true"></span>' . e($left) . '</p>'
       . ($right !== '' ? '<p>' . e($right) . '</p>' : '')
       . '</div>';
}

function link_attrs($href) {
    $ext = preg_match('#^https?://#', $href) && !str_starts_with($href, 'https://novarahc.com');
    return 'href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '');
}

$arrow = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>';
$check = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>';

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
    ['Locations', '/locations/houston-sugar-land-tx/', [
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

$cityZip = $area['city'] . ', ' . $area['state'] . ' ' . $area['zip'];
$mapsDirectionsUrl = 'https://www.google.com/maps/dir/?api=1&origin=' . rawurlencode($area['city'] . ', ' . $area['state'] . ' ' . $area['zip']) . '&destination=' . rawurlencode($hub['full_addr']);

$page = [
    'url'   => $site['url'] . 'areas-served/' . $areaSlug . '/',
    'title' => novara_fit_title('TMS & MeRT Near ' . $area['city'] . ', ' . $area['state'] . ' ' . $area['zip'] . ' | Novara Healthcare'),
    'desc'  => novara_fit_desc('TMS and MeRT therapy near ' . $cityZip . '. Our ' . $hub['short'] . ' clinic is ' . $area['distance'] . ' (' . $area['drive_time'] . ') away. Book a consultation.'),
    'image' => rtrim($site['url'], '/') . $hub['img'],
];
$kwPlace = $area['city'] . ' ' . $area['state'] . ' ' . $area['zip'];
$seoKeywords = 'psychiatry near ' . $kwPlace . ', medication management ' . $area['city'] . ' ' . $area['state'] . ', depression treatment near ' . $area['zip'] . ', TRICARE PTSD psychiatry ' . $hub['city'] . ', TMS therapy near ' . $kwPlace;

$localFaqs = [
    [
        'Does Novara Healthcare have a clinic inside ' . $area['city'] . ', ' . $area['state'] . ' ' . $area['zip'] . '?',
        'No. Our office is not located inside ' . $area['city'] . ' (' . $area['zip'] . '). Instead, we care for ' . $area['city'] . ' patients at our nearby clinic in ' . $hub['short'] . ' (' . $hub['full_addr'] . '), roughly ' . $area['distance'] . ' (' . $area['drive_time'] . ') away ' . strtolower($area['direction']) . '.',
    ],
    [
        'How far is Novara Healthcare from ' . $area['city'] . ' (' . $area['zip'] . ')?',
        'Our ' . $hub['city'] . ' facility is approximately ' . $area['distance'] . ' from ' . $cityZip . ' — typically a ' . $area['drive_time'] . ' drive via ' . $area['corridors'] . '.',
    ],
    [
        'What treatments can ' . $area['city'] . ' patients receive at the ' . $hub['city'] . ' clinic?',
        'Patients traveling from ' . $area['city'] . ' receive FDA-cleared Transcranial Magnetic Stimulation (rTMS) for adult major depression and OCD, as well as individualized qEEG-guided MeRT protocols used off-label for autism spectrum disorder, PTSD, anxiety, ADHD, concussion/TBI, and sleep disorders.',
    ],
    [
        'Can I drive back to ' . $area['city'] . ' right after a TMS or MeRT visit?',
        'Yes. Both rTMS and MeRT are completely non-invasive outpatient treatments performed while you sit awake and relaxed without anesthesia or sedation, so you can drive back to ' . $area['city'] . ' immediately afterward.',
    ],
    [
        'Does Novara Healthcare accept insurance for ' . $area['city'] . ' residents?',
        'Yes. At our ' . $hub['city'] . ' clinic we accept ' . $hub['insurance'] . ' for eligible FDA-cleared TMS therapy, plus HSA/FSA cards and CareCredit healthcare financing.',
    ],
];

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
            'about'       => ['@id' => $site['url'] . '#clinic-' . $area['hub']],
            'primaryImageOfPage' => $page['image'],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic-' . $area['hub'],
            'name'      => $hub['name'],
            'url'       => $site['url'] . ltrim($hub['hub_url'], '/'),
            'logo'      => $site['logo'],
            'telephone' => $hub['phone_raw'],
            'email'     => $site['email'],
            'address'   => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $hub['street'],
                'addressLocality' => $hub['city'],
                'addressRegion'   => $hub['state'],
                'postalCode'      => $hub['zip'],
                'addressCountry'  => 'US',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => (float) $hub['lat'],
                'longitude' => (float) $hub['lng'],
            ],
            'areaServed' => [
                '@type'       => 'PostalAddress',
                'addressLocality' => $area['city'],
                'addressRegion'   => $area['state'],
                'postalCode'      => $area['zip'],
                'addressCountry'  => 'US',
            ],
            'employee' => [
                '@type'    => 'Physician',
                'name'     => 'Gabriel N. Agbanyim, MD',
                'jobTitle' => 'Medical Director',
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ], $localFaqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $hub['short'], 'item' => $site['url'] . ltrim($hub['hub_url'], '/')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $cityZip, 'item' => $page['url']],
            ],
        ],
    ],
];
$schema = novara_enrich_schema($schema, $seoKeywords);

$siblingAreas = array_slice(
    array_filter($areasServed, fn($v, $k) => $v['hub'] === $area['hub'] && $k !== $areaSlug, ARRAY_FILTER_USE_BOTH),
    0,
    8,
    true
);
?>
<!DOCTYPE html>
<html lang="en-US" class="scroll-smooth scroll-pt-28">
<head>
    <meta charset="UTF-8">
    <script src="/assets/js/consent.js" data-privacy-url="/privacy/#cookies"></script>
<?php novara_google_tag(); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(novara_fit_title($page['title'])) ?></title>
    <meta name="description" content="<?= e(novara_fit_desc($page['desc'])) ?>">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="<?= e($page['url']) ?>">
    <?php novara_seo_meta([
        'keywords'   => $seoKeywords,
        'geo_region' => $hub['geo_region'],
        'geo_place'  => $area['city'] . ', ' . $area['state'] . ' (served by ' . $hub['city'] . ')',
        'geo_pos'    => $hub['lat'] . ';' . $hub['lng'],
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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                    fontFamily: { display: ['Fraunces', 'Georgia', 'serif'], sans: ['Manrope', 'system-ui', 'sans-serif'] },
                    boxShadow: { soft: '0 20px 60px -20px rgba(15, 76, 154, 0.25)' },
                },
            },
        };
    </script>
    <style>
        .text-balance { text-wrap: balance; }
        details > summary::-webkit-details-marker { display: none; }
        #site-header .nav-shell { background: rgba(255,255,255,.92); box-shadow: 0 12px 40px -14px rgba(10,43,85,.22), inset 0 0 0 1px rgba(15,76,154,.08); backdrop-filter: blur(14px); }
        #site-header .nav-link { color: #0a2b55; }
        #site-header .nav-link:hover { background: #eef5fd; }
        #site-header .nav-cta { background: #0f4c9a; color: #fff; }
        #site-header .nav-cta:hover { background: #0c3a75; }
        #site-header .nav-cta-dot { background: rgba(255,255,255,.18); }
    </style>

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="bg-sand-50 font-sans text-slate-700 antialiased selection:bg-teal-200 selection:text-brand-900">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand-800 focus:shadow">Skip to content</a>

<header id="site-header" class="is-solid fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="h-11 w-auto sm:h-12">
        </a>
        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as [$label, $href, $items]): ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href ?: '/healthcare-services/') ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-3 py-2.5"><?= e($label) ?></a></li>
            <?php else: ?>
            <li class="group relative">
                <a href="<?= e($href ?: '/healthcare-services/') ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-3 py-2.5"><?= e($label) ?><svg class="h-3.5 w-3.5 opacity-70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></a>
                <ul class="invisible absolute left-0 top-full z-50 mt-2 w-72 rounded-2xl bg-white p-2 text-sm text-brand-950 opacity-0 shadow-soft ring-1 ring-brand-900/10 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <?php foreach ($items as $item): ?>
                    <li><a <?= link_attrs($item[1]) ?> class="block rounded-xl px-3.5 py-2 font-semibold hover:bg-sand-50 hover:text-teal-700"><?= e($item[0]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <div class="flex items-center gap-1.5">
            <a href="tel:<?= e($site['phone_raw']) ?>" class="nav-link hidden h-11 w-11 items-center justify-center rounded-full sm:flex xl:hidden 2xl:flex" aria-label="Call <?= e($site['phone']) ?>">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
            </a>
            <a href="#consult" class="nav-cta group hidden items-center gap-2 whitespace-nowrap rounded-full py-1.5 pl-5 pr-1.5 text-sm font-extrabold sm:inline-flex">
                <span>Book a Consultation</span>
                <span class="nav-cta-dot flex h-8 w-8 items-center justify-center rounded-full transition group-hover:translate-x-0.5"><?= $arrow ?></span>
            </a>
            <button id="menu-btn" type="button" class="nav-link inline-flex h-11 w-11 items-center justify-center rounded-full xl:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 8h16M4 16h16"/></svg>
            </button>
        </div>
    </nav>
    <div id="mobile-menu" class="mx-auto mt-2 hidden max-h-[calc(100svh-6rem)] max-w-[88rem] overflow-y-auto rounded-3xl bg-white p-3 shadow-soft ring-1 ring-brand-900/5 xl:hidden">
        <ul class="grid gap-1 text-base font-semibold text-brand-950">
            <?php foreach ($nav as [$label, $href]): ?>
            <li><a href="<?= e($href ?: '/healthcare-services/') ?>" class="block rounded-2xl px-4 py-2.5 hover:bg-brand-50"><?= e($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="mt-3 grid grid-cols-2 gap-2 border-t border-brand-100 pt-3">
            <a href="tel:<?= e($site['phone_raw']) ?>" class="rounded-full border border-brand-200 py-3 text-center text-sm font-bold text-brand-800">Call <?= e($site['phone']) ?></a>
            <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-extrabold text-white">Free Consultation</a>
        </div>
    </div>
</header>

<main id="main">

<!-- ===================== Hero ===================== -->
<section class="relative isolate overflow-hidden bg-sand-50 pb-14 pt-36 sm:pt-44 lg:pb-20" aria-labelledby="area-hero-title">
    <div class="pointer-events-none absolute -right-40 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="/" class="hover:text-brand-700">Home</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="<?= e($hub['hub_url']) ?>" class="hover:text-brand-700"><?= e($hub['short']) ?></a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-brand-950"><?= e($cityZip) ?></li>
            </ol>
        </nav>

        <div class="mt-8 grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="inline-flex flex-wrap items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-teal-700 shadow-sm ring-1 ring-brand-900/10">
                    <span class="h-2 w-2 rounded-full bg-teal-500" aria-hidden="true"></span>
                    Serving <?= e($cityZip) ?> from our nearby <?= e($hub['short']) ?> clinic
                </p>
                <h1 id="area-hero-title" class="mt-6 text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.025em] text-brand-950 sm:text-6xl">
                    TMS &amp; MeRT Therapy Near <em class="text-teal-600"><?= e($area['city']) ?>, <?= e($area['state']) ?> (<?= e($area['zip']) ?>)</em>
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600"><?= e($area['intro']) ?></p>

                <!-- Nearby Distance Pill Strip -->
                <dl class="mt-7 grid max-w-2xl grid-cols-3 gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-brand-900/10">
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Distance</dt>
                        <dd class="mt-1 font-display text-xl text-brand-950"><?= e($area['distance']) ?></dd>
                    </div>
                    <div class="border-l border-brand-900/10 pl-3">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Est. Drive</dt>
                        <dd class="mt-1 font-display text-xl text-brand-950"><?= e($area['drive_time']) ?></dd>
                    </div>
                    <div class="border-l border-brand-900/10 pl-3">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Clinic Hub</dt>
                        <dd class="mt-1 font-display text-xl text-teal-700"><?= e($hub['city']) ?> <?= e($hub['zip']) ?></dd>
                    </div>
                </dl>

                <!-- Bold Hero CTAs -->
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-brand-700 py-2.5 pl-6 pr-2.5 text-sm font-extrabold text-white shadow-soft transition hover:bg-brand-800">
                        Book Free Consultation
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-400 text-brand-950 transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                    </a>
                    <a href="#directions" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3.5 text-sm font-extrabold text-brand-950 ring-1 ring-brand-900/15 transition hover:bg-teal-50 hover:ring-teal-500">Driving Directions &rarr;</a>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:bg-brand-50">Call <?= e($site['phone']) ?></a>
                </div>
                <p class="mt-3 text-xs font-semibold text-slate-500">Note: Novara Healthcare is located in <?= e($hub['short']) ?>, not inside <?= e($area['zip']) ?> · Free parking on-site</p>
            </div>

            <div class="lg:col-span-5">
                <figure class="overflow-hidden rounded-[2rem] bg-white p-2 shadow-soft ring-1 ring-brand-900/10">
                    <img src="<?= e($hub['img']) ?>" alt="<?= e($hub['img_alt']) ?>" width="800" height="533" fetchpriority="high" class="aspect-[4/3] w-full rounded-[1.5rem] object-cover">
                    <figcaption class="px-4 py-3 text-xs font-semibold text-slate-500">Primary Clinic: <?= e($hub['full_addr']) ?> (<?= e($area['distance']) ?> from <?= e($area['city']) ?>)</figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<?php
$aeo = [
    'bg'       => 'bg-white',
    'label'    => 'Quick Answer · Nearby Care',
    'right'    => 'Serves ' . $cityZip . ' from ' . $hub['zip'],
    'question' => 'Where can patients in ' . $cityZip . ' receive TMS or MeRT therapy?',
    'answer'   => 'Patients living in ' . $area['city'] . ' (' . $area['zip'] . ') receive FDA-cleared rTMS and individualized qEEG-guided MeRT therapy at Novara Healthcare’s nearby ' . $hub['short'] . ' clinic at ' . $hub['full_addr'] . '—located ' . $area['distance'] . ' (' . $area['drive_time'] . ') away ' . strtolower($area['direction']) . '.',
    'facts'    => [
        ['Nearest Clinic', $hub['full_addr']],
        ['Distance & Drive', $area['distance'] . ' · ' . $area['drive_time']],
        ['Neighborhoods Served', $area['neighborhoods']],
        ['Hours & Phone', $hub['hours'] . ' · ' . $hub['phone']],
    ],
    'cta'      => ['Request Free Consultation', '#consult'],
    'cta2'     => ['Get Google Maps Directions', $mapsDirectionsUrl],
];
include __DIR__ . '/aeo-summary.php';
?>

<!-- ===================== Directions & Local Proximity ===================== -->
<section id="directions" class="scroll-mt-24 bg-white py-16 lg:py-24" aria-labelledby="dir-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Distance & driving directions', $area['distance'] . ' from ' . $area['city'] . ' (' . $area['zip'] . ')'); ?>
        <div class="mt-8 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <h2 id="dir-title" class="text-balance font-display text-4xl font-normal leading-[1.06] tracking-[-0.02em] text-brand-950 sm:text-5xl">
                    Directions from <em class="text-teal-600"><?= e($area['city']) ?> (<?= e($area['zip']) ?>)</em> to <?= e($hub['city']) ?>
                </h2>
                <p class="mt-5 text-lg leading-relaxed text-slate-600"><?= e($area['fit']) ?></p>

                <div class="mt-7 rounded-[1.75rem] bg-sand-50 p-6 ring-1 ring-brand-900/10">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700">Neighborhoods &amp; Corridors Served in <?= e($area['zip']) ?></p>
                    <p class="mt-2 font-semibold text-brand-950"><?= e($area['neighborhoods']) ?></p>
                    <p class="mt-2 text-sm text-slate-600">Primary routes: <?= e($area['corridors']) ?></p>
                </div>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="<?= e($mapsDirectionsUrl) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-teal-300 px-6 py-3.5 text-sm font-extrabold text-brand-950 shadow-sm transition hover:bg-brand-950 hover:text-white">Open Google Maps Directions &nearr;</a>
                    <a href="<?= e($hub['hub_url']) ?>" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/15 transition hover:bg-brand-50">Visit <?= e($hub['city']) ?> Clinic Page &rarr;</a>
                </div>
            </div>

            <div class="rounded-[2rem] bg-brand-950 p-7 text-white sm:p-9 lg:col-span-6">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Step-by-step route</p>
                <p class="mt-3 font-display text-2xl">How to reach <?= e($hub['full_addr']) ?></p>
                <ol class="mt-6 space-y-5">
                    <?php foreach ($area['directions'] as $idx => $step): ?>
                    <li class="flex gap-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 font-display text-lg text-teal-300 ring-1 ring-white/20"><?= $idx + 1 ?></span>
                        <p class="pt-1 text-[15px] leading-relaxed text-brand-100/85"><?= e($step) ?></p>
                    </li>
                    <?php endforeach; ?>
                </ol>
                <dl class="mt-8 grid gap-4 border-t border-white/10 pt-6 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-white/50">Destination Address</dt>
                        <dd class="mt-1 font-bold"><?= e($hub['full_addr']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-white/50">Direct Clinic Phone</dt>
                        <dd class="mt-1 font-bold"><a href="tel:<?= e($hub['phone_raw']) ?>" class="text-teal-300 hover:underline"><?= e($hub['phone']) ?></a></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Treatments & Insurance ===================== -->
<section class="bg-sand-50 py-16 lg:py-24" aria-labelledby="svc-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Clinical care nearby', $hub['short']); ?>
        <div class="mt-8 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 id="svc-title" class="text-balance font-display text-4xl font-normal leading-[1.06] text-brand-950">Treatments available to <em class="text-teal-600"><?= e($area['city']) ?></em> patients</h2>
                <p class="mt-4 leading-relaxed text-slate-600">Whether you are exploring insurance-covered FDA-cleared rTMS for stubborn depression or qEEG-guided MeRT for autism, PTSD, anxiety, or concussion recovery, all diagnostics and sessions take place at our nearby <?= e($hub['city']) ?> suite.</p>
                <div class="mt-6 rounded-[1.5rem] bg-white p-6 ring-1 ring-brand-900/10">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700">Insurance &amp; Financing (<?= e($hub['state_full']) ?>)</p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Accepted plans for eligible FDA-cleared TMS in <?= e($hub['state_full']) ?> include <?= e($hub['insurance']) ?>, alongside HSA/FSA cards and <a href="https://www.carecredit.com/apply/" target="_blank" rel="noopener" class="font-bold text-brand-700 underline">CareCredit financing</a>.</p>
                </div>
            </div>
            <ul class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                <?php foreach ([
                    ['FDA-Cleared TMS Therapy', 'Targeted non-invasive treatment for major depressive disorder & OCD.', '/healthcare-services/tms-therapy/'],
                    ['Personalized MeRT Therapy', 'qEEG & EKG-guided magnetic stimulation tailored to your brainwave rhythm.', '/healthcare-services/magnetic-eresonance-therapy/'],
                    ['Depression & TRD Care', 'Medication-free support when antidepressants fall short.', '/healthcare-services/depression-therapy/'],
                    ['Autism Spectrum Support', 'Gentle, parent-guided qEEG assessments and MeRT protocols.', '/healthcare-services/autism-therapy/'],
                    ['PTSD & Veteran Care', 'Trauma-informed neuromodulation with TRICARE / VACCN accepted.', '/healthcare-services/ptsd-treatment-with-mert/'],
                    ['Anxiety, OCD, ADHD & Sleep', 'Comprehensive outpatient options verified during consultation.', '/healthcare-services/'],
                ] as [$t, $d, $href]): ?>
                <li class="rounded-[1.5rem] bg-white p-6 ring-1 ring-brand-900/10 transition hover:-translate-y-0.5 hover:shadow-soft">
                    <h3 class="font-display text-xl text-brand-950"><a href="<?= e($href) ?>" class="hover:text-teal-700"><?= e($t) ?></a></h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= e($d) ?></p>
                    <a href="<?= e($href) ?>" class="mt-4 inline-flex text-xs font-extrabold uppercase tracking-[0.16em] text-brand-700 hover:text-teal-700">Learn more &rarr;</a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- ===================== Local FAQ & Nearby ZIPs ===================== -->
<section class="bg-white py-16 lg:py-24" aria-labelledby="local-faq-title">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Local answers</p>
            <h2 id="local-faq-title" class="mt-3 font-display text-3xl font-normal text-brand-950 sm:text-4xl">FAQs for <?= e($area['city']) ?> (<?= e($area['zip']) ?>) Patients</h2>
            <div class="mt-6 divide-y divide-brand-900/10 border-y border-brand-900/10">
                <?php foreach ($localFaqs as [$fq, $fa]): ?>
                <details class="group py-1">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-5 py-5 font-display text-xl text-brand-950">
                        <?= e($fq) ?>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition group-open:rotate-45 group-open:bg-brand-700 group-open:text-white" aria-hidden="true">+</span>
                    </summary>
                    <p class="pb-5 pr-6 text-base leading-relaxed text-slate-600"><?= e($fa) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-[2rem] bg-sand-50 p-7 ring-1 ring-brand-900/10">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-teal-700">Other Nearby Communities Served</p>
                <p class="mt-2 font-display text-2xl text-brand-950">Also convenient from <?= e($hub['city']) ?> (<?= e($hub['zip']) ?>)</p>
                <ul class="mt-5 grid gap-2 text-sm">
                    <?php foreach ($siblingAreas as $sSlug => $sInfo): ?>
                    <li><a href="/areas-served/<?= e($sSlug) ?>/" class="flex items-center justify-between rounded-xl bg-white px-4 py-2.5 font-semibold text-brand-950 ring-1 ring-brand-900/5 transition hover:ring-teal-500"><span><?= e($sInfo['city']) ?> (<?= e($sInfo['zip']) ?>)</span><span class="text-xs text-slate-400"><?= e($sInfo['distance']) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php
$consultCfg = [
    'bg'      => 'bg-white',
    'eyebrow' => 'Free consultation · ' . $hub['city'] . ' clinic',
    'title'   => 'Coming from <em class="text-teal-300">' . e($area['city']) . ' (' . e($area['zip']) . ')?</em>',
    'text'    => 'Schedule your free 15-minute phone or in-person consultation at our nearby ' . $hub['short'] . ' clinic (' . $area['distance'] . ' away). We verify insurance benefits upfront.',
];
include __DIR__ . '/consult-form.php';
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
                    <li><a class="hover:text-teal-600" href="/blog/">Blog</a></li>
                    <li><a class="hover:text-teal-600" href="/faq/">FAQ</a></li>
                    <li><a class="hover:text-teal-600" href="/contact/">Contact us</a></li>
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

<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-2 border-t border-brand-100 bg-white/95 p-3 backdrop-blur sm:hidden">
    <a href="tel:<?= e($site['phone_raw']) ?>" class="rounded-full border border-brand-200 py-3 text-center text-sm font-bold text-brand-800">Call Now</a>
    <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-extrabold text-white">Free Consultation</a>
</div>
<div class="h-20 sm:hidden" aria-hidden="true"></div>

<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open);
    });
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { menu.classList.add('hidden'); btn.setAttribute('aria-expanded', 'false'); }));
</script>
<?php include __DIR__ . '/booking.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
