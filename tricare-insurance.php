<?php
/**
 * Novara Healthcare — Dedicated TRICARE Insurance & PTSD/TMS Benefits Page
 * (built to /tricare-insurance/ by build.php)
 * Built from ptsd-therapy.php as starting point.
 *
 * PAYER / CLINICAL REVIEW REQUIRED BEFORE PUBLISHING:
 * 1. Confirm exact in-network / participating status per clinic location for TRICARE West (TriWest Healthcare Alliance, TX),
 *    TRICARE East (Humana Military, MD), and VA Community Care Network (VA CCN) prior to publishing.
 * 2. Copy intentionally uses benefits-verification language ("verify eligibility", "confirm benefits before starting care")
 *    rather than guaranteeing blanket coverage across individual policies.
 * 3. Distinguishes FDA-cleared rTMS for qualifying Major Depressive Disorder (MDD) from off-label qEEG-guided MeRT
 *    (not typically covered as a standalone benefit). Have billing & clinical leadership sign off on marked sections.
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
    'url'      => $site['url'] . 'tricare-insurance/',
    'title'    => 'TRICARE TMS & PTSD Care | Sugar Land TX & Gambrills MD',
    'desc'     => 'Explore TRICARE benefits verification for FDA-cleared TMS depression care alongside MeRT for PTSD with Dr. Gabriel Agbanyim in Sugar Land TX & Gambrills MD.',
    'keywords' => 'TRICARE psychiatry Sugar Land TX, TRICARE PTSD treatment Houston TX, TRICARE depression Gambrills MD, TRICARE medication management verification, TRICARE TMS therapy',
    'image'    => $site['url'] . 'assets/img/ptsd/ptsd-flag.jpg',
];

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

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

/* ---------- PAYER / CLINICAL REVIEW: TRICARE vs VA CCN & Coverage Guidance ---------- */
$tricarePlans = [
    ['TRICARE Prime', 'Active-duty families, retirees, and eligible beneficiaries enrolled with a Primary Care Manager (PCM); referrals/authorizations are verified upfront.'],
    ['TRICARE Select', 'Flexible civilian-provider plan for families and retirees; our team confirms individual plan eligibility and out-of-pocket costs before you start.'],
    ['TRICARE Reserve Select & Retired Reserve', 'Serving Guard and Reserve households across Greater Houston and the DC/Maryland corridor; benefits checked free of charge.'],
    ['TRICARE For Life & TRICARE Young Adult', 'Medicare-wraparound and young-adult military dependents; benefits verification determines applicable depression TMS coverage criteria.'],
];

$faqs = [
    ['Does TRICARE cover TMS therapy for depression at Novara Healthcare?', 'TRICARE benefit guidelines cover FDA-cleared repetitive Transcranial Magnetic Stimulation (rTMS) for qualifying adults diagnosed with Major Depressive Disorder (MDD) who meet medical-necessity and prior-treatment criteria. Because payer network status and plan rules vary by location and policy, our coordinator runs a complimentary benefits verification before you schedule treatment.'],
    ['Does TRICARE cover MeRT therapy or standalone PTSD care?', 'Individualized Magnetic eResonance Therapy (MeRT) is an off-label protocol and is not typically covered as a standalone TRICARE medical benefit—and TRICARE generally does not reimburse TMS for standalone PTSD outside qualifying depression criteria. However, when PTSD overlaps with diagnosed Major Depressive Disorder, our clinician evaluates whether FDA-cleared depression TMS benefits apply alongside any self-pay MeRT options.'],
    ['Which clinic can TRICARE families visit in Texas and Maryland?', 'In Texas, Medical Director Gabriel N. Agbanyim, MD oversees TRICARE patient evaluations at our Sugar Land / Houston clinic (5501 Cabrera Dr Suite 503, Sugar Land, TX 77479; (713) 818-4809; Mon–Fri 7am–6pm). In Maryland, our Gambrills / DC Metro clinic (2401 Brandermill Blvd Suite 330, Gambrills, MD 21054; (301) 479-1341; Mon–Fri 9am–5pm) also verifies TRICARE East / Humana Military and local service options.'],
    ['How is TRICARE different from VA Community Care (VA CCN)?', 'TRICARE is the military health benefit for active-duty families, retirees, Guard/Reserve members, and dependents (administered via TriWest in TX and Humana Military in MD), whereas VA Community Care Network (VA CCN) is a separate VA referral pathway for veterans enrolled in VA healthcare who obtain a community-care consult from their VA provider. Call our team so we can verify whichever program applies to you cleanly.'],
    ['Do active-duty members or TRICARE Prime patients need a referral?', 'Depending on your TRICARE plan option (such as TRICARE Prime versus TRICARE Select), a Primary Care Manager (PCM) referral or regional contractor prior authorization may be required. Our coordinator explains exact steps during your benefits verification.'],
    ['What does it cost to check my TRICARE benefits at Novara Healthcare?', 'Checking your benefits is 100% free and carries zero obligation to begin treatment. Request a callback online below or call Sugar Land at (713) 818-4809 or Gambrills at (301) 479-1341.'],
];

