<?php
/**
 * Master dataset for Novara Healthcare's 16 Condition × Primary Location pages:
 * 8 top conditions × Sugar Land / Houston, TX (77479) + 8 × Gambrills / DC Metro, MD (21054).
 */
require __DIR__ . '/areas-data.php';

$condProfiles = [
    'tms-depression-treatment' => [
        'name'      => 'Depression & Treatment-Resistant MDD',
        'short'     => 'Depression',
        'therapy'   => 'FDA-Cleared TMS & qEEG-Guided MeRT',
        'fda'       => 'Repetitive TMS is FDA-cleared for adult Major Depressive Disorder (MDD) when prior medications have not provided enough relief.',
        'core_url'  => '/healthcare-services/depression-therapy/',
        'img'       => '/assets/img/depression/dep-hope-sunlight.jpg',
        'alt'       => 'Patient enjoying brighter mornings after depression treatment at Novara Healthcare',
        'summary'   => 'When daily antidepressant pills fail or trigger unwanted side effects, our clinicians use targeted Apollo TMS pulses (and resting qEEG-guided MeRT protocols where indicated) to reactivate mood-regulating left prefrontal circuitry without sedation.',
        'symptoms'  => ['Persistent sadness or emotional numbness', 'Low energy, fatigue, and lost motivation', 'Brain fog, poor concentration, and indecision', 'Medication intolerance or SSRI/SNRI plateau'],
    ],
    'autism-mert-therapy' => [
        'name'      => 'Autism Spectrum Disorder (ASD)',
        'short'     => 'Autism',
        'therapy'   => 'qEEG-Guided MeRT & Sensory-Friendly Care',
        'fda'       => 'Apollo TMS equipment is FDA-cleared; personalized MeRT protocols for autism spectrum disorder are provided off-label under physician supervision.',
        'core_url'  => '/healthcare-services/autism-therapy/',
        'img'       => '/assets/img/autism/aut-family-play.jpg',
        'alt'       => 'Child playing happily in sensory-friendly therapy space supporting autism MeRT care',
        'summary'   => 'Founded by parents whose son progressed remarkably with MeRT, our clinic evaluates each child or adult via a gentle 10-minute qEEG scan before designing calm weekday brain-stimulation sessions that work alongside ABA, speech, and OT.',
        'symptoms'  => ['Delayed verbal communication or eye contact', 'Sensory overwhelm and rigid daily transitions', 'Disrupted sleep onset or frequent night waking', 'Supporting focus alongside existing ABA therapy'],
    ],
    'ptsd-treatment' => [
        'name'      => 'PTSD & Trauma Recovery',
        'short'     => 'PTSD',
        'therapy'   => 'Individualized qEEG-Guided MeRT',
        'fda'       => 'Standard TMS is FDA-cleared for adult MDD and OCD; personalized MeRT protocols for PTSD are off-label and supported by published veteran studies.',
        'core_url'  => '/healthcare-services/ptsd-treatment-with-mert/',
        'img'       => '/assets/img/ptsd/ptsd-lake-calm.jpg',
        'alt'       => 'Calm sunlit water symbolizing trauma relief and PTSD support at Novara Healthcare',
        'summary'   => 'Supporting veterans, active-duty military, first responders, and trauma survivors with passive quantitative EEG mapping and targeted alpha-frequency neuromodulation—no prolonged exposure re-living required.',
        'symptoms'  => ['Hypervigilance, startle reflex, and chronic irritability', 'Nightmares and fragmented, non-restorative sleep', 'Emotional detachment and intrusive trauma memories', 'Overlapping combat or occupational depression'],
    ],
    'anxiety-treatment' => [
        'name'      => 'Anxiety Disorders & Persistent Worry',
        'short'     => 'Anxiety',
        'therapy'   => 'Brain Mapping & Neuromodulation',
        'fda'       => 'rTMS is FDA-cleared for major depression and OCD; individualized MeRT and targeted stimulation for generalized anxiety are provided off-label.',
        'core_url'  => '/healthcare-services/anxiety-treatment/',
        'img'       => '/assets/img/anxiety/anx-sea-calm.jpg',
        'alt'       => 'Serene coastal horizon representing calm nervous system balance after anxiety care',
        'summary'   => 'Using resting qEEG insights to spot overactive right-hemisphere or high-beta stress signatures, our clinical team customizes non-drug neuromodulation aimed at quieting racing thoughts and physical tension.',
        'symptoms'  => ['Relentless worry, panic spikes, and restlessness', 'Stress-driven insomnia and difficulty unwinding', 'Medication sensitivity to SSRIs or benzodiazepines', 'Co-occurring anxious distress with depression'],
    ],
    'ocd-tms-treatment' => [
        'name'      => 'Obsessive-Compulsive Disorder (OCD)',
        'short'     => 'OCD',
        'therapy'   => 'FDA-Cleared OCD TMS & Personalized Protocols',
        'fda'       => 'Deep and repetitive TMS protocols carry FDA clearance for adult OCD as an adjunct when medications and ERP therapy leave persistent symptoms.',
        'core_url'  => '/healthcare-services/ocd-treatment/',
        'img'       => '/assets/img/ocd/ocd-window-night.jpg',
        'alt'       => 'Calm evening light inside a quiet room representing OCD symptom relief',
        'summary'   => 'Targeting cortico-striato-thalamo-cortical circuits linked with intrusive thoughts and compulsive rituals, TMS helps reduce symptom intensity alongside Exposure and Response Prevention (ERP) therapy.',
        'symptoms'  => ['Intrusive, unwanted repetitive thoughts or urges', 'Time-consuming checking, counting, or cleaning rituals', 'Inadequate response to SSRIs alone', 'Supporting greater progress in ERP counseling'],
    ],
    'adhd-mert-treatment' => [
        'name'      => 'ADHD & Executive Focus',
        'short'     => 'ADHD',
        'therapy'   => 'qEEG Brain Mapping & MeRT',
        'fda'       => 'Equipment is FDA-cleared; personalized MeRT protocols targeting ADHD attention networks are off-label under physician supervision.',
        'core_url'  => '/healthcare-services/adhd-treatment/',
        'img'       => '/assets/img/adhd/adhd-homework.jpg',
        'alt'       => 'Focused student working calmly at desk supported by non-drug ADHD brainwave care',
        'summary'   => 'For children, college students, and adults seeking alternatives or additions to stimulant medication, quantitative EEG identifies theta/beta dysregulation before delivering tailored non-invasive pulses.',
        'symptoms'  => ['Difficulty sustaining task focus and organization', 'Stimulant side effects such as appetite loss or insomnia', 'Impulsivity and emotional dysregulation', 'Evening restlessness and executive fatigue'],
    ],
    'tbi-concussion-treatment' => [
        'name'      => 'Traumatic Brain Injury (TBI) & Concussion',
        'short'     => 'TBI & Concussion',
        'therapy'   => 'qEEG-Guided MeRT Recovery Support',
        'fda'       => 'Apollo TMS devices are FDA-cleared; MeRT neuromodulation for lingering concussion and TBI symptoms is off-label and individualized.',
        'core_url'  => '/healthcare-services/traumatic-brain-injury-treatment/',
        'img'       => '/assets/img/tbi/tbi-summit.jpg',
        'alt'       => 'Hiker looking across mountain overlook representing post-concussion recovery and brain clarity',
        'summary'   => 'Blast exposure, sports concussions, and car accidents frequently leave slow-wave delta/theta shifts visible on qEEG. MeRT targets affected cortical rhythms to support clarity, sleep, headaches, and mood.',
        'symptoms'  => ['Post-concussive headaches and light/noise sensitivity', 'Working-memory slips and slowed mental processing', 'Mood volatility following sports or veteran head injury', 'Persistent sleep disruption months post-injury'],
    ],
    'sleep-insomnia-treatment' => [
        'name'      => 'Sleep Disorders & Chronic Insomnia',
        'short'     => 'Sleep Disorders',
        'therapy'   => 'Brain Rhythm Restoration via MeRT',
        'fda'       => 'Equipment is FDA-cleared; MeRT protocols for primary insomnia and circadian dysregulation are off-label clinical therapies.',
        'core_url'  => '/healthcare-services/sleep-disorders-treatment/',
        'img'       => '/assets/img/sleep/sleep-morning.jpg',
        'alt'       => 'Rested person waking peacefully in soft morning sunlight after sleep support',
        'summary'   => 'Because healthy sleep depends on synchronized alpha and slow-wave cortical transitions, quantitative EEG-guided neuromodulation targets the underlying hyperarousal keeping patients awake at night without sleeping-pill hangover.',
        'symptoms'  => ['Difficulty falling asleep due to racing thoughts', 'Waking multiple times nightly and daytime fatigue', 'Shift-work or post-trauma circadian disruption', 'Insomnia paired with anxiety, PTSD, or autism'],
    ],
];

