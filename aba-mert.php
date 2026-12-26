<?php
/**
 * Novara Healthcare — ABA and MeRT for Autism page (built to /aba-and-mert-for-autism/ by build.php)
 * SEO + conversion: text-on-image hero, what ABA is, soil/seeds synergy, family-reported results, ABA vs MeRT table, video, steps, FAQ, form.
 * CLINICAL REVIEW: MeRT is off-label for autism; outcome wording comes from novarahc.com and must be signed off by
 * Novara's clinical team before publishing. Stock photos: see assets/img/aba/SOURCES.md.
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
    'url'      => $site['url'] . 'aba-and-mert-for-autism/',
    'title'    => 'ABA & MeRT for Autism | Houston, TX & Gambrills, MD',
    'desc'     => 'Pair ABA therapy in Houston TX & Gambrills MD with EEG-guided MeRT for autism. Novara partners with local ABA providers & Pathways to Progress.',
    'keywords' => 'autism psychiatry Sugar Land TX, ABA medication management coordination, mood & depression support Gambrills MD, TRICARE military family autism care, TMS & MeRT therapy for autism',
    'image'    => $site['url'] . 'assets/img/aba/aba-blocks.jpg',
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

/* ---------- ABA & MeRT content (wording from novarahc.com: ABA & MeRT, autism and homepage) ---------- */
$abaSkills = ['Communication & language', 'Social skills & peer play', 'Self-care', 'Academic skills', 'Emotional regulation', 'Daily living & safety'];

$mertMay = [
    ['Attention & focus', 'Increase attention span and focus'],
    ['Emotional regulation', 'Improve emotional regulation'],
    ['Flexibility', 'Enhance cognitive flexibility'],
    ['Sensory calm', 'Reduce anxiety and sensory overload'],
    ['Communication', 'Improve communication and language processing'],
];

$familiesReport = [
    'Increased willingness to participate in ABA therapy',
    'Learning happens more quickly and with less resistance',
    'Previously plateaued progress begins to move forward again',
    'A greater ability to generalize skills to everyday life',
];

$faqs = [
    ['Do we have to stop ABA to start MeRT?', 'No. MeRT is designed to work in harmony with ABA, speech, occupational and physical therapy. Many families continue ABA during and after a course of MeRT, so the two can build on each other.'],
    ['Does Novara provide ABA therapy?', 'Novara provides MeRT. We work alongside ABA providers, including our ABA therapy partner Pathways to Progress.'],
    ['How can MeRT help ABA work better?', 'ABA relies on the ability to learn, retain and apply new behaviors. By improving the brain’s connectivity, MeRT may support attention, emotional regulation, flexibility and language processing, laying neurological groundwork for more successful ABA sessions.'],
    ['Is MeRT FDA-cleared for autism?', 'No. TMS devices are FDA-cleared for Major Depressive Disorder and OCD and are used off-label for autism. MeRT is not a cure, and results vary.'],
    ['How long does MeRT take?', 'For autism, treatment typically spans six to eight weeks, with brief sessions of 30–45 minutes held Monday through Friday. Many families describe changes within the first few weeks.'],
    ['Is it covered by insurance?', 'We accept the following plans. Texas (Sugar Land): Aetna, Blue Cross Blue Shield of Texas, Cigna, Medicare and TRICARE / TriWest / VACCN. Maryland (Gambrills): Humana, Aetna, Medicare, TRICARE / TriEast / VACCN and Humana Military. Coverage depends on your plan, your condition and the treatment, so our team will verify your benefits before you start. We also accept HSA, CareCredit, and credit and debit cards.'],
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
            'about'       => ['@id' => $page['url'] . '#condition'],
            'primaryImageOfPage' => $page['image'],
            'audience'    => ['@type' => 'Patient'],
        ],
        [
            '@type'   => 'MedicalCondition',
            '@id'     => $page['url'] . '#condition',
            'name'    => 'Autism spectrum disorder',
            'alternateName' => ['Autism', 'ASD'],
            'possibleTreatment' => [
                ['@type' => 'MedicalTherapy', 'name' => 'Applied Behavior Analysis (ABA)'],
                ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)', 'url' => $site['url'] . 'healthcare-services/magnetic-eresonance-therapy/'],
            ],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic',
            'name'      => $site['name'],
            'url'       => $site['url'],
            'logo'      => $site['logo'],
            'telephone' => $site['phone_raw'],
            'paymentAccepted' => 'HSA, CareCredit, Credit Card, Debit Card',
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
            'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '09:00', 'closes' => '17:00']],
            'department' => [[
                '@type' => 'MedicalClinic',
                'name'  => 'Novara Healthcare — Washington DC Metro',
                'telephone' => '+13014791341',
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => '2401 Brandermill Suite 330', 'addressLocality' => 'Gambrills', 'addressRegion' => 'MD', 'postalCode' => '21054', 'addressCountry' => 'US'],
            ]],
        ],
        [
            '@type'        => 'VideoObject',
            'name'         => 'MeRT for Autism - Testimonial at Novara Healthcare',
            'description'  => 'A family shares their son’s MeRT journey at Novara Healthcare.',
            'thumbnailUrl' => $site['url'] . 'assets/img/mert/yt-gD366Dvx3Pw.jpg',
            'embedUrl'     => 'https://www.youtube.com/embed/gD366Dvx3Pw',
            'contentUrl'   => 'https://www.youtube.com/watch?v=gD366Dvx3Pw',
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Autism Therapy', 'item' => $site['url'] . 'healthcare-services/autism-therapy/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'ABA and MeRT for Autism', 'item' => $page['url']],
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
<?php novara_seo_meta(['keywords' => $page['keywords']]); ?>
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
        /* Navbar: glass over the dark hero, solid white once scrolled */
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
        /* LeadConnector form: sit above the loading note once shown */
        #inline-y1YRU5i5TlWvJkSP3laM { position: relative; z-index: 1; background: #fff !important; }
    </style>

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="bg-sand-50 font-sans text-slate-700 antialiased selection:bg-teal-200 selection:text-brand-900">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand-800 focus:shadow">Skip to content</a>