$quotes = [
    ['Within 4 days of being treated, I was sleeping the night. My anger had subsided significantly, & I was smiling & enjoying things again. I was able to focus & concentrate on information much more efficiently & easily, & did not get lost in conversation as I had prior to coming to Novara Healthcare.', 'Marine EOD Tech'],
    ['I was able to reset my circadian rhythm & sleep through the night without medication. My nightmares became few and far between. My anxiety lessened almost immediately… My fiancé & family immediately noticed the change in me & said that it was like they had gotten their ‘old’ Sarah back.', 'Army Veteran'],
    ['I’m a veteran with a history of PTSD, anxiety, depression and poor sleep. I was spiraling into a dark place. In just a couple of weeks, my sleep improved. Today I’m more alert, interacting positively with those around me and I feel confident I’m on the right course for a healthier life.', 'Veteran with PTSD'],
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
            'about'       => [
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)', 'url' => $site['url'] . 'healthcare-services/tms-therapy/'],
                ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)', 'url' => $site['url'] . 'healthcare-services/magnetic-eresonance-therapy/'],
            ],
            'primaryImageOfPage' => $page['image'],
            'audience'    => ['@type' => 'Patient'],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic',
            'name'      => $site['name'],
            'url'       => $site['url'],
            'logo'      => $site['logo'],
            'telephone' => '+17138184809',
            'paymentAccepted' => 'TRICARE (Benefits Verified), HSA, CareCredit, Credit Card, Debit Card',
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
            'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '07:00', 'closes' => '18:00']],
            'department' => [[
                '@type' => 'MedicalClinic',
                'name'  => 'Novara Healthcare — Washington DC Metro',
                'telephone' => '+13014791341',
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => '2401 Brandermill Suite 330', 'addressLocality' => 'Gambrills', 'addressRegion' => 'MD', 'postalCode' => '21054', 'addressCountry' => 'US'],
            ]],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'TMS Insurance Coverage', 'item' => $site['url'] . 'tms-covered-by-insurance/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'TRICARE Insurance & PTSD Care', 'item' => $page['url']],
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
<?php novara_seo_meta(['keywords' => $page['keywords'], 'geo_region' => 'US-TX;US-MD', 'geo_place' => 'Sugar Land, TX; Gambrills, MD']); ?>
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
                    fontFamily: { display: ['Fraunces', 'Georgia', 'serif'], sans: ['Manrope', 'system-ui', 'sans-serif'] },
                    boxShadow: { soft: '0 20px 60px -20px rgba(15, 76, 154, 0.25)' },
                },
            },
        };
    </script>
    <style>
        .text-balance { text-wrap: balance; }
        details > summary::-webkit-details-marker { display: none; }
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
        .reveal { opacity: 0; transform: translateY(32px); transition: opacity .9s cubic-bezier(.2,.7,.2,1), transform .9s cubic-bezier(.2,.7,.2,1); }
        .reveal[data-anim="left"] { transform: translateX(-36px); }
        .reveal[data-anim="right"] { transform: translateX(36px); }
        .reveal.is-visible { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .reveal, .reveal[data-anim] { opacity: 1; transform: none; transition: none; }
            .hero-in { opacity: 1; animation: none; }
        }
    </style>

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="bg-white font-sans text-slate-700 antialiased selection:bg-teal-200 selection:text-brand-900">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand-800 focus:shadow">Skip to content</a>

