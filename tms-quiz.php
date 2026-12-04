<?php
/**
 * Novara Healthcare — TMS & MeRT patient pre-screening quiz (built to /tms-quiz/).
 * Header, nav and footer match partials/legal.php. Scoring runs in the browser only:
 * answers are never sent or stored, so no health information leaves the visitor's device.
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
    ['Contact', '/contact/', []],
    ['Log In', null, [
        ['SimplePractice Patient Portal', 'https://novarahealthcare.clientsecure.me/'],
        ['MeRT Portal', 'https://mymert.health/'],
        ['Apply for CareCredit · Texas', 'https://www.carecredit.com/go/527JCK/'],
        ['Apply for CareCredit · Maryland', 'https://www.carecredit.com/go/586HNV/'],
    ]],
];

$page = [
    'url'   => $site['url'] . 'tms-quiz/',
    'title' => 'TMS & MeRT Pre-Screening Quiz | Novara Healthcare',
    'desc'  => 'Take our free 2-minute TMS and MeRT pre-screening quiz to see whether TMS or MeRT therapy may be worth exploring for you. Private: your answers never leave your device.',
    'image' => $site['url'] . 'assets/img/about/team-community.jpg',
];

/* ---------- Quiz questions (id, question, helper text, [value => label]) ---------- */
$quiz = [
    ['condition', 'What condition or symptoms are you experiencing?', 'Choose the one that best describes your main concern.', [
        'depression' => 'Depression',
        'anxiety'    => 'Anxiety / PTSD',
        'autism'     => 'Autism Spectrum Disorder (ASD)',
        'tbi'        => 'Brain Injury (TBI)',
        'other'      => 'Other / Not sure',
    ]],
    ['diagnosis', 'Have you received a formal diagnosis?', '', [
        'psychiatrist' => 'Yes, by a psychiatrist',
        'other-pro'    => 'Yes, by another healthcare professional',
        'none'         => 'I experience symptoms but have no formal diagnosis',
        'evaluating'   => 'Currently undergoing evaluation',
    ]],
    ['duration', 'How long have you been experiencing these symptoms?', '', [
        'lt6'   => 'Less than 6 months',
        '6-12'  => '6–12 months',
        '1-2'   => '1–2 years',
        'gt2'   => 'More than 2 years',
    ]],
    ['impact', 'How much do your symptoms affect your daily life?', 'Think about work, school, relationships, sleep and everyday tasks.', [
        'minimal'  => 'Minimal impact',
        'mild'     => 'Mild impact',
        'moderate' => 'Moderate impact',
        'severe'   => 'Severe impact',
    ]],
    ['treatments', 'What treatments have you tried previously?', '', [
        'meds'     => 'Antidepressant medications',
        'therapy'  => 'Psychotherapy / Counselling',
        'multiple' => 'Multiple treatments',
        'other'    => 'Other treatments',
        'none'     => 'No previous treatment',
    ]],
    ['response', 'How much have previous treatments helped you?', '', [
        'significant' => 'Significant improvement',
        'some'        => 'Some improvement, but symptoms persist',
        'little'      => 'Little or no improvement',
        'returned'    => 'Symptoms returned after improvement',
        'na'          => 'Not applicable',
    ]],
    ['medical', 'Do any of these medical considerations apply to you?', 'These help our clinicians plan safely. They don’t automatically rule treatment out.', [
        'seizures' => 'History of seizures or epilepsy',
        'metal'    => 'Metal implants or electronic devices in or near the head',
        'neuro'    => 'History of neurological conditions or brain injury',
        'none'     => 'None of the above',
        'unsure'   => 'Not sure',
    ]],
    ['age', 'What is your age group?', '', [
        'u18'   => 'Under 18',
        '18-39' => '18–39',
        '40-64' => '40–64',
        '65+'   => '65 or older',
    ]],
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
            'publisher'   => ['@type' => 'MedicalClinic', 'name' => $site['name'], 'url' => $site['url']],
            'dateModified'=> '2026-12-01',
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'TMS & MeRT Quiz', 'item' => $page['url']],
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
<?php $chev = '<svg class="h-3.5 w-3.5 opacity-70 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>'; $navLive = fn($h) => (bool) preg_match('#^(/|/about/|/tms-quiz/|/blog/|/healthcare-services/|/healthcare-services/depression-therapy/|/healthcare-services/postpartum-depression-treatment/|/healthcare-services/ptsd-treatment-with-mert/|/healthcare-services/autism-therapy/|/healthcare-services/adhd-treatment/|/healthcare-services/anxiety-treatment/|/healthcare-services/ocd-treatment/|/healthcare-services/traumatic-brain-injury-treatment/|/healthcare-services/sleep-disorders-treatment/|/healthcare-services/memory-cognitive-decline-treatment/|/healthcare-services/tms-therapy/|/healthcare-services/magnetic-eresonance-therapy/|/aba-and-mert-for-autism/|/healthcare-services/mert-plus-therapies/|/research/|/video-resources/|/reviews/|/faq/|/events-specials/|/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/|/contact/(\#.*)?|tel:.*|https://novarahealthcare\.clientsecure\.me/|https://mymert\.health/|https://www\.carecredit\.com/go/(527JCK|586HNV)/)$#', (string) $h); ?>
<header id="site-header" class="is-solid fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="nav-logo h-11 w-auto sm:h-12">
        </a>

        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as $n => [$label, $href, $items]): $alignRight = $n >= count($nav) - 2; ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= false ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= false ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= false ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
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
                        'https://novarahc.com/https-novarahc-com-contact/referral/' => ['For physicians and care teams', 'clip'],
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
            <a href="/contact/#consult" class="nav-cta group hidden items-center gap-2 whitespace-nowrap rounded-full py-1.5 pl-5 pr-1.5 text-sm font-bold sm:inline-flex">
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
            <a href="/contact/#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-bold text-white">Book a Consultation</a>
        </div>
    </div>