<!-- ===================== Header ===================== -->
<?php $chev = '<svg class="h-3.5 w-3.5 opacity-70 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>'; $navLive = fn($h) => (bool) preg_match('#^(/|/about/|/tms-quiz/|/referral/|/blog/|/healthcare-services/|/healthcare-services/depression-therapy/|/healthcare-services/postpartum-depression-treatment/|/healthcare-services/ptsd-treatment-with-mert/|/healthcare-services/autism-therapy/|/healthcare-services/adhd-treatment/|/healthcare-services/anxiety-treatment/|/healthcare-services/ocd-treatment/|/healthcare-services/traumatic-brain-injury-treatment/|/healthcare-services/sleep-disorders-treatment/|/healthcare-services/memory-cognitive-decline-treatment/|/healthcare-services/tms-therapy/|/healthcare-services/magnetic-eresonance-therapy/|/tricare-insurance/|/aba-and-mert-for-autism/|/healthcare-services/mert-plus-therapies/|/research/|/video-resources/|/reviews/|/faq/|/events-specials/|/locations/houston-sugar-land-tx/|/locations/washington-dc-metro/|/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/|/contact/(\#.*)?|tel:.*|https://novarahealthcare\.clientsecure\.me/|https://mymert\.health/|https://www\.carecredit\.com/go/(527JCK|586HNV)/)$#', (string) $h); ?>
<header id="site-header" class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="nav-logo h-11 w-auto sm:h-12">
        </a>

        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as $n => [$label, $href, $items]): $alignRight = $n >= count($nav) - 2; ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Conditions' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Conditions' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Conditions' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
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

<?php $check = '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>'; ?>
<?php $play = '<svg class="ml-0.5 h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 001.5.86l11-6.86a1 1 0 000-1.72l-11-6.86A1 1 0 008 5.14z"/></svg>'; ?>
<main id="main">