<!-- ===================== Header ===================== -->
<header id="site-header" class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare" width="300" height="233" class="nav-logo h-11 w-auto sm:h-12">
        </a>

        <ul class="hidden items-center text-[15px] font-semibold xl:flex">
            <?php foreach ($nav as [$label, $href, $items]): ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-3.5 py-2.5"><?= e($label) ?></a></li>
            <?php else: ?>
            <li class="group relative">
                <?php if ($href): ?><a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-3.5 py-2.5" aria-haspopup="true"><?= e($label) ?><svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></a>
                <?php else: ?><button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-3.5 py-2.5" aria-haspopup="true"><?= e($label) ?><svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg></button><?php endif; ?>
                <div class="invisible absolute left-1/2 top-full -translate-x-1/2 translate-y-2 pt-4 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 w-[26rem]">
                    <div class="overflow-hidden rounded-[1.75rem] bg-white text-brand-950 shadow-[0_30px_70px_-20px_rgba(6,26,53,.35)] ring-1 ring-brand-900/5">
                        <ul class="grid gap-1 p-2.5">
                            <?php foreach ($items as $item): [$t, $h] = $item; ?>
                            <li><a <?= link_attrs($h) ?> class="block rounded-2xl px-4 py-2.5 text-[15px] font-bold transition hover:bg-sand-50 hover:text-brand-700"><?= e($t) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </li>
            <?php endif; endforeach; ?>
        </ul>

        <div class="flex items-center gap-1.5">
            <a href="tel:<?= e($site['phone_raw']) ?>" class="nav-link hidden h-11 w-11 items-center justify-center rounded-full sm:flex xl:hidden 2xl:flex" aria-label="Call <?= e($site['phone']) ?>">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
            </a>
            <a href="#consult" class="nav-cta group hidden items-center gap-2 whitespace-nowrap rounded-full py-1.5 pl-5 pr-1.5 text-sm font-bold sm:inline-flex">
                <span>Check Your Benefits</span>
                <span class="nav-cta-dot flex h-8 w-8 items-center justify-center rounded-full transition group-hover:translate-x-0.5"><?= $arrow ?></span>
            </a>
            <button id="menu-btn" type="button" class="nav-link inline-flex h-11 w-11 items-center justify-center rounded-full xl:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 8h16M4 16h16"/></svg>
            </button>
        </div>
    </nav>
    <div id="mobile-menu" class="mx-auto mt-2 hidden max-h-[calc(100svh-6rem)] max-w-[88rem] overflow-y-auto rounded-3xl bg-white p-2 shadow-soft ring-1 ring-brand-900/5 xl:hidden">
        <ul class="grid gap-1 text-base font-semibold text-brand-950">
            <?php foreach ($nav as [$label, $href, $items]): ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="block rounded-2xl px-4 py-3 hover:bg-brand-50"><?= e($label) ?></a></li>
            <?php else: ?>
            <li>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-2xl px-4 py-3 hover:bg-brand-50"><?= e($label) ?></summary>
                    <ul class="mb-2 ml-4 border-l border-brand-100 pl-2 text-[15px]">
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

<?php $check = '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>'; ?>
<?php $stars = '<span class="flex text-amber-400" aria-label="5 out of 5 stars">' . str_repeat('<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z"/></svg>', 5) . '</span>'; ?>

<main id="main">

