<?php
/**
 * Novara Healthcare — FAQ (built to /faq/ by build.php)
 * Same design system as the homepage: Tailwind (CDN), Fraunces + Manrope, brand / teal / sand palette.
 * MeRT answers from novarahc.com/faq/; TMS answers from the TMS therapy page.
 */

$site = [
    'name'      => 'Novara Healthcare',
    'url'       => 'https://novarahc.com/',
    'phone'     => '(713) 818-4809',
    'phone_raw' => '+17138184809',
    'email'     => 'info@novarahealthtx.com',
    'logo'      => 'https://novarahc.com/assets/img/novara-logo.png',
    'favicon'   => 'https://novarahc.com/assets/img/favicon-192.png',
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
    'url'   => $site['url'] . 'faq/',
    'title' => 'MeRT & TMS FAQ: Sessions, Safety & Cost | Novara Healthcare',
    'desc'  => 'Answers to common questions about MeRT and TMS at Novara Healthcare: how sessions work, side effects, results, sleep tips, safety, insurance and payment.',
    'image' => $site['url'] . 'assets/img/apollo/apollo-clinician-consult.jpg',
];

/* ---------- FAQ content ----------
   MeRT answers: novarahc.com/faq/ (wording kept, typos fixed). TMS answers: the TMS therapy page.
   [question, answer, optional bullet list] */
