<?php
/**
 * Novara Healthcare — Healthcare Services overview (built to /healthcare-services/ by build.php)
 * Hub page: condition chooser, TMS & MeRT, condition clinics, autism programs, steps, clinics, FAQ, form.
 * CLINICAL REVIEW: wording comes from novarahc.com and the individual service pages.
 */

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => '(713) 818-4809',
    'phone_raw' => '+17138184809',
    'email'     => 'info@novarahealthtx.com',
    'logo'      => 'https://novarahc.com/wp-content/uploads/2026/03/Novara-Healthcare-Logo.png',
    'favicon'   => 'https://novarahc.com/wp-content/uploads/2026/03/cropped-favicon1-192x192.png',
];
$page = [
    'url'   => $site['url'] . 'healthcare-services/',
    'title' => 'Healthcare Services: TMS & MeRT | Sugar Land, TX & Gambrills, MD',
    'desc'  => 'TMS and EEG-guided MeRT for depression, autism, PTSD, anxiety and more at Novara Healthcare in Sugar Land (Houston), TX & Gambrills, MD. Free consultation.',
    'image' => $site['url'] . 'assets/img/apollo/apollo-psychotherapy.jpg',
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
        ['Anxiety', '/healthcare-services/anxiety-treatment/'],
        ['Traumatic Brain Injury', '/healthcare-services/traumatic-brain-injury-treatment/'],
        ['Sleep Disorders', '/healthcare-services/sleep-disorders-treatment/'],
    ]],
    ['Resources', null, [
        ['Research', 'https://novarahc.com/research/'],
        ['Video Resources', 'https://novarahc.com/video-resources/'],
        ['Reviews', '/#reviews'],
        ['FAQ', 'https://novarahc.com/faq/'],
        ['Events & Specials', 'https://novarahc.com/events-specials/'],
        ['Apply for CareCredit', 'https://www.carecredit.com/apply/'],
        ['Lodging & Attractions in Sugar Land Texas', 'https://novarahc.com/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/'],
    ]],
    ['Contact Us', null, [
        ['Contact', 'https://novarahc.com/https-novarahc-com-contact/'],
        ['Referral Form', 'https://novarahc.com/https-novarahc-com-contact/referral/'],
        ['Houston / Sugar Land, TX', 'https://novarahc.com/locations/houston-sugar-land-tx/'],
        ['Washington DC Metro', 'https://novarahc.com/locations/washington-dc-metro/'],
    ]],
    ['Log In', null, [
        ['SimplePractice Patient Portal', 'https://novarahealthcare.clientsecure.me/'],
        ['Treatment Portal', 'https://mymert.health/'],
    ]],
];

/* ---------- Services overview (wording from novarahc.com/healthcare-services/ and the new service pages) ---------- */
$help = [
    ['Depression', '/healthcare-services/depression-therapy/'],
    ['Postpartum depression', '/healthcare-services/postpartum-depression-treatment/'],
    ['Autism', '/healthcare-services/autism-therapy/'],
    ['PTSD', '/healthcare-services/ptsd-treatment-with-mert/'],
    ['Anxiety', '/healthcare-services/anxiety-treatment/'],
    ['Traumatic brain injury', '/healthcare-services/traumatic-brain-injury-treatment/'],
    ['Sleep disorders', '/healthcare-services/sleep-disorders-treatment/'],
];

$treatments = [
    ['Transcranial Magnetic Stimulation (TMS)', 'FDA-cleared for depression', 'A non-invasive treatment for depression that uses magnetic pulses to stimulate the prefrontal cortex, which is often underactive in depression. Typically used when medication or therapy hasn’t been effective.', ['Depression', '20–40 min sessions', 'No sedation'], '/assets/img/apollo/apollo-clinician-session-800.jpg', 800, 533, 'Clinician adjusting the coil for a patient seated beside the Apollo TMS system', '/healthcare-services/tms-therapy/'],
    ['Magnetic eResonance Therapy (MeRT)', 'Personalized by your EEG', 'An advanced, non-invasive treatment that maps your brainwaves with a qEEG, then tunes gentle magnetic pulses to balance activity and improve communication between brain regions.', ['Autism', 'Depression', 'PTSD', 'Anxiety', 'TBI'], '/assets/img/mert/mert-brain.jpg', 960, 640, 'Illustration of a glowing human brain', '/healthcare-services/magnetic-eresonance-therapy/'],
];