<!-- ===================== Hero ===================== -->
<section class="relative isolate flex min-h-[92svh] flex-col overflow-hidden bg-brand-950 pt-28 text-white sm:pt-32" aria-labelledby="tricare-hero-title">
    <img src="/assets/img/ptsd/ptsd-flag.jpg" alt="American flag honoring TRICARE military members, veterans, and families cared for at Novara Healthcare" width="960" height="641" fetchpriority="high" decoding="async"
         class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
    <div class="absolute inset-0 -z-10 bg-brand-950/75" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-1/3 bg-gradient-to-t from-brand-950/90 to-transparent" aria-hidden="true"></div>

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 text-center sm:px-6">
        <nav aria-label="Breadcrumb" class="hero-in flex justify-center text-sm text-white/65">
            <ol class="flex flex-wrap items-center justify-center gap-2">
                <li><a href="/" class="hover:text-white">Home</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="/tms-covered-by-insurance/" class="hover:text-white">Insurance &amp; Coverage</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-white">TRICARE Insurance</li>
            </ol>
        </nav>

        <div class="flex flex-1 flex-col items-center justify-center py-14">
            <p class="hero-in inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-200 ring-1 ring-white/20 backdrop-blur [animation-delay:.05s]">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-300" aria-hidden="true"></span>
                Military Families · Active Duty · Retirees · Sugar Land, TX &amp; Gambrills, MD
            </p>
            <h1 id="tricare-hero-title" class="hero-in mx-auto mt-7 max-w-5xl text-balance font-display text-[2.6rem] font-normal leading-[1.03] tracking-[-0.03em] [text-shadow:0_2px_30px_rgba(6,26,53,.55)] [animation-delay:.1s] sm:text-6xl lg:text-[4.8rem]">
                TRICARE Benefits for TMS &amp; <em class="text-teal-200">PTSD Brain Care</em>
            </h1>
            <p class="hero-in mx-auto mt-7 max-w-2xl text-lg leading-relaxed text-white/90 [text-shadow:0_1px_16px_rgba(6,26,53,.6)] [animation-delay:.2s] sm:text-xl">
                Supervised by Medical Director <strong class="font-semibold text-white">Gabriel N. Agbanyim, MD</strong>, Novara Healthcare makes it simple for TRICARE families—especially across Greater Houston &amp; Sugar Land, TX (77479) and Gambrills, MD (21054)—to verify TMS depression benefits and explore individualized PTSD care.
            </p>

            <div class="hero-in mt-10 flex w-full flex-col justify-center gap-3 [animation-delay:.3s] sm:w-auto sm:flex-row">
                <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2 pl-7 pr-2 font-extrabold text-brand-950 shadow-xl ring-2 ring-white/25 transition hover:bg-white">
                    Check Your Benefits
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5 group-hover:bg-brand-700"><?= $arrow ?></span>
                </a>
                <a href="tel:+17138184809" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/15 px-7 py-3.5 font-extrabold ring-1 ring-white/40 backdrop-blur transition hover:bg-white/25">
                    Call Sugar Land: (713) 818-4809
                </a>
            </div>
            <p class="hero-in mt-4 text-xs font-bold uppercase tracking-[0.16em] text-teal-200/90 [animation-delay:.35s]">Free TRICARE Benefits Verification · TX (TriWest) &amp; MD (Humana Military) · Zero Obligation</p>
        </div>

        <dl class="hero-in mb-8 grid grid-cols-2 overflow-hidden rounded-3xl bg-white/10 text-left ring-1 ring-white/15 backdrop-blur-md [animation-delay:.5s] lg:grid-cols-4">
            <?php foreach ([
                ['TRICARE Intake', 'Dr. Gabriel Agbanyim welcoming TRICARE patients'],
                ['Benefits Verified', 'Individual coverage checked before starting'],
                ['FDA-Cleared TMS', 'Covered pathway for qualifying depression'],
                ['Sugar Land Hub', '7 AM–6 PM TX hours built for busy schedules'],
            ] as $i => [$big, $small]): ?>
            <div class="px-5 py-5 sm:px-7 <?= $i % 2 ? 'border-l border-white/15' : '' ?> <?= $i >= 2 ? 'border-t border-white/15 lg:border-t-0' : '' ?> <?= $i === 2 ? 'lg:border-l' : '' ?>">
                <dt class="font-display text-xl sm:text-2xl"><?= e($big) ?></dt>
                <dd class="mt-1 text-sm text-white/70"><?= e($small) ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<?php
$aeo = [
    'bg'       => 'bg-sand-50',
    'label'    => 'Quick Answer · TRICARE & PTSD Benefits',
    'right'    => 'Sugar Land, TX & Gambrills, MD',
    'question' => 'How does TRICARE insurance work for TMS depression treatment and PTSD care at Novara Healthcare?',
    'answer'   => 'TRICARE benefit guidelines generally cover FDA-cleared repetitive TMS (rTMS) for qualifying adults with Major Depressive Disorder (MDD)—including military members and veterans whose depression overlaps with PTSD—when medical-necessity criteria are met. Individualized qEEG-guided MeRT is an off-label protocol not typically covered by TRICARE. Because network participation and authorizations are being confirmed by plan and location, <strong class="font-semibold text-brand-950">our team checks your exact TRICARE benefits upfront at zero cost.</strong>',
    'facts'    => [
        ['Clinical Oversight', 'Gabriel N. Agbanyim, MD (Board-Certified Psychiatrist)'],
        ['Sugar Land, TX (77479)', '(713) 818-4809 · TMS & MeRT · Early 7 AM visits'],
        ['Gambrills, MD (21054)', '(301) 479-1341 · Minutes from Fort Meade · TMS & MeRT'],
        ['Separate VA Track', 'VA Community Care (VA CCN) handled independently below'],
    ],
    'cta'      => ['Check Your Benefits', '#consult'],
    'cta2'     => ['Read Full PTSD Treatment Guide', '/healthcare-services/ptsd-treatment-with-mert/'],
];
include __DIR__ . '/partials/aeo-summary.php';
?>

