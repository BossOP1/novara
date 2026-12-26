<?php
/**
 * Shared SEO + AEO template for all 16 Condition × Primary Location pages
 * (8 conditions in Sugar Land, TX 77479 + 8 conditions in Gambrills, MD 21054).
 */
require_once __DIR__ . '/seo-head.php';
require __DIR__ . '/condloc-data.php';

$cl = $condLocPages[$condLocKey] ?? null;
if (!$cl) {
    http_response_code(404);
    exit('Page not found.');
}

$hub = $areaHubs[$cl['hub']];
$c   = $cl['cond'];

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => $hub['phone'],
    'phone_raw' => $hub['phone_raw'],
    'email'     => $cl['hub'] === 'tx' ? 'info@novarahealthtx.com' : 'info@novarahealthmd.com',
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
        ['Autism', '/healthcare-services/autism-therapy/'],
        ['ADHD', '/healthcare-services/adhd-treatment/'],
        ['Anxiety', '/healthcare-services/anxiety-treatment/'],
        ['OCD', '/healthcare-services/ocd-treatment/'],
        ['Traumatic Brain Injury', '/healthcare-services/traumatic-brain-injury-treatment/'],
        ['Sleep Disorders', '/healthcare-services/sleep-disorders-treatment/'],
    ]],
    ['Resources', null, [
        ['Blog', '/blog/'],
        ['Research', '/research/'],
        ['Reviews', '/reviews/'],
        ['FAQ', '/faq/'],
        ['TMS & MeRT Quiz', '/tms-quiz/'],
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

$mapEmbed = $cl['hub'] === 'tx'
    ? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3470.7558637132643!2d-95.58730682446496!3d29.55260327517493!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8640e5be51dbad1f%3A0x813d7578a8551bac!2s5501%20Cabrera%20Dr%20Suite%20503%2C%20Sugar%20Land%2C%20TX%2077479%2C%20USA!5e0!3m2!1sen!2sus!4v1'
    : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3099.139685784053!2d-76.68409112458758!3d39.03493443857802!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89b7ef9955077e4f%3A0x5cc97512c91327a3!2s2401%20Brandermill%20Blvd%20%23330%2C%20Gambrills%2C%20MD%2021054%2C%20USA!5e0!3m2!1sen!2sus!4v1';
$mapLink = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($hub['full_addr']);

$metroLabel = $cl['hub'] === 'tx' ? 'Houston TX' : 'Gambrills MD';
$seoKeywords = implode(', ', [
    $c['short'] . ' psychiatry ' . $metroLabel,
    'medication management ' . $hub['city'] . ' ' . $hub['state'],
    ($c['short'] === 'Depression' ? 'major depressive disorder care ' : 'depression care ') . $metroLabel,
    'TRICARE PTSD psychiatry ' . $hub['city'],
    'TMS therapy ' . $metroLabel . ' ' . $hub['zip'],
]);

$page = [
    'url'   => $site['url'] . $cl['path'],
    'title' => novara_fit_title($c['short'] . ' Treatment in ' . ($cl['hub'] === 'tx' ? 'Houston & Sugar Land TX' : 'Gambrills MD & DC') . ' | Novara'),
    'desc'  => novara_fit_desc($c['short'] . ' care in ' . ($cl['hub'] === 'tx' ? 'Sugar Land & Houston, TX' : 'Gambrills, MD & DC') . ': ' . $c['therapy'] . ' at Novara Healthcare. Verify coverage & book free.'),
    'image' => rtrim($site['url'], '/') . $c['img'],
];

$extraFaqQ = str_replace('%C%', $hub['city'], $c['extra_faq'][0] ?? '');
$extraFaqA = str_replace('%C%', $hub['city'], $c['extra_faq'][1] ?? '');

$faqs = [
    [
        'Where is Novara Healthcare located for ' . strtolower($c['short']) . ' care in ' . $hub['state_full'] . '?',
        'Our clinic is located at ' . $hub['full_addr'] . ' (phone: ' . $hub['phone'] . '), open ' . $hub['hours'] . ' with complimentary ground-level parking.',
    ],
    [
        'Does Novara Healthcare offer FDA-cleared TMS or MeRT for ' . strtolower($c['short']) . ' in ' . $hub['city'] . '?',
        $c['fda'] . ' Our clinicians review your medical history and qEEG brain map to recommend the safest path.',
    ],
    [
        'What insurance plans are accepted at the ' . $hub['city'] . ' clinic?',
        'We accept ' . $hub['insurance'] . ' for eligible FDA-cleared TMS therapy, plus HSA/FSA cards and CareCredit healthcare financing.',
    ],
    [
        'How long do sessions last and can I drive home afterward?',
        'Visits take roughly 20–45 minutes while you remain fully awake without anesthesia or sedation, so you can immediately drive home across ' . ($cl['hub'] === 'tx' ? 'Greater Houston and Fort Bend County' : 'Anne Arundel County and the Washington DC metro') . '.',
    ],
    [
        $extraFaqQ ?: 'Who supervises ' . strtolower($c['short']) . ' protocols in ' . $hub['city'] . '?',
        $extraFaqA ?: 'All clinical evaluations, qEEG interpretations, and TMS/MeRT protocols are overseen by board-certified psychiatrist and Medical Director Gabriel N. Agbanyim, MD.',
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
            'about'       => [
                ['@type' => 'MedicalCondition', 'name' => $c['name']],
                ['@type' => 'MedicalTherapy', 'name' => $c['therapy']],
                ['@type' => 'Service', 'name' => $c['short'] . ' Care in ' . $hub['city'], 'provider' => ['@id' => $site['url'] . '#clinic-' . $cl['hub']], 'areaServed' => $cl['hub'] === 'tx' ? 'Houston & Sugar Land, TX' : 'Gambrills & Washington DC Metro, MD'],
            ],
            'primaryImageOfPage' => $page['image'],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic-' . $cl['hub'],
            'name'      => $hub['name'],
            'url'       => $site['url'] . ltrim($hub['hub_url'], '/'),
            'logo'      => $site['logo'],
            'telephone' => $hub['phone_raw'],
            'email'     => $site['email'],
            'hasMap'    => $mapLink,
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => $hub['street'], 'addressLocality' => $hub['city'], 'addressRegion' => $hub['state'], 'postalCode' => $hub['zip'], 'addressCountry' => 'US'],
            'geo'       => ['@type' => 'GeoCoordinates', 'latitude' => (float) $hub['lat'], 'longitude' => (float) $hub['lng']],
            'employee'  => ['@type' => 'Physician', 'name' => 'Gabriel N. Agbanyim, MD', 'jobTitle' => 'Medical Director'],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $hub['short'], 'item' => $site['url'] . ltrim($hub['hub_url'], '/')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $c['short'] . ' Treatment', 'item' => $page['url']],
            ],
        ],
    ],
];
$schema = novara_enrich_schema($schema, $seoKeywords);

