<?php
/**
 * Novara Healthcare — About page (built to /about/ by build.php)
 * Same design system as the homepage: Tailwind (CDN), Fraunces + Manrope, brand / teal / sand palette.
 * Content follows novarahc.com/novarahc-com-about/; clinic photos are Novara's own, device photos are official neurocare images.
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
$page = [
    'url'   => $site['url'] . 'about/',
    'title' => 'About Novara Healthcare | TMS & MeRT Clinics in TX & MD',
    'desc'  => 'Novara Healthcare was founded by parents after MeRT transformed their son. Meet Medical Director Gabriel N. Agbanyim, MD & visit our TX & MD clinics.',
    'image' => $site['url'] . 'assets/img/about/team-community.jpg',
];
$seoKeywords = 'psychiatry Sugar Land TX, Dr Gabriel N Agbanyim MD psychiatrist, medication management Gambrills MD, depression & PTSD specialists Houston, TRICARE psychiatry & TMS clinic';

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

/* ---------- About FAQs ---------- */
$aboutFaqs = [
    ['Who is Medical Director Gabriel N. Agbanyim, MD?', 'Gabriel N. Agbanyim, MD is a board-certified psychiatrist trained at Wayne State University School of Medicine and Louisiana State University. He oversees clinical evaluations, qEEG interpretation, and TMS/MeRT protocols across Novara Healthcare.'],
    ['Why was Novara Healthcare founded?', 'Novara Healthcare was co-founded by parents in Sugar Land, Texas after seeing individualized Magnetic e-Resonance Therapy (MeRT) help their young son on the autism spectrum make meaningful gains in sleep, calm, and expressive speech.'],
    ['Where are Novara Healthcare’s outpatient brain clinics located?', 'Our Texas clinic is at 5501 Cabrera Dr Suite 503, Sugar Land, TX 77479 (serving Greater Houston), and our Maryland clinic is at 2401 Brandermill Blvd Suite 330, Gambrills, MD 21054 (serving Washington DC, Annapolis, and Baltimore).'],
    ['Do I need a referral to schedule an initial consultation?', 'No referral is required. You can call our patient coordinators directly at (713) 818-4809 or request a complimentary 15-minute phone consultation online to discuss TMS or MeRT candidacy and insurance benefits.'],
];

/* ---------- Structured data ---------- */
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'AboutPage',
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
            'slogan'    => 'Empowering Minds, Reshaping Lives',
            'employee'  => ['@type' => 'Physician', 'name' => 'Gabriel N. Agbanyim, MD', 'jobTitle' => 'Medical Director'],
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
            'department' => [[
                '@type' => 'MedicalClinic',
                'name'  => 'Novara Healthcare — Washington DC Metro',
                'telephone' => '+13014791341',
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => '2401 Brandermill Suite 330', 'addressLocality' => 'Gambrills', 'addressRegion' => 'MD', 'postalCode' => '21054', 'addressCountry' => 'US'],
            ]],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $aboutFaqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => $page['url']],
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
    <?php novara_seo_meta(['keywords' => $seoKeywords]); ?>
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
    <link rel="preload" as="image" href="/assets/img/about/team-community-800.jpg" fetchpriority="high">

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
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'About' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'About' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'About' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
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