$groups = [
    'mert' => ['About MeRT', 'What it is and how it works', [
        ['What is MeRT treatment and how does it work?', 'MeRT stands for Magnetic e-Resonance Therapy. MeRT treatment combines technologies of repetitive transcranial magnetic stimulation (rTMS, an FDA-cleared therapy), Quantitative Electroencephalogram (qEEG), and Electrocardiogram (ECG/EKG) to deliver treatments tailored for each individual’s unique brain pattern. The treatment protocol is aimed at restoring the brain to its optimal state, which can lead to significant clinical improvements.'],
        ['How is MeRT treatment different from rTMS?', 'Unlike standard rTMS therapy, which delivers stimulation to one location at a fixed frequency for all patients, MeRT treatment individualizes the treatment frequency and location based on each client’s Quantitative EEG and ECG. This results in a “custom-fit” MeRT treatment protocol as opposed to the “one-size-fits-all” approach of rTMS.'],
        ['What takes place during a typical MeRT treatment session?', 'Cortical MeRT treatment delivers magnetic pulses to specifically targeted areas of the brain via a coil that sits on the head at a particular location. The session lasts approximately thirty minutes.'],
        ['What benefits may result from MeRT treatment?', 'Results are individual in nature, depending on the initial presenting symptoms and the patient’s current status of functioning. As with any treatment intervention, it isn’t 100% effective for all patients. Some patients will not respond to treatment. Some may show improvement well after completing 6 weeks of therapy. Common benefits of functional recovery include:', ['Increased sleep quality / duration', 'Increased motivation', 'Increased attention span', 'Increased concentration and focus', 'Increased sociability', 'Increased emotional stability', 'Increased ability to adapt to change', 'Improvement in clarity of thought', 'Improvement in mood', 'Improved self-confidence and self-esteem', 'Reduction of anxiety']],
        ['What are the side effects of the treatment?', 'From our current data, side effects are few and generally mild. The most commonly reported side effect is a mild tension headache at the site of stimulation, which can last 1–2 hours and responds well to over-the-counter analgesics. Other possible side effects are hyperactivity, increased agitation, euphoria, or very rarely a seizure (1:100,000).'],
    ]],
    'tms' => ['TMS therapy', 'FDA-cleared treatment for depression', [
        ['Is TMS FDA-cleared?', 'Yes. TMS is FDA-cleared to treat major depressive disorder in adults who have not improved enough with antidepressant medication. Other uses, including MeRT for autism, PTSD or TBI, are not FDA-cleared indications.'],
        ['How does TMS work?', 'TMS delivers focused magnetic pulses to areas of the brain linked to mood regulation, such as the prefrontal cortex. The pulses stimulate neural activity and encourage brain cells to communicate and form new connections, a process called neuroplasticity.'],
        ['Does TMS hurt?', 'You stay awake and seated. Most people feel a gentle tapping on the scalp. The most commonly reported side effect is a mild headache at the treatment site that usually passes within a few hours. Serious side effects such as seizures are very rare.'],
        ['How long does TMS treatment take?', 'Each session lasts about 20–40 minutes. Patients typically come in five days a week for several weeks. Your clinician confirms the exact schedule.'],
        ['Is TMS right for me?', 'That’s decided by our clinical team after an assessment. TMS isn’t suitable for everyone, for example people with certain implants or metal in or near the head. A free consultation is the first step to finding out.'],
    ]],
    'results' => ['Treatment & results', 'Timing, duration and consistency', [
        ['How soon after I start MeRT treatment should I expect to see a response?', 'Every individual’s response to treatment is different. However, some response is typically observed during the assessment week.'],
        ['For how long should I receive MeRT treatment to achieve the best results?', 'Overall duration of treatment is based on an individual’s response rate. Length of treatment will be decided by the clinician and patient after reviewing clinical and EEG changes. It is commonly recommended to do at least 6 weeks (27 daily MeRT treatment sessions) of therapy.'],
        ['How long will the effects of MeRT treatment last?', 'Results vary per individual. In general, the longer the length of treatment, the longer the changes remain, especially if receiving treatment for greater than one month. If a reduction in positive gains is noted after leaving Novara Healthcare, clients may return for additional treatment.'],
        ['Will missing one MeRT treatment affect my results?', 'Consistency of treatment is important, especially during the first assessment week of treatment. However, outside of the assessment period, missing one day of treatment should not affect overall results.'],
        ['Why do I have to keep my eyes closed during MeRT treatment stimulation?', 'The treatment is most effective when the individual’s brain is in a calm, awake state, without receiving and processing too much information. Therefore, the treatment should be administered with the client sitting awake in a chair with their eyes closed (reduced visual information) during the MeRT treatment stimulation (5-second periods).'],
        ['Does my child still get the benefits of MeRT treatment if they do not close their eyes?', 'Yes, the treatment will still be effective with eyes open, but to maximize the effects we recommend that patients close their eyes during the MeRT treatment stimulation (5-second periods).'],
    ]],
    'prep' => ['Before & during treatment', 'Medications, devices and routines', [
        ['Should I be concerned about medications I am taking?', 'During your intake appointment, disclose all medications you are currently taking. Your clinician will address any and all questions regarding medications.'],
        ['Should I continue other medical or therapeutic treatments and activities while receiving MeRT treatment?', 'We do not advise making any changes to your normal routine without first seeking the guidance and direction of your primary medical provider.'],
        ['Should I be concerned if I have a pacemaker?', 'Notify the clinician during your intake session if you have a pacemaker or other internal electric device.'],
        ['Can I wear eyeglasses, earrings, jewelry, or hearing aids during MeRT treatment?', 'It is not necessary to remove eyeglasses, earrings, or jewelry, but it is recommended. It is recommended to remove hearing aids during treatment.'],
        ['Why is it important to eat after a MeRT treatment session?', 'You should eat a snack soon after a MeRT session in order to replenish your body’s glucose stores that may be decreased during the treatment session. This is especially important if you feel light-headed or tired after treatment.'],
        ['Will MeRT treatment affect my appetite?', 'A change in appetite might be noticed as a by-product of decreased anxiety or increased energy level and motivation.'],
    ]],
    'sleep' => ['Sleep & morning light', 'Habits that support your results', [
        ['How does morning light help me?', 'Exposure to morning sunlight (blue light) regulates your circadian rhythm to keep you alert and awake during the day and help you sleep well at night. Blue light exposure from electronic gadgets and screens after sunset is counterproductive to obtaining quality sleep. It is highly recommended to limit the use of electronic devices 1–2 hours prior to bedtime or use the blue light filter on electronic devices (on Apple devices it is called “Night Shift”).'],
        ['Why is sleep important, especially between 10pm and 2am?', 'People are in their deepest sleep in the earlier parts of the night. Deep sleep allows your body to regenerate and allows the brain to rest and recharge. If your brain does not get enough rest, it will not function optimally. Maintaining healthy sleep habits plays an important role in obtaining the best results from MeRT treatment.'],
        ['If I already sleep well, do I still need the morning light?', 'Yes. Although you may be sleeping through the night, your sleep may not necessarily be deep or restful. Morning light will help regulate your sleep-wake cycle and improve the quality of your sleep.'],
        ['Do I still get the benefits of morning light if it is overcast?', 'Yes, the blue light penetrates through the clouds.'],
        ['Do I get the benefit of blue light if I drive with the window down?', 'Driving in your car with the windows down might provide some benefit, but we recommend 45 minutes to 1 hour of exposure to blue light between 7am and 11am outside, with no glasses or contacts covering your eyes.'],
        ['Will MeRT treatment be less effective if I do not get morning light?', 'Treatment is most effective when you have sufficient, good-quality sleep. If your lack of blue light exposure in the morning results in poor-quality sleep, then you may not respond to treatment as well as someone with good-quality sleep. As such, we advise regular morning exposure to blue light.'],
    ]],
    'safety' => ['Safety & eligibility', 'Who can be treated', [
        ['What ages do you accept for treatment?', 'We treat children 3 years and up.'],
        ['Do you treat children for any conditions other than ADHD and/or Autism Spectrum Disorder?', 'No, we currently only treat children for ADHD and/or Autism.'],
        ['If I’m pregnant, can I bring my child in for MeRT therapy?', 'No. If you are pregnant, you should arrange for another trusted family member to bring the child in for therapy sessions.'],
        ['What are the absolute contraindications?', 'Absolute contraindications for cortical MeRT treatment:', ['Pacemaker', 'Defibrillator', 'Vagal nerve stimulator', 'VP shunt / magnetic intracranial shunts', 'Deep brain stimulator', 'Epidural cortical stimulator', 'Steel shunts/stents', 'Cranial metal fragments (i.e. shrapnel, excluding titanium)', 'Cochlear implant', 'Aneurysm clips, coils, pipelines flow diversion', 'Pregnant or breastfeeding', 'Primary brain cancer / metastatic lesions in brain (unless palliative care)', 'Magnetic dental implants', 'Implanted cardioverter defibrillators (ICD)', 'Ocular implants', 'Suicide attempts']],
        ['What are the relative contraindications?', 'Relative contraindications require closer protocol attention and may or may not disqualify someone from receiving cortical MeRT treatment, depending on the doctor’s discretion and the person’s individual condition. These include:', ['History of seizure or seizure disorder', 'Titanium shunts/stents', 'Spinal cord stimulator', 'Hearing aids', 'Ferrous cortical implants', 'Magnetic ink tattoo', 'Bipolar disorder type I/II', 'Baha implant', 'Suicidal ideation']],
    ]],
    'cost' => ['Cost & insurance', 'Coverage and payment', [
        ['Which insurance plans do you accept?', 'Plans we currently accept by location:', ['Texas (Sugar Land): Aetna, Blue Cross Blue Shield of Texas, Cigna, Medicare, TRICARE / TriWest / VACCN', 'Maryland (Gambrills): Humana, Aetna, Medicare, TRICARE / TriEast / VACCN, Humana Military', 'We also accept HSA, CareCredit, and credit and debit cards']],
        ['Does insurance cover MeRT and TMS?', 'Coverage depends on your plan, your condition and the treatment. Our team will verify your benefits before you start, so you know what to expect.'],
        ['What payment forms do you accept?', 'Health Savings Accounts (HSA), CareCredit, credit cards, and debit cards.'],
        ['Is the first consultation free?', 'Yes. Your first consultation is free and there’s no obligation. It’s a chance to ask questions and find out whether MeRT or TMS may be a fit.'],
    ]],
];
$total = array_sum(array_map(fn($g) => count($g[2]), $groups));