$siblingConds = array_filter($condLocPages, fn($v) => $v['hub'] === $cl['hub'] && $v['key'] !== $cl['key']);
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
        'geo_place'  => $hub['city'] . ', ' . $hub['state'] . ' ' . $hub['zip'],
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
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-3 py-2.5"><?= e($label) ?></a></li>
            <?php else: ?>
            <li class="group relative">
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-3 py-2.5" aria-haspopup="true"><?= e($label) ?></button>
                <ul class="invisible absolute left-0 top-full z-50 mt-2 w-72 rounded-2xl bg-white p-2 text-sm text-brand-950 opacity-0 shadow-soft ring-1 ring-brand-900/10 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <?php foreach ($items as $item): ?>
                    <li><a <?= link_attrs($item[1]) ?> class="block rounded-xl px-3.5 py-2 font-semibold hover:bg-sand-50 hover:text-brand-700"><?= e($item[0]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <?php endif; endforeach; ?>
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
            <?php foreach ($nav as [$label, $href, $items]): ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="block rounded-2xl px-4 py-2.5 hover:bg-brand-50"><?= e($label) ?></a></li>
            <?php else: ?>
            <li>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-2xl px-4 py-2.5 hover:bg-brand-50"><?= e($label) ?></summary>
                    <ul class="mb-2 ml-4 border-l border-brand-100 pl-2 text-sm">
                        <?php foreach ($items as $item): ?>
                        <li><a <?= link_attrs($item[1]) ?> class="block rounded-xl px-4 py-2 hover:bg-brand-50"><?= e($item[0]) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </li>
            <?php endif; endforeach; ?>
        </ul>
    </div>
</header>

<main id="main">

<!-- ===================== Hero ===================== -->
<section class="relative isolate overflow-hidden bg-sand-50 pb-14 pt-36 sm:pt-44 lg:pb-20" aria-labelledby="cl-hero-title">
    <div class="pointer-events-none absolute -right-40 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="/" class="hover:text-brand-700">Home</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="<?= e($hub['hub_url']) ?>" class="hover:text-brand-700"><?= e($hub['short']) ?></a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-brand-950"><?= e($c['short']) ?> Treatment</li>
            </ol>
        </nav>

        <div class="mt-8 grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.18em] text-teal-700 shadow-sm ring-1 ring-brand-900/10">
                    <span class="h-2 w-2 rounded-full bg-teal-500" aria-hidden="true"></span>
                    <?= e($hub['short']) ?> · <?= e($c['therapy']) ?>
                </p>
                <h1 id="cl-hero-title" class="mt-5 text-balance font-display text-[2.55rem] font-normal leading-[1.04] tracking-[-0.025em] text-brand-950 sm:text-6xl">
                    <?= e($c['short']) ?> Treatment in <em class="text-teal-600"><?= e($hub['city']) ?>, <?= e($hub['state']) ?></em>
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600"><?= e($c['summary']) ?></p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-brand-700 py-2.5 pl-6 pr-2.5 text-sm font-extrabold text-white shadow-soft transition hover:bg-brand-800">
                        Book Free <?= e($hub['city']) ?> Consult
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-400 text-brand-950 transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                    </a>
                    <a href="#map" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3.5 text-sm font-extrabold text-brand-950 ring-1 ring-brand-900/15 transition hover:bg-teal-50">Clinic Map &amp; Directions &darr;</a>
                    <a href="tel:<?= e($hub['phone_raw']) ?>" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 hover:bg-brand-50">Call <?= e($hub['phone']) ?></a>
                </div>
                <p class="mt-3 text-xs font-semibold text-slate-500"><?= e($hub['full_addr']) ?> &middot; <?= e($hub['hours']) ?></p>
            </div>

            <div class="lg:col-span-5">
                <figure class="overflow-hidden rounded-[2rem] bg-white p-2 shadow-soft ring-1 ring-brand-900/10">
                    <img src="<?= e($c['img']) ?>" alt="<?= e($c['alt']) ?>" width="960" height="640" fetchpriority="high" class="aspect-[4/3] w-full rounded-[1.5rem] object-cover">
                    <figcaption class="px-4 py-3 text-xs font-semibold text-slate-500"><?= e($c['name']) ?> care at <?= e($hub['short']) ?></figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<?php
$aeo = [
    'bg'       => 'bg-white',
    'label'    => 'Quick Answer · ' . $hub['city'] . ' Clinic',
    'right'    => $hub['street'] . ', ' . $hub['zip'],
    'question' => 'Does Novara Healthcare offer ' . strtolower($c['short']) . ' treatment in ' . $hub['city'] . ', ' . $hub['state'] . '?',
    'answer'   => 'Yes. At ' . $hub['full_addr'] . ' (' . $hub['phone'] . '), Novara Healthcare provides non-invasive ' . $c['therapy'] . ' for ' . strtolower($c['name']) . '. ' . $c['fda'],
    'facts'    => [
        ['Clinic Location', $hub['full_addr']],
        ['Modality', $c['therapy']],
        ['Hours & Phone', $hub['hours'] . ' · ' . $hub['phone']],
        ['Insurance & Pay', $hub['insurance']],
    ],
    'cta'      => ['Verify Coverage / Book Consult', '#consult'],
    'cta2'     => ['Read Full ' . $c['short'] . ' Guide', $c['core_url']],
];
include __DIR__ . '/aeo-summary.php';
?>

<!-- ===================== Symptoms + FDA Transparency ===================== -->
<section class="bg-white py-16 lg:py-24" aria-labelledby="sym-title">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <?php section_label('Who we help', $c['name']); ?>
            <h2 id="sym-title" class="mt-6 text-balance font-display text-4xl font-normal leading-[1.06] text-brand-950"><?= e($c['h2_angle'] ?? ($c['short'] . ' Specialists')) ?> in <em class="text-teal-600"><?= e($hub['city']) ?>, <?= e($hub['state']) ?></em></h2>
            <p class="mt-4 leading-relaxed text-slate-600"><?= e($c['summary']) ?></p>
            <div class="mt-6 rounded-[1.5rem] bg-sand-50 p-5 text-sm leading-relaxed text-slate-600 ring-1 ring-brand-900/10">
                <strong class="text-brand-950">Clinical Transparency:</strong> <?= e($c['fda']) ?> Results vary individually; treatment candidacy is determined following an in-person clinical evaluation supervised by Gabriel N. Agbanyim, MD.
                <span class="mt-2 block text-xs font-semibold text-slate-500">Updated <time datetime="<?= NOVARA_UPDATED ?>"><?= date('M j, Y', strtotime(NOVARA_UPDATED)) ?></time></span>
            </div>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="<?= e($c['core_url']) ?>" class="inline-flex rounded-full bg-brand-700 px-6 py-3 text-sm font-extrabold text-white hover:bg-brand-800">Full <?= e($c['short']) ?> Clinical Guide &rarr;</a>
                <?php if (!empty($c['near_url'])): ?>
                <a href="<?= e($c['near_url']) ?>" class="inline-flex rounded-full bg-white px-5 py-3 text-sm font-bold text-brand-900 ring-1 ring-brand-900/15 hover:bg-brand-50"><?= e($c['short']) ?> Near Me &rarr;</a>
                <?php endif; ?>
                <a href="<?= e($hub['hub_url']) ?>" class="inline-flex rounded-full bg-white px-5 py-3 text-sm font-bold text-brand-900 ring-1 ring-brand-900/15 hover:bg-brand-50">All <?= e($hub['city']) ?> Details</a>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="rounded-[2rem] bg-brand-950 p-7 text-white sm:p-9">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-teal-300">Common Goals &amp; Symptoms Evaluated</p>
                <ul class="mt-6 space-y-4">
                    <?php foreach ($c['symptoms'] as $sym): ?>
                    <li class="flex items-start gap-3 text-base">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal-400 text-brand-950"><?= $check ?></span>
                        <span class="text-white/90"><?= e($sym) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-8 border-t border-white/10 pt-5 text-xs text-white/65">Accepted in <?= e($hub['state_full']) ?> for eligible FDA-cleared rTMS: <?= e($hub['insurance']) ?>. HSA &amp; CareCredit also accepted.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Live Interactive Map & Local Clinic ===================== -->
<section id="map" class="scroll-mt-24 bg-sand-50 py-16 lg:py-24" aria-labelledby="cl-map-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Clinic map & directions', $hub['full_addr']); ?>
        <div class="mt-8 grid items-stretch gap-8 lg:grid-cols-12">
            <div class="flex flex-col justify-between rounded-[2rem] bg-white p-7 shadow-soft ring-1 ring-brand-900/10 lg:col-span-5">
                <div>
                    <h2 id="cl-map-title" class="font-display text-3xl text-brand-950">Directions to our <em class="text-teal-600"><?= e($hub['city']) ?></em> office</h2>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="border-b border-brand-900/10 pb-2.5"><dt class="text-[11px] font-bold uppercase text-teal-700">Address</dt><dd class="mt-1 font-semibold text-brand-950"><?= e($hub['full_addr']) ?></dd></div>
                        <div class="border-b border-brand-900/10 pb-2.5"><dt class="text-[11px] font-bold uppercase text-teal-700">Phone</dt><dd class="mt-1 font-semibold"><a href="tel:<?= e($hub['phone_raw']) ?>" class="text-brand-700 hover:underline"><?= e($hub['phone']) ?></a></dd></div>
                        <div><dt class="text-[11px] font-bold uppercase text-teal-700">Hours</dt><dd class="mt-1 text-slate-600"><?= e($hub['hours']) ?></dd></div>
                    </dl>
                </div>
                <div class="mt-6 flex flex-wrap gap-2.5">
                    <a href="<?= e($mapLink) ?>" target="_blank" rel="noopener" class="inline-flex rounded-full bg-brand-700 px-5 py-3 text-sm font-extrabold text-white hover:bg-brand-800">Open Google Maps Directions &nearr;</a>
                    <a href="#consult" class="inline-flex rounded-full bg-teal-300 px-5 py-3 text-sm font-extrabold text-brand-950 hover:bg-teal-200">Book Visit &rarr;</a>
                </div>
            </div>
            <div class="relative min-h-[360px] overflow-hidden rounded-[2rem] bg-brand-950 shadow-soft ring-1 ring-brand-900/10 lg:col-span-7">
                <iframe src="<?= e($mapEmbed) ?>" title="Map of Novara Healthcare <?= e($hub['short']) ?>" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Local FAQ & Other Conditions in Hub ===================== -->
<section class="bg-white py-16 lg:py-24" aria-labelledby="cl-faq-title">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Local answers</p>
            <h2 id="cl-faq-title" class="mt-3 font-display text-3xl text-brand-950 sm:text-4xl"><?= e($c['short']) ?> FAQs in <?= e($hub['city']) ?></h2>
            <div class="mt-6 divide-y divide-brand-900/10 border-y border-brand-900/10">
                <?php foreach ($faqs as [$fq, $fa]): ?>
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
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-teal-700">More Conditions Treated in <?= e($hub['city']) ?></p>
                <ul class="mt-4 grid gap-2 text-sm">
                    <?php foreach ($siblingConds as $sc): ?>
                    <li><a href="/<?= e($sc['path']) ?>" class="flex items-center justify-between rounded-xl bg-white px-4 py-2.5 font-semibold text-brand-950 ring-1 ring-brand-900/5 hover:ring-teal-500"><span><?= e($sc['cond']['short']) ?> in <?= e($hub['city']) ?></span><span aria-hidden="true">&rarr;</span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php
$consultCfg = [
    'bg'      => 'bg-white',
    'eyebrow' => 'Free consultation · ' . $hub['city'],
    'title'   => 'Explore <em class="text-teal-300">' . e($c['short']) . '</em> care in ' . e($hub['city']) . '.',
    'text'    => 'Request your free 15-minute phone or clinic consultation at ' . $hub['full_addr'] . '.',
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
                    <li><a class="hover:text-teal-600" href="/tms-therapy-near-me/">TMS Therapy Near Me</a></li>
                    <li><a class="hover:text-teal-600" href="/mert-therapy-near-me/">MeRT Therapy Near Me</a></li>
                </ul>
            </nav>
            <nav aria-label="Novara" class="lg:col-span-2">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Novara</h2>
                <ul class="mt-5 space-y-3 font-medium text-brand-950">
                    <li><a class="hover:text-teal-600" href="/locations/houston-sugar-land-tx/">Sugar Land, TX Clinic</a></li>
                    <li><a class="hover:text-teal-600" href="/locations/washington-dc-metro/">Gambrills, MD Clinic</a></li>
                    <li><a class="hover:text-teal-600" href="/blog/">Blog</a></li>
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
