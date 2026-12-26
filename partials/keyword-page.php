<?php
/**
 * Novara Healthcare — Shared template for high-intent "Near Me" & Keyword-Focused Pillar Pages.
 * Renders full SEO/AEO/GEO meta, dual TX + MD clinic cards + interactive Google Maps,
 * structured schema, comparison/content sections, FAQs, and #consult conversion form.
 */
require_once __DIR__ . '/seo-head.php';
require __DIR__ . '/keyword-pages-data.php';

$kw = $kwPages[$kwSlug] ?? null;
if (!$kw) {
    http_response_code(404);
    exit('Page not found.');
}

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => '(713) 818-4809',
    'phone_raw' => '+17138184809',
    'email'     => 'info@novarahealthtx.com',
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
    'url'   => $site['url'] . $kw['slug'] . '/',
    'title' => novara_fit_title($kw['title']),
    'desc'  => novara_fit_desc($kw['desc']),
    'image' => rtrim($site['url'], '/') . $kw['img'],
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
            'about'       => ['@id' => $site['url'] . '#clinic'],
            'primaryImageOfPage' => $page['image'],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic',
            'name'      => $site['name'],
            'url'       => $site['url'],
            'logo'      => $site['logo'],
            'telephone' => $site['phone_raw'],
            'email'     => $site['email'],
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
            'department'=> [[
                '@type'     => 'MedicalClinic',
                'name'      => 'Novara Healthcare — Gambrills / Washington DC Metro',
                'telephone' => '+13014791341',
                'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '2401 Brandermill Blvd Suite 330', 'addressLocality' => 'Gambrills', 'addressRegion' => 'MD', 'postalCode' => '21054', 'addressCountry' => 'US'],
            ]],
            'employee'  => ['@type' => 'Physician', 'name' => 'Gabriel N. Agbanyim, MD', 'jobTitle' => 'Medical Director'],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $kw['faqs']),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => strip_tags($kw['h1']), 'item' => $page['url']],
            ],
        ],
    ],
];
$schema = novara_enrich_schema($schema, $kw['keywords']);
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
    <?php novara_seo_meta(['keywords' => $kw['keywords']]); ?>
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

<?php
$chev = '<svg class="h-3.5 w-3.5 opacity-70 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>';
$navLive = fn($h) => (bool) preg_match('#^(/|/about/|/tms-quiz/|/referral/|/blog/|/healthcare-services/.*|/tricare-insurance/|/aba-and-mert-for-autism/|/research/|/video-resources/|/reviews/|/faq/|/events-specials/|/locations/houston-sugar-land-tx/|/locations/washington-dc-metro/|/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/|/contact/(\#.*)?|tel:.*|https://novarahealthcare\.clientsecure\.me/|https://mymert\.health/|https://www\.carecredit\.com/go/(527JCK|586HNV)/)$#', (string) $h);
?>
<header id="site-header" class="is-solid fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="h-11 w-auto sm:h-12">
        </a>
        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as $n => [$label, $href, $items]): $alignRight = $n >= count($nav) - 2; ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"><?= e($label) ?></a></li>
            <?php continue; endif; ?>
            <li class="group relative">
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5" aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
                <div class="invisible absolute top-full translate-y-2 pt-4 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 w-[26rem] <?= $alignRight ? 'right-0' : 'left-1/2 -translate-x-1/2' ?>">
                    <div class="overflow-hidden rounded-[1.5rem] bg-white p-2 text-brand-950 shadow-soft ring-1 ring-brand-900/10">
                        <ul class="grid gap-1">
                            <?php foreach ($items as $item): [$t, $h] = $item; ?>
                            <li><a <?= link_attrs($h) ?> class="block rounded-xl px-3.5 py-2.5 text-sm font-bold hover:bg-sand-50 hover:text-brand-700"><?= e($t) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </li>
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
<section class="bg-sand-50 px-3 pb-3 pt-24 sm:px-5 sm:pt-28" aria-labelledby="kw-title">
    <div class="relative isolate mx-auto flex min-h-[540px] max-w-[96rem] flex-col justify-center overflow-hidden rounded-[2.5rem] bg-brand-950 px-6 py-16 text-center text-white sm:px-10 lg:py-24">
        <img src="<?= e($kw['img']) ?>" alt="<?= e($kw['alt']) ?>" width="1200" height="800" fetchpriority="high" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-35">
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-950 via-brand-950/75 to-brand-950/60" aria-hidden="true"></div>
        <div class="mx-auto max-w-4xl">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.2em] text-teal-200 ring-1 ring-white/20">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-300" aria-hidden="true"></span>
                <?= e($kw['eyebrow']) ?>
            </p>
            <h1 id="kw-title" class="mt-6 text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.025em] sm:text-6xl"><?= $kw['h1'] ?></h1>
            <p class="mx-auto mt-5 max-w-2xl text-lg leading-relaxed text-white/85"><?= e($kw['lead']) ?></p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2.5 pl-7 pr-2.5 font-extrabold text-brand-950 shadow-xl transition hover:bg-white">
                    Book Your Free Consultation
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                </a>
                <a href="#clinic-maps" class="inline-flex items-center justify-center rounded-full bg-white/15 px-6 py-3.5 text-sm font-extrabold ring-1 ring-white/30 backdrop-blur transition hover:bg-white/25">View Clinic Maps &amp; Hours</a>
                <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center rounded-full bg-white/10 px-6 py-3.5 text-sm font-bold ring-1 ring-white/20 transition hover:bg-white/20">Call <?= e($site['phone']) ?></a>
            </div>
        </div>
    </div>
