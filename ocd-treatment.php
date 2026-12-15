<?php
/**
 * Novara Healthcare — OCD condition page (built to /healthcare-services/ocd-treatment/ by build.php).
 * Rendered by partials/condition.php. OCD is listed as treated on both novarahc.com location pages.
 * Studies verified on PubMed, quoted from abstract conclusions. Images: assets/img/ocd/SOURCES.md.
 * FDA note: specific TMS devices/protocols are FDA-cleared as an adjunct for adult OCD; MeRT's personalized protocol is off-label.
 */
$c = [
    'path'  => 'healthcare-services/ocd-treatment/',
    'title' => 'OCD Treatment with TMS & MeRT | Houston TX & Gambrills MD',
    'desc'  => 'FDA-cleared TMS and qEEG-guided MeRT for obsessive-compulsive disorder in Sugar Land (Houston), TX & Gambrills, MD alongside ERP therapy. Free consult.',
    'keywords' => 'OCD psychiatry Houston TX, OCD medication management Sugar Land, OCD & depression treatment Gambrills MD, TRICARE OCD & PTSD mental health, TMS for OCD Houston & Gambrills',
    'local_strip' => ['OCD Treatment', '/locations/houston-sugar-land-tx/ocd-tms-treatment/', '/locations/washington-dc-metro/ocd-tms-treatment/', '/ocd-treatment-near-me/', 'Is TMS Covered by Insurance?', '/tms-covered-by-insurance/'],
    'aeo' => [
        'bg'       => 'bg-sand-50',
        'label'    => 'Quick Answer · OCD Care',
        'right'    => 'Adults · Sugar Land, TX & Gambrills, MD',
        'question' => 'Can TMS or MeRT help obsessive-compulsive disorder (OCD)?',
        'answer'   => 'Yes. Specific <strong class="font-semibold text-brand-950">TMS</strong> protocols are FDA-cleared as an add-on treatment for adult OCD, while <strong class="font-semibold text-brand-950">MeRT</strong> offers an off-label, qEEG-guided option. Both deliver painless magnetic pulses to calm over-active frontal circuits and complement ERP therapy and prescribed medication.',
        'facts'    => [
            ['FDA Status', 'Specific TMS cleared as adjunct for adult OCD'],
            ['Sessions', 'Outpatient, 5 days/week, no anesthesia'],
            ['Complements Care', 'Works alongside ERP therapy & medications'],
            ['Insurance', 'Aetna, BCBS TX, Cigna, Humana, Medicare, TRICARE'],
        ],
        'cta'      => ['Book Your Free OCD Consultation', '#consult'],
        'cta2'     => ['Take 2-Min Screening Quiz', '/tms-quiz/'],
    ],
    'crumb' => 'OCD',
    'condition' => 'Obsessive-compulsive disorder',
    'alternate' => ['OCD'],
    'treatments' => [
        ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)', 'url' => 'https://novarahc.com/healthcare-services/tms-therapy/'],
        ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)', 'url' => 'https://novarahc.com/healthcare-services/magnetic-eresonance-therapy/'],
    ],
    'hero'  => ['/assets/img/ocd/ocd-window-night.jpg', 641, 'object-center', 40],
    'eyebrow' => 'Obsessive-compulsive disorder',
    'h1'    => 'OCD treatment in Sugar Land, TX &amp; <em class="text-teal-200">Gambrills, MD</em>',
    'lead'  => 'When intrusive thoughts and rituals take over your day, non-invasive brain stimulation offers a new path, especially when therapy and medication haven’t been enough.',
    'trust' => '25 randomized trials, 860 participants: TMS “moderately effective” for OCD (2023) ↓',
    'facts' => [
        ['Non-invasive', 'no surgery, no sedation'],
        ['FDA-cleared', 'TMS is cleared as an add-on for adult OCD'],
        ['EEG-guided', 'MeRT personalized to your brain map'],
        ['Complements care', 'works alongside ERP and medication'],
    ],
    'symptoms' => ['Intrusive, unwanted thoughts', 'Fear of contamination', 'Need for order or symmetry', 'Repeated checking', 'Excessive washing or cleaning', 'Counting or repeating', 'Seeking reassurance', 'Avoiding triggers'],
    'und' => [
        'label' => 'Understanding OCD', 'right' => 'More than being “neat”',
        'img' => ['/assets/img/ocd/ocd-alone-table.jpg', 'A woman sitting alone at a table in a dim room with her head in her hand', 640],
        'caption' => '',
        'title' => 'Caught in a <em class="text-brand-600">loop.</em>',
        'body' => [
            'OCD is a mental health condition in which unwanted, distressing thoughts (obsessions) drive repetitive behaviors or mental acts (compulsions). The relief rituals bring is brief, and the cycle starts again.',
            'It can consume hours a day and affect work, school and relationships. It is not a personality quirk, and it is treatable.',
        ],
        'signsLabel' => 'Common signs',
    ],
    'more' => [
        'label' => 'OCD and the brain',
        'title' => 'When standard treatment isn’t enough.',
        'body'  => 'OCD is linked to over-activity in brain circuits connecting the frontal cortex and deeper structures. Many people improve with therapy and medication, but some keep struggling. That’s where brain stimulation has been studied most, and OCD often occurs alongside anxiety and depression.',
        'links' => [['Anxiety', '/healthcare-services/anxiety-treatment/'], ['Depression', '/healthcare-services/depression-therapy/'], ['Autism', '/healthcare-services/autism-therapy/'], ['TMS therapy', '/healthcare-services/tms-therapy/']],
        'note'  => ['Keep up your therapy and medication.', 'Exposure and response prevention (ERP) therapy and medication are first-line OCD treatments. Never stop or change medication without your prescribing provider.'],
        'img'   => ['/assets/img/ocd/ocd-thoughtful.jpg', 'A thoughtful woman looking out of a window', 640],
    ],
    'how' => [
        'right' => 'Calming over-active circuits',
        'title' => 'Quieting the <em class="text-teal-300">loop.</em>',
        'body'  => [
            'Brain stimulation for OCD aims to calm over-active circuits involved in obsessive thinking and compulsive urges. MeRT starts with a qEEG brain map, then uses gentle, precisely tuned magnetic pulses personalized to your brainwaves.',
            'You stay awake and seated during sessions, with no downtime, so you can go straight back to work or your routine.',
        ],
        'sessions' => 'Relaxed sessions, typically five days a week over several weeks, with a follow-up qEEG to track progress.',
        'footnote' => 'Specific TMS protocols are FDA-cleared as an add-on treatment for OCD in adults. MeRT’s personalized protocol is used off-label, and results vary.',
    ],
    'care' => [
        'right' => 'Not instead of, alongside',
        'title' => 'Stronger <em class="text-brand-600">together.</em>',
        'body'  => 'Brain stimulation works best as part of a complete OCD plan. MeRT and TMS are designed to complement the care you already have.',
        'img'   => ['/assets/img/ocd/ocd-man-thinking.jpg', 'A young man deep in thought at his laptop, hand over his mouth', 640],
        'items' => [
            ['ERP therapy', 'Exposure and response prevention remains the gold-standard therapy for OCD. Keep working with your therapist.'],
            ['Your prescriber', 'Medication can be very effective for OCD. Any change is your prescriber’s call, made with you.'],
            ['Treating what travels with OCD', 'Research shows TMS can also ease the anxiety and depression that often come with OCD.'],
            ['Support at home', 'Family understanding, and not joining in rituals or reassurance, helps recovery stick.'],
        ],
    ],
    'research' => [
        'body' => 'Meta-analyses of randomized, sham-controlled trials consistently find TMS more effective than sham for reducing OCD symptoms, including in treatment-resistant OCD. Researchers note that effect sizes vary and the best protocols are still being refined.',
        'stat' => ['860', 'participants across 25 randomized controlled trials in a 2023 meta-analysis: TMS was “moderately effective for reducing OCD symptom severity”.'],
    ],
    'studies' => [
        ['2023', 'Biological Psychiatry: CNNI · 25 RCTs, 860 participants', 'A meta-analysis of transcranial magnetic stimulation in obsessive-compulsive disorder', 'rTMS is moderately effective for reducing OCD symptom severity. It holds potential to serve as a therapeutic intervention, particularly for patients with OCD who have failed standard treatments and those with comorbid depression.', 'https://pubmed.ncbi.nlm.nih.gov/37343662/'],
        ['2019', 'American Journal of Psychiatry · Multicenter double-blind RCT', 'Efficacy and safety of deep TMS for obsessive-compulsive disorder', 'High-frequency dTMS over the medial prefrontal cortex and anterior cingulate cortex significantly improved OCD symptoms and may be considered as a potential intervention for patients who do not respond adequately to pharmacological and psychological interventions.', 'https://pubmed.ncbi.nlm.nih.gov/31109199/'],
        ['2024', 'Journal of Psychiatric Research · 4 RCTs, 252 patients', 'Deep TMS for treatment-resistant OCD: a meta-analysis of randomized-controlled trials', 'The findings suggest that dTMS demonstrates notable efficacy and safety in treating patients with treatment-resistant OCD compared to sham dTMS, with sustained effectiveness noted throughout the one-month post-treatment period.', 'https://pubmed.ncbi.nlm.nih.gov/39383715/'],
        ['2023', 'Canadian Journal of Psychiatry · 20 RCTs, 688 patients', 'rTMS on comorbid anxiety and depression symptoms in OCD', 'Active rTMS protocol targeting DLPFC is effective in reducing the comorbid anxiety/depression symptoms along with OCD severity.', 'https://pubmed.ncbi.nlm.nih.gov/35989677/'],
        ['2022', 'Journal of Affective Disorders · 21 studies, 662 patients', 'rTMS for OCD: a systematic review and pairwise/network meta-analysis', 'rTMS for OCD was efficacious compared with sham stimulation. LF right dlPFC, HF bilateral dlPFC and LF preSMA stimulation were all efficacious protocols with significant and comparable clinical improvements.', 'https://pubmed.ncbi.nlm.nih.gov/35041869/'],
        ['2026', 'Revista Brasileira de Psiquiatria · 31 trials', 'Effects of rTMS on OCD: a systematic review, meta-analysis, and meta-regression', 'According to our analysis, repetitive transcranial magnetic stimulation is an effective treatment for obsessive-compulsive disorder, particularly when administered to specific targets and at specific frequencies. Nevertheless, the mean clinical impact was negligible.', 'https://pubmed.ncbi.nlm.nih.gov/41172156/'],
    ],
    'faqs' => [
        ['Is TMS FDA-cleared for OCD?', 'Yes, specific TMS devices and protocols are FDA-cleared as an add-on treatment for OCD in adults. MeRT, our personalized EEG-guided approach, is not a separately cleared OCD protocol and is used off-label. We’ll explain the options at your consultation.'],
        ['Who is TMS for OCD best suited for?', 'Research has focused mostly on adults whose OCD hasn’t responded enough to therapy and medication. Our clinical team will review your history and brain map to discuss whether it’s a reasonable option for you.'],
        ['Do I have to stop ERP therapy or medication?', 'No. TMS and MeRT are designed to complement exposure and response prevention (ERP) therapy and medication. Never stop or change medication without your prescribing provider.'],
        ['Will it help my anxiety and depression too?', 'A 2023 meta-analysis found TMS targeting the DLPFC reduced comorbid anxiety and depression symptoms along with OCD severity. Results vary from person to person.'],
        ['Does it hurt? Are there side effects?', 'TMS and MeRT are non-invasive, with no sedation. Most people feel a tapping sensation on the scalp. The most commonly reported side effect is a mild headache at the stimulation site; seizures are very rare. Everyone is screened for safety first.'],
        ['How long does treatment take?', 'Sessions take place five days a week over several weeks. A follow-up qEEG helps track progress, and your clinician will review results with you.'],
        ['Is it covered by insurance?', 'We accept the following plans. Texas (Sugar Land): Aetna, Blue Cross Blue Shield of Texas, Cigna, Medicare and TRICARE / TriWest / VACCN. Maryland (Gambrills): Humana, Aetna, Medicare, TRICARE / TriEast / VACCN and Humana Military. Coverage depends on your plan, your condition and the treatment, so our team will verify your benefits before you start. We also accept HSA, CareCredit, and credit and debit cards.'],
    ],
    'cta' => ['Take back your time from <em class="text-teal-300">OCD.</em>', 'Talk to our team in Sugar Land or Gambrills about TMS and MeRT for OCD. We’ll answer your questions about timing and cost, and help check your coverage. No pressure, no commitment.'],
];
require __DIR__ . '/partials/condition.php';
