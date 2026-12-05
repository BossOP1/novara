<?php
/**
 * Novara Healthcare — Research library (built to /research/ by build.php)
 * Same design system as the homepage: Tailwind (CDN), Fraunces + Manrope, brand / teal / sand palette.
 * Library merges novarahc.com/research/ with the verified studies on each condition page.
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
    'url'   => $site['url'] . 'research/',
    'title' => 'MeRT & TMS Research Library | Novara Healthcare',
    'desc'  => 'Studies and articles on MeRT and TMS for depression, PTSD, autism, ADHD, OCD, anxiety, TBI, sleep, memory and postpartum depression, with every source linked.',
    'image' => $site['url'] . 'assets/img/apollo/apollo-system.jpg',
];

/* ---------- Research library ----------
   Studies with quoted findings come from the condition pages (verified on PubMed / the source, quoted from abstracts).
   Items without a quote are the remaining entries from novarahc.com/research/ (titles as listed there). */
$library = [
    array (0 => '2022',1 => 'Psychiatric News',2 => 'TMS should be considered as first-line treatment for moderate to severe major depressive disorder',3 => 'I believe TMS should be considered, in addition to pharmacotherapy and psychotherapy, as a first-line treatment for patients with moderate to severe major depressive disorder.',4 => 'https://psychnews.psychiatryonline.org/doi/10.1176/appi.pn.2022.10.8.27',5 => array (0 => 'depression',),),
    array (0 => '2022',1 => 'Neuroscience & Biobehavioral Reviews',2 => 'Sample and treatment characteristics and the efficacy of rTMS in depression (meta-analysis)',3 => 'Data from nearly 3000 patients from 65 randomized controlled trials… rTMS was confirmed as efficacious in treating depression.',4 => 'https://www.sciencedirect.com/science/article/pii/S0149763422003372',5 => array (0 => 'depression',),),
    array (0 => '2022',1 => 'Scoping review',2 => 'rTMS for the treatment of resistant depression',3 => '16 out of the 17 studies suggested that rTMS treatment was effective, safe and tolerated in treatment-resistant depression.',4 => 'https://pubmed.ncbi.nlm.nih.gov/35735405/',5 => array (0 => 'depression',),),
    array (0 => '2023',1 => 'BMC Psychiatry',2 => 'rTMS adjunctive therapy for MDD after two antidepressant treatment failures',3 => 'rTMS is associated with clinically relevant antidepressant effect in TRD as well, and may be a beneficial tool in the add-on treatment of patients with TRD.',4 => 'https://bmcpsychiatry.biomedcentral.com/articles/10.1186/s12888-023-05033-y',5 => array (0 => 'depression',),),
    array (0 => '2024',1 => 'Frontiers in Psychiatry',2 => 'Alpha-guided TMS for PTSD and depression in active-duty special operations service members',3 => 'A demonstration of significant reduction in PTSD and depression symptoms and safety with the application of a-rTMS.',4 => 'https://www.frontiersin.org/journals/psychiatry/articles/10.3389/fpsyt.2024.1354763/pdf?isPublishedV2=false',5 => array (0 => 'depression',1 => 'ptsd',),),
    array (0 => '2021',1 => 'Stanford Medicine',2 => 'Experimental depression treatment is nearly 80% effective in controlled study',3 => 'High doses of magnetic brain stimulation, given on an accelerated timeline and individually targeted, caused remission in 79% of trial participants with severe depression.',4 => 'https://med.stanford.edu/news/all-news/2021/10/depression-treatment.html',5 => array (0 => 'depression',),),
    array (0 => '2019',1 => 'Review',2 => 'Efficacy of rTMS in treatment-resistant depression: the evidence thus far',3 => 'There is growing evidence to support its use in patients with depression as a monotherapy or as adjunct with pharmacotherapy.',4 => 'https://www.ncbi.nlm.nih.gov/pmc/articles/PMC6738665/',5 => array (0 => 'depression',),),
    array (0 => '2019',1 => 'Review',2 => 'Use of transcranial magnetic stimulation for depression',3 => 'The clinical efficacy of TMS as an antidepressant has been well established.',4 => 'https://www.ncbi.nlm.nih.gov/pmc/articles/PMC6649915/',5 => array (0 => 'depression',),),
    array (0 => '2013',1 => 'Multisite observational study',2 => 'TMS for major depression: quality of life outcomes in clinical practice',3 => 'TMS is effective in the acute treatment of MDD in routine clinical practice settings… accompanied by meaningful improvements in quality of life.',4 => 'https://pubmed.ncbi.nlm.nih.gov/23895940/',5 => array (0 => 'depression',),),
    array (0 => '2012',1 => 'Carpenter et al.',2 => 'TMS for major depression: acute treatment outcomes in clinical practice',3 => 'TMS is an effective treatment for those unable to benefit from initial antidepressant medication.',4 => 'https://www.ncbi.nlm.nih.gov/pubmed/22689344',5 => array (0 => 'depression',),),
    array (0 => '2021',1 => 'BMC Pregnancy and Childbirth · Systematic review & meta-analysis',2 => 'rTMS treatment for peripartum depression',3 => 'Repetitive transcranial magnetic stimulation can be considered an alternative treatment to treat peripartum depression to avoid exposure of fetuses to drugs and the severe side effects of electroconvulsive therapy. Further research is required to increase confidence in the results.',4 => 'https://pubmed.ncbi.nlm.nih.gov/33563220/',5 => array (0 => 'ppd',),),
    array (0 => '2020',1 => 'Psychiatry Research · 14 RCTs, 884 participants',2 => 'Effects of rTMS on depression symptoms and cognitive function in postpartum depression',3 => 'Current evidence of RCT showed that rTMS could improve depression symptoms and cognitive function in patients with PPD.',4 => 'https://pubmed.ncbi.nlm.nih.gov/32521378/',5 => array (0 => 'ppd',),),
    array (0 => '2019',1 => 'Journal of Psychiatric Research · Systematic review',2 => 'Safety and effectiveness of rTMS in the treatment of peripartum depression',3 => 'rTMS in the peripartum period appears to be efficacious, acceptable and well tolerated. Additional research is required, however rTMS’s risk benefit profile may be attractive to women in the peripartum period.',4 => 'https://pubmed.ncbi.nlm.nih.gov/31129438/',5 => array (0 => 'ppd',),),
    array (0 => '2020',1 => 'Journal of Affective Disorders · Open-label study, 6 women',2 => 'rTMS for the treatment of postpartum depression',3 => 'rTMS was safe and well tolerated among participants with evidence of sustained improvements in depression and anxiety scores. (No evidence of cognitive changes or breastfeeding disruptions.)',4 => 'https://pubmed.ncbi.nlm.nih.gov/32056750/',5 => array (0 => 'ppd',),),
    array (0 => '',1 => 'Randomized, double-blind pilot study',2 => 'EEG/EKG-guided TMS in veterans with PTSD',3 => 'Following 2 weeks of EEG-EKG guided transmagnetic stimulation, significant changes in symptom severity and EEG measures are reported for 80 retired military veterans with PTSD… No patient worsened in clinical PTSD symptoms after receiving therapy.',4 => '',5 => array (0 => 'ptsd',),),
    array (0 => '',1 => 'Taghva et al.',2 => 'Individualized electromagnetic treatment in PTSD: a randomized, double-blind, sham-controlled trial',3 => 'Transcranial magnetic therapy based on individualized frequencies derived from EEG/EKG is an effective therapy for PTSD in improving overall symptoms and quality of sleep.',4 => 'https://novarahc.com/wp-content/uploads/2026/04/Individualized-Electromagnetic-Treatment-in-Posttraumatic.pdf',5 => array (0 => 'ptsd',),),
    array (0 => '2017',1 => 'Aerospace Medical Association',2 => 'Magnetic e-Resonant Therapy alleviates combat-related PTSD',3 => 'Our preliminary results suggest that transcranial MeRT may provide an alternate method to help veterans suffering from PTSD.',4 => 'https://novarahc.com/wp-content/uploads/2026/04/Noninvasive-EEG-EKG-guided-trans-magnetic-stimulation-at-natural-resonance-.pdf',5 => array (0 => 'ptsd',),),
    array (0 => '',1 => 'PubMed',2 => 'Synchronized TMS for PTSD and comorbid major depression',3 => 'All participants demonstrated significant reductions in PTSD and MDD symptoms… active stimulation did provide greater reductions in count of PTSD moderate-to-severe symptoms.',4 => 'https://pubmed.ncbi.nlm.nih.gov/31204205/',5 => array (0 => 'ptsd',),),
    array (0 => '2019',1 => 'Defense One',2 => 'How electric therapy is curing Navy SEALs of PTSD',3 => 'All said that they saw big improvements after a course of therapy that ran five days a week for about four weeks.',4 => 'https://www.defenseone.com/technology/2019/01/zap-how-electric-therapy-curing-navy-seals-ptsd-and-could-remake-brain-science/154301/',5 => array (0 => 'ptsd',),),
    array (0 => '2013',1 => 'Nam et al.',2 => 'Low-frequency rTMS for PTSD: a double-blind, sham-controlled study',3 => 'The present study showed low-frequency rTMS to be an effective and tolerable option for the treatment of PTSD.',4 => 'https://pmc.ncbi.nlm.nih.gov/articles/PMC3766761/',5 => array (0 => 'ptsd',),),
    array (0 => '2025',1 => 'General Hospital Psychiatry · 29 RCTs',2 => 'Effectiveness and safety of rTMS for generalized anxiety disorder: a meta-analysis',3 => 'The rTMS could be an effective and safe treatment for patients with GAD. However, these findings should be interpreted with caution due to high heterogeneity and limited number of RCTs.',4 => 'https://pubmed.ncbi.nlm.nih.gov/40974751/',5 => array (0 => 'anxiety',),),
    array (0 => '2025',1 => 'Journal of Affective Disorders · 41 trials, 1,333 patients',2 => 'Brain stimulation for anxiety disorders, OCD and PTSD: a network meta-analysis',3 => 'The study results suggest that [brain stimulation techniques] are effective treatments for anxiety disorders, OCD and PTSD; low-frequency rTMS may be considered as the most promising option.',4 => 'https://pubmed.ncbi.nlm.nih.gov/39477076/',5 => array (0 => 'anxiety',),),
    array (0 => '2022',1 => 'Annals of Clinical Psychiatry · 13 studies, 677 participants',2 => 'rTMS for generalized anxiety and panic disorders: a systematic review and meta-analysis',3 => 'rTMS is safe and improves anxiety and depression scores only in GAD patients, regardless of underlying comorbidities or rTMS parameters.',4 => 'https://pubmed.ncbi.nlm.nih.gov/35550035/',5 => array (0 => 'anxiety',),),
    array (0 => '2022',1 => 'Int. Journal of Neuropsychopharmacology',2 => 'rTMS for generalized anxiety disorder: a systematic literature review and meta-analysis',3 => 'The results suggest a robust effect of rTMS in GAD in the context of limited, heterogenous studies. Rigorously designed, randomized controlled trials of rTMS for GAD and related anxiety disorders are urgently needed.',4 => 'https://pubmed.ncbi.nlm.nih.gov/34791241/',5 => array (0 => 'anxiety',),),
    array (0 => '2023',1 => 'The Lancet Psychiatry · 174 studies, 7,905 patients',2 => 'rTMS of the left DLPFC on symptom domains across neuropsychiatric disorders',3 => 'Effect size was … small for anxiety … The cross-diagnostic meta-analysis shows the efficacy of repetitive TMS of the left dorsolateral prefrontal cortex on distinct symptom domains.',4 => 'https://pubmed.ncbi.nlm.nih.gov/36898403/',5 => array (0 => 'anxiety',),),
    array (0 => '2024',1 => 'Heliyon',2 => 'A systematic review of TMS treatment for autism spectrum disorder',3 => 'After TMS intervention, discernible enhancements across a spectrum of scales are evident in stereotyped behavior, repetitive behavior, and verbal social domains.',4 => 'https://www.cell.com/heliyon/fulltext/S2405-8440(24)08282-3',5 => array (0 => 'autism',),),
    array (0 => '2023',1 => 'PubMed',2 => 'rTMS modulates long-range functional connectivity in autism spectrum disorder',3 => 'High-frequency rTMS over the parietal lobe is potentially an effective strategy to improve core symptoms by enhancing long-range connectivity reorganization in ASD.',4 => 'https://pubmed.ncbi.nlm.nih.gov/36841084/',5 => array (0 => 'autism',),),
    array (0 => '2022',1 => 'Ezedinma et al.',2 => 'Individual alpha frequency guided rTMS in children with ASD: a retrospective chart review',3 => 'Evidence on the efficacy and safety of α-rTMS in improving ASD symptoms, quality of life, and comorbid sleep troubles in children. However, these findings should be interpreted as preliminary.',4 => 'https://pubmed.ncbi.nlm.nih.gov/36367616/',5 => array (0 => 'autism',),),
    array (0 => '2022',1 => 'Pilot study',2 => 'Impact of rTMS on the directed connectivity of autism EEG signals',3 => 'rTMS provides changes in connectivity and behavior, suggesting its potential use as a viable treatment option for ASD individuals.',4 => 'https://pubmed.ncbi.nlm.nih.gov/36282407/',5 => array (0 => 'autism',),),
    array (0 => '2020',1 => 'PMC',2 => 'TMS in autism spectrum disorders: neuropathological underpinnings and clinical correlations',3 => 'Recent reviews of the literature suggest that TMS is safe and effective when used in ASD.',4 => 'https://www.ncbi.nlm.nih.gov/pmc/articles/PMC7477302/',5 => array (0 => 'autism',),),
    array (0 => '2015',1 => 'PubMed',2 => 'Autism spectrum disorders: linking neuropathological findings to treatment with TMS',3 => 'Several rTMS trials in ASD have shown marked improvements in motor symptomatology, attention and perceptual binding.',4 => 'https://pubmed.ncbi.nlm.nih.gov/25626149/',5 => array (0 => 'autism',),),
    array (0 => '2025',1 => 'Surgical Neurology International · 7 RCTs',2 => 'rTMS in traumatic brain injury: a systematic review and meta-analysis of randomized controlled trials',3 => 'The use of rTMS is associated with improved cognitive functions and reduction in pain. No effect was observed regarding depression but future studies are still warranted in this important clinical field.',4 => 'https://pubmed.ncbi.nlm.nih.gov/40469336/',5 => array (0 => 'tbi',),),
    array (0 => '2021',1 => 'Neuromodulation · 11 studies',2 => 'Transcranial magnetic stimulation for the treatment of concussion: a systematic review',3 => 'rTMS for the treatment of concussion/mTBI shows promising preliminary results for post-concussive depression and headache, symptoms that otherwise have limited effective treatment options.',4 => 'https://pubmed.ncbi.nlm.nih.gov/33184973/',5 => array (0 => 'tbi',),),
    array (0 => '2022',1 => 'Brain Injury · Randomized trial',2 => 'Randomized trial of rTMS in TBI: improved subjective neurobehavioral symptoms and increases in EEG delta activity',3 => 'While there is no indication that rTMS is beneficial for neuropsychological performance, it may improve PCS and subjective cognitive dysfunction.',4 => 'https://pubmed.ncbi.nlm.nih.gov/35143365/',5 => array (0 => 'tbi',),),
    array (0 => '2022',1 => 'Neural Plasticity · Meta-analysis',2 => 'rTMS for neuropathic pain and neuropsychiatric symptoms in TBI',3 => 'Moderate evidence suggests that rTMS can effectively and safely improve neuropathic pain, while its effectiveness on depression, postconcussion symptoms, and cognition is limited.',4 => 'https://pubmed.ncbi.nlm.nih.gov/35945967/',5 => array (0 => 'tbi',),),
    array (0 => '2021',1 => 'Scientific Reports · 7 RCTs',2 => 'Effect of rTMS on depression and cognition in individuals with TBI',3 => 'The short-term antidepressant effect of left DLPFC rTMS in patients with TBI was significant. However, the effectiveness of rTMS on cognition and postconcussion syndrome in patients with post-TBI depression was limited.',4 => 'https://pubmed.ncbi.nlm.nih.gov/34417481/',5 => array (0 => 'tbi',),),
    array (0 => '2026',1 => 'Journal of Neurotrauma · Double-blind RCT',2 => 'Treatment of persisting symptoms after concussion with rTMS',3 => 'There was no significant difference between active and sham rTMS when evaluating symptom severity scores. However, both treatment groups significantly improved following intervention, which was maintained up to 3 months.',4 => 'https://pubmed.ncbi.nlm.nih.gov/41968688/',5 => array (0 => 'tbi',),),
    array (0 => '2026',1 => 'Frontiers in Neuroscience · 23 RCTs, 1,690 adults',2 => 'Efficacy of rTMS for insomnia disorder: a systematic review and meta-analysis',3 => 'Independent rTMS and rTMS-medication combinations significantly improve sleep patterns and rest quality in patients with Insomnia Disorder.',4 => 'https://pubmed.ncbi.nlm.nih.gov/42305778/',5 => array (0 => 'sleep',),),
    array (0 => '2021',1 => 'Sleep Medicine · 36 trials, 2,357 adults',2 => 'The effect of rTMS for insomnia: a systematic review and meta-analysis',3 => 'Our findings indicate that rTMS may be a safe and effective option for insomnia. Further international, multicenter, high-quality RCTs … are needed.',4 => 'https://pubmed.ncbi.nlm.nih.gov/32830052/',5 => array (0 => 'sleep',),),
    array (0 => '2025',1 => 'Sleep Medicine · Double-blind RCT',2 => 'Effects of mPFC-rTMS in chronic insomnia: a randomized, placebo-controlled study',3 => 'mPFC-rTMS maybe an effective and safety therapeutic in chronic insomnia. (Response and remission were higher with active treatment after 4 weeks, but no longer different at 4-week follow-up.)',4 => 'https://pubmed.ncbi.nlm.nih.gov/40774161/',5 => array (0 => 'sleep',),),
    array (0 => '2025',1 => 'Frontiers in Psychiatry · 11 studies, 548 patients',2 => 'rTMS and sleep quality in people with depressive mood',3 => 'rTMS significantly improves sleep quality in patients with more than mild depression.',4 => 'https://pubmed.ncbi.nlm.nih.gov/39980977/',5 => array (0 => 'sleep',),),
    array (0 => '2026',1 => 'Brain and Behavior · Meta-analysis of RCTs',2 => 'High-frequency TMS for depression with insomnia symptoms',3 => 'Very-low to low certainty evidence suggests that left DLPFC-targeted HF-rTMS may improve sleep quality and depressive symptoms in patients with depression and insomnia symptoms, with a favorable safety profile.',4 => 'https://pubmed.ncbi.nlm.nih.gov/42947345/',5 => array (0 => 'sleep',),),
    array (0 => '',1 => 'Research paper',2 => 'Repetitive transcranial magnetic stimulation affects behavior by biasing endogenous cortical oscillations',3 => '',4 => 'https://docsend.com/view/qbqnzfh',5 => array (0 => 'science',),),
    array (0 => '',1 => 'Research paper',2 => 'Rhythmic TMS causes local entrainment of natural oscillatory signatures',3 => '',4 => 'https://docsend.com/view/7hxdfkn',5 => array (0 => 'science',),),
    array (0 => '',1 => 'Deakin University',2 => 'Transcranial magnetic stimulation in autism (research project)',3 => '',4 => 'https://lifespan.deakin.edu.au/our-research/project/transcranial-magnetic-stimulation-in-autism/',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'Research paper',2 => 'Improved autism behaviors after noninvasive cerebral trans-magnetic stimulation using customized frequency modulation: follow-up mean 24 months',3 => '',4 => 'https://docsend.com/view/jcivixa',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'Research paper',2 => 'The potential of Magnetic Resonant Therapy in children with autism spectrum disorder',3 => '',4 => 'https://docsend.com/view/estvjxa',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'Research paper',2 => 'The speed of alpha-band oscillations predicts the temporal resolution of visual perception',3 => '',4 => 'https://docsend.com/view/sg44t8r',5 => array (0 => 'science',),),
    array (0 => '',1 => 'Research paper',2 => 'EEG analytics for early detection of autism spectrum disorder: a data-driven approach',3 => '',4 => 'https://docsend.com/view/b8zbgr2',5 => array (0 => 'autism',1 => 'science',),),
    array (0 => '',1 => 'Autism Parenting Magazine',2 => 'TMS treatment for autism: what is it and does it work?',3 => '',4 => 'https://www.autismparentingmagazine.com/autism-tms-treatment/',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'Randomized double-blinded pilot study',2 => 'Noninvasive EEG-EKG guided trans-magnetic stimulation at natural resonance frequency in children with autism',3 => '',4 => 'https://docsend.com/view/ivqnpt2',5 => array (0 => 'autism',),),
    array (0 => '2021',1 => 'Autism Research Institute',2 => 'TMS and autism – 2021 research updates (Manuel Casanova, MD)',3 => '',4 => 'https://autism.org/tms-asd-2021/',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'Psychology Today',2 => 'TMS therapy holds promise for autism: complex analysis of brain activity guides novel therapeutics',3 => '',4 => 'https://www.psychologytoday.com/nz/blog/experimentations/202506/tms-therapy-holds-promise-for-autism',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF',2 => 'Assessing and stabilizing aberrant neuroplasticity in autism spectrum disorder: the potential role of TMS',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/B.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF · Trial protocol',2 => 'rTMS in autism spectrum disorder: protocol for a multicentre randomised controlled clinical trial',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/C.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF · Systematic review & meta-analysis',2 => 'Treatment response of TMS in intellectually capable youth and young adults with autism spectrum disorder',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/D.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF · Case series',2 => 'High-frequency rTMS applied to the parietal cortex for low-functioning children with autism spectrum disorder',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/F.pdf',5 => array (0 => 'autism',),),
    array (0 => '2018',1 => 'PDF',2 => 'Exploratory study of rTMS neuromodulation effects on electrocortical measures of performance in an oddball test and behavioral symptoms in autism',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/G.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF',2 => 'Study of the role of TMS on language progress in autism spectrum disorder',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/H.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF',2 => 'Effects of rTMS on children with low-function autism',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/I.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF',2 => 'Noninvasive reduction of neural rigidity alters autistic behaviors in humans',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/J.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF',2 => 'TMS in autism spectrum disorder: challenges, promise, and roadmap for future research',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/K.pdf',5 => array (0 => 'autism',),),
    array (0 => '',1 => 'PDF',2 => 'Safety and tolerability of TMS and tDCS in children: prospective single center evidence from 3.5 million stimulations',3 => '',4 => 'https://novarahc.com/wp-content/uploads/2026/07/L.pdf',5 => array (0 => 'autism',1 => 'science',),),
    array (0 => '',1 => 'Research paper',2 => 'Magnetic Resonance Therapy improves clinical phenotype and EEG alpha power in post-traumatic stress disorder',3 => '',4 => 'https://docsend.com/view/q5t5urp',5 => array (0 => 'ptsd',),),
    array (0 => '',1 => 'Research paper',2 => 'Traumatic brain injury: an EEG point of view',3 => '',4 => 'https://docsend.com/view/ptkdv5g',5 => array (0 => 'tbi',1 => 'science',),),
    array (0 => '',1 => 'Research paper',2 => 'Making waves in the brain: what are oscillations, and why modulating them makes sense for brain injury',3 => '',4 => 'https://docsend.com/view/nx6rmh4',5 => array (0 => 'tbi',1 => 'science',),),
    array (  0 => '2025',  1 => 'Brain and Behavior · Systematic review & meta-analysis',  2 => 'Efficacy and safety of TMS for ADHD: a systematic review and meta-analysis',  3 => 'TMS significantly improved the inattention, hyperactivity/impulsivity, and total symptom scores in ADHD patients with minor adverse events.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/39829146/',  5 =>   array (    0 => 'adhd',  ),),
    array (  0 => '2026',  1 => 'J. Am. Acad. Child & Adolescent Psychiatry · 33 RCTs, 1,049 participants',  2 => 'Noninvasive brain stimulation in ADHD: treatment efficacy and targeting strategies',  3 => 'This meta-analysis supports the therapeutic potential of NIBS in ADHD, revealing domain-specific benefits across different stimulation devices and sites. Although more data are needed, NIBS shows promise as an intervention for ADHD.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/40701403/',  5 =>   array (    0 => 'adhd',  ),),
    array (  0 => '2024',  1 => 'Revista Brasileira de Psiquiatria · 6 RCTs, 169 participants',  2 => 'rTMS for ADHD: a meta-analysis of randomized sham-controlled trials',  3 => 'This review found that rTMS only had therapeutic efficacy for ADHD symptoms (particularly inattention) when targeting the right prefrontal cortex. Further large-scale randomized sham-controlled trials are required to verify our findings.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/38593057/',  5 =>   array (    0 => 'adhd',  ),),
    array (  0 => '2026',  1 => 'Psychiatry Research · 15 double-blind RCTs, 746 participants',  2 => 'Efficacy and safety of noninvasive brain stimulation for ADHD',  3 => 'Meta-analyses of high-level evidence RCTs indicate that NIBS was generally well tolerated and safe. NIBS shows potential for ADHD, but current evidence remains insufficient to support its routine clinical use.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/42772174/',  5 =>   array (    0 => 'adhd',  ),),
    array (  0 => '2021',  1 => 'Journal of Psychiatry & Neuroscience · 18 studies, 311 participants',  2 => 'Noninvasive brain stimulation in children and adults with ADHD',  3 => 'The review and meta-analysis showed limited evidence that 1 to 5 sessions of rTMS and tDCS, mostly of the dlPFC, improved clinical or cognitive measures of ADHD.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/33009906/',  5 =>   array (    0 => 'adhd',  ),),
    array (  0 => '2022',  1 => 'Innovations in Clinical Neuroscience · Review',  2 => 'Use of rTMS in child psychiatry',  3 => 'rTMS is a promising treatment in children and adolescents with psychiatric disorders, although larger, sham-controlled, randomized, controlled trials (RCTs) will be required to definitely demonstrate efficacy, as well as to support a safety profile.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/35958966/',  5 =>   array (    0 => 'adhd',  ),),
    array (  0 => '2023',  1 => 'Biological Psychiatry: CNNI · 25 RCTs, 860 participants',  2 => 'A meta-analysis of transcranial magnetic stimulation in obsessive-compulsive disorder',  3 => 'rTMS is moderately effective for reducing OCD symptom severity. It holds potential to serve as a therapeutic intervention, particularly for patients with OCD who have failed standard treatments and those with comorbid depression.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/37343662/',  5 =>   array (    0 => 'ocd',  ),),
    array (  0 => '2019',  1 => 'American Journal of Psychiatry · Multicenter double-blind RCT',  2 => 'Efficacy and safety of deep TMS for obsessive-compulsive disorder',  3 => 'High-frequency dTMS over the medial prefrontal cortex and anterior cingulate cortex significantly improved OCD symptoms and may be considered as a potential intervention for patients who do not respond adequately to pharmacological and psychological interventions.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/31109199/',  5 =>   array (    0 => 'ocd',  ),),
    array (  0 => '2024',  1 => 'Journal of Psychiatric Research · 4 RCTs, 252 patients',  2 => 'Deep TMS for treatment-resistant OCD: a meta-analysis of randomized-controlled trials',  3 => 'The findings suggest that dTMS demonstrates notable efficacy and safety in treating patients with treatment-resistant OCD compared to sham dTMS, with sustained effectiveness noted throughout the one-month post-treatment period.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/39383715/',  5 =>   array (    0 => 'ocd',  ),),
    array (  0 => '2023',  1 => 'Canadian Journal of Psychiatry · 20 RCTs, 688 patients',  2 => 'rTMS on comorbid anxiety and depression symptoms in OCD',  3 => 'Active rTMS protocol targeting DLPFC is effective in reducing the comorbid anxiety/depression symptoms along with OCD severity.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/35989677/',  5 =>   array (    0 => 'ocd',  ),),
    array (  0 => '2022',  1 => 'Journal of Affective Disorders · 21 studies, 662 patients',  2 => 'rTMS for OCD: a systematic review and pairwise/network meta-analysis',  3 => 'rTMS for OCD was efficacious compared with sham stimulation. LF right dlPFC, HF bilateral dlPFC and LF preSMA stimulation were all efficacious protocols with significant and comparable clinical improvements.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/35041869/',  5 =>   array (    0 => 'ocd',  ),),
    array (  0 => '2026',  1 => 'Revista Brasileira de Psiquiatria · 31 trials',  2 => 'Effects of rTMS on OCD: a systematic review, meta-analysis, and meta-regression',  3 => 'According to our analysis, repetitive transcranial magnetic stimulation is an effective treatment for obsessive-compulsive disorder, particularly when administered to specific targets and at specific frequencies. Nevertheless, the mean clinical impact was negligible.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/41172156/',  5 =>   array (    0 => 'ocd',  ),),
    array (  0 => '2024',  1 => 'International Psychogeriatrics · 143 studies, 5,800 participants',  2 => 'TMS on cognition in MCI, Alzheimer’s disease, related dementias and other cognitive disorders',  3 => 'The reviewed studies provide favorable evidence of improved cognition with TMS across all groups with cognitive impairment. TMS was safe and well tolerated with infrequent serious adverse events.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/38329083/',  5 =>   array (    0 => 'memory',  ),),
    array (  0 => '2025',  1 => 'Journal of NeuroEngineering and Rehabilitation · 31 RCTs',  2 => 'rTMS on immediate and long-term cognition in Alzheimer’s dementia and MCI',  3 => 'rTMS had a positive effect on immediate and long-term cognition in AD and MCI … These findings suggest that rTMS has potential as a promising adjunctive treatment for AD and MCI.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/41398677/',  5 =>   array (    0 => 'memory',  ),),
    array (  0 => '2022',  1 => 'Journal of Neurology · Meta-analysis',  2 => 'TMS in Alzheimer’s disease: efficacy by protocol and degree of personalization',  3 => 'Our results confirm TMS efficacy in improving global cognitive functioning in mild-to-moderate AD patients, but also highlight the flaws of current protocols characteristics, including a possible lack of sufficient personalization in stimulation protocols.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/35781536/',  5 =>   array (    0 => 'memory',  ),),
    array (  0 => '2024',  1 => 'Neurological Sciences · 17 RCTs, 1,161 patients',  2 => 'High-frequency rTMS on global cognition in mild to moderate Alzheimer’s disease',  3 => 'HF-rTMS can improve global cognitive function in elderly patients with mild to moderate AD, which is an effective and safe rehabilitation treatment tool for AD patients.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/37749398/',  5 =>   array (    0 => 'memory',  ),),
    array (  0 => '2020',  1 => 'Neurobiology of Aging · 13 studies, 293 patients',  2 => 'rTMS effects on cognitive enhancement in MCI and Alzheimer’s disease',  3 => 'High-frequency rTMS over the left dorsolateral prefrontal cortex and low-frequency rTMS at the right dorsolateral prefrontal cortex significantly improved memory functions … the effects of 5-30 consecutive rTMS sessions could last for 4-12 weeks.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/31783330/',  5 =>   array (    0 => 'memory',  ),),
    array (  0 => '2025',  1 => 'Journal of Alzheimer’s Disease · Meta-analysis',  2 => 'Characteristics of TMS treatment protocols for Alzheimer’s disease',  3 => 'The results showed significant improvements in global cognitive function, while no significant findings in verbal memory, processing speed and executive function.',  4 => 'https://pubmed.ncbi.nlm.nih.gov/40112319/',  5 =>   array (    0 => 'memory',  ),),
];

$topics = [
    'depression' => ['Depression', '/healthcare-services/depression-therapy/', 'Including treatment-resistant major depression.'],
    'ppd'        => ['Postpartum depression', '/healthcare-services/postpartum-depression-treatment/', 'A non-medication option for new mothers.'],
    'ptsd'       => ['PTSD', '/healthcare-services/ptsd-treatment-with-mert/', 'Veterans, first responders and trauma survivors.'],
    'anxiety'    => ['Anxiety', '/healthcare-services/anxiety-treatment/', 'When worry won’t switch off.'],
    'autism'     => ['Autism', '/healthcare-services/autism-therapy/', 'EEG-guided support for children and adults.'],
    'tbi'        => ['Brain injury & concussion', '/healthcare-services/traumatic-brain-injury-treatment/', 'Lingering symptoms after TBI or concussion.'],
    'sleep'      => ['Sleep', '/healthcare-services/sleep-disorders-treatment/', 'Insomnia and poor sleep quality.'],
    'adhd'       => ['ADHD', '/healthcare-services/adhd-treatment/', 'Focus and impulse control in children and adults.'],
    'ocd'        => ['OCD', '/healthcare-services/ocd-treatment/', 'Intrusive thoughts and compulsions.'],
    'memory'     => ['Memory & cognition', '/healthcare-services/memory-cognitive-decline-treatment/', 'Memory loss, MCI and early dementia.'],
    'science'    => ['Brain science & EEG', '/healthcare-services/magnetic-eresonance-therapy/', 'How brain rhythms and MeRT work.'],
];
$counts = array_fill_keys(array_keys($topics), 0);
foreach ($library as $s) foreach ($s[5] as $t) $counts[$t]++;
$quoted = count(array_filter($library, fn($s) => $s[3] !== ''));

$facts = [
    [count($library), 'Studies, reviews & articles'],
    [$quoted, 'With key findings quoted'],
    [count($topics), 'Research areas'],
    ['2008', 'Year TMS was first FDA-cleared for depression'],
];

$reading = [
    ['FDA-cleared vs. off-label', 'TMS is FDA-cleared for major depressive disorder and OCD. Its use for autism, PTSD, brain injury, anxiety and sleep is off-label.'],
    ['Evidence varies by condition', 'Depression has the deepest research base. For other conditions results are promising but studies are smaller, and some show mixed results.'],
    ['Your results are your own', 'Studies report group averages. Your clinician will explain what the evidence means for you, based on your brain map and history.'],
];

/* ---------- Structured data ---------- */
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'CollectionPage',
            '@id'         => $page['url'] . '#webpage',
            'url'         => $page['url'],
            'name'        => $page['title'],
            'description' => $page['desc'],
            'isPartOf'    => ['@id' => $site['url'] . '#website'],
            'about'       => [['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS)'], ['@type' => 'MedicalTherapy', 'name' => 'Magnetic eResonance Therapy (MeRT)']],
            'primaryImageOfPage' => $page['image'],
            'mainEntity'  => [
                '@type' => 'ItemList',
                'numberOfItems' => count($library),
                'itemListElement' => array_map(fn($s, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'item' => array_filter(['@type' => 'ScholarlyArticle', 'name' => $s[2], 'url' => $s[4], 'datePublished' => $s[0] ?: null])], $library, array_keys($library)),
            ],
        ],
        [
            '@type'     => 'MedicalClinic',
            '@id'       => $site['url'] . '#clinic',
            'name'      => $site['name'],
            'url'       => $site['url'],
            'logo'      => $site['logo'],
            'telephone' => $site['phone_raw'],
            'address'   => ['@type' => 'PostalAddress', 'streetAddress' => '5501 Cabrera Dr Suite 503', 'addressLocality' => 'Sugar Land', 'addressRegion' => 'TX', 'postalCode' => '77479', 'addressCountry' => 'US'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Research', 'item' => $page['url']],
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
        .filter-btn[aria-pressed="true"] { background: #061a35; color: #fff; box-shadow: none; }
        .filter-btn[aria-pressed="true"] span { background: rgba(255,255,255,.15); color: #fff; }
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
<section class="relative isolate overflow-hidden bg-sand-50 pb-16 pt-36 sm:pt-44 lg:pb-20" aria-labelledby="research-title">
    <div class="pointer-events-none absolute -right-40 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-40 top-64 -z-10 h-[420px] w-[420px] rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute inset-x-0 top-[17rem] -z-10 h-24 w-full opacity-60 sm:top-[21rem]" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path class="eeg-path" d="M0 60 H180 L200 40 L215 82 L232 22 L250 98 L268 50 L284 66 L300 60 H520 L536 52 L548 70 L560 60 H700 L716 30 L730 96 L746 12 L764 108 L780 44 L796 72 L812 60 H1040 L1056 48 L1068 74 L1082 60 H1220 L1238 38 L1252 86 L1268 28 L1284 92 L1300 60 H1440" stroke="#3ec4b2" stroke-opacity=".35" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid items-end gap-10 lg:grid-cols-12">
            <h1 id="research-title" class="lg:col-span-7">
                <span class="hero-in flex items-center gap-4 text-xs font-bold uppercase tracking-[0.28em] text-teal-600 sm:text-sm">
                    <span class="h-px w-10 bg-teal-500" aria-hidden="true"></span>
                    Research library
                </span>
                <span class="hero-in mt-7 block text-balance font-display text-[3rem] font-normal leading-[1] tracking-[-0.03em] text-brand-950 [animation-delay:.1s] sm:text-7xl lg:text-[5.5rem]">
                    The science behind <em class="text-teal-600">MeRT &amp; TMS.</em>
                </span>
            </h1>
            <div class="hero-in [animation-delay:.2s] lg:col-span-5 lg:pb-3">
                <p class="text-lg leading-relaxed text-slate-600">Our care is grounded in evidence. Browse the studies, reviews and articles behind brain stimulation for depression, PTSD, autism, brain injury and more, with the authors’ own conclusions and a link to every source.</p>
                <a href="#library" class="group mt-7 inline-flex items-center gap-3 rounded-full bg-brand-700 py-2 pl-6 pr-2 font-bold text-white transition hover:bg-brand-800">
                    Browse the research
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 transition group-hover:translate-y-0.5"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l6.75-6.75M12 19.5l-6.75-6.75"/></svg></span>
                </a>
            </div>
        </div>

        <dl class="hero-in mt-14 grid grid-cols-2 overflow-hidden rounded-[2rem] bg-white shadow-soft ring-1 ring-brand-900/5 [animation-delay:.3s] lg:mt-16 lg:grid-cols-4">
            <?php foreach ($facts as $i => [$v, $l]): ?>
            <div class="p-6 sm:p-8 <?= $i % 2 ? 'border-l border-brand-900/5' : '' ?> <?= $i >= 2 ? 'border-t border-brand-900/5 lg:border-t-0' : '' ?> <?= $i === 2 ? 'lg:border-l' : '' ?>">
                <dt class="sr-only"><?= e($l) ?></dt>
                <dd class="font-display text-4xl text-brand-950 sm:text-5xl"><?= e($v) ?></dd>
                <dd class="mt-2 text-sm text-slate-500"><?= e($l) ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<!-- ===================== Reading the research ===================== -->
<section class="bg-white py-20 lg:py-24" aria-labelledby="read-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('How to read the research', 'Honest, in context'); ?>
        <div class="mt-10 grid gap-10 lg:grid-cols-12">
            <h2 id="read-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:col-span-5">Promising science, <em class="text-teal-600">clearly labeled.</em></h2>
            <ol class="grid gap-5 sm:grid-cols-3 lg:col-span-7" data-stagger>
                <?php foreach ($reading as $i => [$t, $d]): ?>
                <li class="reveal rounded-[1.75rem] bg-sand-50 p-6 ring-1 ring-brand-900/5">
                    <span class="font-display text-3xl text-teal-600">0<?= $i + 1 ?></span>
                    <p class="mt-3 font-semibold text-brand-950"><?= e($t) ?></p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= e($d) ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- ===================== Library ===================== -->
<section id="library" class="scroll-mt-24 bg-sand-50 py-20 lg:py-28" aria-labelledby="lib-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Research library', count($library) . ' studies & articles'); ?>
        <div class="mt-10 grid items-end gap-6 lg:grid-cols-12">
            <h2 id="lib-title" class="reveal text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl lg:col-span-7">Find research <em class="text-teal-600">by condition.</em></h2>
            <label class="reveal relative block lg:col-span-5">
                <span class="sr-only">Search the research</span>
                <svg class="pointer-events-none absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input id="lib-search" type="search" placeholder="Search titles, journals or findings" class="w-full rounded-full border-0 bg-white py-4 pl-14 pr-5 text-brand-950 shadow-sm ring-1 ring-brand-900/10 placeholder:text-slate-400 focus:ring-2 focus:ring-teal-500">
            </label>
        </div>

        <!-- Filters -->
        <div class="sticky top-24 z-30 -mx-4 mt-8 bg-sand-50/90 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
            <div class="flex gap-2 overflow-x-auto pb-1 [scrollbar-width:none] lg:flex-wrap" role="group" aria-label="Filter by condition">
                <?php foreach (array_merge(['all' => ['All research', null]], $topics) as $key => [$name]): $n = $key === 'all' ? count($library) : $counts[$key]; ?>
                <button type="button" data-filter="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>" class="filter-btn inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold text-brand-800 ring-1 ring-brand-900/10 transition hover:ring-brand-700">
                    <?= e($name) ?> <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs text-brand-700"><?= $n ?></span>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <ul id="lib-list" class="mt-6 grid gap-4 md:grid-cols-2">
            <?php foreach ($library as $i => [$year, $source, $title, $finding, $url, $tps]): $pdf = str_contains($url, '.pdf'); ?>
            <li class="lib-item" data-topics="<?= e(implode(' ', $tps)) ?>" data-text="<?= e(strtolower($title . ' ' . $source . ' ' . $finding)) ?>">
                <article class="flex h-full flex-col rounded-[1.75rem] bg-white p-6 ring-1 ring-brand-900/5 transition hover:shadow-soft sm:p-7">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <?php foreach ($tps as $t): ?><span class="rounded-full bg-teal-50 px-2.5 py-1 font-bold text-teal-700"><?= e($topics[$t][0]) ?></span><?php endforeach; ?>
                        <span class="ml-auto font-semibold text-slate-400"><?= e(trim(($year ? $year . ' · ' : '') . $source)) ?></span>
                    </div>
                    <h3 class="mt-4 font-display text-xl leading-snug text-brand-950"><?= e($title) ?></h3>
                    <?php if ($finding): ?>
                    <blockquote class="mt-4 border-l-2 border-teal-300 pl-4 text-sm leading-relaxed text-slate-600">“<?= e($finding) ?>”</blockquote>
                    <?php endif; ?>
                    <a <?= link_attrs($url) ?> class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-bold text-brand-700 hover:text-teal-600"><?= $pdf ? 'Open PDF' : 'Read the source' ?> ↗<span class="sr-only"> (<?= e($title) ?>)</span></a>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
        <p id="lib-empty" class="mt-10 hidden rounded-[1.75rem] bg-white p-8 text-center text-slate-500 ring-1 ring-brand-900/5">No research matches your search. Try a different word or <button type="button" id="lib-reset" class="font-bold text-brand-700 underline underline-offset-4">show all research</button>.</p>
        <div class="mt-10 text-center">
            <button type="button" id="lib-more" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-brand-800 ring-1 ring-brand-900/15 transition hover:ring-brand-700">Show more research</button>
        </div>
        <p class="mt-10 text-center text-xs leading-relaxed text-slate-500">Quotes are taken from each study’s published abstract or conclusions. Links open the original source. Listing a study does not mean its findings apply to every patient.</p>
    </div>
</section>

<!-- ===================== Explore by condition ===================== -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="cond-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php section_label('Explore by condition', 'Treatment pages'); ?>
        <h2 id="cond-title" class="reveal mt-10 max-w-2xl text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] text-brand-950 sm:text-5xl">From research <em class="text-teal-600">to real care.</em></h2>
        <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
            <?php foreach ($topics as $key => [$name, $href, $blurb]): if (!$href) continue; ?>
            <li class="reveal">
                <a href="<?= e($href) ?>" class="group flex h-full flex-col rounded-[1.75rem] bg-sand-50 p-6 ring-1 ring-brand-900/5 transition hover:-translate-y-1 hover:bg-brand-950 hover:text-white">
                    <span class="text-xs font-bold text-teal-600 group-hover:text-teal-300"><?= $counts[$key] ?> studies &amp; articles</span>
                    <span class="mt-3 font-display text-2xl text-brand-950 group-hover:text-white"><?= e($name) ?></span>
                    <span class="mt-2 text-sm leading-relaxed text-slate-600 group-hover:text-white/70"><?= e($blurb) ?></span>
                    <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-bold text-brand-700 group-hover:text-teal-300">Learn more <?= $arrow ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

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
    // Research library: filter, search, show more
    (() => {
        const items = [...document.querySelectorAll('.lib-item')];
        const btns = document.querySelectorAll('.filter-btn');
        const search = document.getElementById('lib-search');
        const more = document.getElementById('lib-more');
        const empty = document.getElementById('lib-empty');
        const STEP = 12;
        let topic = 'all', limit = STEP;
        const render = () => {
            const q = search.value.trim().toLowerCase();
            const match = items.filter(li => (topic === 'all' || li.dataset.topics.split(' ').includes(topic)) && (!q || li.dataset.text.includes(q)));
            items.forEach(li => li.hidden = true);
            match.slice(0, limit).forEach(li => li.hidden = false);
            const left = match.length - limit;
            more.hidden = left <= 0;
            more.textContent = 'Show ' + Math.min(left, STEP) + ' more (' + left + ' left)';
            empty.classList.toggle('hidden', match.length > 0);
        };
        btns.forEach(b => b.addEventListener('click', () => {
            topic = b.dataset.filter; limit = STEP;
            btns.forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
            render();
        }));
        search.addEventListener('input', () => { limit = STEP; render(); });
        more.addEventListener('click', () => { limit += STEP; render(); });
        document.getElementById('lib-reset').addEventListener('click', () => { search.value = ''; btns[0].click(); });
        const hash = location.hash.slice(1);
        const pre = [...btns].find(b => b.dataset.filter === hash);
        pre ? pre.click() : render();
    })();
</script>
<?php include __DIR__ . '/partials/booking.php'; ?>
</body>
</html>