<!-- ===================== Hero ===================== -->
<section class="relative isolate overflow-hidden bg-sand-50 pb-16 pt-36 sm:pt-44 lg:pb-24" aria-labelledby="about-title">
    <div class="pointer-events-none absolute -right-40 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-40 top-64 -z-10 h-[420px] w-[420px] rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>
    <!-- EEG trace behind the headline -->
    <svg class="pointer-events-none absolute inset-x-0 top-[18rem] -z-10 h-24 w-full opacity-60 sm:top-[22rem]" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path class="eeg-path" d="M0 60 H180 L200 40 L215 82 L232 22 L250 98 L268 50 L284 66 L300 60 H520 L536 52 L548 70 L560 60 H700 L716 30 L730 96 L746 12 L764 108 L780 44 L796 72 L812 60 H1040 L1056 48 L1068 74 L1082 60 H1220 L1238 38 L1252 86 L1268 28 L1284 92 L1300 60 H1440" stroke="#3ec4b2" stroke-opacity=".35" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid items-end gap-10 lg:grid-cols-12">
            <h1 id="about-title" class="lg:col-span-8">
                <span class="hero-in flex items-center gap-4 text-xs font-bold uppercase tracking-[0.28em] text-teal-600 sm:text-sm">
                    <span class="h-px w-10 bg-teal-500" aria-hidden="true"></span>
                    About Novara Healthcare
                </span>
                <span class="hero-in mt-7 block text-balance font-display text-[3rem] font-normal leading-[1] tracking-[-0.03em] text-brand-950 [animation-delay:.1s] sm:text-7xl lg:text-[6rem]">
                    Empowering minds, <em class="text-teal-600">reshaping lives.</em>
                </span>
            </h1>
            <div class="hero-in [animation-delay:.2s] lg:col-span-4 lg:pb-3">
                <p class="text-lg leading-relaxed text-slate-600">
                    Novara Healthcare was founded out of a pair of parents’ unwavering determination to help their son unlock his potential after being diagnosed with Autism spectrum disorder (ASD). Inspired by the life-changing progress their son experienced with MeRT therapy, the founders were driven to bring this innovative solution to other families facing similar challenges.
                </p>
                <div class="mt-6 flex flex-wrap gap-2.5">
                    <a href="#consult" class="inline-flex items-center justify-center rounded-full bg-brand-700 px-6 py-3 text-sm font-extrabold text-white shadow-soft transition hover:bg-brand-800">Book a Free Consultation</a>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-bold text-brand-900 ring-1 ring-brand-900/15 transition hover:bg-brand-50">Call <?= e($site['phone']) ?></a>
                </div>
                <p class="mt-3 text-xs font-semibold text-slate-500">No-cost consultation &middot; Sugar Land, TX &amp; Gambrills, MD</p>
            </div>
        </div>

        <figure class="hero-in relative mt-14 [animation-delay:.3s] lg:mt-16">
            <div class="overflow-hidden rounded-[2rem]">
                <img src="/assets/img/about/team-community-800.jpg" srcset="/assets/img/about/team-community-800.jpg 900w, /assets/img/about/team-community.jpg 1800w" sizes="(min-width: 1280px) 1232px, 100vw"
                     alt="The Novara Healthcare team at a branded outreach table at a community event" width="1800" height="1350" fetchpriority="high" decoding="async"
                     class="aspect-[4/3] w-full object-cover object-[50%_30%] sm:aspect-[16/9] lg:aspect-[21/9]">
            </div>
            <figcaption class="absolute bottom-5 left-5 flex items-center gap-3 rounded-full bg-white/90 py-2 pl-2 pr-5 text-sm font-semibold text-brand-950 shadow-soft backdrop-blur sm:bottom-8 sm:left-8">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-300 text-brand-950">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                </span>
                Our team, out in the community
            </figcaption>
            <!-- Sticker -->
            <div class="absolute -top-8 right-6 hidden h-32 w-32 rotate-6 flex-col items-center justify-center rounded-full bg-brand-700 text-center text-white shadow-soft sm:flex lg:right-12">
                <span class="font-display text-sm italic text-teal-200">Founded by</span>
                <span class="font-display text-xl leading-tight">parents,</span>
                <span class="font-display text-sm italic text-teal-200">for families</span>
            </div>
        </figure>
    </div>
</section>
<?php
$aeoSummary = [
    'eyebrow' => 'Quick clinical overview',
    'title' => 'Who is behind Novara Healthcare?',
    'summary' => 'Novara Healthcare is a physician-led neuromodulation practice co-founded by parents whose son progressed with Magnetic eResonance Therapy (MeRT), operating clinics in Sugar Land (Houston metro), TX and Gambrills (Washington, D.C. metro), MD under Medical Director Dr. Gabriel N. Agbanyim, MD.',
    'facts' => [
        ['Medical Director', 'Gabriel N. Agbanyim, MD (Board-certified psychiatrist)'],
        ['Core Treatments', 'FDA-cleared rTMS & qEEG-guided MeRT'],
        ['Technology', 'neurocare Apollo TMS & quantitative EEG brain mapping'],
        ['Care Locations', 'Sugar Land, TX & Gambrills, MD (Mon–Fri, 9–5)'],
    ],
    'primaryCta' => ['#consult', 'Request Free Consultation'],
    'secondaryCta' => ['/tms-quiz/', 'Take the 2-Min Candidacy Quiz'],
];
include __DIR__ . '/partials/aeo-summary.php';
?>