$clinics = [
    ['Depression Clinic', 'Overcome the weight of depression', 'Relieving depression improves mood, health, relationships and productivity. TMS and MeRT offer drug-free options when medication hasn’t been enough.', '/assets/img/depression/dep-hope-sunlight.jpg', 'A woman raising her arms in the sunlight', '/healthcare-services/depression-therapy/'],
    ['ASD Clinic', 'A safe, sensory-friendly space', 'Designed to minimize distractions and promote comfort, our autism clinic uses MeRT to help improve communication, focus and behavior.', '/assets/img/autism/aut-bubbles.jpg', 'A girl blowing a giant soap bubble', '/healthcare-services/autism-therapy/'],
    ['PTSD Treatment', 'Trusted by veterans & families', 'EEG-guided MeRT helps restore healthier brainwave patterns. Tricare and ChampVA benefits may apply.', '/assets/img/ptsd/ptsd-lake-calm.jpg', 'A man looking out over a calm mountain lake', '/healthcare-services/ptsd-treatment-with-mert/'],
];

$faqs = [
    ['Which treatment is right for me, TMS or MeRT?', 'TMS is a proven, standardized protocol that is FDA-cleared for depression. MeRT is an evolution of TMS that personalizes treatment to your qEEG brain map and is used for autism, PTSD, anxiety and more. We’ll help you choose at your free consultation.'],
    ['Do you treat children?', 'Yes. Our ASD clinic is designed for children and families, and MeRT may be considered for children, teens and adults. TMS for depression is for adults.'],
    ['Is treatment FDA-cleared?', 'TMS (rTMS) is FDA-cleared for major depressive disorder and OCD. MeRT for autism, PTSD, TBI and other conditions is an off-label use and not FDA-cleared. Results vary.'],
    ['Is it covered by insurance?', 'Tricare, ChampVA and Tricare For Life plans may offer benefits for MeRT. For other insurers we are out-of-network and provide documentation to request reimbursement. We accept HSA, CareCredit, and credit and debit cards.'],
    ['How do I get started?', 'Book a free consultation with our New Patient Coordinator. Next comes a painless qEEG brain scan and EKG, then a consultation with our clinician to review results. You decide whether to move forward.'],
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
            'primaryImageOfPage' => $page['image'],
            'mainEntity'  => ['@id' => $page['url'] . '#services'],
        ],
        [
            '@type' => 'ItemList',
            '@id'   => $page['url'] . '#services',
            'name'  => 'Novara Healthcare services',
            'itemListElement' => array_map(fn($i, $s) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $s[0], 'url' => $site['url'] . ltrim($s[1], '/')], array_keys($list = [
                ['TMS Therapy', '/healthcare-services/tms-therapy/'],
                ['Magnetic eResonance Therapy (MeRT)', '/healthcare-services/magnetic-eresonance-therapy/'],
                ['Depression Therapy', '/healthcare-services/depression-therapy/'],
                ['Autism Therapy', '/healthcare-services/autism-therapy/'],
                ['PTSD Treatment with MeRT', '/healthcare-services/ptsd-treatment-with-mert/'],
                ['ABA and MeRT for Autism', '/aba-and-mert-for-autism/'],
                ['MeRT Plus Therapies', '/healthcare-services/mert-plus-therapies/'],
            ]), $list),
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic',
            'name'      => $site['name'],
            'url'       => $site['url'],
            'logo'      => $site['logo'],
            'telephone' => $site['phone_raw'],
            'medicalSpecialty' => ['Neurologic', 'Psychiatric'],
            'availableService' => [
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)'],
                ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)'],
            ],
            'paymentAccepted' => 'HSA, CareCredit, Credit Card, Debit Card',
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
            'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '09:00', 'closes' => '17:00']],
            'department' => [[
                '@type' => 'MedicalClinic',
                'name'  => 'Novara Healthcare — Washington DC Metro',
                'telephone' => $site['phone_raw'],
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
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Healthcare Services', 'item' => $page['url']],
            ],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en-US" class="scroll-smooth scroll-pt-28">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page['title']) ?></title>
    <meta name="description" content="<?= e($page['desc']) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="<?= e($page['url']) ?>">
    <meta name="theme-color" content="#061a35">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="<?= e($page['title']) ?>">
    <meta property="og:description" content="<?= e($page['desc']) ?>">
    <meta property="og:url" content="<?= e($page['url']) ?>">
    <meta property="og:image" content="<?= e($page['image']) ?>">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page['title']) ?>">
    <meta name="twitter:description" content="<?= e($page['desc']) ?>">
    <meta name="twitter:image" content="<?= e($page['image']) ?>">

    <link rel="icon" href="<?= e($site['favicon']) ?>" sizes="192x192">
    <link rel="apple-touch-icon" href="https://novarahc.com/wp-content/uploads/2026/03/cropped-favicon1-180x180.png">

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
        #inline-VTaPJ2RsmQibnG0BVy7i { position: relative; z-index: 1; background: #fff !important; }
    </style>

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="bg-sand-50 font-sans text-slate-700 antialiased selection:bg-teal-200 selection:text-brand-900">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand-800 focus:shadow">Skip to content</a>