<!-- Crisis line -->
<div class="border-b border-brand-900/5 bg-teal-50">
    <p class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-3 gap-y-1 px-4 py-3 text-center text-sm text-brand-950 sm:px-6">
        <svg class="h-4 w-4 shrink-0 text-teal-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
        <span>In crisis? Call or text <a href="tel:988" class="font-bold underline underline-offset-2">988</a>, 24/7. <strong class="font-semibold">Veterans: press 1</strong> for the Veterans Crisis Line.</span>
    </p>
</div>

<!-- ===================== PAYER / CLINICAL REVIEW: TRICARE Insurance Breakdown ===================== -->
<section id="tricare-plans" class="scroll-mt-24 bg-white py-20 lg:py-28" aria-labelledby="tricare-plans-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('TRICARE Coverage Guide', 'Verified before care begins'); ?>

        <div class="mt-10 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <h2 id="tricare-plans-title" class="reveal text-balance font-display text-[2.4rem] font-normal leading-[1.06] tracking-[-0.02em] text-brand-950 sm:text-5xl">
                    Growing TRICARE TMS access—with <em class="text-teal-600">clear answers first.</em>
                </h2>
                <div class="reveal mt-6 space-y-5 text-lg leading-relaxed text-slate-600">
                    <p>Novara Healthcare is expanding insurance-covered Transcranial Magnetic Stimulation (TMS) alongside our established qEEG-guided MeRT programs. With Medical Director <strong class="text-brand-950">Gabriel N. Agbanyim, MD</strong> welcoming TRICARE beneficiaries—especially at our growing Sugar Land / Greater Houston clinic—military families have a dedicated outpatient team to help check eligibility.</p>
                    <p>Understanding what insurance covers versus what remains self-pay is essential before you drive to an appointment. Here is how TRICARE benefits typically evaluate brain stimulation care:</p>
                </div>

                <!-- TMS vs MeRT Coverage Matrix (Flagged for Clinical/Payer Confirmation) -->
                <div class="reveal mt-8 space-y-4">
                    <div class="rounded-[1.5rem] border border-teal-200 bg-teal-50/70 p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-teal-800">Insurance-Eligible Pathway · Depression / Comorbid MDD</p>
                        <h3 class="mt-2 font-display text-2xl text-brand-950">FDA-Cleared Repetitive TMS (rTMS)</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">TRICARE medical policy covers FDA-cleared TMS for adults diagnosed with Major Depressive Disorder (MDD) who have not found sufficient relief from prior antidepressant trials and psychotherapy. If your PTSD symptoms overlap with a qualifying MDD diagnosis, our coordinator verifies whether standard TMS meets pre-authorization criteria at your selected clinic.</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-brand-900/10 bg-sand-50 p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-brand-700">Self-Pay &amp; Financing Pathway · Off-Label Care</p>
                        <h3 class="mt-2 font-display text-2xl text-brand-950">Individualized qEEG-Guided MeRT for PTSD</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">Because individualized Magnetic eResonance Therapy (MeRT) uses custom EEG/EKG-guided stimulation and is considered off-label for standalone PTSD, TBI, anxiety, or autism, TRICARE typically does not cover MeRT directly. Families pursuing MeRT receive transparent package pricing via HSA/FSA and CareCredit before starting (<a href="/mert-therapy-cost/" class="font-bold text-brand-700 underline underline-offset-2">see MeRT cost guide</a>).</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="reveal rounded-[2rem] bg-brand-950 p-8 text-white sm:p-10">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">TRICARE Plans We Check Benefits For</p>
                    <h3 class="mt-4 font-display text-3xl font-normal">Eligible military &amp; family plans</h3>
                    <ul class="mt-7 space-y-5">
                        <?php foreach ($tricarePlans as [$planName, $planDesc]): ?>
                        <li class="border-b border-white/10 pb-4 last:border-b-0 last:pb-0">
                            <p class="flex items-center gap-2.5 font-display text-xl text-white">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-400 text-brand-950"><?= $check ?></span>
                                <?= e($planName) ?>
                            </p>
                            <p class="mt-1.5 pl-7 text-sm leading-relaxed text-brand-100/75"><?= e($planDesc) ?></p>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="mt-8 rounded-2xl bg-white/10 p-4 text-xs leading-relaxed text-teal-100 ring-1 ring-white/15">
                        <strong class="text-white">Benefits-Verification Notice:</strong> Payer contracting and network participation vary by clinic and plan region while TRICARE credentialing expands. Our coordinator confirms current in-network/out-of-network benefit details, PCM referral needs, and expected copays prior to your first visit.
                    </div>
                    <a href="#consult" class="mt-7 inline-flex w-full items-center justify-center gap-3 rounded-full bg-teal-300 px-6 py-4 text-sm font-extrabold text-brand-950 transition hover:bg-white">
                        Check Your Benefits Free &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Location-Specific TRICARE & PTSD Focus ===================== -->