<!-- ===================== Hero (text on image) ===================== -->
<section class="relative isolate flex min-h-[100svh] flex-col overflow-hidden bg-brand-950 pt-28 text-white sm:pt-32 lg:min-h-[800px]" aria-labelledby="aba-title">
    <img src="/assets/img/aba/aba-blocks.jpg" alt="Close-up of colorful wooden toy blocks" width="960" height="640" fetchpriority="high" decoding="async"
         class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
    <div class="absolute inset-0 -z-10 bg-brand-950/60" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-1/3 bg-gradient-to-t from-brand-950/70 to-transparent" aria-hidden="true"></div>

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 text-center sm:px-6">
        <nav aria-label="Breadcrumb" class="hero-in flex justify-center text-sm text-white/65">
            <ol class="flex flex-wrap items-center justify-center gap-2">
                <li><a href="/" class="hover:text-white">Home</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="/healthcare-services/autism-therapy/" class="hover:text-white">Autism Therapy</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-white">ABA and MeRT</li>
            </ol>
        </nav>

        <div class="flex flex-1 flex-col items-center justify-center py-14">
            <p class="hero-in inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-200 ring-1 ring-white/20 backdrop-blur [animation-delay:.05s]">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-300" aria-hidden="true"></span>
                Enhancing the efficacy of ABA
            </p>
            <h1 id="aba-title" class="hero-in mx-auto mt-7 max-w-5xl text-balance font-display text-[2.7rem] font-normal leading-[1.02] tracking-[-0.03em] [text-shadow:0_2px_30px_rgba(6,26,53,.5)] [animation-delay:.1s] sm:text-6xl lg:text-[5.2rem]">
                ABA and MeRT for autism in Sugar Land, TX &amp; <em class="text-teal-200">Gambrills, MD</em>
            </h1>
            <p class="hero-in mx-auto mt-7 max-w-2xl text-lg leading-relaxed text-white/90 [text-shadow:0_1px_16px_rgba(6,26,53,.6)] [animation-delay:.2s] sm:text-xl">
                Two effective approaches, working together. MeRT can help the brain become more receptive, so the skills built in ABA take root faster.
            </p>

            <div class="hero-in mt-10 flex w-full flex-col justify-center gap-3 [animation-delay:.3s] sm:w-auto sm:flex-row">
                <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2 pl-7 pr-2 font-extrabold text-brand-950 shadow-xl ring-2 ring-white/25 transition hover:bg-white">
                    Book Your Free Consultation
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5 group-hover:bg-brand-700"><?= $arrow ?></span>
                </a>
                <a href="#together" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/15 px-7 py-3.5 font-extrabold ring-1 ring-white/40 backdrop-blur transition hover:bg-white/25">How They Work Together</a>
            </div>
            <p class="hero-in mt-4 text-xs font-bold uppercase tracking-[0.16em] text-teal-200/90 [animation-delay:.35s]">Keep your ABA team · Ages 3+ · Sensory-friendly clinics</p>
        </div>

        <dl class="hero-in mb-8 grid grid-cols-2 overflow-hidden rounded-3xl bg-white/10 text-left ring-1 ring-white/15 backdrop-blur-md [animation-delay:.5s] lg:grid-cols-4">
            <?php foreach ([
                ['ABA', 'builds skills through behavior science'],
                ['MeRT', 'EEG-guided brain therapy'],
                ['Together', 'each can enhance the other'],
                ['Keep your team', 'MeRT works alongside ABA'],
            ] as $i => [$big, $small]): ?>
            <div class="px-5 py-5 sm:px-7 <?= $i % 2 ? 'border-l border-white/15' : '' ?> <?= $i >= 2 ? 'border-t border-white/15 lg:border-t-0' : '' ?> <?= $i === 2 ? 'lg:border-l' : '' ?>">
                <dt class="font-display text-xl sm:text-2xl"><?= e($big) ?></dt>
                <dd class="mt-1 text-sm text-white/65"><?= e($small) ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<?php
$aeo = [
    'bg'       => 'bg-sand-50',
    'label'    => 'Quick Answer · ABA + MeRT',
    'right'    => 'Ages 3+ · Sugar Land, TX & Gambrills, MD',
    'question' => 'Can MeRT therapy be combined with ABA therapy for autism?',
    'answer'   => 'Yes. <strong class="font-semibold text-brand-950">MeRT and ABA therapy</strong> are designed to work together without pausing your child’s existing behavioral program. While ABA teaches communication, social, and daily-living skills, EEG-guided MeRT (off-label for autism) targets brainwave regulation to support attention, emotional calm, and learning readiness.',
    'facts'    => [
        ['How They Pair', 'MeRT prepares the brain; ABA builds skills'],
        ['Typical Schedule', '30–45 min sessions Mon–Fri for 6–8 weeks'],
        ['Your Care Team', 'Works alongside your current BCBA & therapists'],
        ['FDA Clarity', 'Off-label protocol; not a cure; results vary'],
    ],
    'cta'      => ['Talk to Our Autism Care Coordinator', '#consult'],
    'cta2'     => ['Explore MeRT Plus Therapies', '/healthcare-services/mert-plus-therapies/'],
];
include __DIR__ . '/partials/aeo-summary.php';
?>