<!-- ===================== Header ===================== -->
<?php $chev = '<svg class="h-3.5 w-3.5 opacity-70 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>'; ?>
<header id="site-header" class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="nav-logo h-11 w-auto sm:h-12">
        </a>

        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as $n => [$label, $href, $items]): $alignRight = $n >= count($nav) - 2; ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Treatments' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Treatments' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Treatments' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
                <?php endif; ?>
                <div class="invisible absolute top-full w-72 translate-y-2 pt-4 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 <?= $alignRight ? 'right-0' : 'left-1/2 -translate-x-1/2' ?>">
                    <ul class="rounded-3xl bg-white p-2 text-[15px] text-brand-950 shadow-soft ring-1 ring-brand-900/5">
                        <?php foreach ($items as $item): [$t, $h] = $item; $kids = $item[2] ?? []; ?>
                        <?php if ($kids): ?>
                        <li class="group/sub relative">
                            <a class="flex items-center justify-between gap-3 rounded-2xl px-4 py-3 font-semibold transition hover:bg-brand-50 hover:text-brand-700 group-hover/sub:bg-brand-50 group-hover/sub:text-brand-700" <?= link_attrs($h) ?> aria-haspopup="true"><?= e($t) ?><svg class="h-4 w-4 text-slate-400 transition group-hover/sub:translate-x-0.5 group-hover/sub:text-brand-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.17 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg></a>
                            <div class="invisible absolute left-full top-0 w-64 -translate-x-1 pl-3 opacity-0 transition duration-200 group-focus-within/sub:visible group-focus-within/sub:translate-x-0 group-focus-within/sub:opacity-100 group-hover/sub:visible group-hover/sub:translate-x-0 group-hover/sub:opacity-100">
                                <ul class="rounded-3xl bg-white p-2 text-[15px] text-brand-950 shadow-soft ring-1 ring-brand-900/5">
                                    <?php foreach ($kids as [$kt, $kh]): ?>
                                    <li><a class="block rounded-2xl px-4 py-3 font-semibold transition hover:bg-brand-50 hover:text-brand-700" <?= link_attrs($kh) ?>><?= e($kt) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>
                        <?php else: ?>
                        <li><a class="flex items-center justify-between gap-3 rounded-2xl px-4 py-3 font-semibold transition hover:bg-brand-50 hover:text-brand-700" <?= link_attrs($h) ?>><?= e($t) ?><?php if (str_contains(link_attrs($h), '_blank')): ?><span class="text-xs text-slate-400" aria-hidden="true">↗</span><?php endif; ?></a></li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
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
                        <li><a class="block rounded-xl px-4 py-2.5 hover:bg-brand-50 hover:text-brand-800" <?= link_attrs($h) ?>><?= e($t) ?></a>
                            <?php if ($kids): ?>
                            <ul class="mb-1 ml-4 border-l border-brand-100 pl-2 text-[14px]">
                                <?php foreach ($kids as [$kt, $kh]): ?>
                                <li><a class="block rounded-xl px-4 py-2 text-slate-500 hover:bg-brand-50 hover:text-brand-800" <?= link_attrs($kh) ?>><?= e($kt) ?></a></li>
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
<main id="main">

