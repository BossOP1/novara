<?php
/**
 * Novara Healthcare — ADHD condition page (built to /healthcare-services/adhd-treatment/ by build.php).
 * Rendered by partials/condition.php. Clinic facts from novarahc.com (FAQ: children treated for ADHD and/or autism, ages 3+;
 * Dr. Agbanyim's bio lists ADHD). Studies verified on PubMed, quoted from abstract conclusions. Images: assets/img/adhd/SOURCES.md.
 */
$mert = ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)', 'url' => 'https://novarahc.com/healthcare-services/magnetic-eresonance-therapy/'];
$c = [
    'path'  => 'healthcare-services/adhd-treatment/',
    'title' => 'ADHD Treatment & qEEG Care | Houston TX & Gambrills MD',
    'desc'  => 'Non-stimulant qEEG brain mapping & MeRT for ADHD in children (3+) and adults at Sugar Land (Houston), TX & Gambrills, MD. Free consult.',
    'keywords' => 'ADHD psychiatry Sugar Land TX, ADHD medication management Houston, ADHD & depression evaluation Gambrills MD, TRICARE ADHD care TX & MD, TMS brain mapping for ADHD',
    'local_strip' => ['ADHD Care', '/locations/houston-sugar-land-tx/adhd-mert-treatment/', '/locations/washington-dc-metro/adhd-mert-treatment/', '/adhd-treatment-near-me/', 'qEEG Brain Mapping Near Me', '/qeeg-brain-mapping-near-me/'],
    'aeo' => [
        'bg'       => 'bg-sand-50',
        'label'    => 'Quick Answer · ADHD & MeRT',
        'right'    => 'Ages 3+ & Adults · Off-Label Care',
        'question' => 'How does EEG-guided MeRT support children and adults with ADHD?',
        'answer'   => '<strong class="font-semibold text-brand-950">Magnetic eResonance Therapy (MeRT)</strong> uses a painless qEEG brain map and EKG to tailor gentle magnetic pulses to attention and impulse-control networks. Offered off-label for ages 3+ and adults in Sugar Land, TX and Gambrills, MD, it works alongside behavioral therapy, school supports, and prescribed medication.',
        'facts'    => [
            ['Ages Treated', 'Children 3+, teens & adults'],
            ['Session Length', '30–45 min, 5 days/week, no sedation'],
            ['FDA Clarity', 'Off-label for ADHD; rTMS cleared for MDD/OCD'],
            ['Locations', 'Sugar Land, TX & Gambrills, MD'],
        ],
        'cta'      => ['Book Your Free ADHD Consultation', '#consult'],
        'cta2'     => ['Take 2-Min Screening Quiz', '/tms-quiz/'],
    ],
    'crumb' => 'ADHD',
    'condition' => 'Attention-deficit/hyperactivity disorder',
    'alternate' => ['ADHD', 'ADD', 'Attention deficit disorder'],
    'treatments' => $mert,
    'hero'  => ['/assets/img/adhd/adhd-girl-table.jpg', 640, 'object-center', 50],
    'eyebrow' => 'ADHD in children & adults',
    'h1'    => 'ADHD treatment in Sugar Land, TX &amp; <em class="text-teal-200">Gambrills, MD</em>',
    'lead'  => 'When focus slips, impulses win and every day feels like a battle, EEG-guided MeRT offers a non-invasive, drug-free option alongside your child’s or your own existing care.',
    'trust' => 'Backed by a growing body of research · see what the studies say ↓',
    'facts' => [
        ['Drug-free', 'non-invasive, no sedation'],
        ['Ages 3+', 'children, teens and adults'],
        ['EEG-guided', 'personalized to the brain map'],
        ['Complements care', 'works alongside other therapies'],
    ],
    'symptoms' => ['Trouble staying focused', 'Easily distracted', 'Forgetfulness', 'Disorganization', 'Restlessness or fidgeting', 'Acting on impulse', 'Difficulty waiting', 'Emotional outbursts'],
    'und' => [
        'label' => 'Understanding ADHD', 'right' => 'More than “not paying attention”',
        'img' => ['/assets/img/adhd/adhd-homework.jpg', 'A young girl concentrating on drawing at a bright table', 640],
        'caption' => '',
        'title' => 'A brain that’s wired <em class="text-brand-600">differently.</em>',
        'body' => [
            'ADHD is a neurodevelopmental condition that affects attention, activity levels and impulse control. It isn’t a lack of effort or a parenting problem: it reflects differences in how brain networks for attention and self-control communicate.',
            'It often begins in childhood and can continue into adulthood, affecting school, work, relationships and self-esteem.',
        ],
        'signsLabel' => 'Common signs',
    ],
    'more' => [
        'label' => 'ADHD and related conditions',
        'title' => 'ADHD rarely travels alone.',
        'body'  => 'Many children and adults with ADHD also live with autism, anxiety, sleep problems or low mood. Because MeRT is built from the whole qEEG brain map rather than a single diagnosis, your clinician can look at the full picture.',
        'links' => [['Autism', '/healthcare-services/autism-therapy/'], ['Anxiety', '/healthcare-services/anxiety-treatment/'], ['Sleep disorders', '/healthcare-services/sleep-disorders-treatment/'], ['Depression', '/healthcare-services/depression-therapy/']],
        'note'  => ['MeRT doesn’t diagnose ADHD.', 'A diagnosis should come from your pediatrician, psychiatrist or psychologist. Never stop or change ADHD medication without your prescribing provider.'],
        'img'   => ['/assets/img/adhd/adhd-family-reading.jpg', 'A father reading with two young children in a blanket fort', 640],
    ],
    'how' => [
        'right' => 'Supporting focus and self-control',
        'title' => 'Helping attention networks <em class="text-teal-300">work together.</em>',
        'body'  => [
            'Research suggests ADHD involves differences in the brain’s prefrontal attention and control networks. MeRT starts with a qEEG brain map, then uses gentle, precisely tuned magnetic pulses to encourage more balanced, efficient patterns of activity.',
            'Children and adults stay awake and seated, and can go straight back to school, work or play afterwards.',
        ],
        'sessions' => 'Relaxed sessions, typically five days a week over several weeks, with a follow-up qEEG to track progress.',
        'footnote' => 'MeRT is used off-label for ADHD; TMS is FDA-cleared for major depressive disorder. Research in ADHD is promising but still limited, and results vary.',
    ],
    'care' => [
        'right' => 'Not instead of, alongside',
        'title' => 'One part of a <em class="text-brand-600">bigger plan.</em>',
        'body'  => 'The strongest ADHD care combines several approaches. MeRT is designed to complement, not replace, the support you already have.',
        'img'   => ['/assets/img/adhd/adhd-handwriting.jpg', 'A child practicing handwriting in a workbook', 640],
        'items' => [
            ['Your prescriber', 'Keep working with your pediatrician or psychiatrist. Any medication change is their call, made with you.'],
            ['Behavioral therapy', 'Parent training and behavioral strategies remain a cornerstone of ADHD care, especially for young children.'],
            ['School supports', 'Classroom accommodations, a 504 plan or an IEP can make a real difference day to day.'],
            ['Healthy routines', 'Good sleep, movement and predictable routines help any treatment work better.'],
        ],
    ],
    'research' => [
        'body' => 'Recent meta-analyses report improvements in inattention and hyperactivity with brain stimulation, and good tolerability. Researchers also agree the evidence isn’t yet strong enough for routine use, and that larger trials are needed.',
        'stat' => ['1,049', 'children and adults with ADHD across 33 randomized trials of brain stimulation (rTMS and tDCS) in a 2026 meta-analysis: results “show promise”, with more data needed.'],
    ],
    'studies' => [
        ['2025', 'Brain and Behavior · Systematic review & meta-analysis', 'Efficacy and safety of TMS for ADHD: a systematic review and meta-analysis', 'TMS significantly improved the inattention, hyperactivity/impulsivity, and total symptom scores in ADHD patients with minor adverse events.', 'https://pubmed.ncbi.nlm.nih.gov/39829146/'],
        ['2026', 'J. Am. Acad. Child & Adolescent Psychiatry · 33 RCTs, 1,049 participants', 'Noninvasive brain stimulation in ADHD: treatment efficacy and targeting strategies', 'This meta-analysis supports the therapeutic potential of NIBS in ADHD, revealing domain-specific benefits across different stimulation devices and sites. Although more data are needed, NIBS shows promise as an intervention for ADHD.', 'https://pubmed.ncbi.nlm.nih.gov/40701403/'],
        ['2024', 'Revista Brasileira de Psiquiatria · 6 RCTs, 169 participants', 'rTMS for ADHD: a meta-analysis of randomized sham-controlled trials', 'This review found that rTMS only had therapeutic efficacy for ADHD symptoms (particularly inattention) when targeting the right prefrontal cortex. Further large-scale randomized sham-controlled trials are required to verify our findings.', 'https://pubmed.ncbi.nlm.nih.gov/38593057/'],
        ['2026', 'Psychiatry Research · 15 double-blind RCTs, 746 participants', 'Efficacy and safety of noninvasive brain stimulation for ADHD', 'Meta-analyses of high-level evidence RCTs indicate that NIBS was generally well tolerated and safe. NIBS shows potential for ADHD, but current evidence remains insufficient to support its routine clinical use.', 'https://pubmed.ncbi.nlm.nih.gov/42772174/'],
        ['2021', 'Journal of Psychiatry & Neuroscience · 18 studies, 311 participants', 'Noninvasive brain stimulation in children and adults with ADHD', 'The review and meta-analysis showed limited evidence that 1 to 5 sessions of rTMS and tDCS, mostly of the dlPFC, improved clinical or cognitive measures of ADHD.', 'https://pubmed.ncbi.nlm.nih.gov/33009906/'],
        ['2022', 'Innovations in Clinical Neuroscience · Review', 'Use of rTMS in child psychiatry', 'rTMS is a promising treatment in children and adolescents with psychiatric disorders, although larger, sham-controlled, randomized, controlled trials (RCTs) will be required to definitely demonstrate efficacy, as well as to support a safety profile.', 'https://pubmed.ncbi.nlm.nih.gov/35958966/'],
    ],
    'faqs' => [
        ['Is MeRT FDA-cleared for ADHD?', 'No. TMS, the technology MeRT builds on, is FDA-cleared for major depressive disorder. Using it for ADHD is off-label. Recent research is promising, but researchers agree larger trials are still needed, and results vary.'],
        ['What ages do you treat?', 'We treat children 3 years and up, as well as teens and adults. Our clinics are designed to be calm and family-friendly.'],
        ['Does my child have to stop ADHD medication?', 'No. Never stop or change medication on your own. MeRT is designed to work alongside existing care, and any medication decisions stay with your child’s prescribing provider.'],
        ['Is it safe for children? Does it hurt?', 'MeRT is non-invasive and drug-free, with no sedation. Most people feel a light tapping on the head. The most commonly reported side effect is a mild headache at the stimulation site; restlessness or agitation can also occur. Everyone is screened for safety first.'],
        ['Can MeRT help with ADHD and autism together?', 'Many children have both. Because MeRT is personalized to the whole qEEG brain map, your clinician will consider all of your child’s symptoms. See our autism page for more.'],
        ['How long does treatment take?', 'Sessions take place five days a week over several weeks. A follow-up qEEG helps track progress, and your clinician will review results with you before recommending next steps.'],
        ['Is it covered by insurance?', 'We accept the following plans. Texas (Sugar Land): Aetna, Blue Cross Blue Shield of Texas, Cigna, Medicare and TRICARE / TriWest / VACCN. Maryland (Gambrills): Humana, Aetna, Medicare, TRICARE / TriEast / VACCN and Humana Military. Coverage depends on your plan, your condition and the treatment, so our team will verify your benefits before you start. We also accept HSA, CareCredit, and credit and debit cards.'],
    ],
    'cta' => ['Take the first step toward <em class="text-teal-300">calmer, more focused days.</em>', 'Talk to our team in Sugar Land or Gambrills about MeRT for ADHD. We’ll answer your questions about timing and cost, with no pressure and no commitment.'],
];
require __DIR__ . '/partials/condition.php';