<!-- ===================== What is ABA ===================== -->
<section id="what-is-aba" class="bg-white py-20 lg:py-28" aria-labelledby="aba-what-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('What is ABA Therapy?', 'Applied Behavior Analysis'); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <h2 id="aba-what-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">One of the most trusted <em class="text-brand-600">autism therapies.</em></h2>
                <div class="reveal mt-6 space-y-5 text-lg leading-relaxed text-slate-600">
                    <p>Applied Behavior Analysis (ABA) is one of the most widely used and scientifically supported treatments for autism spectrum disorder. Based on the science of learning and behavior, it uses strategies like positive reinforcement to encourage helpful behaviors and reduce those that interfere with learning.</p>
                    <p>For example, a child might receive praise or a favorite toy after making eye contact or using a word to request something. ABA can help children, teens and adults, and early intervention often leads to the biggest gains.</p>
                </div>
                <p class="reveal mt-8 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">ABA may focus on</p>
                <ul class="reveal mt-4 flex flex-wrap gap-2">
                    <?php foreach ($abaSkills as $sk): ?>
                    <li class="rounded-full bg-sand-50 px-4 py-2 text-sm font-semibold text-brand-900 ring-1 ring-brand-900/10"><?= e($sk) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-5 lg:col-start-8">
                <img src="/assets/img/aba/aba-writing.jpg" alt="A child’s hands tracing letters on a practice worksheet" width="960" height="640" loading="lazy" decoding="async" class="reveal aspect-[4/3] w-full rounded-[2rem] object-cover">
                <ol class="mt-8 divide-y divide-brand-900/10 border-y border-brand-900/10" data-stagger>
                    <?php foreach ([
                        ['Assessment', 'A Board-Certified Behavior Analyst (BCBA) identifies strengths, challenges and needs.'],
                        ['Goal setting', 'Therapist and family set personalized goals, from communication to reducing challenging behaviors.'],
                        ['Intervention', 'One-on-one, structured activities and real-life practice at home, in clinic or at school.'],
                        ['Data & review', 'Progress is tracked constantly, and strategies are adjusted when something isn’t working.'],
                    ] as $i => [$t, $d]): ?>
                    <li class="reveal grid grid-cols-[2.5rem_1fr] gap-4 py-4">
                        <span class="font-display text-lg italic text-teal-600">0<?= $i + 1 ?></span>
                        <div><p class="font-semibold text-brand-950"><?= e($t) ?></p><p class="mt-1 text-[15px] leading-relaxed text-slate-600"><?= e($d) ?></p></div>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Soil & seeds ===================== -->
<section id="together" class="relative scroll-mt-24 overflow-hidden bg-brand-950 py-20 text-white lg:py-28" aria-labelledby="together-title">
    <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-teal-500/10 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('A Synergistic Approach', 'ABA + MeRT', true); ?>

        <h2 id="together-title" class="reveal mt-12 max-w-5xl text-balance font-display text-[2.4rem] font-normal leading-[1.1] tracking-[-0.02em] sm:text-6xl">
            Think of MeRT as preparing the brain’s <em class="text-teal-300">“soil”</em>, making it more receptive to the <em class="text-teal-300">“seeds”</em> planted during ABA.
        </h2>
        <p class="reveal mt-8 max-w-2xl text-lg leading-relaxed text-brand-100/80">ABA relies on the ability to learn, retain and apply new behaviors. When a child’s brain is calmer, more organized and better able to process information, they’re often more engaged, less frustrated and better equipped to learn.</p>

        <div class="mt-14 grid gap-12 border-t border-white/10 pt-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <h3 class="reveal font-display text-3xl font-normal">By improving brain connectivity, MeRT may:</h3>
                <p class="reveal mt-4 leading-relaxed text-white/60">MeRT is a personalized, non-pharmaceutical therapy that uses qEEG and EKG to tailor gentle magnetic stimulation to each brain’s unique rhythm. <a href="/healthcare-services/magnetic-eresonance-therapy/" class="font-semibold text-teal-200 underline underline-offset-2">Learn about MeRT</a></p>
            </div>
            <ul class="grid gap-3 sm:grid-cols-2 lg:col-span-7" data-stagger>
                <?php foreach ($mertMay as [$k, $v]): ?>
                <li class="reveal rounded-2xl bg-white/[.05] p-5 ring-1 ring-white/10">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-300"><?= e($k) ?></p>
                    <p class="mt-2 text-white/90"><?= e($v) ?></p>
                </li>
                <?php endforeach; ?>
                <li class="reveal flex items-center rounded-2xl bg-teal-300 p-5 text-brand-950">
                    <p class="font-display text-xl leading-snug">The neurological groundwork for more successful ABA sessions.</p>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- ===================== Families report ===================== -->