</header>


<main id="main">

<!-- ===================== Hero ===================== -->
<section class="relative isolate overflow-hidden bg-sand-50 pb-10 pt-36 sm:pt-44 lg:pb-14" aria-labelledby="quiz-title">
    <div class="pointer-events-none absolute -right-40 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <nav aria-label="Breadcrumb" class="hero-in text-sm text-slate-500">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="/" class="hover:text-brand-700">Home</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-brand-950">TMS &amp; MeRT Quiz</li>
            </ol>
        </nav>
        <div class="mt-8 grid items-end gap-8 lg:grid-cols-12">
            <h1 id="quiz-title" class="lg:col-span-7">
                <span class="hero-in flex items-center gap-4 text-xs font-bold uppercase tracking-[0.28em] text-teal-600 sm:text-sm">
                    <span class="h-px w-10 bg-teal-500" aria-hidden="true"></span>
                    Patient pre-screening
                </span>
                <span class="hero-in mt-6 block font-display text-5xl font-normal leading-[1] tracking-[-0.03em] text-brand-950 [animation-delay:.1s] sm:text-7xl">Is TMS or MeRT <em class="text-brand-700">right for you?</em></span>
            </h1>
            <div class="hero-in [animation-delay:.2s] lg:col-span-5 lg:pb-2">
                <p class="text-lg leading-relaxed text-slate-600">Answer 8 quick questions to help us understand whether TMS or MeRT therapy may be worth exploring for you.</p>
                <ul class="mt-5 flex flex-wrap gap-2 text-sm font-semibold text-brand-800">
                    <li class="rounded-full bg-white px-4 py-2 ring-1 ring-brand-900/10">8 questions</li>
                    <li class="rounded-full bg-white px-4 py-2 ring-1 ring-brand-900/10">About 2 minutes</li>
                    <li class="rounded-full bg-white px-4 py-2 ring-1 ring-brand-900/10">Answers stay on your device</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Quiz ===================== -->
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <div id="quiz" class="overflow-hidden rounded-[2rem] bg-sand-50 ring-1 ring-brand-900/10 shadow-soft">

            <!-- Progress -->
            <div id="quiz-progress-wrap" class="border-b border-brand-900/10 px-6 py-5 sm:px-10">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">
                    <p id="quiz-step-label" aria-live="polite">Question 1 of <?= count($quiz) ?></p>
                    <p id="quiz-pct">0%</p>
                </div>
                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-brand-900/10" role="progressbar" aria-label="Quiz progress" aria-valuemin="0" aria-valuemax="<?= count($quiz) ?>" aria-valuenow="0" id="quiz-bar-wrap">
                    <div id="quiz-bar" class="h-full w-0 rounded-full bg-teal-500 transition-[width] duration-500 ease-out"></div>
                </div>
            </div>

            <form id="quiz-form" class="px-6 py-8 sm:px-10 sm:py-10" novalidate>
                <?php foreach ($quiz as $i => [$id, $q, $help, $opts]): ?>
                <fieldset class="quiz-step<?= $i ? ' hidden' : '' ?>" data-step="<?= $i ?>" data-id="<?= e($id) ?>">
                    <legend class="font-display text-3xl font-normal leading-tight text-brand-950 sm:text-4xl" tabindex="-1"><span class="text-teal-600"><?= $i + 1 ?>.</span> <?= e($q) ?></legend>
                    <?php if ($help): ?><p class="mt-3 text-slate-500"><?= e($help) ?></p><?php endif; ?>
                    <div class="mt-7 grid gap-3">
                        <?php foreach ($opts as $val => $label): ?>
                        <label class="quiz-opt group flex cursor-pointer items-center gap-4 rounded-2xl bg-white px-5 py-4 font-semibold text-brand-950 ring-1 ring-brand-900/10 transition hover:ring-brand-400 has-[:checked]:bg-brand-50 has-[:checked]:ring-2 has-[:checked]:ring-brand-700 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-teal-500">
                            <input type="radio" name="<?= e($id) ?>" value="<?= e($val) ?>" data-label="<?= e($label) ?>" class="peer sr-only">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full ring-2 ring-brand-900/20 transition peer-checked:bg-brand-700 peer-checked:ring-brand-700" aria-hidden="true">
                                <svg class="h-3.5 w-3.5 text-white opacity-0 transition group-has-[:checked]:opacity-100" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </span>
                            <span><?= e($label) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <?php endforeach; ?>

                <div id="quiz-nav" class="mt-8 flex items-center justify-between gap-4">
                    <button type="button" id="quiz-back" class="invisible inline-flex items-center gap-2 rounded-full px-4 py-3 font-bold text-brand-700 hover:bg-brand-50">
                        <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                        Back
                    </button>
                    <button type="submit" id="quiz-next" disabled class="inline-flex items-center gap-2 rounded-full bg-brand-700 px-7 py-3.5 font-bold text-white transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:opacity-40">
                        <span id="quiz-next-label">Next</span> <?= $arrow ?>
                    </button>
                </div>
            </form>

            <!-- Result (filled in by script) -->
            <div id="quiz-result" class="hidden px-6 py-10 sm:px-10" tabindex="-1" aria-live="polite">
                <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600"><span class="h-2 w-2 rounded-full bg-teal-500" aria-hidden="true"></span>Your pre-screening result</p>
                <h2 id="res-title" class="mt-4 font-display text-3xl font-normal leading-tight text-brand-950 sm:text-4xl"></h2>
                <p id="res-body" class="mt-4 text-lg leading-relaxed text-slate-600"></p>

                <div id="res-flags" class="mt-6 hidden rounded-[1.5rem] bg-amber-50 p-6 text-amber-950 ring-1 ring-amber-200">
                    <p class="font-bold">Something our clinicians will review with you</p>
                    <ul id="res-flags-list" class="mt-3 space-y-2 leading-relaxed"></ul>
                </div>

                <div id="res-options" class="mt-8 grid gap-4 sm:grid-cols-2"></div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="/contact/#consult" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-700 px-7 py-4 font-bold text-white transition hover:bg-brand-800">Book a free consultation <?= $arrow ?></a>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center rounded-full px-7 py-4 font-bold text-brand-800 ring-1 ring-brand-200 transition hover:bg-brand-50">Call <?= e($site['phone']) ?></a>
                </div>

                <!-- ===== HIPAA FORM SLOT =====
                     Paste your HIPAA-compliant form embed (iframe or script) inside #quiz-lead-form below.
                     The section stays hidden while the slot is empty, so visitors never see a blank box.
                     When the quiz finishes, the answers are available to your form's code as
                     window.novaraQuiz (e.g. { condition: "depression", impact: "severe", ..., result: "explore" })
                     and as a "novara:quiz-complete" event on document, so you can pre-fill hidden fields.
                     Never put quiz answers in a URL or in a non-HIPAA form/analytics tool. -->
                <section id="quiz-lead" class="mt-10 hidden rounded-[1.75rem] bg-white p-6 ring-1 ring-brand-900/10 sm:p-8" aria-labelledby="quiz-lead-title">
                    <h3 id="quiz-lead-title" class="font-display text-2xl text-brand-950">Share your results with our team</h3>
                    <p class="mt-2 leading-relaxed text-slate-600">Leave your details and a patient coordinator will review your answers and contact you.</p>
                    <div id="quiz-lead-form" class="mt-6"></div>
                </section>

                <details class="group mt-8 rounded-2xl bg-white ring-1 ring-brand-900/10">
                    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-bold text-brand-950">
                        Your answers
                        <svg class="h-4 w-4 text-slate-400 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </summary>
                    <dl id="res-answers" class="space-y-3 border-t border-brand-900/10 px-5 py-4 text-sm"></dl>
                </details>

                <button type="button" id="quiz-restart" class="mt-6 font-bold text-brand-700 hover:text-brand-900">Start over</button>
            </div>
        </div>

        <!-- Crisis + disclaimer -->
        <div class="mt-8 rounded-[1.5rem] bg-brand-950 p-6 text-white sm:p-8">
            <p class="font-bold">Need help right now?</p>
            <p class="mt-2 leading-relaxed text-brand-100/80">If you or someone you know is in crisis or having thoughts of suicide, call or text <a href="tel:988" class="font-bold text-teal-300 underline">988</a> (Suicide &amp; Crisis Lifeline, 24/7). In an emergency, call 911. TMS and MeRT are not emergency treatments.</p>
        </div>
        <p class="mt-6 text-sm leading-relaxed text-slate-500"><strong class="text-slate-700">Disclaimer:</strong> This questionnaire is for preliminary screening only. It does not provide a diagnosis or confirm eligibility for TMS or MeRT therapy. A qualified healthcare professional will determine treatment suitability following an individual clinical evaluation. Your answers are processed in your browser and are not sent to or stored by Novara Healthcare. See our <a href="/disclaimer/" class="font-semibold text-brand-700 hover:text-brand-900">medical disclaimer</a>.</p>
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
                    <li><span class="">Referral form</span></li>
                </ul>
            </nav>
            <div class="lg:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Visit</h2>
                <address class="mt-5 space-y-4 not-italic text-brand-950">
                    <p>5501 Cabrera Dr Suite 503<br>Sugar Land, TX 77479</p>
                    <p>2401 Brandermill Suite 330<br>Gambrills, MD 21054</p>
                    <p><a href="tel:<?= e($site['phone_raw']) ?>" class="font-bold hover:text-teal-600"><?= e($site['phone']) ?></a></p>
                </address>
                <span class="mt-6 inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10">Apply for CareCredit</span>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-3 py-6 text-sm sm:flex-row">
            <p>&copy; <?= date('Y') ?> Novara Healthcare. All rights reserved.</p>
            <ul class="flex gap-6">
                <li><a class="hover:text-brand-900" href="/disclaimer/">Disclaimer</a></li>
                <li><a class="hover:text-brand-900" href="/privacy/">Privacy</a></li>
                <li><a class="hover:text-brand-900" href="/terms/">Terms</a></li>
            </ul>
        </div>
    </div>
    <p class="pointer-events-none select-none text-center font-display text-[24vw] font-normal leading-[.72] tracking-[-0.04em] text-brand-900/[.06]" aria-hidden="true">Novara</p>