<section class="bg-sand-50 py-20 lg:py-24" aria-labelledby="locations-tricare-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Location-Specific Care', 'Services & teams at each Novara clinic'); ?>
        <h2 id="locations-tricare-title" class="reveal mt-6 max-w-3xl text-balance font-display text-4xl font-normal leading-[1.06] text-brand-950 sm:text-5xl">
            Care tied directly to <em class="text-teal-600">your clinic location.</em>
        </h2>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <!-- Sugar Land, TX (Featured) -->
            <div class="reveal rounded-[2rem] bg-white p-8 shadow-soft ring-2 ring-teal-500">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.16em] text-teal-700 ring-1 ring-teal-200">Featured Texas Hub · Sugar Land 77479</span>
                    <span class="text-xs font-bold text-slate-500">TRICARE West / TriWest Region</span>
                </div>
                <h3 class="mt-4 font-display text-3xl text-brand-950">Houston / Sugar Land, TX</h3>
                <p class="mt-3 leading-relaxed text-slate-600">With <strong class="text-brand-950">Gabriel N. Agbanyim, MD</strong> welcoming TRICARE patients in Fort Bend County and Greater Houston, our Sugar Land clinic offers FDA-cleared Apollo TMS for depression &amp; OCD alongside sensory-friendly, off-label MeRT for PTSD, trauma sleep disruption, and TBI.</p>
                <dl class="mt-6 space-y-2 border-y border-brand-900/10 py-4 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Address</dt><dd class="font-semibold text-brand-950">5501 Cabrera Dr Suite 503, Sugar Land, TX 77479</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Direct Phone</dt><dd><a href="tel:+17138184809" class="font-bold text-brand-700 hover:underline">(713) 818-4809</a></dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Hours</dt><dd class="font-semibold">Mon–Fri, 7:00am–6:00pm (Early appts)</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Commercial &amp; Fed Plans</dt><dd class="text-right font-semibold">Aetna, BCBS TX, Cigna, Medicare, TRICARE benefits verified</dd></div>
                </dl>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#consult" class="inline-flex rounded-full bg-brand-700 px-6 py-3 text-sm font-extrabold text-white hover:bg-brand-800">Check Your Benefits (TX) &rarr;</a>
                    <a href="/locations/houston-sugar-land-tx/" class="inline-flex rounded-full bg-sand-50 px-5 py-3 text-sm font-bold text-brand-900 ring-1 ring-brand-900/10 hover:bg-brand-50">Sugar Land Clinic Details</a>
                </div>
            </div>

            <!-- Gambrills, MD -->
            <div class="reveal rounded-[2rem] bg-white p-8 shadow-soft ring-1 ring-brand-900/10">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-800 ring-1 ring-brand-200">DC Metro Hub · Gambrills 21054</span>
                    <span class="text-xs font-bold text-slate-500">TRICARE East / Humana Military Region</span>
                </div>
                <h3 class="mt-4 font-display text-3xl text-brand-950">Gambrills, MD (Washington DC Metro)</h3>
                <p class="mt-3 leading-relaxed text-slate-600">Conveniently located 10 minutes south of Fort Meade off MD-3, our Maryland office serves military families, veterans, and civilian residents across Annapolis, Crofton, Odenton, Bowie, and Washington, DC with TMS therapy and qEEG-guided MeRT.</p>
                <dl class="mt-6 space-y-2 border-y border-brand-900/10 py-4 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Address</dt><dd class="font-semibold text-brand-950">2401 Brandermill Blvd Suite 330, Gambrills, MD 21054</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Direct Phone</dt><dd><a href="tel:+13014791341" class="font-bold text-brand-700 hover:underline">(301) 479-1341</a></dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Hours</dt><dd class="font-semibold">Mon–Fri, 9:00am–5:00pm</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Commercial &amp; Fed Plans</dt><dd class="text-right font-semibold">Humana, Aetna, Medicare, TRICARE East / Humana Military verified</dd></div>
                </dl>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#consult" class="inline-flex rounded-full bg-brand-700 px-6 py-3 text-sm font-extrabold text-white hover:bg-brand-800">Check Your Benefits (MD) &rarr;</a>
                    <a href="/locations/washington-dc-metro/" class="inline-flex rounded-full bg-sand-50 px-5 py-3 text-sm font-bold text-brand-900 ring-1 ring-brand-900/10 hover:bg-brand-50">Gambrills Clinic Details</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== PAYER / CLINICAL REVIEW: Separate VA Community Care (VA CCN) Guidance ===================== -->