<section id="results" class="bg-white py-20 lg:py-28" aria-labelledby="results-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('What Families Report', 'After a course of MeRT'); ?>

        <div class="mt-12 grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <figure class="reveal relative lg:col-span-5" data-anim="wipe">
                <img src="/assets/img/aba/aba-board-game.jpg" alt="Children’s hands moving pieces on a colorful board game" width="960" height="640" loading="lazy" decoding="async" class="aspect-[4/5] w-full rounded-[2rem] object-cover object-[60%_center]">
                <figcaption class="absolute bottom-5 left-5 right-5 rounded-2xl bg-white/90 p-4 text-sm text-brand-950 shadow-soft backdrop-blur sm:right-auto sm:max-w-xs">
                    <span class="font-display text-lg italic">Previously plateaued progress can begin to move forward again.</span>
                </figcaption>
            </figure>
            <div class="lg:col-span-6 lg:col-start-7">
                <h2 id="results-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">When ABA starts <em class="text-brand-600">clicking.</em></h2>
                <p class="reveal mt-6 text-lg leading-relaxed text-slate-600">In many cases, families report that after a course of MeRT:</p>
                <ul class="mt-6 space-y-4" data-stagger>
                    <?php foreach ($familiesReport as $item): ?>
                    <li class="reveal flex gap-3" data-anim="right">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700"><?= $check ?></span>
                        <span class="text-lg text-brand-950"><?= e($item) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p class="reveal mt-8 leading-relaxed text-slate-600">Many families also describe improved eye contact, more spontaneous speech, increased emotional connection and a general shift in awareness within the first few weeks.</p>
                <p class="reveal mt-4 text-sm text-slate-500">MeRT is used off-label for autism and is not a cure. Results vary.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Comparison ===================== -->
<section id="compare" class="bg-sand-50 py-20 lg:py-28" aria-labelledby="compare-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('ABA vs MeRT', 'Different roles, one goal'); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <h2 id="compare-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-5xl">Different roles, <em class="text-brand-600">one goal.</em></h2>
                <p class="reveal mt-6 text-lg leading-relaxed text-slate-600">ABA teaches the skills. MeRT supports the brain doing the learning. Together, families may unlock greater potential and more meaningful engagement.</p>
                <img src="/assets/img/aba/aba-crayons.jpg" alt="A young child choosing from a pot of colorful crayons" width="960" height="679" loading="lazy" decoding="async" class="reveal mt-10 hidden aspect-[4/3] w-full rounded-[2rem] object-cover lg:block">
            </div>
            <div class="reveal overflow-x-auto lg:col-span-8">
                <table class="w-full min-w-[560px] text-left">
                    <thead>
                        <tr class="border-b-2 border-brand-900/10">
                            <th scope="col" class="py-4 pr-4"><span class="sr-only">Feature</span></th>
                            <th scope="col" class="py-4 pr-4 font-display text-2xl font-normal text-brand-700">ABA</th>
                            <th scope="col" class="py-4 pr-4 font-display text-2xl font-normal text-teal-600">MeRT</th>
                            <th scope="col" class="py-4 font-display text-2xl font-normal text-brand-950">Together</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-900/10 text-[15px]">
                        <?php foreach ([
                            ['Focus', 'Behavior and skills', 'Brain connectivity', 'Skills built on a more receptive brain'],
                            ['How', 'Positive reinforcement, structured practice', 'Gentle magnetic pulses tuned to a qEEG', 'Each may enhance the other'],
                            ['Led by', 'BCBA and ABA therapists', 'Novara’s clinical team', 'Your child’s whole care team'],
                            ['Where', 'Home, clinic or school', 'Our sensory-friendly clinic', 'Both, side by side'],
                        ] as [$k, $a, $m, $t]): ?>
                        <tr>
                            <th scope="row" class="py-4 pr-4 align-top font-semibold text-slate-500"><?= e($k) ?></th>
                            <td class="py-4 pr-4 align-top text-brand-950"><?= e($a) ?></td>
                            <td class="py-4 pr-4 align-top text-brand-950"><?= e($m) ?></td>
                            <td class="py-4 align-top font-semibold text-brand-950"><?= e($t) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="mt-6 text-sm text-slate-500">Novara provides MeRT and works alongside ABA providers, including our ABA therapy partner <strong class="font-semibold text-brand-950">Pathways to Progress</strong>.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Family story video ===================== -->