$condLocPages = [];
foreach (['tx', 'md'] as $hubKey) {
    $hubPathPrefix = $hubKey === 'tx' ? 'locations/houston-sugar-land-tx/' : 'locations/washington-dc-metro/';
    $hubDir = $hubKey === 'tx' ? 'sugar-land-' : 'gambrills-';
    foreach ($condProfiles as $cSlug => $cp) {
        $key = $hubDir . $cSlug;
        $shortPhp = match ($cSlug) {
            'tms-depression-treatment' => $hubDir . 'depression.php',
            'autism-mert-therapy'      => $hubDir . 'autism.php',
            'ptsd-treatment'           => $hubDir . 'ptsd.php',
            'anxiety-treatment'        => $hubDir . 'anxiety.php',
            'ocd-tms-treatment'        => $hubDir . 'ocd.php',
            'adhd-mert-treatment'      => $hubDir . 'adhd.php',
            'tbi-concussion-treatment' => $hubDir . 'tbi.php',
            'sleep-insomnia-treatment' => $hubDir . 'sleep.php',
        };
        $condLocPages[$key] = [
            'key'       => $key,
            'php_file'  => 'condloc/' . $shortPhp,
            'path'      => $hubPathPrefix . $cSlug . '/',
            'hub'       => $hubKey,
            'cond_slug' => $cSlug,
            'cond'      => $cp,
        ];
    }
}