</section>

<?php
$aeo = $kw['aeo'];
include __DIR__ . '/aeo-summary.php';
?>

<!-- ===================== Core Editorial Sections ===================== -->
<section class="bg-white py-16 lg:py-24" aria-label="Clinical guide">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-3">
        <?php foreach ($kw['sections'] as $i => [$h, $p]): ?>
        <article class="rounded-[1.75rem] bg-sand-50 p-7 ring-1 ring-brand-900/10">
            <span class="font-display text-3xl text-teal-600"><?= sprintf('%02d', $i + 1) ?></span>
            <h2 class="mt-4 font-display text-2xl font-normal leading-snug text-brand-950"><?= e($h) ?></h2>
            <p class="mt-3 text-base leading-relaxed text-slate-600"><?= e($p) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===================== Dual Primary Clinic Maps (TX 77479 + MD 21054) ===================== -->
<section id="clinic-maps" class="scroll-mt-24 bg-sand-50 py-16 lg:py-24" aria-labelledby="maps-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Clinic locations & maps', 'Sugar Land, TX 77479 & Gambrills, MD 21054'); ?>
        <h2 id="maps-title" class="mt-6 font-display text-4xl font-normal text-brand-950 sm:text-5xl">Visit our <em class="text-teal-600">primary clinics.</em></h2>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <?php foreach ([
                [
                    'Houston / Sugar Land, TX (77479)',
                    '5501 Cabrera Dr Suite 503, Sugar Land, TX 77479',
                    '(713) 818-4809', '+17138184809', 'Mon–Fri, 7:00am–6:00pm',
                    'Aetna, BCBS TX, Cigna, Medicare, TRICARE / TriWest / VACCN',
                    '/locations/houston-sugar-land-tx/',
                    'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3470.7558637132643!2d-95.58730682446496!3d29.55260327517493!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8640e5be51dbad1f%3A0x813d7578a8551bac!2s5501%20Cabrera%20Dr%20Suite%20503%2C%20Sugar%20Land%2C%20TX%2077479%2C%20USA!5e0!3m2!1sen!2sus!4v1',
                ],
                [
                    'Washington DC Metro / Gambrills, MD (21054)',
                    '2401 Brandermill Blvd Suite 330, Gambrills, MD 21054',
                    '(301) 479-1341', '+13014791341', 'Mon–Fri, 9:00am–5:00pm',
                    'Humana, Aetna, Medicare, TRICARE / TriEast / VACCN, Humana Military',
                    '/locations/washington-dc-metro/',
                    'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3099.139685784053!2d-76.68409112458758!3d39.03493443857802!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89b7ef9955077e4f%3A0x5cc97512c91327a3!2s2401%20Brandermill%20Blvd%20%23330%2C%20Gambrills%2C%20MD%2021054%2C%20USA!5e0!3m2!1sen!2sus!4v1',
                ],
            ] as [$name, $addr, $ph, $phRaw, $hrs, $ins, $url, $embed]): ?>
            <div class="flex flex-col overflow-hidden rounded-[2rem] bg-white shadow-soft ring-1 ring-brand-900/10">
                <div class="relative aspect-[16/9] w-full bg-brand-950">
                    <iframe src="<?= e($embed) ?>" title="Map of <?= e($name) ?>" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
                <div class="flex flex-1 flex-col p-7">
                    <h3 class="font-display text-2xl text-brand-950"><a href="<?= e($url) ?>" class="hover:text-teal-700"><?= e($name) ?></a></h3>
                    <p class="mt-2 text-sm font-semibold text-slate-600"><?= e($addr) ?> &middot; <?= e($hrs) ?></p>
                    <p class="mt-2 text-xs text-slate-500"><strong>Insurance:</strong> <?= e($ins) ?></p>
                    <div class="mt-auto flex flex-wrap gap-2.5 pt-6">
                        <a href="<?= e($url) ?>" class="inline-flex rounded-full bg-brand-700 px-5 py-2.5 text-sm font-extrabold text-white transition hover:bg-brand-800">Clinic Page &amp; Directions &rarr;</a>
                        <a href="tel:<?= e($phRaw) ?>" class="inline-flex rounded-full bg-sand-50 px-4 py-2.5 text-sm font-bold text-brand-900 ring-1 ring-brand-900/10 hover:bg-teal-50">Call <?= e($ph) ?></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="bg-white py-16 lg:py-24" aria-labelledby="kw-faq-title">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Common questions</p>
        <h2 id="kw-faq-title" class="mt-3 font-display text-3xl font-normal text-brand-950 sm:text-4xl">Frequently Asked Questions</h2>
        <div class="mt-6 divide-y divide-brand-900/10 border-y border-brand-900/10">
            <?php foreach ($kw['faqs'] as [$fq, $fa]): ?>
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
</section>

<?php
$consultCfg = ['bg' => 'bg-white'];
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
                    <li><a class="hover:text-teal-600" href="/tms-covered-by-insurance/">Insurance Coverage</a></li>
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
