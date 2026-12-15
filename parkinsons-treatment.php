<?php
/**
 * Novara Healthcare — Parkinson's disease adjunctive brain care condition page
 * (built to /healthcare-services/parkinsons-treatment/ by build.php). Rendered by partials/condition.php.
 * Parkinson's disease is listed as supported on both novarahc.com location pages.
 * Studies verified on NCBI PubMed, quoted from abstract conclusions. Images: assets/img/memory/SOURCES.md.
 */
$c = [
    'path'  => 'healthcare-services/parkinsons-treatment/',
    'title' => 'Parkinson’s Disease Brain Care | Houston TX & Gambrills MD',
    'desc'  => 'Non-invasive qEEG brain mapping & adjunctive MeRT/rTMS support for Parkinson’s mood, sleep & motor wellness in Sugar Land (Houston), TX & Gambrills, MD.',
    'keywords' => 'Parkinson psychiatry Sugar Land TX, Parkinson medication management review, Parkinson depression care Gambrills MD, TRICARE veteran Parkinson & PTSD care, TMS for Parkinson depression',
    'local_strip' => ['Parkinson’s Adjunctive Care', '/locations/houston-sugar-land-tx/parkinsons-treatment/', '/locations/washington-dc-metro/parkinsons-treatment/', '/mert-therapy-near-me/', 'Memory & Dementia Support', '/healthcare-services/memory-cognitive-decline-treatment/'],
    'aeo' => [
        'bg'       => 'bg-sand-50',
        'label'    => 'Quick Answer · Parkinson’s Wellness',
        'right'    => 'Neurology Partner Care · Off-Label',
        'question' => 'How can rTMS or qEEG-guided MeRT support people living with Parkinson’s disease?',
        'answer'   => 'Alongside your neurologist and prescribed medications, <strong class="font-semibold text-brand-950">non-invasive rTMS and qEEG-guided MeRT</strong> are studied as adjunctive therapies for Parkinson’s-related mood changes, depression, sleep disruption, and motor networks. TMS is FDA-cleared for major depression; using MeRT/rTMS for Parkinson’s symptoms is off-label and not a cure.',
        'facts'    => [
            ['Neurology Partner', 'Works alongside movement-disorder specialists'],
            ['Non-Invasive', 'Awake seated magnetic pulses · zero surgery'],
            ['FDA Clarity', 'Off-label adjunct for PD; cleared for co-occurring MDD'],
            ['Clinics', 'Sugar Land, TX & Gambrills, MD'],
        ],
        'cta'      => ['Speak With Our Care Coordinator', '#consult'],
        'cta2'     => ['Browse Published PD Studies', '#research'],
    ],
    'crumb' => 'Parkinson’s Care',
    'condition' => 'Parkinson disease',
    'alternate' => ['Parkinson’s disease', 'Parkinsonism', 'PD non-motor depression'],
    'treatments' => [
        ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)', 'url' => 'https://novarahc.com/healthcare-services/magnetic-eresonance-therapy/'],
        ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)', 'url' => 'https://novarahc.com/healthcare-services/tms-therapy/'],
    ],
    'hero'  => ['/assets/img/memory/memory-couple-embrace.jpg', 640, 'object-[50%_30%]', 45],
    'eyebrow' => 'Parkinson’s disease adjunctive care',
    'h1'    => 'Parkinson’s disease support in Houston, TX &amp; <em class="text-teal-200">Gambrills, MD</em>',
    'lead'  => 'Non-invasive qEEG brain mapping and individualized magnetic neuromodulation designed to work alongside your Houston or Washington DC neurologist—never in place of prescribed medical care.',
    'trust' => '45 RCTs meta-analysis: rTMS “effective and safe in PD” for motor, mood &amp; cognition (2026) ↓',
    'facts' => [
        ['Neurologist-friendly', 'alongside PD medications'],
        ['Drug-free adjunct', 'no systemic side effects'],
        ['EEG-guided', 'personalized brain mapping'],
        ['Caregiver welcome', 'seated 30–45 min visits'],
    ],
    'symptoms' => ['Co-occurring depression or apathy', 'Fragmented sleep & REM disruption', 'Brain fog & slowed processing', 'Anxiety or emotional fatigue', 'Gait hesitation & motor slowing', 'Daytime energy dips'],
    'und' => [
        'label' => 'Whole-Person Parkinson’s Support', 'right' => 'Beyond motor symptoms',
        'img' => ['/assets/img/memory/memory-tender-moment.jpg', 'Husband and wife smiling together during Parkinson support care', 640],
        'caption' => '',
        'title' => 'Addressing the <em class="text-brand-600">invisible</em> weight of Parkinson’s.',
        'body' => [
            'While tremor, rigidity, and gait changes often draw the most clinical focus in Parkinson’s disease, non-motor challenges—especially depression, apathy, anxiety, cognitive fatigue, and poor sleep—frequently weigh just as heavily on patients and family caregivers.',
            'Our Sugar Land (Greater Houston) and Gambrills (DC Metro) teams partner constructively alongside local movement-disorder specialists, evaluating cortical rhythms via passive quantitative EEG (qEEG) before designing gentle outpatient care.',
        ],
        'signsLabel' => 'Areas patients explore support for',
    ],
    'more' => [
        'label' => 'Coordinated Specialist Care',
        'title' => 'Keep your neurologist and movement-disorder medications.',
        'body'  => 'Novara Healthcare does not replace your neurologist or diagnose Parkinson’s disease. Standard levodopa/carbidopa regimens, physical therapy (like LSVT BIG), and speech care remain foundational—our team focuses on complementary brain-network regulation and co-occurring depression or sleep disruption.',
        'links' => [['Memory & dementia care', '/healthcare-services/memory-cognitive-decline-treatment/'], ['Depression & TMS', '/healthcare-services/depression-therapy/'], ['Sleep disorders', '/healthcare-services/sleep-disorders-treatment/'], ['Anxiety support', '/healthcare-services/anxiety-treatment/']],
        'note'  => ['Note on Deep Brain Stimulation (DBS):', 'Patients with implanted DBS hardware or metallic head implants require careful physician safety review; tell our coordinator about any implanted devices on your call.'],
        'img'   => ['/assets/img/memory/memory-grandfather.jpg', 'Smiling grandfather spending active time outdoors with his grandchild', 637],
    ],
    'how' => [
        'right' => 'Gentle cortical stimulation',
        'title' => 'Supporting motor &amp; mood <em class="text-teal-300">brain circuits.</em>',
        'body'  => [
            'Published Parkinson’s rTMS research investigates targeted magnetic stimulation across both prefrontal mood regions (DLPFC) and motor/supplementary motor networks (M1 / SMA). Using qEEG + EKG diagnostics, MeRT evaluates individualized brainwave rhythms before tailoring outpatient pulse protocols.',
            'Appointments happen comfortably in a reclining chair with zero anesthesia, zero recovery downtime, and a caregiver or spouse welcome beside you at every visit.',
        ],
        'sessions' => 'Calm 30–45 minute outpatient sessions typically scheduled Monday through Friday over initial 2-to-4-week blocks with repeat EEG assessment.',
        'footnote' => 'MeRT and rTMS are off-label for Parkinson’s disease motor symptoms and do not cure or halt neurodegeneration. TMS is FDA-cleared for co-occurring Major Depressive Disorder.',
    ],
    'care' => [
        'right' => 'Not instead of, alongside',
        'title' => 'Collaborative care for <em class="text-brand-600">patients &amp; spouses.</em>',
        'body'  => 'Living well with Parkinson’s takes a coordinated team. We encourage active collaboration with your neurologist, physical therapist, and primary care doctor.',
        'img'   => ['/assets/img/memory/memory-couple-sea.jpg', 'Older couple walking together outdoors by calm water', 640],
        'items' => [
            ['Movement-disorder neurologist', 'Never change Parkinson’s medications without your neurologist’s direct guidance.'],
            ['Depression & mood overlap', 'If major depressive disorder co-occurs with PD, standard FDA-cleared TMS therapy may qualify for commercial insurance or Medicare coverage.'],
            ['Exercise & physical therapy', 'Daily movement, PT, and speech exercises pair naturally with non-invasive neuromodulation.'],
            ['Caregiver involvement', 'Spouses and adult children are welcome in our Sugar Land & Gambrills suites for consultation and visits.'],
        ],
    ],
    'research' => [
        'body' => 'Multiple systematic reviews and meta-analyses of randomized controlled trials published in 2025–2026 evaluate repetitive TMS across both motor (UPDRS-III, freezing of gait) and non-motor (depression, cognition) outcomes in Parkinson’s disease. Larger multicenter trials remain ongoing to standardize protocols.',
        'stat' => ['45 RCTs', 'pooled in a 2026 meta-analysis showing rTMS improved motor UPDRS-III scores alongside depressive and cognitive outcomes in Parkinson’s disease.'],
    ],
    'studies' => [
        ['2026', 'Clinical Parkinsonism & Related Disorders · 45 RCTs', 'Efficacy and safety of rTMS on motor function, depression, and cognitive dysfunction in Parkinson’s disease', 'The meta-analysis showed that rTMS was effective and safe in the treatment of PD, improving motor function (decrease in UPDRS-III and FOG-Q scores) and leading to improvement in cognitive function and depression.', 'https://pubmed.ncbi.nlm.nih.gov/41624991/'],
        ['2025', 'Journal of Clinical Medicine · 19 RCTs, 547 patients', 'The Effects of rTMS on Gait, Motor Function, and Balance in Parkinson’s Disease', 'rTMS exerts moderate and significant benefits on gait and motor performance in PD, particularly when tailored protocols involving SMA or M1 stimulation are employed.', 'https://pubmed.ncbi.nlm.nih.gov/41517414/'],
        ['2026', 'Journal of Neurology · 28 RCTs Network Meta-Analysis', 'Efficacy of rTMS and TBS on the motor symptoms in Parkinson’s disease', 'Multi-session stimulation protocols targeting M1, DLPFC, and SMA represent the most promising approaches for improving global motor function in PD and were well tolerated.', 'https://pubmed.ncbi.nlm.nih.gov/41817817/'],
        ['2026', 'Physiotherapy Research International · 12 RCTs, 457 patients', 'Efficacy and Modulating Factors of rTMS on Motor Function in Parkinson’s Disease', 'The pooled evidence supports the short-term and long-term efficacy of rTMS in improving motor performance among Parkinson’s patients compared with sham stimulation.', 'https://pubmed.ncbi.nlm.nih.gov/42390328/'],
    ],
    'faqs' => [
        ['Can Novara Healthcare’s TMS or MeRT cure Parkinson’s disease?', 'No. There is currently no cure for Parkinson’s disease. rTMS and EEG-guided MeRT are studied as non-invasive adjunctive therapies supporting brain-network balance, mood, sleep, and motor function alongside your neurologist’s medical plan.'],
        ['Do I still keep seeing my Houston or Maryland Parkinson’s neurologist?', 'Yes, always. We coordinate alongside movement-disorder specialists across Greater Houston, Texas Medical Center, and the Baltimore/Washington DC region without altering your Parkinson’s prescriptions.'],
        ['Is TMS safe if someone already has a Deep Brain Stimulator (DBS)?', 'Metallic or electronic implants inside or near the head (such as DBS leads/pulse generators or cochlear implants) are critical MRI/TMS safety exclusions or require strict device-distance review. Share full implant details during screening.'],
        ['Does Medicare cover TMS for depression in Parkinson’s patients?', 'If a patient diagnosed with Parkinson’s disease also meets diagnostic criteria for severe Major Depressive Disorder (MDD), Original Medicare and major insurers often cover FDA-cleared depression TMS—whereas off-label motor protocols are self-pay or CareCredit/HSA funded.'],
        ['What happens at a Parkinson’s consultation in Sugar Land or Gambrills?', 'You and a caregiver meet with our coordinator and clinical team (under Gabriel N. Agbanyim, MD) to review medical history, safety exclusions, and whether a painless qEEG brain map makes sense.'],
    ],
    'cta' => ['Explore compassionate <em class="text-teal-300">adjunctive care.</em>', 'Talk to our Houston / Sugar Land or Gambrills clinical team about non-invasive qEEG &amp; MeRT/TMS alongside your Parkinson’s care. No pressure, no obligation.'],
];
require __DIR__ . '/partials/condition.php';
