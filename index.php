<?php
/**
 * Novara Healthcare — Homepage
 * Tailwind CSS (CDN build) + semantic, SEO-ready markup.
 */

/* Local preview: `php -S localhost:8001` falls back to this file for every URL it can't find,
   so hand clean URLs (/about/, /healthcare-services/…/) to their pages. Not used on Netlify. */
if (PHP_SAPI === 'cli-server' && !defined('STATIC_BUILD')) {
    define('NOVARA_FROM_INDEX', true);
    if ((require __DIR__ . '/router.php') === true) return;
}


require_once __DIR__ . '/partials/seo-head.php';

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => '(713) 818-4809',
    'phone_raw' => '+17138184809',
    'email'     => 'info@novarahealthtx.com',
    'logo'      => 'https://novarahc.com/assets/img/novara-logo.png',
    'favicon'   => 'https://novarahc.com/assets/img/favicon-192.png',
    'title'     => 'TMS & MeRT Therapy in Houston, TX & Gambrills, MD | Novara',
    'desc'      => 'FDA-cleared TMS therapy & qEEG-guided MeRT clinic in Sugar Land (Houston), TX & Gambrills, MD. Drug-free mental health & autism care. Book a free consult.',
    'keywords'  => 'psychiatry Sugar Land TX, medication management Houston TX, depression treatment Gambrills MD, TRICARE PTSD psychiatry, TMS therapy Houston & Gambrills',
];

/* Set by build.php when rendering the static site for Netlify. */
$isStatic = defined('STATIC_BUILD') && STATIC_BUILD;

if (!function_exists('e')) { function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); } }

/** Editorial label row used at the top of each section. */
if (!function_exists('section_label')) {
function section_label($left, $right = '', $dark = false) {
    $line = $dark ? 'border-white/10 text-white/50' : 'border-brand-900/10 text-slate-500';
    $dot  = $dark ? 'bg-teal-300' : 'bg-teal-500';
    echo '<div class="reveal label-row flex flex-wrap items-center justify-between gap-4 pb-6 text-[11px] font-bold uppercase tracking-[0.24em] ' . $line . '">'
       . '<p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full ' . $dot . '" aria-hidden="true"></span>' . e($left) . '</p>'
       . ($right !== '' ? '<p>' . e($right) . '</p>' : '')
       . '</div>';
}
}

$services = [
    [
        'title'  => 'Transcranial Magnetic Stimulation (TMS)',
        'text'   => 'Focused magnetic pulses to the brain areas linked to mood, for depression that hasn’t improved with medication or therapy. Non-invasive, with no sedation.',
        // Apollo TMS system (the device Novara uses). Official neurocare images, used with permission.
        'img'    => '/assets/img/apollo/apollo-patient-side-2.jpg',
        'srcset' => '/assets/img/apollo/apollo-patient-side-2-800.jpg 800w, /assets/img/apollo/apollo-patient-side-2.jpg 1600w',
        'pos'    => '62% center',
        'alt'    => 'Patient relaxing in the Apollo TMS therapy chair during a session, with the Apollo unit beside him',
        'href'   => '/healthcare-services/tms-therapy/',
        'tags'   => ['Depression', 'OCD', 'No sedation', 'FDA-cleared'],
    ],
    [
        'title'  => 'Magnetic eResonance Therapy (MeRT)',
        'text'   => 'An evolution of TMS that uses your EEG to deliver precisely tuned magnetic pulses to the areas of the brain that need support.',
        // Apollo TMS coil being positioned by a clinician (neurocare, used with permission)
        'img'    => '/assets/img/apollo/apollo-clinician-coil.jpg',
        'srcset' => '/assets/img/apollo/apollo-clinician-coil-800.jpg 800w, /assets/img/apollo/apollo-clinician-coil.jpg 1600w',
        'pos'    => 'center 30%',
        'alt'    => 'Clinician positioning the Apollo magnetic coil on a seated patient',
        'href'   => '/healthcare-services/magnetic-eresonance-therapy/',
        'tags'   => ['Autism', 'Depression', 'PTSD', 'TBI'],
    ],
    [
        'title'  => 'Autism Spectrum Disorder (ASD) Clinic',
        'text'   => 'A safe, sensory-friendly space for children and families, pairing MeRT with compassionate, individualized support.',
        'img'    => 'https://novarahc.com/wp-content/uploads/2026/04/hero-autism-Dj6R_GE2-1024x576.jpg',
        'srcset' => 'https://novarahc.com/wp-content/uploads/2026/04/hero-autism-Dj6R_GE2-768x432.jpg 768w, https://novarahc.com/wp-content/uploads/2026/04/hero-autism-Dj6R_GE2-1024x576.jpg 1024w, https://novarahc.com/wp-content/uploads/2026/04/hero-autism-Dj6R_GE2.jpg 1920w',
        'pos'    => '30% center',
        'alt'    => 'Clinician comforting a smiling child at a sensory-friendly autism clinic',
        'href'   => '/healthcare-services/autism-therapy/',
        'tags'   => ['Children & families', 'Sensory-friendly'],
    ],
];

/* Main navigation — mirrors the menu on novarahc.com */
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

/** External links (other domains) open in a new tab. */
if (!function_exists('link_attrs')) {
function link_attrs($href) {
    $ext = preg_match('#^https?://#', $href) && !str_starts_with($href, 'https://novarahc.com');
    return 'href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '');
}
}

$conditions = [
    ['Autism (ASD)', '/healthcare-services/autism-therapy/'],
    ['Depression', '/healthcare-services/depression-therapy/'],
    ['Postpartum Depression', '/healthcare-services/postpartum-depression-treatment/'],
    ['PTSD', '/healthcare-services/ptsd-treatment-with-mert/'],
    ['ADHD', '/healthcare-services/adhd-treatment/'],
    ['Anxiety', '/healthcare-services/anxiety-treatment/'],
    ['Traumatic Brain Injury', '/healthcare-services/traumatic-brain-injury-treatment/'],
    ['Sleep Disorders', '/healthcare-services/sleep-disorders-treatment/'],
    ['OCD', '/healthcare-services/ocd-treatment/'],
    ['Memory & Cognitive Decline', '/healthcare-services/memory-cognitive-decline-treatment/'],
];

$steps = [
    ['Free Consultation', 'A no-obligation phone or in-office conversation with a patient coordinator about your history, symptoms and goals — zero pressure.'],
    ['qEEG Brain Map & EKG', 'A painless diagnostic evaluation records your brain’s electrical activity and heart rhythm to build a protocol as unique as your brain.'],
    ['Personalized Treatment', 'Relaxed sessions, typically 5 days a week for several weeks, with a mid-treatment qEEG to measure progress and fine-tune care.'],
    ['Follow-Up & Support', 'A final evaluation reviews your progress and next steps. Our team stays your partner in long-term wellness.'],
];

$reviews = [
    ['As a fellow healthcare provider, I have full confidence in recommending Novara to colleagues and patients alike. They are setting the gold standard in MeRT & TMS treatment. I consider them an invaluable resource in our shared mission to support mental health and recovery.', 'E.J.', 'Healthcare provider'],
    ['Spree the owner and Misha the manager are very knowledgeable with MeRT! Not only are they very knowledgeable they are also very accommodating with their clients and staff. I would give more than 5 stars if I had the option!', 'A.C.', 'Novara client'],
    ['Stopped by Novara during their Grand Opening and was really impressed. The team was super friendly and easy to talk to. You can tell they know their stuff and genuinely care about what they do. The space looks amazing and feels very well put together!', 'Z.D.', 'Grand opening guest'],
    ['Met the team at Novara during their Grand Opening event, they were super friendly and knowledgeable, and they have a great facility!', 'Y.A.', 'Grand opening guest'],
];

$faqs = [
    ['What is TMS therapy, and who is it for?', 'TMS (Transcranial Magnetic Stimulation) is a non-invasive treatment that delivers focused magnetic pulses to areas of the brain linked to mood, such as the prefrontal cortex. It is often considered by people whose depression has not improved with medication or talk therapy. Sessions last about 20–40 minutes, typically five days a week for several weeks, and no sedation is needed. rTMS is FDA-cleared for major depressive disorder and OCD.'],
    ['What conditions does MeRT treat?', 'MeRT (Magnetic e-Resonance Therapy) has been used to support patients experiencing treatment-resistant depression, anxiety, PTSD, traumatic brain injury (TBI), autism spectrum disorder, and sleep disorders. It uses your brain’s own unique EEG patterns to deliver personalized, targeted magnetic stimulation — different from standard TMS protocols that use a one-size-fits-all approach.'],
    ['How do I know if I’m a candidate?', 'Candidacy is determined through a simple, non-invasive evaluation that includes a qEEG brain map and an EKG. These tests help our clinical team identify irregular brainwave patterns and assess whether MeRT or TMS may benefit you. Certain medical implants (such as cochlear implants or metal in the skull) may affect eligibility.'],
    ['Is the treatment painful or time-consuming?', 'MeRT and TMS sessions are non-invasive and typically well-tolerated. Most patients describe a gentle tapping or clicking near the scalp. Each session lasts approximately 30–45 minutes, generally 5 days a week over several weeks. No anesthesia or recovery time is needed.'],
    ['What results can I expect, and how soon?', 'Results vary by individual and condition. Many patients begin noticing changes in sleep quality, mood, focus or energy within the first 2–3 weeks, while others see more gradual changes after completing a full protocol. A follow-up qEEG is typically performed mid-treatment to track changes objectively.'],
];