<section id="story" class="bg-white py-20 lg:py-28" aria-labelledby="story-title">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-4">
            <p class="reveal text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Family story</p>
            <h2 id="story-title" class="reveal mt-4 text-balance font-display text-[2.4rem] font-normal leading-[1.06] tracking-[-0.02em] text-brand-950 sm:text-5xl">A Novara family’s <em class="text-brand-600">story.</em></h2>
            <p class="reveal mt-6 text-lg leading-relaxed text-slate-600">A Novara family shares their son’s MeRT journey for autism.</p>
            <a href="/healthcare-services/autism-therapy/#stories" class="reveal group mt-6 inline-flex items-center gap-2 font-bold text-brand-700 hover:text-brand-900">More family stories <span class="transition group-hover:translate-x-1"><?= $arrow ?></span></a>
        </div>
        <figure class="reveal lg:col-span-8" data-anim="zoom">
            <div class="relative aspect-video overflow-hidden rounded-[2rem] bg-black shadow-soft">
                <button type="button" data-yt="gD366Dvx3Pw" data-title="MeRT for autism: a Novara family’s story" class="group absolute inset-0 h-full w-full" aria-label="Play video: a family shares their son’s MeRT journey">
                    <img src="/assets/img/mert/yt-gD366Dvx3Pw.jpg" alt="Video: MeRT for autism: a Novara family’s story" width="960" height="540" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                    <span class="absolute inset-0 bg-brand-950/20" aria-hidden="true"></span>
                    <span class="absolute left-1/2 top-1/2 flex h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-brand-800 shadow-xl transition duration-300 group-hover:scale-110 group-hover:bg-teal-300" aria-hidden="true">
                        <span class="absolute inset-0 animate-ping rounded-full bg-white/40 [animation-duration:2.4s]"></span>
                        <svg class="relative ml-1 h-8 w-8" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 001.5.86l11-6.86a1 1 0 000-1.72l-11-6.86A1 1 0 008 5.14z"/></svg>
                    </span>
                </button>
            </div>
        </figure>
    </div>
</section>

<!-- ===================== What to expect ===================== -->
<section id="what-to-expect" class="bg-sand-50 py-20 lg:py-28" aria-labelledby="expect-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('What to Expect', 'Our ASD clinic'); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <h2 id="expect-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">Could MeRT be the <em class="text-brand-600">missing piece?</em></h2>
                <p class="reveal mt-6 text-lg leading-relaxed text-slate-600">If you’re already pursuing ABA and looking for ways to enhance it, you don’t need to decide anything today. Here’s how to find out.</p>
            </div>
            <ol class="relative lg:col-span-7">
                <span class="absolute bottom-10 left-[1.65rem] top-10 w-px bg-gradient-to-b from-teal-400 via-brand-200 to-transparent sm:left-[2.15rem]" aria-hidden="true"></span>
                <?php foreach ([
                    ['Free call', 'Talk with our New Patient Coordinator', 'They’ll explain how it all works and address any questions, including how MeRT fits around your child’s ABA schedule.'],
                    ['Painless & non-invasive', 'qEEG brain scan', 'A painless brain scan, with an EKG, maps brainwave activity.'],
                    ['Informed decision', 'Consultation with our clinician', 'We review the results together and discuss the potential benefits of MeRT, so you can decide whether to move forward.'],
                    ['6–8 weeks', 'MeRT alongside ABA', 'Brief sessions of 30–45 minutes, Monday through Friday, while ABA continues.'],
                ] as $i => [$meta, $t, $d]): ?>
                <li class="reveal relative grid grid-cols-[3.5rem_1fr] gap-5 pb-10 last:pb-0 sm:grid-cols-[4.5rem_1fr] sm:gap-8" data-anim="right">
                    <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full bg-white font-display text-xl text-brand-800 ring-1 ring-brand-900/10 sm:h-[4.3rem] sm:w-[4.3rem] sm:text-2xl"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                    <div class="pt-2 sm:pt-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-600"><?= e($meta) ?></p>
                        <h3 class="mt-2 font-display text-2xl font-normal text-brand-950 sm:text-[1.75rem]"><?= e($t) ?></h3>
                        <p class="mt-3 leading-relaxed text-slate-600"><?= e($d) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
                <li class="reveal relative ml-[4.5rem] mt-4 sm:ml-[6.5rem]">
                    <a href="#consult" class="group inline-flex items-center gap-3 rounded-full bg-brand-700 py-2 pl-6 pr-2 font-bold text-white shadow-lg shadow-brand-700/20 transition hover:bg-brand-800">
                        Start With Step One
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 transition group-hover:translate-x-0.5"><?= $arrow ?></span>
                    </a>
                </li>
            </ol>
        </div>
    </div>