<!-- ===================== Hero (text on image) ===================== -->
<section class="relative isolate flex min-h-[100svh] flex-col overflow-hidden bg-brand-950 pt-28 text-white sm:pt-32 lg:min-h-[800px]" aria-labelledby="hs-title">
    <img src="/assets/img/apollo/apollo-psychotherapy.jpg" srcset="/assets/img/apollo/apollo-psychotherapy-800.jpg 800w, /assets/img/apollo/apollo-psychotherapy.jpg 1600w" sizes="100vw" alt="" width="1600" height="1067" fetchpriority="high" decoding="async"
         class="absolute inset-0 -z-20 h-full w-full object-cover object-[30%_center]">
    <div class="absolute inset-0 -z-10 bg-brand-950/60" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-1/3 bg-gradient-to-t from-brand-950/70 to-transparent" aria-hidden="true"></div>

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 text-center sm:px-6">
        <nav aria-label="Breadcrumb" class="hero-in flex justify-center text-sm text-white/65">
            <ol class="flex flex-wrap items-center justify-center gap-2">
                <li><a href="/" class="hover:text-white">Home</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-white">Healthcare Services</li>
            </ol>
        </nav>

        <div class="flex flex-1 flex-col items-center justify-center py-14">
            <p class="hero-in inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-200 ring-1 ring-white/20 backdrop-blur [animation-delay:.05s]">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-300" aria-hidden="true"></span>
                Healthcare &amp; brain wellness
            </p>
            <h1 id="hs-title" class="hero-in mx-auto mt-7 max-w-5xl text-balance font-display text-[2.7rem] font-normal leading-[1.02] tracking-[-0.03em] [text-shadow:0_2px_30px_rgba(6,26,53,.5)] [animation-delay:.1s] sm:text-6xl lg:text-[5.2rem]">
                Healthcare services in Sugar Land, TX &amp; <em class="text-teal-200">Gambrills, MD</em>
            </h1>
            <p class="hero-in mx-auto mt-7 max-w-2xl text-lg leading-relaxed text-white/90 [text-shadow:0_1px_16px_rgba(6,26,53,.6)] [animation-delay:.2s] sm:text-xl">
                Compassion combined with cutting-edge technology. Personalized TMS and MeRT therapy, designed around the unique needs of each person.
            </p>

            <div class="hero-in mt-10 flex w-full flex-col justify-center gap-3 [animation-delay:.3s] sm:w-auto sm:flex-row">
                <a href="#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-white py-2 pl-7 pr-2 font-bold text-brand-950 transition hover:bg-teal-100">
                    Book a Free Consultation
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-700 text-white transition group-hover:translate-x-0.5 group-hover:bg-teal-500"><?= $arrow ?></span>
                </a>
                <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 px-7 py-3.5 font-bold ring-1 ring-white/30 backdrop-blur transition hover:bg-white/20">Call <?= e($site['phone']) ?></a>
            </div>
        </div>

        <!-- Chooser -->
        <nav aria-label="Find care by condition" class="hero-in mb-8 rounded-3xl bg-white/10 p-5 ring-1 ring-white/15 backdrop-blur-md [animation-delay:.5s] sm:p-6">
            <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-white/60">I’m looking for help with</p>
            <ul class="mt-4 flex flex-wrap justify-center gap-2">
                <?php foreach ($help as [$t, $h]): ?>
                <li><a href="<?= e($h) ?>" class="group inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 font-display text-lg ring-1 ring-white/20 transition hover:bg-white hover:text-brand-950"><?= e($t) ?><span class="text-teal-200 transition group-hover:translate-x-0.5 group-hover:text-brand-700" aria-hidden="true">→</span></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</section>