<!-- ===================== Medical Director ===================== -->
<section id="medical-director" class="bg-white py-20 lg:py-28" aria-labelledby="director-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our Medical Director', 'Board-certified physician'); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <span class="reveal flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-brand-600 to-brand-900 font-display text-4xl text-white ring-8 ring-brand-50" aria-hidden="true">GA</span>
                    <h2 id="director-title" class="reveal mt-8 font-display text-4xl font-normal leading-[1.08] tracking-[-0.01em] text-brand-950 sm:text-5xl">Gabriel N. Agbanyim, MD</h2>
                    <p class="reveal mt-3 text-slate-500">Medical Director, Novara Healthcare</p>
                    <p class="reveal mt-1 font-display italic text-teal-600">Empowering Minds, Reshaping Lives</p>

                    <ul class="reveal mt-8 divide-y divide-brand-900/10 border-y border-brand-900/10">
                        <?php foreach ([
                            ['M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'Board-certified physician'],
                            ['M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342', 'Wayne State University School of Medicine'],
                            ['M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21', 'Residency, Louisiana State University'],
                        ] as [$icon, $t]): ?>
                        <li class="flex items-center gap-3 py-4 text-[15px] font-semibold text-brand-950">
                            <svg class="h-5 w-5 shrink-0 text-teal-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $icon ?>"/></svg>
                            <?= e($t) ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-7 lg:col-start-6">
                <div class="reveal space-y-6 text-lg leading-relaxed text-slate-600">
                    <p class="text-xl leading-snug text-brand-950 sm:text-2xl">As a board-certified physician who graduated from Wayne State University School of Medicine and completed his residency at Louisiana State University, Dr. Gabriel Agbanyim brings both professional excellence and deeply personal experience to his work at Novara Healthcare.</p>
                    <p>After years of practicing medicine, it was Dr. Agbanyim’s own son who ultimately led him to MeRT (Magnetic e-Resonance Therapy). Diagnosed with autism at the age of two, his son made slow gains with conventional therapies. But when MeRT was introduced, everything changed: eye contact, speech, and emotional engagement began to emerge in ways Dr. Agbanyim had only hoped for. Inspired by the transformation he witnessed firsthand, he dove into the science and made it his mission to bring this innovative therapy to families who, like his, are searching for answers.</p>
                    <p>At Novara Healthcare, Dr. Agbanyim and his team offer MeRT therapy for children and adults navigating a wide range of neurological and developmental conditions, including autism, ADHD, anxiety, depression, PTSD, OCD, traumatic brain injury, and more. The clinic also supports patients seeking brain optimization for improved focus, mood, and performance.</p>
                    <p>What sets Dr. Agbanyim apart is not only his clinical knowledge, but his compassionate, holistic approach. He believes every child is unique, and that therapy should never erase their individuality, but rather empower their independence. As a parent and a physician, he serves as a co-pilot for families: adjusting care plans based on results, listening closely to caregivers, and celebrating each subtle but meaningful milestone along the way.</p>
                </div>

                <!-- Pull quote -->
                <figure class="reveal relative mt-14 pl-2 sm:pl-0">
                    <svg class="absolute -left-2 -top-8 h-20 w-20 text-teal-200 sm:-left-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.6 6C6.5 7.3 4.5 10 4.5 13.4c0 2.6 1.6 4.6 3.9 4.6 2 0 3.5-1.5 3.5-3.4 0-1.9-1.3-3.3-3.1-3.3-.3 0-.7 0-.9.1.5-1.7 2-3.3 3.8-4.2L9.6 6zm9 0c-3.1 1.3-5.1 4-5.1 7.4 0 2.6 1.6 4.6 3.9 4.6 2 0 3.5-1.5 3.5-3.4 0-1.9-1.3-3.3-3.1-3.3-.3 0-.7 0-.9.1.5-1.7 2-3.3 3.8-4.2L18.6 6z"/></svg>
                    <blockquote class="relative font-display text-2xl leading-[1.35] text-brand-950 sm:text-[2rem]">Watching a nonverbal child speak their parent’s name for the first time — those are the moments that remind me why I do this work. It’s about more than improvement. <em class="text-teal-600">It’s about hope.</em></blockquote>
                    <figcaption class="relative mt-5 flex items-center gap-3 text-sm text-slate-500"><span class="h-px w-8 bg-teal-400" aria-hidden="true"></span>Dr. Gabriel N. Agbanyim, MD</figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Founder's story (dark band) ===================== -->
<section id="story" class="relative overflow-hidden bg-brand-950 py-20 text-white lg:py-28" aria-labelledby="story-title">
    <div class="pointer-events-none absolute -left-40 top-20 h-[520px] w-[520px] rounded-full bg-teal-500/10 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-[420px] w-[420px] rounded-full bg-brand-600/20 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our Story', 'In the founder’s words', true); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <h2 id="story-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] sm:text-6xl">
                        Guiding those in <em class="text-teal-300">the dark.</em>
                    </h2>
                    <p class="reveal mt-6 text-lg leading-relaxed text-brand-100/75">Novara Healthcare is committed to delivering personalized care to individuals with autism and depression, offering hope and healing through compassionate services and groundbreaking therapies designed to unlock each patient’s full potential.</p>
                    <p class="reveal mt-10 font-display text-5xl leading-tight text-teal-200 sm:text-6xl">“Mommy, are you ok?”</p>
                    <p class="reveal mt-3 text-sm text-white/50">Her son’s first full-sentence question, during his second round of MeRT.</p>
                </div>
            </div>

            <article class="reveal lg:col-span-7 lg:col-start-6">
                <div class="space-y-6 text-[17px] leading-[1.85] text-white/75">
                    <p class="first-letter:float-left first-letter:mr-3 first-letter:mt-1.5 first-letter:font-display first-letter:text-[4.2rem] first-letter:leading-[.8] first-letter:text-teal-300">When my son was born in 2017, he was a happy, curious baby who met or exceeded all his developmental milestones. He made eye contact, mimicked his older sister, and babbled back when we spoke to him. He was engaged with the world around him, full of life and promise. But then, everything began to change.</p>
                    <p>Slowly, he stopped imitating us. He stopped responding to his name. His eye contact faded, and he no longer tried to communicate through gestures or sounds. He became more particular about food, restricting what he would eat and refusing to let anyone else feed him. His sensory sensitivities intensified, covering his ears at noises that never bothered him before. He began to withdraw, and as a mother, I could feel him slipping away.</p>
                </div>

                <details class="group mt-8">
                    <summary class="inline-flex cursor-pointer list-none items-center gap-3 rounded-full bg-white py-2 pl-6 pr-2 font-bold text-brand-950 transition hover:bg-teal-100 group-open:hidden">
                        Read the founder’s full story
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-700 text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg></span>
                    </summary>

                    <div class="space-y-6 text-[17px] leading-[1.85] text-white/75">
                        <p class="font-display text-2xl text-white">Then, his weight dropped.</p>
                        <p>It was terrifying. Watching your child lose skills they once had, struggle to eat, and fall behind is a kind of fear that only a parent can truly understand. The uncertainty, fearing for the future, the grief, the overwhelming need to find answers: it overwhelmed me.</p>
                        <p>At age two, he was diagnosed with autism. He had difficulty following directions, would become frustrated easily, and his main form of communication was crying and tantrums. He was hyperactive, unable to focus on tasks or engage in educational activities. Every day felt like we were grasping at solutions, hoping something would help.</p>
                        <p>I threw myself into research, determined to find ways to support him. I enrolled him in ABA therapy and feeding therapy, adjusted his diet as best I could, and tried supplements. I was willing to do anything that could help him gain back what he had lost and gain independence.</p>
                        <p>That’s when my mother introduced me to Magnetic e-Resonance Therapy (MeRT).</p>
                        <p>At first, I was skeptical. I read everything I could about it: its safety, its risks, and the science behind it. I knew there were no guarantees, but I also knew that if there was even a chance it could help my son, I had to try it.</p>

                        <h3 class="!mt-14 font-display text-3xl font-normal text-white">A Glimmer of Hope</h3>
                        <p>Within the first week of treatment, something incredible happened: he slept through the night. For the first time in what felt like forever, he was calm. He was more present. He even watched most of a movie, something he had never done before.</p>
                        <p>By the end of six weeks, his improvements became undeniable. He was more aware of his surroundings, understood where we lived in relation to places we frequented, and instead of immediately melting down in frustration, he started using more words.</p>
                        <p>Then, in the midst of a second round of MeRT a year later, something even bigger happened.</p>
                        <p>He asked me a full-sentence question.</p>
                        <p class="!my-10 border-l-2 border-teal-300 pl-6 font-display text-4xl leading-tight text-white sm:text-5xl">“Mommy, are you ok?”</p>
                        <p>I was initially skeptical; I wasn’t sure if he knew what he was saying. So, I responded, “yes, I’m ok are you ok?” And he responded “yes”. I was flooded with emotions and started to cry, it was my first conversation with my son! I was elated to hear him talk and actually know and understand what he was saying.</p>
                        <p>I had spent so long wishing I could have a conversation with my son. And now, here he was, talking to me. His speech therapist, ABA team, and our family members were shocked at his rapid progress. His therapy became more effective, amplifying the skills he was learning for months afterward.</p>
                        <p>By his third round of MeRT, he was verbal. Not just saying words, having full conversations. He asks questions, expresses emotions, and advocates for himself. He qualified for special support in a general education classroom and started making friends.</p>
                        <p>For the first time since his regression, I had hope again.</p>

                        <h3 class="!mt-14 font-display text-3xl font-normal text-white">The Birth of Novara Healthcare</h3>
                        <p>MeRT has been instrumental in my son’s journey. His recovery isn’t over (autism is a lifelong experience), but this therapy has helped him build independence, confidence, and communication skills that once felt out of reach.</p>
                        <p>As I learned more about MeRT, I discovered that it is an individualized, targeted form of Transcranial Magnetic Stimulation (TMS). While TMS has long been used to treat depression and neurological conditions, MeRT tailors treatment to each patient’s unique brainwave activity, making it a powerful tool for autism, PTSD, anxiety, cognitive impairment, and more.</p>
                        <p>I realized this therapy could help not just children like my son, but also adults struggling with depression, PTSD, and neurological challenges.</p>
                        <p>That’s why my husband, a physician, and I founded Novara Healthcare, to bring this life-changing therapy to other families. Our services include:</p>
                        <ul class="space-y-3 pl-5 marker:text-teal-300 [list-style:disc]">
                            <li><strong class="font-semibold text-white">MeRT &amp; TMS Therapy:</strong> non-invasive treatments for autism, depression, PTSD, anxiety, cognitive impairment, and more.</li>
                            <li><strong class="font-semibold text-white">Private-Pay Primary Care:</strong> a thorough, patient-focused approach to optimizing long-term health, offering comprehensive care without rushed appointments.</li>
                        </ul>
                        <p>At Novara Healthcare in Riverstone, Sugar Land, we offer more than just treatments: we offer hope. Hope for progress, hope for connection, and hope for a better future.</p>
                        <p>If you are searching for answers, if you’re where I once was (afraid, overwhelmed, determined to help your child, loved one, or yourself), I invite you to book a free consultation to see if MeRT/TMS therapy could be part of your healing journey.</p>
                        <p class="font-display text-2xl text-teal-200">Novara Healthcare believes in Empowering Minds, Reshaping Lives.</p>
                    </div>
                </details>

                <a href="/healthcare-services/" class="group mt-10 flex w-fit items-center gap-2 font-bold text-teal-200 hover:text-white">
                    View our services
                    <span class="transition group-hover:translate-x-1"><?= $arrow ?></span>
                </a>
            </article>
        </div>
    </div>