/* ---------- Structured data ---------- */
$allFaqs = array_merge(...array_map(fn($g) => $g[2], array_values($groups)));
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'FAQPage',
            '@id'         => $page['url'] . '#webpage',
            'url'         => $page['url'],
            'name'        => $page['title'],
            'description' => $page['desc'],
            'isPartOf'    => ['@id' => $site['url'] . '#website'],
            'mainEntity'  => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1] . (isset($f[2]) ? ' ' . implode('; ', $f[2]) . '.' : '')]], $allFaqs),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'FAQ', 'item' => $page['url']],
            ],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en-US" class="scroll-smooth scroll-pt-28">
<head>
    <meta charset="UTF-8">
    <!-- Cookie consent: must load before any analytics or ad tags -->
    <script src="/assets/js/consent.js" data-privacy-url="/privacy/#cookies"></script>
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
        .topic-link.is-active { background: #061a35; color: #fff; }
        .topic-link.is-active span { color: rgba(255,255,255,.6); }
        mark { background: #cff5ee; color: inherit; border-radius: 3px; padding: 0 2px; }
    </style>

    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="bg-sand-50 font-sans text-slate-700 antialiased selection:bg-teal-200 selection:text-brand-900">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand-800 focus:shadow">Skip to content</a>

<!-- ===================== Header ===================== -->
<?php $chev = '<svg class="h-3.5 w-3.5 opacity-70 transition group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>'; $navLive = fn($h) => (bool) preg_match('#^(/|/about/|/tms-quiz/|/referral/|/blog/|/healthcare-services/|/healthcare-services/depression-therapy/|/healthcare-services/postpartum-depression-treatment/|/healthcare-services/ptsd-treatment-with-mert/|/healthcare-services/autism-therapy/|/healthcare-services/adhd-treatment/|/healthcare-services/anxiety-treatment/|/healthcare-services/ocd-treatment/|/healthcare-services/traumatic-brain-injury-treatment/|/healthcare-services/sleep-disorders-treatment/|/healthcare-services/memory-cognitive-decline-treatment/|/healthcare-services/tms-therapy/|/healthcare-services/magnetic-eresonance-therapy/|/aba-and-mert-for-autism/|/healthcare-services/mert-plus-therapies/|/research/|/video-resources/|/reviews/|/faq/|/events-specials/|/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/|/contact/(\#.*)?|tel:.*|https://novarahealthcare\.clientsecure\.me/|https://mymert\.health/|https://www\.carecredit\.com/go/(527JCK|586HNV)/)$#', (string) $h); ?>
<header id="site-header" class="is-solid fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <nav class="nav-shell mx-auto flex max-w-[88rem] items-center justify-between gap-3 rounded-full py-2 pl-5 pr-2 sm:pl-6" aria-label="Main navigation">
        <a href="/" class="flex shrink-0 items-center" aria-label="Novara Healthcare home">
            <img src="<?= e($site['logo']) ?>" alt="Novara Healthcare logo" width="300" height="233" class="nav-logo h-11 w-auto sm:h-12">
        </a>

        <ul class="hidden items-center text-[14px] font-semibold xl:flex">
            <?php foreach ($nav as $n => [$label, $href, $items]): $alignRight = $n >= count($nav) - 2; ?>
            <?php if (!$items): ?>
            <li><a href="<?= e($href) ?>" class="nav-link flex items-center whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Resources' ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php continue; endif; ?>
<li class="group relative">
                <?php if ($href && $navLive($href)): ?>
                <a href="<?= e($href) ?>" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Resources' ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $chev ?></a>
                <?php else: ?>
                <button type="button" class="nav-link flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2.5 2xl:px-3.5"<?= $label === 'Resources' ? ' aria-current="page"' : '' ?> aria-haspopup="true"><?= e($label) ?><?= $chev ?></button>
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
<section class="relative isolate overflow-hidden bg-sand-50 pb-14 pt-36 sm:pt-44 lg:pb-20" aria-labelledby="faq-title">
    <div class="pointer-events-none absolute -right-40 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-40 top-64 -z-10 h-[420px] w-[420px] rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid items-end gap-10 lg:grid-cols-12">
            <h1 id="faq-title" class="lg:col-span-7">
                <span class="hero-in flex items-center gap-4 text-xs font-bold uppercase tracking-[0.28em] text-teal-600 sm:text-sm">
                    <span class="h-px w-10 bg-teal-500" aria-hidden="true"></span>
                    Frequently asked questions
                </span>
                <span class="hero-in mt-7 block text-balance font-display text-[3rem] font-normal leading-[1] tracking-[-0.03em] text-brand-950 [animation-delay:.1s] sm:text-7xl lg:text-[5.5rem]">
                    Questions? <em class="text-teal-600">We’ve got answers.</em>
                </span>
            </h1>
            <p class="hero-in text-lg leading-relaxed text-slate-600 [animation-delay:.2s] lg:col-span-5 lg:pb-3">Everything you need to know about MeRT and TMS at Novara Healthcare: how sessions work, what to expect, how to get the most from treatment, and how to pay for it.</p>
        </div>

        <!-- Search -->
        <label class="hero-in relative mt-12 block [animation-delay:.3s]">
            <span class="sr-only">Search the FAQ</span>
            <svg class="pointer-events-none absolute left-6 top-1/2 h-6 w-6 -translate-y-1/2 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input id="faq-search" type="search" placeholder="Search <?= $total ?> questions, e.g. “side effects”, “sleep”, “insurance”" class="w-full rounded-full border-0 bg-white py-5 pl-16 pr-6 text-lg text-brand-950 shadow-soft ring-1 ring-brand-900/5 placeholder:text-slate-400 focus:ring-2 focus:ring-teal-500">
        </label>
        <p id="faq-count" class="mt-4 hidden pl-6 text-sm font-semibold text-slate-500" aria-live="polite"></p>
    </div>
</section>

<!-- ===================== Questions ===================== -->
<section class="bg-white py-16 lg:py-24" aria-label="Questions by topic">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12">
        <!-- Topic nav -->
        <nav class="lg:col-span-3" aria-label="FAQ topics">
            <div class="lg:sticky lg:top-32">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">Topics</p>
                <ul class="mt-4 flex gap-2 overflow-x-auto pb-2 [scrollbar-width:none] lg:flex-col lg:gap-1 lg:overflow-visible">
                    <?php foreach ($groups as $key => [$name, , $qs]): ?>
                    <li class="shrink-0"><a href="#<?= e($key) ?>" data-topic-link="<?= e($key) ?>" class="topic-link flex items-center justify-between gap-3 rounded-full px-4 py-2 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:bg-brand-50 lg:rounded-xl lg:ring-0"><?= e($name) ?> <span class="text-xs font-semibold text-slate-400"><?= count($qs) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-8 hidden rounded-[1.5rem] bg-brand-950 p-6 text-white lg:block">
                    <p class="font-display text-xl">Still have questions?</p>
                    <p class="mt-2 text-sm leading-relaxed text-white/65">Our New Patient Coordinator is here Mon–Fri, 9–5.</p>
                    <a href="tel:<?= e($site['phone_raw']) ?>" class="mt-4 block font-display text-2xl text-teal-300 hover:text-white"><?= e($site['phone']) ?></a>
                    <a href="/contact/#consult" class="mt-4 inline-flex rounded-full bg-white px-4 py-2 text-sm font-bold text-brand-950 transition hover:bg-teal-100">Send a message</a>
                </div>
            </div>
        </nav>

        <div class="lg:col-span-9">
            <?php foreach ($groups as $key => [$name, $sub, $qs]): ?>
            <div id="<?= e($key) ?>" class="faq-group scroll-mt-28 pb-14 last:pb-0">
                <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-brand-900/10 pb-4">
                    <h2 class="font-display text-3xl text-brand-950 sm:text-4xl"><?= e($name) ?></h2>
                    <p class="text-sm text-slate-500"><?= e($sub) ?></p>
                </div>
                <div class="divide-y divide-brand-900/10">
                    <?php foreach ($qs as $f): ?>
                    <details class="faq-item group py-1" data-text="<?= e(strtolower($f[0] . ' ' . $f[1] . ' ' . implode(' ', $f[2] ?? []))) ?>">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-semibold text-brand-950 transition hover:text-teal-700">
                            <?= e($f[0]) ?>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full ring-1 ring-brand-900/15 transition group-open:rotate-45 group-open:bg-brand-700 group-open:text-white" aria-hidden="true">+</span>
                        </summary>
                        <div class="max-w-3xl pb-6 leading-relaxed text-slate-600">
                            <p><?= e($f[1]) ?></p>
                            <?php if (!empty($f[2])): ?>
                            <ul class="mt-4 grid gap-x-6 gap-y-2 sm:grid-cols-2">
                                <?php foreach ($f[2] as $li): ?><li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-teal-500" aria-hidden="true"></span><?= e($li) ?></li><?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </details>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <p id="faq-empty" class="hidden rounded-[1.75rem] bg-sand-50 p-8 text-center text-slate-500">No questions match your search. Try another word, or call us at <a href="tel:<?= e($site['phone_raw']) ?>" class="font-bold text-brand-700 underline underline-offset-4"><?= e($site['phone']) ?></a>.</p>
            <p class="mt-10 rounded-[1.5rem] bg-sand-50 p-5 text-sm leading-relaxed text-slate-600">If you or someone you know is in crisis, call or text <a href="tel:988" class="font-bold text-brand-700 underline underline-offset-2">988</a> to reach the Suicide &amp; Crisis Lifeline, available 24/7. MeRT and TMS are not emergency treatments.</p>
        </div>
    </div>
</section>

<!-- ===================== Learn more ===================== -->
<section class="bg-sand-50 py-20 lg:py-24" aria-labelledby="more-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Keep learning'); ?>
        <h2 id="more-title" class="reveal mt-10 max-w-2xl text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">Go a little <em class="text-teal-600">deeper.</em></h2>
        <ul class="mt-12 grid gap-4 md:grid-cols-3" data-stagger>
            <?php foreach ([
                ['How MeRT works', 'The qEEG brain map, your personalized protocol and what a session feels like.', '/healthcare-services/magnetic-eresonance-therapy/', 'MeRT therapy'],
                ['The research', 'Studies, reviews and articles behind MeRT and TMS, with links to every source.', '/research/', 'Research library'],
                ['Real stories', 'Patients and families share their experiences on video.', '/video-resources/', 'Video resources'],
            ] as [$t, $d, $h, $tag]): ?>
            <li class="reveal">
                <a href="<?= e($h) ?>" class="group flex h-full flex-col rounded-[1.75rem] bg-white p-7 ring-1 ring-brand-900/5 transition hover:-translate-y-1 hover:shadow-soft">
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-600"><?= e($tag) ?></span>
                    <span class="mt-4 font-display text-2xl text-brand-950"><?= e($t) ?></span>
                    <span class="mt-3 text-sm leading-relaxed text-slate-600"><?= e($d) ?></span>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-bold text-brand-700 group-hover:text-teal-600">Explore <?= $arrow ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php $quizCta = ['bg' => 'bg-white']; include __DIR__ . '/partials/quiz-cta.php'; ?>

<!-- ===================== CTA ===================== -->
<section class="bg-white px-3 pb-3 sm:px-5 sm:pb-5" aria-labelledby="cta-title">
    <div class="relative isolate mx-auto grid max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-brand-950 text-white lg:grid-cols-12">
        <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-0 left-1/3 -z-10 h-64 w-64 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></div>

        <!-- Copy -->
        <div class="px-6 py-14 sm:px-10 lg:col-span-7 lg:py-16 lg:pl-[max(2.5rem,calc((100vw-80rem)/2+1.5rem))]">
            <p class="reveal flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-300 opacity-60"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-teal-300"></span></span>
                Free consultation
            </p>
            <h2 id="cta-title" class="reveal mt-5 max-w-xl text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] sm:text-5xl">Schedule an appointment with <em class="text-teal-300">Novara.</em></h2>
            <p class="reveal mt-5 max-w-lg text-lg leading-relaxed text-brand-100/75">Partner with a team dedicated to renewing minds, reshaping lives, and restoring hope. Book a free consultation to see if MeRT or TMS could be part of your healing journey.</p>

            <div class="reveal mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="/contact/#consult" class="group inline-flex items-center justify-center gap-3 rounded-full bg-white py-2 pl-6 pr-2 font-bold text-brand-950 transition hover:bg-teal-100">
                    Schedule a consultation now
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-700 text-white transition group-hover:translate-x-0.5 group-hover:bg-teal-500"><?= $arrow ?></span>
                </a>
                <a href="tel:<?= e($site['phone_raw']) ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 px-6 py-3.5 font-semibold ring-1 ring-white/25 backdrop-blur transition hover:bg-white/20">
                    <svg class="h-4 w-4 text-teal-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    <?= e($site['phone']) ?>
                </a>
            </div>

            <dl class="reveal mt-10 grid max-w-xl grid-cols-3 gap-4 border-t border-white/10 pt-6 text-sm">
                <div><dt class="text-white/45">Hours</dt><dd class="mt-1 font-semibold">Mon–Fri, 9–5</dd></div>
                <div><dt class="text-white/45">Texas</dt><dd class="mt-1 font-semibold">Sugar Land</dd></div>
                <div><dt class="text-white/45">Maryland</dt><dd class="mt-1 font-semibold">Gambrills</dd></div>
            </dl>
            <p class="mt-6 text-xs text-white/40">In crisis? Call or text <a href="tel:988" class="font-bold text-white/75 underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline, 24/7).</p>
        </div>

        <!-- Photo, fading into the navy -->
        <div class="relative hidden lg:col-span-5 lg:block">
            <img src="/assets/img/apollo/apollo-clinician-consult-800.jpg" srcset="/assets/img/apollo/apollo-clinician-consult-800.jpg 800w, /assets/img/apollo/apollo-clinician-consult.jpg 1600w" sizes="40vw"
                 alt="Clinician talking with a patient seated in the Apollo TMS chair" width="1600" height="1067" loading="lazy" decoding="async"
                 class="absolute inset-0 h-full w-full object-cover object-[30%_center]">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/30 to-transparent" aria-hidden="true"></div>
            <div class="absolute bottom-8 right-8 flex items-center gap-3 rounded-full bg-white/90 py-2 pl-2 pr-4 text-sm font-semibold text-brand-950 shadow-lg backdrop-blur">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-300"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></span>
                No pressure, no commitment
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
                    <p>5501 Cabrera Dr Suite 503<br>Sugar Land, TX 77479</p>
                    <p>2401 Brandermill Suite 330<br>Gambrills, MD 21054</p>
                    <p><a href="tel:<?= e($site['phone_raw']) ?>" class="font-bold hover:text-teal-600"><?= e($site['phone']) ?></a></p>
                </address>
                <span class="mt-6 inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10">Apply for CareCredit</span>
            </div>
        </div>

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
    // FAQ: search, open from hash, highlight current topic
    (() => {
        const items = [...document.querySelectorAll('.faq-item')];
        const groups = [...document.querySelectorAll('.faq-group')];
        const input = document.getElementById('faq-search');
        const count = document.getElementById('faq-count');
        const empty = document.getElementById('faq-empty');
        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();
            let n = 0;
            items.forEach(d => { const hit = !q || d.dataset.text.includes(q); d.hidden = !hit; if (hit) n++; d.open = !!q && hit && n <= 3; });
            groups.forEach(g => g.hidden = !g.querySelector('.faq-item:not([hidden])'));
            count.classList.toggle('hidden', !q);
            count.textContent = n + (n === 1 ? ' question matches' : ' questions match') + ' “' + input.value.trim() + '”';
            empty.classList.toggle('hidden', n > 0);
        });
        const links = document.querySelectorAll('[data-topic-link]');
        const spy = new IntersectionObserver(es => es.forEach(en => {
            if (en.isIntersecting) links.forEach(l => l.classList.toggle('is-active', l.dataset.topicLink === en.target.id));
        }), { rootMargin: '-30% 0px -60% 0px' });
        groups.forEach(g => spy.observe(g));
    })();
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
</body>
</html>