<!-- ===================== Treatments ===================== -->
<section id="treatments" class="bg-white py-20 lg:py-28" aria-labelledby="treat-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our Treatments', 'TMS · MeRT'); ?>

        <div class="mt-12 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <h2 id="treat-title" class="reveal max-w-3xl text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">Two non-invasive, <em class="text-brand-600">drug-free</em> therapies.</h2>
            <p class="reveal max-w-md text-slate-600">Both use gentle magnetic pulses with no surgery, sedation or recovery time. The difference is how treatment is designed.</p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <?php foreach ($treatments as $i => [$t, $tag, $d, $tags, $img, $w, $h, $alt, $href]): ?>
            <a href="<?= e($href) ?>" class="reveal group flex flex-col overflow-hidden rounded-[2rem] bg-sand-50 ring-1 ring-brand-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-soft" style="transition-delay: <?= $i * 100 ?>ms">
                <div class="relative overflow-hidden">
                    <img src="<?= e($img) ?>" alt="<?= e($alt) ?>" width="<?= $w ?>" height="<?= $h ?>" loading="lazy" decoding="async" class="aspect-[16/9] w-full object-cover transition duration-700 group-hover:scale-105">
                    <span class="absolute left-5 top-5 rounded-full bg-white/90 px-3 py-1.5 text-xs font-bold text-brand-950 shadow backdrop-blur"><?= e($tag) ?></span>
                </div>
                <div class="flex flex-1 flex-col p-7 sm:p-9">
                    <h3 class="font-display text-3xl font-normal text-brand-950"><?= e($t) ?></h3>
                    <p class="mt-3 flex-1 leading-relaxed text-slate-600"><?= e($d) ?></p>
                    <ul class="mt-5 flex flex-wrap gap-2">
                        <?php foreach ($tags as $tg): ?><li class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-brand-900 ring-1 ring-brand-900/10"><?= e($tg) ?></li><?php endforeach; ?>
                    </ul>
                    <span class="mt-6 inline-flex items-center gap-2 font-bold text-brand-700">Explore <?= $i === 0 ? 'TMS' : 'MeRT' ?> <span class="transition group-hover:translate-x-1"><?= $arrow ?></span></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <p class="reveal mt-6 text-sm text-slate-500">Not sure which fits? <a href="/healthcare-services/magnetic-eresonance-therapy/#mert-vs-tms" class="font-semibold text-brand-700 underline underline-offset-2">Compare MeRT and TMS</a>, or ask us at your free consultation.</p>
    </div>
</section>