</section>

<!-- ===================== Our clinic ===================== -->
<section id="clinic" class="bg-white py-20 lg:py-28" aria-labelledby="clinic-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our Clinic', 'Sugar Land, TX · Gambrills, MD'); ?>

        <div class="mt-12 grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <h2 id="clinic-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">
                    Reaching as many minds as <em class="text-brand-600">possible.</em>
                </h2>
                <p class="reveal mt-6 max-w-md text-lg leading-relaxed text-slate-600">Our clinic is designed to be both convenient and welcoming, featuring ample parking and a sensory-friendly space tailored to the needs of our patients. Whether you’re local or traveling from neighboring communities, we’re here to support your journey to wellness.</p>
                <a href="/research/" class="reveal mt-8 inline-flex font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-8 hover:text-brand-900">View our Research studies</a>
            </div>

            <div class="grid grid-cols-2 items-start gap-4 lg:col-span-6 lg:col-start-7">
                <figure class="reveal relative" data-anim="wipe">
                    <img src="/assets/img/about/sugarland-lounge-800.jpg" srcset="/assets/img/about/sugarland-lounge-800.jpg 900w, /assets/img/about/sugarland-lounge.jpg 1800w" sizes="(min-width: 1024px) 26vw, 50vw"
                         alt="Patient lounge with leather sofas and artwork at Novara Healthcare in Sugar Land, TX" width="1800" height="1350" loading="lazy" decoding="async"
                         class="aspect-[3/4] w-full rounded-[2rem] object-cover">
                    <figcaption class="mt-3 flex items-center gap-2 text-sm font-semibold text-brand-950"><span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>Sugar Land, TX</figcaption>
                </figure>
                <figure class="reveal relative mt-16" data-anim="wipe" style="transition-delay:.15s">
                    <img src="/assets/img/about/maryland-reception.jpg" alt="Reception desk at Novara Healthcare in Gambrills, MD" width="765" height="1020" loading="lazy" decoding="async"
                         class="aspect-[3/4] w-full rounded-[2rem] object-cover">
                    <figcaption class="mt-3 flex items-center gap-2 text-sm font-semibold text-brand-950"><span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>Gambrills, MD</figcaption>
                    <span class="absolute -left-6 top-8 flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-bold text-brand-950 shadow-soft ring-1 ring-brand-900/5">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-teal-100 text-teal-700"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></span>
                        Sensory-friendly
                    </span>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Therapies + care ===================== -->