</section>

<?php $quizCta = ['text' => 'Answer 8 quick questions about your child’s (or your own) symptoms and history to see whether MeRT may be worth exploring, then book a free consultation if you’d like to talk it through.']; include __DIR__ . '/partials/quiz-cta.php'; ?>

<!-- ===================== FAQ ===================== -->
<section id="faq" class="bg-white py-20 lg:py-28" aria-labelledby="faq-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('ABA & MeRT FAQ', 'Your questions, answered'); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <h2 id="faq-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-5xl">Questions, <em class="text-brand-600">answered.</em></h2>
                    <p class="reveal mt-6 text-slate-600">Still unsure? Call our New Patient Coordinator: <a href="tel:<?= e($site['phone_raw']) ?>" class="font-bold text-brand-700 underline underline-offset-4"><?= e($site['phone']) ?></a></p>
                </div>
            </div>
            <div class="border-b border-brand-900/10 lg:col-span-8">
                <?php foreach ($faqs as $i => [$q, $a]): ?>
                <details class="reveal group border-t border-brand-900/10" <?= $i === 0 ? 'open' : '' ?>>
                    <summary class="flex cursor-pointer list-none items-start gap-5 py-6">
                        <h3 class="flex-1 font-display text-xl font-normal leading-snug text-brand-950 transition group-hover:text-brand-600 sm:text-2xl"><?= e($q) ?></h3>
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition duration-300 group-open:rotate-45 group-open:bg-brand-700 group-open:text-white group-open:ring-brand-700" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </summary>
                    <p class="-mt-1 pb-7 pr-14 leading-relaxed text-slate-600"><?= e($a) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php novara_local_care_strip('Autism & ABA Partner Care', '/locations/houston-sugar-land-tx/autism-mert-therapy/', '/locations/washington-dc-metro/autism-mert-therapy/', '/autism-treatment-near-me/', 'MeRT Therapy Cost & Financing', '/mert-therapy-cost/'); ?>