/* ---------- Structured data ---------- */
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'              => 'WebPage',
            '@id'                => $site['url'] . '#webpage',
            'url'                => $site['url'],
            'name'               => $site['title'],
            'description'        => $site['desc'],
            'isPartOf'           => ['@id' => $site['url'] . '#website'],
            'about'              => ['@id' => $site['url'] . '#clinic'],
            'primaryImageOfPage' => 'https://novarahc.com/wp-content/uploads/2026/06/TMS-and-MeRt-by-apollo-1536x961.jpg',
        ],
        [
            '@type'       => 'MedicalClinic',
            '@id'         => $site['url'] . '#clinic',
            'name'        => $site['name'],
            'url'         => $site['url'],
            'logo'        => $site['logo'],
            'image'       => 'https://novarahc.com/wp-content/uploads/2026/06/TMS-and-MeRt-by-apollo-1536x961.jpg',
            'description' => $site['desc'],
            'telephone'   => $site['phone_raw'],
            'email'       => $site['email'],
            'priceRange'  => 'Free consultation',
            'paymentAccepted' => 'Insurance, HSA, CareCredit, Credit Card, Debit Card',
            'medicalSpecialty' => ['Neurologic', 'Psychiatric'],
            'employee'    => ['@type' => 'Physician', 'name' => 'Gabriel N. Agbanyim, MD', 'jobTitle' => 'Medical Director'],
            'availableService' => [
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)', 'description' => 'FDA-cleared, non-invasive magnetic stimulation of brain areas linked to mood for major depressive disorder and OCD.'],
                ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)', 'description' => 'Personalized, qEEG-guided brain stimulation tailored to each patient’s unique brainwave patterns.'],
                ['@type' => 'MedicalTest', 'name' => 'Quantitative EEG (qEEG) Brain Mapping'],
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress'   => '5501 Cabrera Dr Suite 503',
                'addressLocality' => 'Sugar Land',
                'addressRegion'   => 'TX',
                'postalCode'      => '77479',
                'addressCountry'  => 'US',
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 29.5526033, 'longitude' => -95.5847319],
            'openingHoursSpecification' => [[
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens'     => '07:00',
                'closes'    => '18:00',
            ]],
            'sameAs' => [
                'https://www.facebook.com/people/Novara-Health-Care-Brain-Treatment-Center/61570570193895/',
                'https://www.instagram.com/novarahealthcare/',
                'https://www.youtube.com/channel/UCRsvjw4q4qIRSTEjH_bNqHg',
            ],
            'department' => [[
                '@type' => 'MedicalClinic',
                'name'  => 'Novara Healthcare — Washington DC Metro',
                'telephone' => '+13014791341',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress'   => '2401 Brandermill Suite 330',
                    'addressLocality' => 'Gambrills',
                    'addressRegion'   => 'MD',
                    'postalCode'      => '21054',
                    'addressCountry'  => 'US',
                ],
                'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 39.0349303, 'longitude' => -76.6815162],
                'openingHoursSpecification' => [[
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens'     => '09:00',
                    'closes'    => '17:00',
                ]],
            ]],
        ],
        [
            '@type' => 'WebSite',
            '@id'   => $site['url'] . '#website',
            'url'   => $site['url'],
            'name'  => $site['name'],
            'inLanguage' => 'en-US',
            'publisher' => ['@id' => $site['url'] . '#clinic'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type' => 'Question',
                'name'  => $f[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ], $faqs),
        ],
    ],
];
$schema = novara_enrich_schema($schema, $site['keywords']);
?>
<!DOCTYPE html>
<html lang="en-US" class="scroll-smooth scroll-pt-28">
<head>
    <meta charset="UTF-8">
    <!-- Cookie consent: must load before any analytics or ad tags -->
    <script src="/assets/js/consent.js" data-privacy-url="/privacy/#cookies"></script>
<?php novara_google_tag(); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($site['title']) ?></title>
    <meta name="description" content="<?= e($site['desc']) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="<?= e($site['url']) ?>">