<section id="care" class="bg-sand-50 py-20 lg:py-28" aria-label="Our therapies and our team">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('How We Care', 'Therapies · Team'); ?>

        <div class="mt-14 space-y-20 lg:space-y-28">
        <?php foreach ([
            [
                'label' => 'Our Therapies', 'title' => 'Exceptional therapies for <em class="text-brand-600">better futures.</em>',
                'text'  => 'At Novara Healthcare, we specialize in advanced therapies such as Magnetic eResonance Therapy (MeRT) and Transcranial Magnetic Stimulation (TMS). These innovative treatments are designed to improve brain function and mental well-being by targeting specific neurological pathways. MeRT and TMS are personalized to each patient’s needs, helping to enhance communication, focus, and emotional resilience while promoting lasting progress in mental development.',
                'cta'   => ['Call us now', 'tel:' . $site['phone_raw']],
                'chip'  => 'MeRT · TMS',
                'img'   => '/assets/img/apollo/apollo-clinician-session', 'w' => 1600, 'h' => 1067, 'pos' => '70% center',
                'alt'   => 'Clinician adjusting the coil for a patient seated beside the Apollo TMS therapy system',
            ],
            [
                'label' => 'Our Team', 'title' => 'Nurturing the heart <em class="text-brand-600">and mind.</em>',
                'text'  => 'Our team at Novara Healthcare is made up of highly skilled professionals who are passionate about making a difference. We believe that expertise is only part of the equation: true healing happens when care is delivered with empathy and understanding. Every patient is treated like family, with personalized therapy plans crafted to meet their unique needs and goals. Our welcoming, sensory-friendly environment ensures that patients and their families feel supported at every step of their journey.',
                'cta'   => ['Book appointment', '/#contact'],
                'chip'  => 'Every patient treated like family',
                'img'   => '/assets/img/about/sugarland-consult', 'w' => 1200, 'h' => 1600, 'pos' => '50% 40%',
                'alt'   => 'Bright consultation room with a white desk, blue velvet chair and brain artwork at Novara Healthcare',
            ],
        ] as $i => $row): $flip = $i % 2 === 1; ?>
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-16">
            <figure class="reveal relative lg:col-span-6 <?= $flip ? 'lg:order-2 lg:col-start-7' : '' ?>" data-anim="wipe" style="--wipe:#faf8f4">
                <div class="overflow-hidden rounded-[2rem]">
                    <img src="<?= e($row['img']) ?>-800.jpg" srcset="<?= e($row['img']) ?>-800.jpg 800w, <?= e($row['img']) ?>.jpg <?= $row['w'] ?>w" sizes="(min-width: 1024px) 50vw, 100vw"
                         alt="<?= e($row['alt']) ?>" width="<?= $row['w'] ?>" height="<?= $row['h'] ?>" loading="lazy" decoding="async"
                         class="aspect-[4/3] w-full object-cover" style="object-position: <?= e($row['pos']) ?>">
                </div>
                <figcaption class="absolute bottom-5 <?= $flip ? 'right-5' : 'left-5' ?> rounded-full bg-white/90 px-4 py-2 text-xs font-bold text-brand-950 shadow backdrop-blur"><?= e($row['chip']) ?></figcaption>
            </figure>
            <div class="lg:col-span-5 <?= $flip ? 'lg:order-1' : 'lg:col-start-8' ?>">
                <p class="reveal flex items-baseline gap-4">
                    <span class="font-display text-5xl italic leading-none text-teal-400/70">0<?= $i + 1 ?></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600"><?= e($row['label']) ?></span>
                </p>
                <h2 class="reveal mt-5 text-balance font-display text-4xl font-normal leading-[1.06] tracking-[-0.02em] text-brand-950 sm:text-5xl"><?= $row['title'] ?></h2>
                <p class="reveal mt-6 text-lg leading-relaxed text-slate-600"><?= e($row['text']) ?></p>
                <a href="<?= e($row['cta'][1]) ?>" class="reveal group mt-8 inline-flex items-center gap-3 rounded-full bg-brand-700 py-2 pl-6 pr-2 font-bold text-white shadow-lg shadow-brand-700/20 transition hover:bg-brand-800">
                    <?= e($row['cta'][0]) ?>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== Apollo technology ===================== -->