<!-- ===================== Final CTA + form ===================== -->
<section id="consult" class="scroll-mt-24 bg-white px-3 pb-3 sm:px-5 sm:pb-5" aria-labelledby="cta-title">
    <div class="relative isolate mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-brand-950 px-4 py-16 text-white sm:px-6 lg:py-24">
        <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 right-0 -z-10 h-80 w-80 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <p class="reveal text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Free consultation</p>
                <h2 id="cta-title" class="reveal mt-5 text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] sm:text-6xl">Help ABA go <em class="text-teal-300">further.</em></h2>
                <p class="reveal mt-6 max-w-lg text-lg leading-relaxed text-brand-100/75">Talk to our New Patient Coordinator about adding MeRT alongside your child’s ABA. We’ll explain how it works, answer your questions and help check your coverage. No pressure, no commitment.</p>
                <dl class="reveal mt-10 divide-y divide-white/10 border-y border-white/10">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Call</dt><dd><a href="tel:<?= e($site['phone_raw']) ?>" class="font-display text-2xl hover:text-teal-300"><?= e($site['phone']) ?></a></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Hours</dt><dd class="text-lg">Mon–Fri, 9:00am–5:00pm</dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Clinics</dt><dd class="text-lg">Sugar Land, TX · Gambrills, MD</dd></div>
                </dl>
                <p class="reveal mt-6 text-xs text-white/45">If you or someone you know is in crisis, call or text <a href="tel:988" class="font-bold text-white/80 underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline, 24/7). MeRT is not an emergency treatment.</p>
            </div>

            <!-- Enquiry form (LeadConnector embed, same form as the TMS landing page) -->
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-[2rem] bg-white shadow-soft ring-1 ring-brand-900/10">
                    <div class="bg-brand-700 px-6 py-5 text-white sm:px-8">
                        <p class="font-display text-2xl">See if MeRT is right for your family</p>
                        <p class="mt-1 text-sm text-white/70">Free consultation · No obligation · Takes 30 seconds</p>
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
                            title="See if TMS is right for you: enquiry form">
                        </iframe>
                        <script src="https://link.msgsndr.com/js/form_embed.js"></script>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-t border-brand-900/5 bg-sand-50 px-6 py-4 text-sm sm:px-8">
                        <span class="flex items-center gap-1.5 text-slate-500">
                            <svg class="h-4 w-4 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            Private &amp; secure
                        </span>
                        <span class="font-semibold text-slate-500">Callback within clinic hours</span>
                    </div>
                </div>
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
                <a href="https://www.carecredit.com/apply/" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-extrabold text-brand-800 ring-1 ring-brand-900/15 transition hover:bg-brand-700 hover:text-white">Apply for CareCredit ↗</a>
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

    // Header: glass over the hero, solid once scrolled (or menu open)
    const header = document.getElementById('site-header');
    const onScroll = () => header.classList.toggle('is-solid', window.scrollY > 24 || !menu.classList.contains('hidden'));
    window.addEventListener('scroll', onScroll, { passive: true });
    btn.addEventListener('click', onScroll);
    onScroll();

    // Vimeo: load the player only on click
    document.querySelectorAll('[data-vimeo]').forEach(b => b.addEventListener('click', () => {
        const f = document.createElement('iframe');
        f.src = 'https://player.vimeo.com/video/' + b.dataset.vimeo + '?autoplay=1&dnt=1';
        f.title = b.dataset.title;
        f.allow = 'autoplay; fullscreen; picture-in-picture';
        f.allowFullscreen = true;
        f.className = 'absolute inset-0 h-full w-full';
        b.replaceWith(f);
    }));

    // Testimonial cards: play in a lightbox
    const ytDialog = document.getElementById('yt-dialog');
    if (ytDialog) {
        const slot = document.getElementById('yt-dialog-slot');
        const close = () => { ytDialog.close(); slot.innerHTML = ''; };
        document.querySelectorAll('[data-yt-open]').forEach(b => b.addEventListener('click', () => {
            const f = document.createElement('iframe');
            f.src = 'https://www.youtube-nocookie.com/embed/' + b.dataset.ytOpen + '?autoplay=1&rel=0';
            f.title = b.dataset.title;
            f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            f.allowFullscreen = true;
            f.className = 'absolute inset-0 h-full w-full';
            const vertical = b.hasAttribute('data-vertical');
            slot.classList.toggle('aspect-video', !vertical);
            slot.classList.toggle('aspect-[9/16]', vertical);
            ytDialog.style.width = vertical ? 'min(92vw, calc(85vh * 9 / 16))' : '';
            slot.innerHTML = ''; slot.appendChild(f);
            ytDialog.showModal();
        }));
        document.getElementById('yt-dialog-close').addEventListener('click', close);
        ytDialog.addEventListener('click', e => { if (e.target === ytDialog) close(); });
        ytDialog.addEventListener('cancel', () => { slot.innerHTML = ''; });
    }

    // Lightweight YouTube embed: load the player only on click
    document.querySelectorAll('[data-yt]').forEach(b => b.addEventListener('click', () => {
        const f = document.createElement('iframe');
        f.src = 'https://www.youtube-nocookie.com/embed/' + b.dataset.yt + '?autoplay=1&rel=0';
        f.title = b.dataset.title;
        f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
        f.allowFullscreen = true;
        f.className = 'absolute inset-0 h-full w-full';
        b.replaceWith(f);
    }));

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