<?php novara_seo_meta(['keywords' => $site['keywords']]); ?>
    <meta name="theme-color" content="#061a35">

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="<?= e($site['title']) ?>">
    <meta property="og:description" content="<?= e($site['desc']) ?>">
    <meta property="og:url" content="<?= e($site['url']) ?>">
    <meta property="og:image" content="https://novarahc.com/wp-content/uploads/2026/06/TMS-and-MeRt-by-apollo-1536x961.jpg">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($site['title']) ?>">
    <meta name="twitter:description" content="<?= e($site['desc']) ?>">
    <meta name="twitter:image" content="https://novarahc.com/wp-content/uploads/2026/06/TMS-and-MeRt-by-apollo-1536x961.jpg">

    <link rel="icon" href="<?= e($site['favicon']) ?>" sizes="192x192">
    <link rel="apple-touch-icon" href="https://novarahc.com/assets/img/favicon-180.png">
    <link rel="preload" as="image" href="assets/bg-video/poster.jpg" fetchpriority="high">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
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
                    keyframes: {
                        float: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                        pulseRing: { '0%': { transform: 'scale(.9)', opacity: '.6' }, '100%': { transform: 'scale(1.6)', opacity: '0' } },
                    },
                    animation: {
                        float: 'float 6s ease-in-out infinite',
                        ring: 'pulseRing 3.5s cubic-bezier(.2,.6,.3,1) infinite',
                    },
                },
            },
        };
    </script>
    <style>
        .text-balance { text-wrap: balance; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .faq-icon { transform: rotate(45deg); }
        /* Navbar: glass over hero, solid white once scrolled */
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
        /* Reviews slider: first card aligns with the content column, track bleeds to the viewport edge */
        .rv-pad { padding-inline: 1rem; scroll-padding-inline: 1rem; }
        @media (min-width: 640px) { .rv-pad { padding-inline: max(1.5rem, calc((100vw - 80rem) / 2 + 1.5rem)); scroll-padding-inline: max(1.5rem, calc((100vw - 80rem) / 2 + 1.5rem)); } }
        .eeg-path { stroke-dasharray: 2600; stroke-dashoffset: 2600; animation: eegDraw 7s ease-in-out infinite; }
        @keyframes eegDraw { 0% { stroke-dashoffset: 2600; } 55% { stroke-dashoffset: 0; } 100% { stroke-dashoffset: -2600; } }
        /* Scroll animations: fade-up by default; data-anim picks a variant; [data-stagger] staggers children */
        .reveal { opacity: 0; transform: translateY(32px); transition: opacity .9s cubic-bezier(.2,.7,.2,1), transform .9s cubic-bezier(.2,.7,.2,1); }
        .reveal[data-anim="left"] { transform: translateX(-36px); }
        .reveal[data-anim="right"] { transform: translateX(36px); }
        .reveal[data-anim="zoom"] { transform: scale(.94); }
        .reveal.is-visible { opacity: 1; transform: none; }
        /* Image wipe: a cover in the section's colour slides away while the photo eases out of a slight zoom */
        .reveal[data-anim="wipe"] { opacity: 1; transform: none; position: relative; }
        .reveal[data-anim="wipe"]::after { content: ""; position: absolute; inset: -1px; z-index: 5; pointer-events: none; border-radius: inherit; background: var(--wipe, #ffffff); transform-origin: top; transition: transform 1.15s cubic-bezier(.7,0,.2,1); transition-delay: inherit; }
        .reveal[data-anim="wipe"].is-visible::after { transform: scaleY(0); }
        .reveal[data-anim="wipe"] img { scale: 1.12; transition: scale 1.8s cubic-bezier(.2,.7,.2,1), transform 1.2s ease-out; }
        .reveal[data-anim="wipe"].is-visible img { scale: 1; }
        .label-row { position: relative; }
        .label-row::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 1px; background: currentColor; opacity: .35; transform: scaleX(0); transform-origin: left; transition: transform 1.4s cubic-bezier(.7,0,.2,1) .15s; }
        .label-row.is-visible::after { transform: scaleX(1); }
        /* TMS illustration */
        .tms-ring { transform-box: fill-box; transform-origin: center; opacity: 0; animation: tmsRing 2.6s cubic-bezier(.2,.6,.3,1) infinite; }
        .tms-ring.r2 { animation-delay: .85s; }
        .tms-ring.r3 { animation-delay: 1.7s; }
        @keyframes tmsRing { 0% { opacity: .95; transform: translateY(0) scale(.55); } 100% { opacity: 0; transform: translateY(46px) scale(1.45); } }
        .tms-target { transform-box: fill-box; transform-origin: center; animation: tmsTarget 2.6s ease-in-out infinite; }
        @keyframes tmsTarget { 0%, 100% { opacity: .45; transform: scale(.85); } 45% { opacity: 1; transform: scale(1.15); } }
        .tms-coil { animation: tmsCoil 5s ease-in-out infinite; }
        @keyframes tmsCoil { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        /* No motion for visitors who ask for it, and on phones (under 768px) */
        @media (prefers-reduced-motion: reduce), (max-width: 767px) {
            .reveal, .reveal[data-anim] { opacity: 1; transform: none; transition: none; }
            .reveal[data-anim="wipe"]::after { display: none; }
            .reveal[data-anim="wipe"] img { scale: 1; }
            .label-row::after { transform: none; transition: none; }
            .tms-ring { animation: none; opacity: .5; }
            .tms-target, .tms-coil { animation: none; }
            .hero-in { opacity: 1; animation: none; }
            .animate-pulse { animation: none !important; }
            .animate-ping { animation: none !important; opacity: 0; }
        }
        /* The EEG line keeps animating on phones; it only stops when the visitor asks for less motion */
        @media (prefers-reduced-motion: reduce) {
            .eeg-path { animation: none; stroke-dashoffset: 0; }
        }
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
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Home' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Home' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Home' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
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
                        '/tricare-insurance/' => ['Check TRICARE & military TMS benefits', 'bolt'],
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
            <a href="#contact" class="nav-cta group hidden items-center gap-2 whitespace-nowrap rounded-full py-1.5 pl-5 pr-1.5 text-sm font-bold sm:inline-flex">
                <span class="xl:hidden 2xl:inline">Book a Consultation</span><span class="hidden xl:inline 2xl:hidden">Book Now</span>
                <span class="nav-cta-dot flex h-8 w-8 items-center justify-center rounded-full transition group-hover:translate-x-0.5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                </span>
            </a>
            <button id="menu-btn" type="button" class="nav-link inline-flex h-11 w-11 items-center justify-center rounded-full xl:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 8h16M4 16h16"/></svg>
            </button>
        </div>
    </nav>

    <!-- Mobile / tablet menu -->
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
            <a href="#contact" class="rounded-full bg-brand-700 py-3 text-center text-sm font-bold text-white">Book a Consultation</a>
        </div>
    </div>
</header>

<main id="main">

<!-- ===================== Hero ===================== -->
<section class="relative isolate overflow-hidden bg-brand-950 pt-24 sm:pt-28" aria-labelledby="hero-title">
    <!-- Background video: lake with fountain (Pexels, free license). Loaded by script on larger screens only;
         phones, reduced-motion and data-saver visitors see the poster frame instead. -->
    <video id="hero-video"
        class="absolute inset-0 -z-20 h-full w-full object-cover brightness-110 saturate-[1.25] contrast-[1.05]"
        poster="assets/bg-video/poster.jpg"
        data-src="assets/bg-video/1164883-hd_1920_1080_30fps.mp4"
        muted loop playsinline preload="none"
        aria-hidden="true" tabindex="-1"></video>
    <button id="hero-video-toggle" type="button" class="absolute right-4 top-24 z-10 hidden h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/25 backdrop-blur transition hover:bg-white/20 sm:right-6 sm:top-28" aria-label="Pause background video">
        <svg data-icon="pause" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
        <svg data-icon="play" class="ml-0.5 hidden h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 001.5.86l11-6.86a1 1 0 000-1.72l-11-6.86A1 1 0 008 5.14z"/></svg>
    </button>
    <!-- Text overlay -->
    <div class="absolute inset-0 -z-10 bg-brand-950/45 lg:bg-transparent lg:bg-gradient-to-r lg:from-brand-950/75 lg:via-brand-950/30 lg:to-transparent" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-2/5 bg-gradient-to-t from-brand-950/60 to-transparent" aria-hidden="true"></div>

    <div class="mx-auto flex min-h-[calc(100svh-6rem)] max-w-7xl flex-col px-4 sm:min-h-[calc(100svh-7rem)] sm:px-6 lg:min-h-[740px]">
        <div class="flex flex-1 items-center py-12 lg:py-16">
            <div class="max-w-2xl">
                <p class="hero-in flex items-center gap-4 text-xs font-bold uppercase tracking-[0.28em] text-teal-300 sm:text-sm">
                    <span class="h-px w-10 bg-teal-300" aria-hidden="true"></span>
                    Every brain has its own rhythm. We treat yours.
                </p>
                <h1 id="hero-title" class="hero-in mt-7 block font-display text-[2.6rem] font-normal leading-[1.02] tracking-[-0.02em] text-white [text-shadow:0_2px_30px_rgba(6,26,53,.35)] [animation-delay:.1s] sm:text-6xl lg:text-[4.8rem]">
                    Trusted Psychiatric Care<br class="hidden sm:block"> in Houston, TX &amp; <em class="font-normal text-teal-200">Gambrills, MD</em>
                </h1>

                <p class="hero-in mt-8 max-w-lg text-lg leading-relaxed text-white/90 [animation-delay:.2s] [text-shadow:0_1px_16px_rgba(6,26,53,.45)]">
                    Non-invasive TMS therapy for depression, and EEG-guided MeRT for autism, PTSD and more. Gentle magnetic pulses help the brain areas that aren’t connecting as they should.
                </p>

                <div class="hero-in mt-10 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center [animation-delay:.3s]">
                    <a href="#contact" class="group inline-flex items-center justify-center gap-3 rounded-full bg-teal-300 py-2 pl-7 pr-2 text-base font-extrabold text-brand-950 shadow-xl ring-2 ring-white/25 transition hover:bg-white">
                        Book Your Free Consultation
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5 group-hover:bg-brand-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </a>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/15 px-6 py-4 text-base font-extrabold text-white ring-1 ring-white/40 backdrop-blur transition hover:bg-white/25">
                        Call <?= e($site['phone']) ?>
                    </a>
                    <a href="#tms" class="inline-flex items-center justify-center gap-2 rounded-full px-4 py-3 text-sm font-bold text-teal-200 underline decoration-teal-300/60 underline-offset-4 transition hover:text-white">
                        Explore TMS &amp; MeRT ↓
                    </a>
                </div>
                <p class="hero-in mt-4 text-xs font-bold uppercase tracking-[0.16em] text-teal-200/90 [animation-delay:.35s]">Free 15-min call · Insurance &amp; CareCredit accepted · No referral required</p>

                <p class="hero-in mt-12 flex items-center gap-3 text-sm text-white/75 [animation-delay:.4s]">
                    <svg class="h-5 w-5 shrink-0 text-teal-300" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="5" width="19" height="12" rx="2"/><path stroke-linecap="round" d="M8 21h8M12 17v4"/></svg>
                    <span>Watch <a href="/video-resources/" class="font-semibold text-white underline decoration-white/30 underline-offset-4 hover:decoration-teal-300">MeRT videos from Novara families</a></span>
                </p>
            </div>
        </div>

        <!-- Docked info panel -->
        <div class="hero-in relative mb-8 grid rounded-3xl bg-white/10 px-6 text-white ring-1 ring-white/15 backdrop-blur-md [animation-delay:.5s] md:grid-cols-12 md:px-8">
            <nav class="py-6 md:col-span-7 md:pr-8" aria-label="Conditions we help with">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-white/60">Conditions we help with</p>
                <ul class="mt-3 flex flex-wrap gap-x-1 gap-y-1 font-display text-lg sm:text-xl">
                    <?php foreach ($conditions as $i => [$name, $href]): ?>
                    <li class="flex items-center">
                        <a href="<?= e($href) ?>" class="text-white transition hover:text-teal-200"><?= e($name) ?></a>
                        <?php if ($i < count($conditions) - 1): ?><span class="ml-1 text-teal-300/60" aria-hidden="true">/</span><?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="grid grid-cols-2 border-t border-white/15 md:col-span-5 md:border-l md:border-t-0">
                <div class="py-6 md:pl-8">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-white/60">Sessions</p>
                    <p class="mt-3 font-display text-lg sm:text-xl">30–45 min,<br>no downtime</p>
                </div>
                <div class="border-l border-white/15 py-6 pl-6 md:pl-8">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-white/60">Clinics</p>
                    <p class="mt-3 font-display text-lg sm:text-xl">Sugar Land, TX<br><span class="text-white/65">&amp; Gambrills, MD</span></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$aeo = [
    'bg'       => 'bg-sand-50',
    'label'    => 'At a Glance · Clinical Overview',
    'right'    => 'Led by Gabriel N. Agbanyim, MD',
    'question' => 'What treatments does Novara Healthcare offer in Sugar Land, TX and Gambrills, MD?',
    'answer'   => 'Novara Healthcare provides non-invasive, drug-free brain stimulation using <strong class="font-semibold text-brand-950">Transcranial Magnetic Stimulation (TMS)</strong>—FDA-cleared for major depressive disorder and OCD—and <strong class="font-semibold text-brand-950">Magnetic eResonance Therapy (MeRT)</strong>, an EEG-guided, off-label protocol personalized via qEEG and EKG for autism, PTSD, anxiety, traumatic brain injury, ADHD, and sleep disorders.',
    'facts'    => [
        ['Texas Clinic', '5501 Cabrera Dr Suite 503, Sugar Land, TX 77479 · (713) 818-4809'],
        ['Maryland Clinic', '2401 Brandermill Suite 330, Gambrills, MD 21054 · (301) 479-1341'],
        ['Insurance & Pay', 'Aetna, BCBS TX, Cigna, Humana, Medicare, TRICARE/VA, HSA & CareCredit'],
        ['First Step', 'Free 15-minute consultation · No sedation or downtime'],
    ],
    'cta'      => ['Book Your Free Consultation', '#contact'],
    'cta2'     => ['Take 2-Min TMS/MeRT Quiz', '/tms-quiz/'],
];
include __DIR__ . '/partials/aeo-summary.php';
?>

<!-- ===================== TMS Therapy ===================== -->
<section id="tms" class="relative overflow-hidden bg-white py-16 lg:py-24" aria-labelledby="tms-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('TMS Therapy', 'Transcranial Magnetic Stimulation · Houston'); ?>

        <div class="mt-12 grid items-center gap-14 lg:grid-cols-12 lg:gap-16">
            <!-- Copy -->
            <div class="lg:col-span-6">
                <h2 id="tms-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">
                    A new path for depression when medication <em class="text-brand-600">hasn’t helped.</em>
                </h2>
                <p class="reveal mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                    <strong class="font-semibold text-brand-950">Transcranial Magnetic Stimulation (TMS)</strong> delivers focused magnetic pulses to the areas of the brain linked to mood, such as the prefrontal cortex. The pulses encourage brain cells to communicate and form new connections, a process called neuroplasticity. It’s non-invasive and needs no sedation.
                </p>

                <p class="reveal mt-8 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">TMS may be right for you if</p>
                <ul class="mt-4 space-y-3" data-stagger>
                    <?php foreach ([
                        'Your depression hasn’t improved with medication or talk therapy',
                        'Antidepressant side effects have been hard to live with',
                        'You want a drug-free option with no sedation or recovery time',
                    ] as $item): ?>
                    <li class="reveal flex gap-3" data-anim="left">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>
                        <span class="text-brand-950"><?= e($item) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <div class="reveal mt-10 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="#contact" class="group inline-flex items-center justify-center gap-3 rounded-full bg-brand-700 py-2 pl-7 pr-2 font-extrabold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800">
                        Book Your Free TMS Consultation
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-400 text-brand-950 transition group-hover:translate-x-0.5"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg></span>
                    </a>
                    <a href="/healthcare-services/tms-therapy/" class="inline-flex items-center justify-center rounded-full bg-sand-50 px-5 py-3 text-sm font-extrabold text-brand-900 ring-1 ring-brand-900/15 transition hover:bg-teal-50">How TMS Works →</a>
                </div>
            </div>

            <!-- Apollo TMS system in use (image: neurocare group, manufacturer) -->
            <div class="lg:col-span-6">
                <figure class="reveal relative overflow-hidden rounded-[2rem] bg-brand-950 shadow-soft" data-anim="zoom">
                    <img src="/assets/img/apollo/apollo-clinician-session.jpg" srcset="/assets/img/apollo/apollo-clinician-session-800.jpg 800w, /assets/img/apollo/apollo-clinician-session.jpg 1600w" sizes="(min-width: 1024px) 45vw, 100vw"
                         alt="Clinician adjusting the coil for a patient seated beside the Apollo TMS therapy system" width="1600" height="1067" loading="lazy" decoding="async"
                         class="aspect-[3/2] w-full object-cover" style="object-position: center">
                    <figcaption class="absolute left-5 top-5 rounded-full bg-white/90 px-3 py-1.5 text-xs font-semibold text-brand-950 shadow backdrop-blur sm:left-8 sm:top-8">Apollo TMS therapy system</figcaption>
                    <div class="grid grid-cols-2 gap-3 p-4 text-white sm:p-6">
                        <div class="rounded-2xl bg-white/[.07] p-4 ring-1 ring-white/10">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-teal-300">Target</p>
                            <p class="mt-1 font-display text-lg leading-snug">Prefrontal cortex, linked to mood</p>
                        </div>
                        <div class="rounded-2xl bg-white/[.07] p-4 ring-1 ring-white/10">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-teal-300">You’ll feel</p>
                            <p class="mt-1 font-display text-lg leading-snug">A gentle tapping on the scalp</p>
                        </div>
                    </div>
                </figure>
            </div>
        </div>

        <!-- Key facts -->
        <dl class="mt-16 grid gap-px overflow-hidden rounded-[2rem] bg-brand-900/10 ring-1 ring-brand-900/10 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
            <?php foreach ([
                ['20–40 min', 'per session, seated and awake'],
                ['5 days', 'a week, for several weeks'],
                ['No sedation', 'no anesthesia or recovery time needed'],
                ['FDA-cleared', 'rTMS for major depression and OCD'],
            ] as [$big, $small]): ?>
            <div class="reveal bg-white p-7 sm:p-8">
                <dt class="font-display text-3xl text-brand-950 sm:text-4xl"><?= e($big) ?></dt>
                <dd class="mt-2 text-[15px] leading-snug text-slate-500"><?= e($small) ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>

        <!-- TMS vs MeRT comparison table + research -->
        <div class="mt-6 grid gap-6 lg:grid-cols-12">
            <div class="reveal rounded-[2rem] bg-sand-50 p-7 ring-1 ring-brand-900/5 sm:p-10 lg:col-span-7" data-anim="left">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="font-display text-2xl text-brand-950 sm:text-3xl">TMS vs. MeRT: Which Is Right for You?</h3>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-teal-700">Side-by-side comparison</span>
                </div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-brand-900/15 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-500">
                                <th class="py-2.5 pr-4">Feature</th>
                                <th class="py-2.5 pr-4 text-brand-950">TMS Therapy</th>
                                <th class="py-2.5 text-teal-700">MeRT Therapy</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-900/10 text-slate-700">
                            <tr><td class="py-2.5 pr-4 font-semibold text-brand-950">Personalization</td><td class="py-2.5 pr-4">Standardized mood-center protocol</td><td class="py-2.5">Custom-tuned via qEEG + EKG brain map</td></tr>
                            <tr><td class="py-2.5 pr-4 font-semibold text-brand-950">FDA Status</td><td class="py-2.5 pr-4">FDA-cleared for MDD &amp; OCD</td><td class="py-2.5">Off-label using FDA-cleared TMS hardware</td></tr>
                            <tr><td class="py-2.5 pr-4 font-semibold text-brand-950">Primary Focus</td><td class="py-2.5 pr-4">Adult depression &amp; OCD</td><td class="py-2.5">Autism, PTSD, depression, anxiety, TBI, sleep</td></tr>
                            <tr><td class="py-2.5 pr-4 font-semibold text-brand-950">Sessions</td><td class="py-2.5 pr-4">20–40 min, 5 days/week</td><td class="py-2.5">30–45 min, 5 days/week + mid-care qEEG</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-slate-500">Not sure which fits? We’ll help you decide at your free consultation.</p>
                    <a href="#contact" class="inline-flex items-center gap-1.5 text-sm font-extrabold text-brand-700 hover:text-brand-900">Compare on a Free Call →</a>
                </div>
            </div>

            <figure class="reveal flex flex-col justify-between rounded-[2rem] bg-teal-50 p-7 ring-1 ring-teal-200/60 sm:p-10 lg:col-span-5" data-anim="right">
                <blockquote class="font-display text-xl leading-[1.4] text-brand-950 sm:text-2xl">“I believe TMS should be considered, in addition to pharmacotherapy and psychotherapy, as a first-line treatment for patients with moderate to severe major depressive disorder.”</blockquote>
                <figcaption class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm">
                    <span class="text-slate-600">Richard A. Bermudes · <cite class="not-italic">Psychiatric News</cite>, Oct 2022</span>
                    <a href="/research/" class="font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-4 hover:text-brand-900">See the Research</a>
                </figcaption>
            </figure>
        </div>

        <p class="reveal mt-8 flex items-start gap-3 text-sm text-slate-500">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
            <span>If you or someone you know is in crisis, call or text <a href="tel:988" class="font-bold text-brand-800 underline underline-offset-2">988</a> to reach the Suicide &amp; Crisis Lifeline, available 24/7.</span>
        </p>
    </div>
</section>

<?php $quizCta = ['bg' => 'bg-sand-50']; include __DIR__ . '/partials/quiz-cta.php'; ?>

<!-- ===================== About ===================== -->
<section id="about" class="relative overflow-hidden bg-sand-50 py-16 lg:py-24" aria-labelledby="about-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">

        <!-- Intro statement -->
        <div class="reveal label-row flex flex-wrap items-center justify-between gap-4 pb-6 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">
            <p class="flex items-center gap-3"><span class="h-2 w-2 rounded-full bg-teal-500" aria-hidden="true"></span>About Novara Healthcare</p>
            <p>Sugar Land, Texas &nbsp;·&nbsp; Opened May 2025</p>
        </div>

        <h2 id="about-title" class="reveal mt-12 max-w-5xl text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl lg:text-[4.6rem]">
            Novara began with one family, and a son we wanted to see <em class="text-teal-600">thrive.</em>
        </h2>

        <div class="mt-12 grid gap-12 lg:mt-14 lg:grid-cols-12 lg:gap-16">

            <!-- Photo -->
            <figure class="reveal relative lg:col-span-5" data-anim="wipe" data-parallax="0.05" style="--wipe:#faf8f4">
                <div class="relative overflow-hidden rounded-[2rem]">
                    <img
                        src="/assets/img/home/5651172096198184615.jpg"
                        alt="Novara Healthcare team members in MeRT for autism shirts with Autism Moms of Houston at a community event"
                        width="976" height="903" loading="lazy" decoding="async"
                        class="aspect-[976/903] w-full object-cover object-top">
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-brand-950/70 to-transparent" aria-hidden="true"></div>
                    <figcaption class="absolute inset-x-6 bottom-6 font-display text-xl italic leading-snug text-white sm:text-2xl">
                        Care designed around how each child experiences the world.
                    </figcaption>
                </div>
            </figure>

            <!-- Story + mission -->
            <div class="lg:col-span-7 lg:pt-4">
                <div class="reveal max-w-2xl space-y-5 text-lg leading-relaxed text-slate-600" data-anim="right">
                    <p class="first-letter:float-left first-letter:mr-3 first-letter:mt-1 first-letter:font-display first-letter:text-[4.5rem] first-letter:leading-[.8] first-letter:text-brand-700">
                        Inspired by our own family’s journey, we founded Novara Healthcare to bring groundbreaking, EEG-guided <strong class="font-semibold text-brand-950">MeRT and TMS therapy</strong> to families in Houston, Sugar Land and beyond, in partnership with the Brain Treatment Center.
                    </p>
                    <p>
                        Today we care for children and adults with autism, depression, PTSD and other neurological conditions, in a family-oriented clinic with caring staff and engaging spaces like sensory playrooms.
                    </p>
                </div>

                <ol class="mt-12 border-b border-brand-900/10">
                    <?php foreach ([
                        ['i', 'Renewing minds', 'Precise protocols built from your brain’s own EEG, never one-size-fits-all.'],
                        ['ii', 'Reshaping lives', 'Support for the whole person and family, at every step of treatment.'],
                        ['iii', 'Restoring hope', 'For patients who haven’t found relief through traditional treatments.'],
                    ] as [$n, $t, $d]): ?>
                    <li class="reveal group grid grid-cols-[2.5rem_1fr] items-baseline gap-x-4 border-t border-brand-900/10 py-6 sm:grid-cols-[3rem_auto_1fr] sm:gap-x-8">
                        <span class="font-display text-sm italic text-teal-600"><?= $n ?>.</span>
                        <h3 class="font-display text-3xl font-normal tracking-[-0.01em] text-brand-950 transition-colors duration-300 group-hover:text-brand-600 sm:text-4xl"><?= e($t) ?></h3>
                        <p class="col-start-2 mt-2 max-w-sm text-[15px] leading-relaxed text-slate-500 sm:col-start-3 sm:mt-0 sm:justify-self-end sm:text-right"><?= e($d) ?></p>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>

        <!-- People + partners -->
        <div class="reveal mt-14 grid overflow-hidden rounded-[2rem] bg-white ring-1 ring-brand-900/5 lg:grid-cols-12" data-anim="zoom">
            <div class="p-8 sm:p-10 lg:col-span-5">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">The people you’ll meet</p>
                <ul class="mt-6 space-y-5">
                    <?php foreach ([
                        ['S', 'Spree, PharmD', 'Executive Director', 'from-brand-600 to-brand-800'],
                        ['M', 'Misha', 'Chief Neuro Technician', 'from-teal-400 to-teal-600'],
                    ] as [$i, $name, $role, $grad]): ?>
                    <li class="flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br <?= $grad ?> font-display text-2xl text-white" aria-hidden="true"><?= $i ?></span>
                        <div>
                            <p class="font-display text-xl text-brand-950"><?= e($name) ?></p>
                            <p class="text-sm text-slate-500"><?= e($role) ?></p>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="border-t border-brand-900/5 bg-brand-50/50 p-8 sm:p-10 lg:col-span-7 lg:border-l lg:border-t-0">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-500">Working alongside</p>
                <ul class="mt-6 grid gap-6 sm:grid-cols-3">
                    <?php foreach ([
                        ['Brain Treatment Center', 'MeRT clinical partner'],
                        ['Pathways to Progress', 'ABA therapy partner'],
                        ['We Rock The Spectrum', 'Kid’s Gym, Sugar Land'],
                    ] as [$p, $d]): ?>
                    <li class="border-l-2 border-teal-400 pl-4">
                        <p class="font-display text-lg leading-snug text-brand-950"><?= e($p) ?></p>
                        <p class="mt-1 text-sm text-slate-500"><?= e($d) ?></p>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="/about/" class="group mt-8 inline-flex items-center gap-2 font-bold text-brand-700 hover:text-brand-900">
                    Read Our Full Story
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Services ===================== -->
<section id="services" class="bg-white py-16 lg:py-24" aria-labelledby="services-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Healthcare Services', 'TMS · MeRT · Autism Clinic'); ?>

        <div class="mt-12 flex flex-col justify-between gap-8 lg:flex-row lg:items-end">
            <h2 id="services-title" class="reveal max-w-3xl text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">
                Compassion, combined with <em class="text-brand-600">cutting-edge</em> brain technology.
            </h2>
            <a href="/healthcare-services/" class="reveal group inline-flex shrink-0 items-center gap-3 font-bold text-brand-800">
                All Treatments
                <span class="flex h-11 w-11 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition group-hover:bg-brand-700 group-hover:text-white group-hover:ring-brand-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                </span>
            </a>
        </div>

        <div class="mt-14 grid gap-4 sm:gap-5 lg:grid-cols-12 lg:grid-rows-2">
            <?php foreach ($services as $i => $s): $big = $i === 0; ?>
            <a href="<?= e($s['href']) ?>" data-anim="wipe" class="reveal group relative isolate flex overflow-hidden rounded-[2rem] <?= $big ? 'min-h-[460px] lg:col-span-7 lg:row-span-2 lg:min-h-[640px]' : 'min-h-[340px] lg:col-span-5' ?>" style="transition-delay: <?= $i * 80 ?>ms">
                <?php if (($s['fit'] ?? '') === 'device'): ?>
                <div class="absolute inset-0 -z-30 bg-gradient-to-br from-teal-100 via-brand-50 to-brand-200" aria-hidden="true"></div>
                <img src="<?= e($s['img']) ?>" alt="<?= e($s['alt']) ?>" width="696" height="608" loading="lazy" decoding="async" class="absolute inset-x-0 top-6 -z-20 mx-auto h-[62%] w-auto max-w-[92%] object-contain drop-shadow-2xl transition duration-[1.2s] ease-out group-hover:scale-105 sm:top-10">
                <?php else: ?>
                <img src="<?= e($s['img']) ?>" <?= $s['srcset'] ? 'srcset="' . e($s['srcset']) . '" ' : '' ?>sizes="(min-width: 1024px) <?= $big ? '55vw' : '40vw' ?>, 100vw" alt="<?= e($s['alt']) ?>" width="1024" height="683" loading="lazy" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-[1.2s] ease-out group-hover:scale-105" style="object-position: <?= e($s['pos']) ?>">
                <?php endif; ?>
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-950/90 via-brand-950/35 to-brand-950/0 transition duration-500 group-hover:from-brand-950/95 group-hover:via-brand-950/50" aria-hidden="true"></div>

                <div class="flex w-full flex-col justify-between p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <span class="rounded-full bg-white/15 px-3 py-1 font-display text-sm italic text-white ring-1 ring-white/25 backdrop-blur">0<?= $i + 1 ?></span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-brand-950 transition duration-300 group-hover:rotate-45 group-hover:bg-teal-300" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        </span>
                    </div>
                    <div>
                        <ul class="mb-4 flex flex-wrap gap-1.5">
                            <?php foreach ($s['tags'] as $t): ?>
                            <li class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 ring-1 ring-white/20 backdrop-blur"><?= e($t) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <h3 class="font-display font-normal leading-tight text-white <?= $big ? 'text-3xl sm:text-[2.6rem]' : 'text-2xl sm:text-3xl' ?>"><?= e($s['title']) ?></h3>
                        <p class="mt-3 max-w-md text-[15px] leading-relaxed text-white/75 <?= $big ? '' : 'lg:line-clamp-2' ?>"><?= e($s['text']) ?></p>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== What is MeRT ===================== -->
<section id="mert" class="relative overflow-hidden bg-brand-950 py-16 text-white lg:py-24" aria-labelledby="mert-title">
    <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-teal-500/10 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('What is MeRT?', 'An evolution of rTMS', true); ?>

        <div class="mt-12 grid gap-14 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <h2 id="mert-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] sm:text-6xl">
                    Magnetic therapy, tuned to <em class="text-teal-300">your</em> brainwaves.
                </h2>
                <div class="reveal mt-8 max-w-xl space-y-5 text-lg leading-relaxed text-brand-100/80">
                    <p>Magnetic eResonance Therapy (MeRT) is an advanced, non-invasive brain stimulation technique that uses highly individualized protocols to optimize brain function.</p>
                    <p>By analyzing your unique brainwave patterns through an EEG, MeRT targets areas of dysregulation with precisely tuned magnetic pulses to encourage neural connectivity and balance — building on decades of research into brainwave modulation.</p>
                </div>
                <a href="/healthcare-services/magnetic-eresonance-therapy/" class="reveal group mt-10 inline-flex items-center gap-3 rounded-full bg-teal-300 py-2 pl-7 pr-2 font-bold text-brand-950 transition hover:bg-teal-200">
                    How MeRT Works
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-950 text-white transition group-hover:translate-x-0.5"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg></span>
                </a>
            </div>

            <div class="reveal lg:col-span-6" data-anim="right">
                <div class="rounded-[2rem] bg-white/[.04] p-6 ring-1 ring-white/10 sm:p-10">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Treatment at a glance</p>
                        <span class="flex items-center gap-2 text-xs text-white/50"><span class="h-1.5 w-1.5 animate-pulse rounded-full bg-teal-300"></span>Non-invasive</span>
                    </div>
                    <dl class="mt-6">
                        <?php foreach ([
                            ['Personalized by', 'qEEG brain map + EKG'],
                            ['Session length', '30–45 minutes'],
                            ['Schedule', '5 days a week, over several weeks'],
                            ['How it feels', 'A gentle tapping near the scalp'],
                            ['Downtime', 'None — no anesthesia or recovery'],
                            ['Progress check', 'Mid-treatment qEEG'],
                        ] as [$k, $v]): ?>
                        <div class="grid grid-cols-[minmax(0,9rem)_1fr] gap-4 border-t border-white/10 py-4 sm:grid-cols-[11rem_1fr]">
                            <dt class="text-sm text-white/50"><?= e($k) ?></dt>
                            <dd class="font-display text-lg leading-snug text-white sm:text-xl"><?= e($v) ?></dd>
                        </div>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- EEG waveform -->
    <svg class="mt-12 h-20 w-full sm:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path d="M0 60 H180 L200 40 L215 82 L232 22 L250 98 L268 50 L284 66 L300 60 H520 L536 52 L548 70 L560 60 H700 L716 30 L730 96 L746 12 L764 108 L780 44 L796 72 L812 60 H1040 L1056 48 L1068 74 L1082 60 H1220 L1238 38 L1252 86 L1268 28 L1284 92 L1300 60 H1440" stroke="#3ec4b2" stroke-opacity=".18" stroke-width="1.5"/>
        <path class="eeg-path" d="M0 60 H180 L200 40 L215 82 L232 22 L250 98 L268 50 L284 66 L300 60 H520 L536 52 L548 70 L560 60 H700 L716 30 L730 96 L746 12 L764 108 L780 44 L796 72 L812 60 H1040 L1056 48 L1068 74 L1082 60 H1220 L1238 38 L1252 86 L1268 28 L1284 92 L1300 60 H1440" stroke="#6cd9c8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</section>

<!-- ===================== Featured on TV ===================== -->
<section class="bg-sand-50 py-16 lg:py-24" aria-labelledby="tv-title">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16">
        <div class="reveal lg:col-span-5" data-anim="left">
            <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Novara explains</p>
            <h2 id="tv-title" class="mt-5 text-balance font-display text-4xl font-normal leading-[1.08] tracking-[-0.01em] text-brand-950 sm:text-5xl">
                Exploring MeRT and Its Potential Role in <em class="text-brand-600">Autism Care</em>
            </h2>
            <p class="mt-6 text-lg leading-relaxed text-slate-600">Can MeRT help autism? Our team at Novara Healthcare explains the treatment and what it involves.</p>
            <a href="/video-resources/" class="mt-8 inline-flex items-center gap-2 font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-8 hover:text-brand-900">More Video Resources</a>
        </div>
        <div class="reveal lg:col-span-7" data-anim="zoom">
            <div class="relative aspect-video overflow-hidden rounded-[2rem] bg-brand-950 shadow-soft">
                <button type="button" data-yt="p8VofvI4Huw" data-title="Can MeRT help autism? Novara Healthcare explains" class="group absolute inset-0 h-full w-full" aria-label="Play video: Can MeRT help autism? Novara Healthcare explains">
                    <img src="/assets/img/mert/yt-p8VofvI4Huw.jpg" alt="Video: Can MeRT help autism? Novara Healthcare explains" width="960" height="540" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                    <span class="absolute inset-0 bg-brand-950/25 transition group-hover:bg-brand-950/10" aria-hidden="true"></span>
                    <span class="absolute left-1/2 top-1/2 flex h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-brand-800 shadow-xl backdrop-blur transition duration-300 group-hover:scale-110 group-hover:bg-teal-300 sm:h-24 sm:w-24" aria-hidden="true">
                        <span class="absolute inset-0 animate-ping rounded-full bg-white/40 [animation-duration:2.4s]"></span>
                        <svg class="relative ml-1 h-8 w-8" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 001.5.86l11-6.86a1 1 0 000-1.72l-11-6.86A1 1 0 008 5.14z"/></svg>
                    </span>
                    <span class="absolute bottom-5 left-5 rounded-full bg-brand-950/70 px-4 py-2 text-sm font-semibold text-white backdrop-blur" aria-hidden="true">Watch the video</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Process ===================== -->
<section id="process" class="bg-white py-16 lg:py-24" aria-labelledby="process-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('New Patient Process', 'Four steps'); ?>

        <div class="mt-12 grid gap-14 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-32">
                    <h2 id="process-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">
                        Your journey, guided <em class="text-brand-600">every step</em> of the way.
                    </h2>
                    <p class="reveal mt-6 max-w-md text-lg leading-relaxed text-slate-600">From the first call to long-term support, our team stays beside you, with zero pressure and no commitment to start.</p>
                    <a href="#contact" class="reveal mt-8 inline-flex rounded-full bg-brand-700 px-7 py-4 font-bold text-white shadow-lg shadow-brand-700/25 transition hover:-translate-y-0.5 hover:bg-brand-800">Start With Step One</a>
                </div>
            </div>

            <ol class="relative lg:col-span-7">
                <span class="absolute bottom-10 left-[1.65rem] top-10 w-px bg-gradient-to-b from-teal-400 via-brand-200 to-transparent sm:left-[2.15rem]" aria-hidden="true"></span>
                <?php $meta = ['No obligation', 'Painless & non-invasive', 'Typically 5 days a week', 'Ongoing partnership']; ?>
                <?php foreach ($steps as $i => [$t, $d]): ?>
                <li data-anim="right" class="reveal relative grid grid-cols-[3.5rem_1fr] gap-5 pb-12 last:pb-0 sm:grid-cols-[4.5rem_1fr] sm:gap-8">
                    <span class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full bg-white font-display text-xl text-brand-800 ring-1 ring-brand-900/10 sm:h-[4.3rem] sm:w-[4.3rem] sm:text-2xl"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                    <div class="rounded-[1.75rem] bg-sand-50 p-6 ring-1 ring-brand-900/5 transition duration-300 hover:bg-white hover:shadow-soft sm:p-8">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-600"><?= e($meta[$i]) ?></p>
                        <h3 class="mt-2 font-display text-2xl font-normal text-brand-950 sm:text-[1.75rem]"><?= e($t) ?></h3>
                        <p class="mt-3 leading-relaxed text-slate-600"><?= e($d) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- ===================== Testimonials ===================== -->
<section id="reviews" class="overflow-hidden bg-sand-50 py-16 lg:py-24" aria-labelledby="reviews-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Reviews', 'From families & providers'); ?>

        <div class="mt-10 flex flex-col justify-between gap-6 sm:mt-12 md:flex-row md:items-end md:gap-8">
            <h2 id="reviews-title" class="reveal max-w-2xl text-balance font-display text-[2.3rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:text-6xl">
                Kind words from our <em class="text-brand-600">community.</em>
            </h2>
            <div class="reveal flex shrink-0 items-center gap-4 sm:gap-5">
                <p class="whitespace-nowrap font-display text-lg text-brand-950" aria-hidden="true"><span id="rv-count">01</span> <span class="text-slate-400">/ <?= str_pad(count($reviews), 2, '0', STR_PAD_LEFT) ?></span></p>
                <div class="flex gap-2">
                    <button id="rv-prev" type="button" class="flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full text-brand-900 ring-1 ring-brand-900/15 transition hover:bg-brand-700 hover:text-white hover:ring-brand-700 disabled:pointer-events-none disabled:opacity-30" aria-label="Previous review" aria-controls="rv-track">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    </button>
                    <button id="rv-next" type="button" class="flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full bg-brand-700 text-white transition hover:bg-brand-800 disabled:pointer-events-none disabled:opacity-30" aria-label="Next review" aria-controls="rv-track">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

    </div>

    <div id="rv-track" class="rv-pad reveal mt-8 flex snap-x sm:mt-12 snap-mandatory gap-5 overflow-x-auto scroll-smooth pb-2 outline-none [scrollbar-width:none] focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-400 [&::-webkit-scrollbar]:hidden" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Patient and provider reviews">
            <?php foreach ($reviews as $i => [$q, $who, $role]): $dark = $i % 2 === 0; ?>
            <figure class="relative flex shrink-0 basis-[88%] snap-start flex-col justify-between overflow-hidden rounded-[1.5rem] p-6 sm:basis-[62%] sm:rounded-[2rem] sm:p-8 lg:min-h-[380px] lg:basis-[560px] lg:p-10 <?= $dark ? 'bg-brand-900 text-white' : 'bg-white text-brand-950 ring-1 ring-inset ring-brand-900/5' ?>" aria-roledescription="slide" aria-label="Review <?= $i + 1 ?> of <?= count($reviews) ?>">
                <svg class="pointer-events-none absolute -right-3 -top-4 h-28 w-28 sm:h-40 sm:w-40 <?= $dark ? 'text-white/[.05]' : 'text-brand-900/[.04]' ?>" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.6 6C6.5 7.3 4.5 10 4.5 13.4c0 2.6 1.6 4.6 3.9 4.6 2 0 3.5-1.5 3.5-3.4 0-1.9-1.3-3.3-3.1-3.3-.3 0-.7 0-.9.1.5-1.7 2-3.3 3.8-4.2L9.6 6zm9 0c-3.1 1.3-5.1 4-5.1 7.4 0 2.6 1.6 4.6 3.9 4.6 2 0 3.5-1.5 3.5-3.4 0-1.9-1.3-3.3-3.1-3.3-.3 0-.7 0-.9.1.5-1.7 2-3.3 3.8-4.2L18.6 6z"/></svg>
                <div class="relative">
                    <div class="flex gap-1 <?= $dark ? 'text-teal-300' : 'text-amber-400' ?>" aria-label="5 out of 5 stars"><?php for ($s = 0; $s < 5; $s++): ?><svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z"/></svg><?php endfor; ?></div>
                    <blockquote class="mt-5 font-display text-[1.08rem] font-normal leading-[1.5] sm:mt-7 sm:text-xl sm:leading-[1.45] lg:text-[1.6rem] lg:leading-[1.4]">“<?= e($q) ?>”</blockquote>
                </div>
                <figcaption class="relative mt-6 flex sm:mt-10 items-center gap-4 border-t pt-6 <?= $dark ? 'border-white/10' : 'border-brand-900/10' ?>">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-sm font-bold sm:h-12 sm:w-12 <?= $dark ? 'bg-teal-300 text-brand-950' : 'bg-brand-50 text-brand-800' ?>"><?= e(str_replace('.', '', $who)) ?></span>
                    <span>
                        <span class="block font-bold"><?= e($who) ?></span>
                        <span class="text-sm <?= $dark ? 'text-white/60' : 'text-slate-500' ?>"><?= e($role) ?></span>
                    </span>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="mt-10 h-px bg-brand-900/10" aria-hidden="true"><div id="rv-bar" class="h-px bg-brand-700 transition-[width] duration-300" style="width: <?= round(100 / count($reviews)) ?>%"></div></div>

        <!-- Video stories: Novara Healthcare YouTube channel -->
        <div class="mt-20 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <div>
                <p class="reveal text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600">Video stories</p>
                <h3 class="reveal mt-4 max-w-2xl text-balance font-display text-3xl font-normal leading-[1.1] tracking-[-0.01em] text-brand-950 sm:text-[2.6rem]">Real people, real <em class="text-brand-600">care at Novara.</em></h3>
            </div>
            <p class="reveal max-w-md text-slate-600">A Novara patient shares their MeRT/TMS experience for depression, and our team shows what care at Novara looks like.</p>
        </div>
        <ul class="mt-10 grid gap-6 md:grid-cols-3" data-stagger>
            <?php foreach ([
                ['98N1WyKce70', 'mert/yt-98N1WyKce70',       'Novara patient',    'MeRT/TMS for depression (MDD): a patient’s story'],
                ['tCWGUvkVQ_c', 'videos/short-tCWGUvkVQ_c', 'Novara Healthcare', 'We understand how overwhelming mental health challenges can feel'],
                ['1HB5ZgR3T-k', 'videos/short-1HB5ZgR3T-k', 'Inside Novara',     'What do we do at Novara Healthcare?'],
            ] as [$yt, $thumb, $who, $quote]): ?>
            <li class="reveal">
                <div class="relative aspect-video overflow-hidden rounded-[1.5rem] bg-brand-950 shadow-soft">
                    <button type="button" data-yt="<?= e($yt) ?>" data-title="<?= e($who) ?>" class="group absolute inset-0 h-full w-full" aria-label="Play video: <?= e($who) ?>">
                        <img src="/assets/img/<?= $thumb ?>.jpg" alt="Video: <?= e($quote) ?>" width="800" height="450" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                        <span class="absolute bottom-3 right-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-brand-800 shadow-xl ring-4 ring-white/30 transition duration-300 group-hover:scale-110 group-hover:bg-teal-300" aria-hidden="true">
                            <svg class="ml-0.5 h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 001.5.86l11-6.86a1 1 0 000-1.72l-11-6.86A1 1 0 008 5.14z"/></svg>
                        </span>
                    </button>
                </div>
                <p class="mt-5 text-[11px] font-bold uppercase tracking-[0.2em] text-teal-600"><?= e($who) ?></p>
                <p class="mt-2 font-display text-xl leading-snug text-brand-950"><?= e($quote) ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
        <p class="reveal mt-8 text-xs leading-relaxed text-slate-500">Videos from Novara Healthcare’s YouTube channel. Individual experiences; results vary and TMS doesn’t work for everyone.</p>
        <a href="/reviews/" class="reveal mt-8 inline-flex items-center gap-2 font-bold text-brand-700 underline decoration-teal-300 decoration-2 underline-offset-8 hover:text-brand-900">Read all reviews &amp; patient stories</a>
    </div>
</section>

<!-- ===================== FAQ ===================== -->
<section id="faq" class="bg-white py-16 lg:py-24" aria-labelledby="faq-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('FAQ', 'Is MeRT / TMS right for you?'); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-32">
                    <h2 id="faq-title" class="reveal text-balance font-display text-[2.6rem] font-normal leading-[1.04] tracking-[-0.02em] text-brand-950 sm:text-6xl">
                        Questions, <em class="text-brand-600">answered.</em>
                    </h2>
                    <p class="reveal mt-6 max-w-md text-lg leading-relaxed text-slate-600">Certain conditions may affect eligibility, so it’s worth understanding whether MeRT or TMS is the right fit before you begin.</p>
                    <div class="reveal mt-10 flex items-center gap-5 rounded-[1.75rem] bg-teal-50 p-6 ring-1 ring-teal-200/60">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-teal-400 text-brand-950">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-brand-950">Still have questions?</p>
                            <p class="text-sm text-slate-600">Talk to a patient coordinator: <a href="tel:<?= e($site['phone_raw']) ?>" class="font-bold text-brand-700 underline underline-offset-4"><?= e($site['phone']) ?></a></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-b border-brand-900/10 lg:col-span-7">
                <?php foreach ($faqs as $i => [$q, $a]): ?>
                <details class="reveal group border-t border-brand-900/10" <?= $i === 0 ? 'open' : '' ?>>
                    <summary class="flex cursor-pointer list-none items-start gap-5 py-7">
                        <span class="mt-1.5 font-display text-sm italic text-teal-600"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                        <h3 class="flex-1 font-display text-xl font-normal leading-snug text-brand-950 transition group-hover:text-brand-600 sm:text-2xl"><?= e($q) ?></h3>
                        <span class="faq-icon mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition duration-300 group-open:bg-brand-700 group-open:text-white group-open:ring-brand-700" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </summary>
                    <p class="-mt-2 pb-8 pl-10 pr-4 leading-relaxed text-slate-600 sm:pr-16"><?= e($a) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ===================== Contact ===================== -->
<span id="consult" class="scroll-mt-24"></span>
<section id="contact" class="bg-sand-50 px-3 py-3 sm:px-5 sm:py-5" aria-labelledby="contact-title">
    <div class="relative isolate mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-brand-950 px-4 py-16 sm:px-6 lg:py-20">
        <div class="pointer-events-none absolute -left-32 bottom-0 -z-10 h-96 w-96 rounded-full bg-teal-500/15 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto grid max-w-7xl gap-14 lg:grid-cols-12 lg:gap-16">
            <div class="text-white lg:col-span-5">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Free consultation</p>
                <h2 id="contact-title" class="mt-5 font-display text-5xl font-normal leading-[1.02] tracking-[-0.02em] sm:text-6xl lg:text-7xl">Things can get <em class="text-teal-300">better.</em></h2>
                <p class="mt-6 max-w-md text-lg leading-relaxed text-brand-100/75">Get the information you need to decide whether MeRT or TMS may benefit you or your loved one. No pressure, no commitment.</p>
                <ul class="mt-6 space-y-2.5 text-sm font-semibold text-white/90">
                    <li class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-teal-300" aria-hidden="true"></span>Free 15-minute phone or clinic consultation</li>
                    <li class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-teal-300" aria-hidden="true"></span>Insurance &amp; CareCredit verified before you start</li>
                    <li class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-teal-300" aria-hidden="true"></span>Same-day or next-business-day callback</li>
                </ul>

                <dl class="mt-12 divide-y divide-white/10 border-y border-white/10">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-5">
                        <dt class="text-sm text-white/50">Call</dt>
                        <dd><a href="tel:<?= e($site['phone_raw']) ?>" class="font-display text-2xl hover:text-teal-300"><?= e($site['phone']) ?></a></dd>
                    </div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-5">
                        <dt class="text-sm text-white/50">Email</dt>
                        <dd><a href="mailto:<?= e($site['email']) ?>" class="break-all text-lg hover:text-teal-300"><?= e($site['email']) ?></a></dd>
                    </div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-5">
                        <dt class="text-sm text-white/50">Hours</dt>
                        <dd class="text-lg">Mon–Fri, 9:00am–5:00pm</dd>
                    </div>
                </dl>

                <div class="mt-8 grid gap-6 sm:grid-cols-2">
                    <address class="not-italic">
                        <p class="text-sm font-bold text-teal-300">Houston / Sugar Land, TX</p>
                        <p class="mt-1 text-white/75">5501 Cabrera Dr Suite 503<br>Sugar Land, TX 77479<br><a href="tel:+17138184809" class="font-semibold text-teal-300 hover:underline">(713) 818-4809</a></p>
                    </address>
                    <address class="not-italic">
                        <p class="text-sm font-bold text-teal-300">Washington DC Metro</p>
                        <p class="mt-1 text-white/75">2401 Brandermill Suite 330<br>Gambrills, MD 21054<br><a href="tel:+13014791341" class="font-semibold text-teal-300 hover:underline">(301) 479-1341</a></p>
                    </address>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-[2rem] bg-white p-6 shadow-2xl shadow-black/20 sm:p-10">
                    <h3 class="font-display text-2xl text-brand-950 sm:text-3xl">Request a Free Consultation</h3>
                    <p class="mt-2 text-slate-500">Tell us a little about what you’re looking for and a patient coordinator will be in touch.</p>

                    <div class="relative mt-6 min-h-[560px]">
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
    <a href="#contact" class="rounded-full bg-brand-700 py-3 text-center text-sm font-bold text-white">Free Consultation</a>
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

    // Header: glass over hero, solid once scrolled (or menu open)
    const header = document.getElementById('site-header');
    const onScroll = () => header.classList.toggle('is-solid', window.scrollY > 24 || !menu.classList.contains('hidden'));
    window.addEventListener('scroll', onScroll, { passive: true });
    btn.addEventListener('click', onScroll);
    onScroll();

    // Hero background video: only load on larger screens, never for reduced-motion or data-saver visitors
    const heroVideo = document.getElementById('hero-video');
    const heroToggle = document.getElementById('hero-video-toggle');
    if (heroVideo) {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const saveData = navigator.connection && navigator.connection.saveData;
        const wide = window.matchMedia('(min-width: 768px)').matches;
        if (!reduceMotion && !saveData && wide) {
            heroVideo.src = heroVideo.dataset.src;
            heroVideo.play().then(() => heroToggle.classList.replace('hidden', 'flex')).catch(() => {});
            const setIcon = paused => {
                heroToggle.querySelector('[data-icon="pause"]').classList.toggle('hidden', paused);
                heroToggle.querySelector('[data-icon="play"]').classList.toggle('hidden', !paused);
                heroToggle.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
            };
            heroToggle.addEventListener('click', () => {
                heroVideo.paused ? heroVideo.play() : heroVideo.pause();
                setIcon(heroVideo.paused);
            });
        }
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

    // No motion on phones or when the visitor asks for less motion
    const noMotion = () => window.matchMedia('(prefers-reduced-motion: reduce), (max-width: 767px)').matches;

    // Reviews slider (native scroll-snap + buttons, progress and gentle autoplay)
    const track = document.getElementById('rv-track');
    if (track) {
        const slides = [...track.children];
        const prev = document.getElementById('rv-prev');
        const next = document.getElementById('rv-next');
        const count = document.getElementById('rv-count');
        const bar = document.getElementById('rv-bar');
        const step = () => slides[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 20);
        const max = () => track.scrollWidth - track.clientWidth;
        const update = () => {
            const atEnd = track.scrollLeft >= max() - 4;
            const idx = atEnd ? slides.length - 1 : Math.round(track.scrollLeft / step());
            count.textContent = String(idx + 1).padStart(2, '0');
            bar.style.width = ((idx + 1) / slides.length * 100) + '%';
            prev.disabled = track.scrollLeft < 4;
            next.disabled = atEnd;
        };
        const go = dir => { track.scrollBy({ left: dir * step() }); setTimeout(update, 450); };
        prev.addEventListener('click', () => go(-1));
        next.addEventListener('click', () => go(1));
        track.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') { e.preventDefault(); next.click(); }
            if (e.key === 'ArrowLeft') { e.preventDefault(); prev.click(); }
        });
        track.addEventListener('scroll', update, { passive: true });
        // Keep the current review in place when the screen is resized or rotated
        let rvIdx = 0, rvT = null;
        track.addEventListener('scroll', () => { if (!rvT) rvIdx = track.scrollLeft >= max() - 4 ? slides.length - 1 : Math.round(track.scrollLeft / step()); }, { passive: true });
        window.addEventListener('resize', () => {
            clearTimeout(rvT);
            rvT = setTimeout(() => { track.scrollTo({ left: rvIdx === slides.length - 1 ? max() : Math.min(rvIdx * step(), max()), behavior: 'instant' }); rvT = null; update(); }, 150);
        });
        update();

        let timer = null;
        const play = () => {
            if (timer || noMotion()) return;
            timer = setInterval(() => { track.scrollLeft >= max() - 4 ? track.scrollTo({ left: 0 }) : track.scrollBy({ left: step() }); setTimeout(update, 450); }, 6000);
        };
        const stop = () => { clearInterval(timer); timer = null; };
        [track, prev, next].forEach(el => {
            el.addEventListener('pointerenter', stop);
            el.addEventListener('pointerleave', play);
            el.addEventListener('focusin', stop);
        });
        track.addEventListener('touchstart', stop, { passive: true });
        // Only auto-advance while the slider is on screen
        new IntersectionObserver(([en]) => en.isIntersecting ? play() : stop(), { threshold: 0.5 }).observe(track);
    }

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

    // Gentle parallax on a few large visuals
    const parallax = [...document.querySelectorAll('[data-parallax]')];
    if (parallax.length && !noMotion()) {
        let ticking = false;
        const move = () => {
            if (noMotion()) { parallax.forEach(el => { el.style.translate = ''; }); ticking = false; return; }
            const vh = window.innerHeight;
            parallax.forEach(el => {
                const r = el.getBoundingClientRect();
                if (r.bottom < 0 || r.top > vh || !el.classList.contains('is-visible')) return;
                const offset = (r.top + r.height / 2 - vh / 2) * parseFloat(el.dataset.parallax);
                el.style.translate = '0 ' + (-offset).toFixed(1) + 'px';
            });
            ticking = false;
        };
        window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(move); } }, { passive: true });
    }
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