<!-- ===================== Clinics / conditions ===================== -->
<section id="conditions" class="bg-sand-50 py-20 lg:py-28" aria-labelledby="cond-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Conditions We Treat', 'Specialized clinics'); ?>

        <div class="mt-12 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <h2 id="cond-title" class="reveal max-w-3xl text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">Care designed around <em class="text-brand-600">your needs.</em></h2>
            <p class="reveal max-w-md text-slate-600">Each clinic pairs advanced technology with compassionate, personalized care for patients and families.</p>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-3">
            <?php foreach ($clinics as $i => [$t, $sub, $d, $img, $alt, $href]): ?>
            <a href="<?= e($href) ?>" data-anim="wipe" class="reveal group relative isolate flex min-h-[440px] flex-col justify-end overflow-hidden rounded-[2rem] p-7 text-white sm:p-8" style="--wipe:#faf8f4; transition-delay: <?= $i * 100 ?>ms">
                <img src="<?= e($img) ?>" alt="<?= e($alt) ?>" width="960" height="640" loading="lazy" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-[1.2s] ease-out group-hover:scale-105">
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-950/90 via-brand-950/40 to-brand-950/0" aria-hidden="true"></div>
                <span class="absolute right-6 top-6 flex h-11 w-11 items-center justify-center rounded-full bg-white text-brand-950 transition duration-300 group-hover:rotate-45 group-hover:bg-teal-300" aria-hidden="true"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg></span>
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-300"><?= e($sub) ?></p>
                <h3 class="mt-2 font-display text-3xl font-normal"><?= e($t) ?></h3>
                <p class="mt-3 text-[15px] leading-relaxed text-white/75"><?= e($d) ?></p>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-12">
            <div class="reveal rounded-[2rem] bg-white p-7 ring-1 ring-brand-900/5 sm:p-9 lg:col-span-5">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Also supported with MeRT</p>
                <ul class="mt-5 space-y-3">
                    <?php foreach ([
                        ['Postpartum depression (PPD)', '/healthcare-services/postpartum-depression-treatment/'],
                        ['Anxiety', '/healthcare-services/anxiety-treatment/'],
                        ['Traumatic brain injury (TBI)', '/healthcare-services/traumatic-brain-injury-treatment/'],
                        ['Sleep disorders', '/healthcare-services/sleep-disorders-treatment/'],
                        ['Brain optimization: focus, mood & performance', ''],
                    ] as [$c, $ch]): ?>
                    <li class="flex items-center gap-3 text-brand-950"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700"><?= $check ?></span><?php if ($ch): ?><a href="<?= e($ch) ?>" class="font-semibold underline decoration-teal-300 decoration-2 underline-offset-4 hover:text-brand-700"><?= e($c) ?></a><?php else: ?><?= e($c) ?><?php endif; ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="/healthcare-services/magnetic-eresonance-therapy/#conditions" class="mt-6 inline-flex items-center gap-2 font-bold text-brand-700 hover:text-brand-900">All MeRT conditions <span aria-hidden="true">→</span></a>
            </div>
            <div class="reveal grid gap-5 sm:grid-cols-2 lg:col-span-7">
                <?php foreach ([
                    ['Autism program', 'ABA and MeRT for Autism', 'How MeRT can enhance the efficacy of ABA therapy.', '/aba-and-mert-for-autism/'],
                    ['Autism program', 'MeRT Plus Therapies', '8 ways MeRT complements speech, OT, PT, feeding and more.', '/healthcare-services/mert-plus-therapies/'],
                ] as [$k, $t, $d, $h]): ?>
                <a href="<?= e($h) ?>" class="group flex flex-col rounded-[2rem] bg-brand-950 p-7 text-white transition hover:bg-brand-900 sm:p-8">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-300"><?= e($k) ?></p>
                    <h3 class="mt-3 font-display text-2xl font-normal"><?= e($t) ?></h3>
                    <p class="mt-2 flex-1 text-[15px] leading-relaxed text-white/65"><?= e($d) ?></p>
                    <span class="mt-6 inline-flex items-center gap-2 font-bold text-teal-200">Learn more <span class="transition group-hover:translate-x-1"><?= $arrow ?></span></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ===================== How it works ===================== -->
<section id="how-it-works" class="relative overflow-hidden bg-brand-950 pt-20 text-white lg:pt-28" aria-labelledby="how-title">
    <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-teal-500/10 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Getting Started', 'Four simple steps', true); ?>
        <h2 id="how-title" class="reveal mt-12 max-w-3xl text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] sm:text-6xl">Your path to care, <em class="text-teal-300">step by step.</em></h2>

        <ol class="mt-14 grid gap-10 border-t border-white/10 pt-12 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8" data-stagger>
            <?php foreach ([
                ['Free consultation', 'A no-obligation conversation with our New Patient Coordinator about your history and goals.'],
                ['qEEG brain map & EKG', 'A painless evaluation records your brain’s electrical activity and heart rhythm.'],
                ['Clinical review', 'Our clinician reviews your results and recommends TMS, MeRT, or neither.'],
                ['Personalized treatment', 'Relaxed sessions, typically five days a week, with progress monitored along the way.'],
            ] as $i => [$t, $d]): ?>
            <li class="reveal">
                <span class="font-display text-5xl italic leading-none text-teal-300/50">0<?= $i + 1 ?></span>
                <h3 class="mt-5 font-display text-2xl font-normal"><?= e($t) ?></h3>
                <p class="mt-3 leading-relaxed text-white/65"><?= e($d) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
    <svg class="mt-14 h-20 w-full sm:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path d="M0 60 H180 L200 40 L215 82 L232 22 L250 98 L268 50 L284 66 L300 60 H520 L536 52 L548 70 L560 60 H700 L716 30 L730 96 L746 12 L764 108 L780 44 L796 72 L812 60 H1040 L1056 48 L1068 74 L1082 60 H1220 L1238 38 L1252 86 L1268 28 L1284 92 L1300 60 H1440" stroke="#3ec4b2" stroke-opacity=".18" stroke-width="1.5"/>
        <path class="eeg-path" d="M0 60 H180 L200 40 L215 82 L232 22 L250 98 L268 50 L284 66 L300 60 H520 L536 52 L548 70 L560 60 H700 L716 30 L730 96 L746 12 L764 108 L780 44 L796 72 L812 60 H1040 L1056 48 L1068 74 L1082 60 H1220 L1238 38 L1252 86 L1268 28 L1284 92 L1300 60 H1440" stroke="#6cd9c8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</section>