<section id="technology" class="bg-white py-20 lg:py-28" aria-labelledby="tech-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our Technology', 'Apollo TMS · neurocare, Germany'); ?>

        <div class="mt-12 grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <h2 id="tech-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">
                    Advanced TMS technology for <em class="text-brand-600">superior care.</em>
                </h2>
                <p class="reveal mt-6 text-lg leading-relaxed text-slate-600">At Novara Healthcare, we use the latest Apollo TMS machines, engineered in Germany by neurocare, to provide state-of-the-art Transcranial Magnetic Stimulation (TMS) therapy. These cutting-edge devices deliver precise, personalized brain stimulation, enhancing treatment effectiveness for depression and other neurological conditions.</p>
                <p class="reveal mt-5 leading-relaxed text-slate-600">We use Neurocare’s patented Apollo TMS therapy system to deliver precise, non-invasive brain stimulation: a non-pharmacological approach to treating Depression, Autism spectrum disorder, and other mental health conditions.</p>
                <a href="/#contact" class="reveal group mt-8 inline-flex items-center gap-3 rounded-full bg-brand-700 py-2 pl-6 pr-2 font-bold text-white shadow-lg shadow-brand-700/20 transition hover:bg-brand-800">
                    Schedule a consultation now
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                </a>
            </div>

            <div class="lg:col-span-6 lg:col-start-7">
                <figure class="reveal relative" data-anim="zoom">
                    <img src="/assets/img/apollo/apollo-system-800.jpg" srcset="/assets/img/apollo/apollo-system-800.jpg 800w, /assets/img/apollo/apollo-system.jpg 1600w" sizes="(min-width: 1024px) 45vw, 100vw"
                         alt="The Apollo TMS therapy system by neurocare: treatment chair, coil arm and control unit" width="1600" height="1050" loading="lazy" decoding="async"
                         class="w-full rounded-[2rem]">
                    <figcaption class="absolute left-5 top-5 rounded-full bg-white/90 px-3 py-1.5 text-xs font-semibold text-brand-950 shadow backdrop-blur">Apollo TMS therapy system</figcaption>
                </figure>
                <ul class="mt-8 grid grid-cols-3 gap-4" data-stagger>
                    <?php foreach ([
                        ['M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418', 'Engineered in Germany'],
                        ['M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'Non-invasive'],
                        ['M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5', 'Drug-free'],
                    ] as [$icon, $t]): ?>
                    <li class="reveal flex flex-col items-center gap-3 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-teal-50 text-teal-700 ring-1 ring-teal-200/70">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $icon ?>"/></svg>
                        </span>
                        <span class="text-sm font-bold text-brand-950"><?= e($t) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php novara_render_faq_section($aboutFaqs, 'About our team & clinics.', 'About Novara FAQ', 'bg-sand-50'); ?>

<?php
$consultCfg = [
    'bg' => 'bg-white',
    'eyebrow' => 'Free consultation',
    'title' => 'Schedule an appointment with <em class="text-teal-300">Novara.</em>',
    'text' => 'Partner with a team dedicated to renewing minds, reshaping lives, and restoring hope. Submit the form for a no-cost consultation to see if MeRT or TMS could fit your goals.',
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
                    <li><a class="hover:text-teal-600" href="/about/" aria-current="page">About us</a></li>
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
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