</footer>

<!-- Mobile sticky CTA -->
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-2 border-t border-brand-100 bg-white/95 p-3 backdrop-blur sm:hidden">
    <a href="tel:<?= e($site['phone_raw']) ?>" class="rounded-full border border-brand-200 py-3 text-center text-sm font-bold text-brand-800">Call Now</a>
    <a href="/contact/#consult" class="rounded-full bg-brand-700 py-3 text-center text-sm font-bold text-white">Free Consultation</a>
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
<script>
/* TMS & MeRT pre-screening quiz. Everything runs in the browser: answers are never sent or stored. */
(() => {
    const form = document.getElementById('quiz-form');
    const steps = [...form.querySelectorAll('.quiz-step')];
    const total = steps.length;
    const back = document.getElementById('quiz-back');
    const next = document.getElementById('quiz-next');
    const nextLabel = document.getElementById('quiz-next-label');
    const bar = document.getElementById('quiz-bar');
    const barWrap = document.getElementById('quiz-bar-wrap');
    const stepLabel = document.getElementById('quiz-step-label');
    const pct = document.getElementById('quiz-pct');
    const progressWrap = document.getElementById('quiz-progress-wrap');
    const result = document.getElementById('quiz-result');
    let cur = 0;

    const val = id => form.querySelector(`input[name="${id}"]:checked`)?.value;
    const label = id => form.querySelector(`input[name="${id}"]:checked`)?.dataset.label;
    const answered = () => steps.filter(s => val(s.dataset.id)).length;

    function show(i, focus = true) {
        cur = i;
        steps.forEach((s, n) => s.classList.toggle('hidden', n !== i));
        back.classList.toggle('invisible', i === 0);
        next.disabled = !val(steps[i].dataset.id);
        nextLabel.textContent = i === total - 1 ? 'See my result' : 'Next';
        stepLabel.textContent = `Question ${i + 1} of ${total}`;
        const done = answered();
        bar.style.width = (done / total * 100) + '%';
        pct.textContent = Math.round(done / total * 100) + '%';
        barWrap.setAttribute('aria-valuenow', done);
        if (focus) steps[i].querySelector('legend').focus({ preventScroll: true });
    }

    let autoTimer;
    form.addEventListener('change', () => {
        show(cur, false);
        // Move on automatically after a short pause so the choice is visible
        clearTimeout(autoTimer);
        if (cur < total - 1) autoTimer = setTimeout(() => show(cur + 1), 350);
    });
    form.addEventListener('submit', e => {
        e.preventDefault();
        clearTimeout(autoTimer);
        if (!val(steps[cur].dataset.id)) return;
        cur < total - 1 ? show(cur + 1) : finish();
    });
    back.addEventListener('click', () => { clearTimeout(autoTimer); if (cur > 0) show(cur - 1); });

    document.getElementById('quiz-restart').addEventListener('click', () => {
        form.reset();
        result.classList.add('hidden');
        form.classList.remove('hidden');
        progressWrap.classList.remove('hidden');
        show(0);
        document.getElementById('quiz').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    const pages = {
        tms:        ['TMS therapy', '/healthcare-services/tms-therapy/', 'FDA-cleared for major depressive disorder, often considered when antidepressants or talk therapy haven’t helped enough.'],
        mert:       ['MeRT', '/healthcare-services/magnetic-eresonance-therapy/', 'Personalized, EEG-guided magnetic stimulation. Its use for this condition is off-label.'],
        depression: ['Depression treatment', '/healthcare-services/depression-therapy/', 'How we approach depression that hasn’t responded to other care.'],
        anxiety:    ['Anxiety treatment', '/healthcare-services/anxiety-treatment/', 'Learn how MeRT is being explored for anxiety.'],
        ptsd:       ['PTSD treatment', '/healthcare-services/ptsd-treatment-with-mert/', 'Learn how MeRT is being explored for PTSD.'],
        autism:     ['Autism and MeRT', '/healthcare-services/autism-therapy/', 'How MeRT is being explored for children and adults with autism.'],
        tbi:        ['Brain injury treatment', '/healthcare-services/traumatic-brain-injury-treatment/', 'Learn how MeRT is being explored after traumatic brain injury.'],
        services:   ['All treatments', '/healthcare-services/', 'See the conditions we treat and the therapies we offer.'],
    };
    const byCondition = {
        depression: ['tms', 'depression'],
        anxiety:    ['anxiety', 'ptsd'],
        autism:     ['autism', 'mert'],
        tbi:        ['tbi', 'mert'],
        other:      ['services', 'mert'],
    };
    const therapyName = { depression: 'TMS or MeRT', anxiety: 'MeRT', autism: 'MeRT', tbi: 'MeRT', other: 'TMS or MeRT' };

    function finish() {
        const a = Object.fromEntries(steps.map(s => [s.dataset.id, val(s.dataset.id)]));

        // Simple indicator of how much a specialist consultation is likely to add, not an eligibility score
        let score = 0;
        score += { minimal: 0, mild: 1, moderate: 2, severe: 3 }[a.impact];
        score += { lt6: 0, '6-12': 1, '1-2': 1, gt2: 2 }[a.duration];
        score += { significant: 0, some: 2, little: 3, returned: 2, na: 0 }[a.response];
        score += { psychiatrist: 1, 'other-pro': 1, none: 0, evaluating: 0 }[a.diagnosis];
        if (a.treatments === 'multiple') score += 1;

        const therapy = therapyName[a.condition];
        let title, body;
        if (score >= 6) {
            title = `Your answers suggest ${therapy} may be worth exploring.`;
            body = 'You’ve described symptoms that are having a real effect on your life, and other approaches haven’t fully resolved them. That’s often when people look into TMS or MeRT. A free consultation with our team is the best next step to find out whether it’s suitable for you.';
        } else if (score >= 3) {
            title = `${therapy} could be an option to discuss.`;
            body = 'Some of your answers suggest TMS or MeRT may be worth talking through with our team. In a free consultation we’ll look at your history, symptoms and goals, and explain your options honestly, including whether another approach makes more sense first.';
        } else {
            title = 'A conversation with our team is a good next step.';
            body = 'Based on your answers, it’s too early to say whether TMS or MeRT is right for you. Many people start with medication or talk therapy, and that may be the best path. If you’d like to understand all your options, our patient coordinators are happy to talk, with no obligation.';
        }
        // Hand the answers to the HIPAA form (if one has been added to #quiz-lead-form)
        window.novaraQuiz = { ...a, result: score >= 6 ? 'explore' : score >= 3 ? 'discuss' : 'conversation' };
        document.dispatchEvent(new CustomEvent('novara:quiz-complete', { detail: window.novaraQuiz }));
        const leadForm = document.getElementById('quiz-lead-form');
        document.getElementById('quiz-lead').classList.toggle('hidden', !leadForm.children.length);

        if (a.diagnosis === 'none' || a.diagnosis === 'evaluating') {
            body += ' Because you don’t have a formal diagnosis yet, our clinicians will start with a full evaluation.';
        }

        const flags = [];
        if (a.medical === 'seizures') flags.push('A history of seizures or epilepsy can affect whether TMS or MeRT is safe for you. Our clinicians will review your history carefully before recommending any treatment.');
        if (a.medical === 'metal') flags.push('Metal implants or electronic devices in or near the head (for example cochlear implants, aneurysm clips or stimulators) may rule out magnetic stimulation. Please bring details of any implants to your consultation.');
        if (a.medical === 'unsure') flags.push('You weren’t sure about your medical history. That’s fine: we’ll go through seizures, implants and neurological conditions with you before any treatment.');
        if (a.medical === 'neuro' && a.condition !== 'tbi') flags.push('You mentioned a neurological condition or brain injury. Our clinicians will take this into account when planning care.');
        if (a.age === 'u18') flags.push('For anyone under 18, a parent or guardian should book the consultation. Treatment options for children and teens are decided case by case.');
        if (a.age === '65+') flags.push('Age alone doesn’t rule out treatment. We’ll review your overall health and medications as part of your evaluation.');

        document.getElementById('res-title').textContent = title;
        document.getElementById('res-body').textContent = body;
        const flagBox = document.getElementById('res-flags');
        document.getElementById('res-flags-list').innerHTML = flags.map(f => `<li class="flex gap-3"><span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500" aria-hidden="true"></span><span>${f}</span></li>`).join('');
        flagBox.classList.toggle('hidden', !flags.length);

        const keys = [...byCondition[a.condition]];
        if (a.condition === 'depression' && score >= 3) keys.splice(1, 0, 'mert');
        document.getElementById('res-options').innerHTML = keys.slice(0, 2).map(k => {
            const [name, href, text] = pages[k];
            return `<a href="${href}" class="group rounded-[1.5rem] bg-white p-6 ring-1 ring-brand-900/10 transition hover:ring-brand-400">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Learn more</p>
                <p class="mt-2 font-display text-2xl text-brand-950 group-hover:text-brand-700">${name}</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">${text}</p></a>`;
        }).join('');

        document.getElementById('res-answers').innerHTML = steps.map(s => {
            const q = s.querySelector('legend').textContent.replace(/^\d+\.\s*/, '');
            return `<div><dt class="text-slate-500">${q}</dt><dd class="mt-0.5 font-semibold text-brand-950">${label(s.dataset.id)}</dd></div>`;
        }).join('');

        form.classList.add('hidden');
        progressWrap.classList.add('hidden');
        result.classList.remove('hidden');
        document.getElementById('quiz').scrollIntoView({ behavior: 'smooth', block: 'start' });
        result.focus({ preventScroll: true });
    }

    show(0, false);
})();
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
</body>
</html>