<!-- ===================== Locations ===================== -->
<section id="locations" class="bg-white py-20 lg:py-28" aria-labelledby="loc-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Our Clinics', 'Texas · Maryland'); ?>
        <div class="mt-12 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <h2 id="loc-title" class="reveal max-w-3xl text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">Two clinics, one standard of <em class="text-brand-600">care.</em></h2>
            <p class="reveal max-w-sm text-slate-600">Open Monday to Friday, 9:00am–5:00pm. Ample parking and a sensory-friendly space.</p>
        </div>
        <div class="mt-12 grid gap-10 md:grid-cols-2">
            <?php foreach ([
                ['Houston / Sugar Land, TX', '5501 Cabrera Dr Suite 503', 'Sugar Land, TX 77479', '/assets/img/about/sugarland-lounge-800.jpg', 'Patient lounge at Novara Healthcare in Sugar Land, TX', 'https://novarahc.com/locations/houston-sugar-land-tx/'],
                ['Washington DC Metro', '2401 Brandermill Suite 330', 'Gambrills, MD 21054', '/assets/img/about/maryland-reception.jpg', 'Reception at Novara Healthcare in Gambrills, MD', 'https://novarahc.com/locations/washington-dc-metro/'],
            ] as $i => [$name, $street, $city, $img, $alt, $href]): $q = urlencode('Novara Healthcare, ' . $street . ', ' . $city); ?>
            <div class="reveal" style="transition-delay: <?= $i * 100 ?>ms">
                <img src="<?= e($img) ?>" alt="<?= e($alt) ?>" width="900" height="675" loading="lazy" decoding="async" class="aspect-[16/9] w-full rounded-[2rem] object-cover">
                <h3 class="mt-6 font-display text-3xl font-normal text-brand-950"><?= e($name) ?></h3>
                <address class="mt-2 not-italic leading-relaxed text-slate-600"><?= e($street) ?><br><?= e($city) ?></address>
                <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm font-bold">
                    <a href="<?= e($href) ?>" class="text-brand-700 hover:text-brand-900">Clinic details</a>
                    <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($q) ?>" target="_blank" rel="noopener" class="text-brand-700 hover:text-brand-900">Directions ↗</a>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="text-brand-700 hover:text-brand-900"><?= e($site['phone']) ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== FAQ ===================== -->
<section id="faq" class="bg-sand-50 py-20 lg:py-28" aria-labelledby="faq-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('FAQ', 'Your questions, answered'); ?>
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