<section id="va-ccn" class="scroll-mt-24 bg-white py-20 lg:py-24" aria-labelledby="va-ccn-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Separate Pathway · VA Healthcare', 'Distinct from TRICARE insurance'); ?>
        <div class="mt-8 grid items-center gap-12 rounded-[2.25rem] bg-brand-950 p-8 text-white sm:p-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-teal-300">VA Community Care Network (VA CCN)</p>
                <h2 id="va-ccn-title" class="mt-3 font-display text-3xl font-normal leading-tight sm:text-4xl">
                    Using <em class="text-teal-300">VA Community Care</em> instead of TRICARE?
                </h2>
                <p class="mt-4 leading-relaxed text-brand-100/80">
                    <strong class="text-white">VA Community Care is separate from TRICARE.</strong> Veterans enrolled in VA healthcare who seek care outside a VA medical center must obtain an approved VA Community Care consult/authorization through their VA primary care or mental health team (processed via TriWest in Texas or Optum/TriEast in Maryland)—rather than billing a TRICARE family policy.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-brand-100/75">
                    Coverage scope and authorization eligibility depend on your specific VA referral order and clinic status at the time of scheduling. Contact our team so we can check current VA CCN coordination details separately for you.
                </p>
            </div>
            <div class="flex flex-col gap-3 lg:col-span-5">
                <a href="#consult" class="inline-flex items-center justify-center gap-2 rounded-full bg-teal-300 px-6 py-4 text-sm font-extrabold text-brand-950 transition hover:bg-white">Check Your Benefits &amp; Referral Path &rarr;</a>
                <a href="/healthcare-services/ptsd-treatment-with-mert/" class="inline-flex items-center justify-center rounded-full bg-white/10 px-6 py-3.5 text-sm font-bold text-white ring-1 ring-white/25 transition hover:bg-white/20">Explore PTSD &amp; MeRT Science</a>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Veteran Stories & PTSD Support ===================== -->
<section class="bg-sand-50 py-20 lg:py-24" aria-labelledby="vet-stories-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Military & Veteran Voices', 'PTSD & brain recovery stories'); ?>
        <h2 id="vet-stories-title" class="reveal mt-6 font-display text-4xl font-normal text-brand-950 sm:text-5xl">Real veterans finding <em class="text-teal-600">rest again.</em></h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <?php foreach ($quotes as [$q, $who]): ?>
            <figure class="reveal rounded-[1.75rem] bg-white p-7 shadow-soft ring-1 ring-brand-900/5">
                <?= $stars ?>
                <blockquote class="mt-4 font-display text-lg leading-relaxed text-brand-950">“<?= e($q) ?>”</blockquote>
                <figcaption class="mt-4 text-sm font-bold text-teal-700"><?= e($who) ?></figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
        <p class="mt-6 text-xs text-slate-500">Individual experiences vary and outcomes cannot be guaranteed. See our <a href="/research/" class="font-bold text-brand-700 underline underline-offset-2">Research Library</a> for published military PTSD studies and depression clinical trials.</p>
    </div>
</section>