<!-- ===================== Final CTA + form ===================== -->
<section id="consult" class="scroll-mt-24 bg-white px-3 pb-3 sm:px-5 sm:pb-5" aria-labelledby="cta-title">
    <div class="relative isolate mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-brand-950 px-4 py-16 text-white sm:px-6 lg:py-24">
        <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 right-0 -z-10 h-80 w-80 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <p class="reveal text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Free consultation</p>
                <h2 id="cta-title" class="reveal mt-5 text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] sm:text-6xl">Ready to walk the path to a <em class="text-teal-300">better future?</em></h2>
                <p class="reveal mt-6 max-w-lg text-lg leading-relaxed text-brand-100/75">Book a free consultation and we’ll help you find the right path: TMS, MeRT, or neither. We’ll answer your questions and help check your coverage. No pressure, no commitment.</p>
                <dl class="reveal mt-10 divide-y divide-white/10 border-y border-white/10">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Call</dt><dd><a href="tel:<?= e($site['phone_raw']) ?>" class="font-display text-2xl hover:text-teal-300"><?= e($site['phone']) ?></a></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Hours</dt><dd class="text-lg">Mon–Fri, 9:00am–5:00pm</dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-4"><dt class="text-sm text-white/50">Clinics</dt><dd class="text-lg">Sugar Land, TX · Gambrills, MD</dd></div>
                </dl>
                <p class="reveal mt-6 text-xs text-white/45">If you or someone you know is in crisis, call or text <a href="tel:988" class="font-bold text-white/80 underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline, 24/7). TMS and MeRT are not emergency treatments.</p>
            </div>

            <!-- Enquiry form (LeadConnector embed, same form as the TMS landing page) -->
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-[2rem] bg-white shadow-soft ring-1 ring-brand-900/10">
                    <div class="bg-brand-700 px-6 py-5 text-white sm:px-8">
                        <p class="font-display text-2xl">Book your free consultation</p>
                        <p class="mt-1 text-sm text-white/70">Free consultation · No obligation · Takes 30 seconds</p>
                    </div>
                    <div class="relative min-h-[560px] p-3 sm:p-4">
                        <p class="absolute inset-x-0 top-24 flex items-center justify-center gap-2 text-sm font-semibold text-slate-400" aria-hidden="true">
                            <span class="h-4 w-4 animate-spin rounded-full border-2 border-slate-200 border-t-teal-500"></span> Loading form…
                        </p>
                        <iframe
                            src="https://api.leadconnectorhq.com/widget/form/VTaPJ2RsmQibnG0BVy7i"
                            style="width:100%;height:100%;min-height:560px;border:none;border-radius:8px"
                            id="inline-VTaPJ2RsmQibnG0BVy7i"
                            data-layout="{'id':'INLINE'}"
                            data-trigger-type="alwaysShow"
                            data-trigger-value=""
                            data-activation-type="alwaysActivated"
                            data-activation-value=""
                            data-deactivation-type="neverDeactivate"
                            data-deactivation-value=""
                            data-form-name="Mykohi g ads"
                            data-height="undefined"
                            data-layout-iframe-id="inline-VTaPJ2RsmQibnG0BVy7i"
                            data-form-id="VTaPJ2RsmQibnG0BVy7i"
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
                    <li><a class="hover:text-teal-600" href="https://novarahc.com/research/">Research</a></li>
                    <li><a class="hover:text-teal-600" href="https://novarahc.com/video-resources/">Video resources</a></li>
                    <li><a class="hover:text-teal-600" href="https://novarahc.com/events-specials/">Events &amp; specials</a></li>
                    <li><a class="hover:text-teal-600" href="https://novarahc.com/https-novarahc-com-contact/referral/">Referral form</a></li>
                </ul>
            </nav>
            <div class="lg:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Visit</h2>
                <address class="mt-5 space-y-4 not-italic text-brand-950">
                    <p>5501 Cabrera Dr Suite 503<br>Sugar Land, TX 77479</p>
                    <p>2401 Brandermill Suite 330<br>Gambrills, MD 21054</p>
                    <p><a href="tel:<?= e($site['phone_raw']) ?>" class="font-bold hover:text-teal-600"><?= e($site['phone']) ?></a></p>
                </address>
                <a href="https://www.carecredit.com/apply/" target="_blank" rel="noopener" class="mt-6 inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:ring-brand-700">Apply for CareCredit ↗</a>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-3 py-6 text-sm sm:flex-row">
            <p>&copy; <?= date('Y') ?> Novara Healthcare. All rights reserved.</p>
            <ul class="flex gap-6">
                <li><a class="hover:text-brand-900" href="https://novarahc.com/disclaimer/">Disclaimer</a></li>
                <li><a class="hover:text-brand-900" href="https://novarahc.com/privacy/">Privacy</a></li>
                <li><a class="hover:text-brand-900" href="https://novarahc.com/terms/">Terms</a></li>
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
</body>
</html>