<!-- ===================== FAQ ===================== -->
<section id="faq" class="bg-white py-20 lg:py-24" aria-labelledby="tricare-faq-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('TRICARE Insurance FAQ', 'Benefits & eligibility answers'); ?>
        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <h2 id="tricare-faq-title" class="reveal text-balance font-display text-4xl font-normal text-brand-950 sm:text-5xl">Questions, <em class="text-brand-600">answered.</em></h2>
                    <p class="reveal mt-5 text-slate-600">Want us to verify your TRICARE policy today? Call Sugar Land at <a href="tel:+17138184809" class="font-bold text-brand-700 underline">(713) 818-4809</a> or Gambrills at <a href="tel:+13014791341" class="font-bold text-brand-700 underline">(301) 479-1341</a>.</p>
                </div>
            </div>
            <div class="border-b border-brand-900/10 lg:col-span-8">
                <?php foreach ($faqs as $i => [$q, $a]): ?>
                <details class="reveal group border-t border-brand-900/10" <?= $i === 0 ? 'open' : '' ?>>
                    <summary class="flex cursor-pointer list-none items-start gap-5 py-6">
                        <h3 class="flex-1 font-display text-xl font-normal leading-snug text-brand-950 transition group-hover:text-brand-600 sm:text-2xl"><?= e($q) ?></h3>
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition duration-300 group-open:rotate-45 group-open:bg-brand-700 group-open:text-white" aria-hidden="true">+</span>
                    </summary>
                    <p class="-mt-1 pb-7 pr-14 leading-relaxed text-slate-600"><?= e($a) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php
$consultCfg = [
    'bg'      => 'bg-white',
    'eyebrow' => 'Free TRICARE & Insurance Verification',
    'title'   => 'Check your <em class="text-teal-300">TRICARE benefits</em> today.',
    'text'    => 'Submit your details below and our New Patient Coordinator will verify your TRICARE or VA Community Care path, explain covered TMS depression criteria versus self-pay MeRT options, and help you schedule with Gabriel N. Agbanyim, MD’s clinic.',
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
                <p class="mt-6 max-w-xs leading-relaxed">Empowering minds, reshaping lives. Personalized TMS and MeRT therapy in Houston &amp; Sugar Land, TX and the Washington DC Metro.</p>
            </div>
            <nav aria-label="Treatments" class="lg:col-span-2 lg:col-start-6">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Treatments</h2>
                <ul class="mt-5 space-y-3 font-medium text-brand-950">
                    <li><a class="hover:text-teal-600" href="/healthcare-services/tms-therapy/">TMS Therapy</a></li>
                    <li><a class="hover:text-teal-600" href="/healthcare-services/magnetic-eresonance-therapy/">MeRT Therapy</a></li>
                    <li><a class="hover:text-teal-600" href="/healthcare-services/ptsd-treatment-with-mert/">PTSD Treatment</a></li>
                    <li><a class="hover:text-teal-600" href="/tms-covered-by-insurance/">Insurance Coverage</a></li>
                    <li><a class="hover:text-teal-600" href="/tricare-insurance/">TRICARE Benefits</a></li>
                </ul>
            </nav>
            <nav aria-label="Quick links" class="lg:col-span-2">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Novara</h2>
                <ul class="mt-5 space-y-3 font-medium text-brand-950">
                    <li><a class="hover:text-teal-600" href="/about/">About us</a></li>
                    <li><a class="hover:text-teal-600" href="/locations/houston-sugar-land-tx/">Sugar Land, TX</a></li>
                    <li><a class="hover:text-teal-600" href="/locations/washington-dc-metro/">Gambrills, MD</a></li>
                    <li><a class="hover:text-teal-600" href="/mert-therapy-cost/">MeRT Therapy Cost</a></li>
                    <li><a class="hover:text-teal-600" href="/contact/">Contact us</a></li>
                </ul>
            </nav>
            <div class="lg:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Visit</h2>
                <address class="mt-5 space-y-4 not-italic text-brand-950">
                    <p>5501 Cabrera Dr Suite 503<br>Sugar Land, TX 77479<br><a href="tel:+17138184809" class="font-bold text-brand-700 hover:underline">(713) 818-4809</a></p>
                    <p>2401 Brandermill Suite 330<br>Gambrills, MD 21054<br><a href="tel:+13014791341" class="font-bold text-brand-700 hover:underline">(301) 479-1341</a></p>
                </address>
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
    <a href="tel:+17138184809" class="rounded-full border border-brand-200 py-3 text-center text-sm font-bold text-brand-800">Call TX Clinic</a>
    <a href="#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-extrabold text-white">Check Your Benefits</a>
</div>
<div class="h-20 sm:hidden" aria-hidden="true"></div>

<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open);
    });
    const header = document.getElementById('site-header');
    const onScroll = () => header.classList.toggle('is-solid', window.scrollY > 24 || !menu.classList.contains('hidden'));
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    const io = new IntersectionObserver((entries) => {
        entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
