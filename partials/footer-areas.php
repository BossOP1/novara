<?php
/**
 * Shared "Areas We Serve" collapsible dropdown rendered inside site footers.
 * Lists all 30 nearby PIN/ZIP service pages grouped under primary clinics (77479 TX & 21054 MD).
 */
require __DIR__ . '/areas-data.php';
$txAreas = array_filter($areasServed, fn($a) => $a['hub'] === 'tx');
$mdAreas = array_filter($areasServed, fn($a) => $a['hub'] === 'md');
$faEsc = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<div class="border-b border-brand-900/10 py-6">
    <details class="group rounded-[1.5rem] bg-white ring-1 ring-brand-900/10 transition">
        <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-6">
            <div class="flex flex-wrap items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-50 text-teal-700 ring-1 ring-teal-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                </span>
                <span class="font-display text-lg text-brand-950">Areas We Serve</span>
                <span class="rounded-full bg-sand-50 px-3 py-1 text-xs font-bold text-slate-600 ring-1 ring-brand-900/5">30 nearby TX (77479) &amp; MD (21054) communities</span>
            </div>
            <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-brand-700">
                <span class="group-open:hidden">Browse ZIP Codes</span>
                <span class="hidden group-open:inline">Hide ZIP Codes</span>
                <svg class="h-4 w-4 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </span>
        </summary>
        <div class="grid gap-8 border-t border-brand-900/10 px-5 py-6 sm:px-6 lg:grid-cols-2">
            <div>
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.22em] text-teal-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-500" aria-hidden="true"></span>
                    Served from Sugar Land, TX (77479)
                </p>
                <ul class="mt-3 grid grid-cols-1 gap-x-4 gap-y-2 text-xs sm:grid-cols-2">
                    <?php foreach ($txAreas as $aSlug => $aInfo): ?>
                    <li><a href="/areas-served/<?= $faEsc($aSlug) ?>/" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 font-semibold text-brand-900 transition hover:bg-sand-50 hover:text-teal-700"><span><?= $faEsc($aInfo['city']) ?> (<?= $faEsc($aInfo['zip']) ?>)</span><span class="text-[11px] font-medium text-slate-400"><?= $faEsc($aInfo['distance']) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.22em] text-teal-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-500" aria-hidden="true"></span>
                    Served from Gambrills, MD (21054)
                </p>
                <ul class="mt-3 grid grid-cols-1 gap-x-4 gap-y-2 text-xs sm:grid-cols-2">
                    <?php foreach ($mdAreas as $aSlug => $aInfo): ?>
                    <li><a href="/areas-served/<?= $faEsc($aSlug) ?>/" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 font-semibold text-brand-900 transition hover:bg-sand-50 hover:text-teal-700"><span><?= $faEsc($aInfo['city']) ?> (<?= $faEsc($aInfo['zip']) ?>)</span><span class="text-[11px] font-medium text-slate-400"><?= $faEsc($aInfo['distance']) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="border-t border-brand-900/10 pt-5 lg:col-span-2">
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.22em] text-teal-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-500" aria-hidden="true"></span>
                    Popular Treatment &amp; “Near Me” Guides
                </p>
                <ul class="mt-3 flex flex-wrap gap-2 text-xs">
                    <?php foreach ([
                        ['TMS Therapy Near Me', '/tms-therapy-near-me/'],
                        ['MeRT Therapy Near Me', '/mert-therapy-near-me/'],
                        ['Autism Treatment Near Me', '/autism-treatment-near-me/'],
                        ['Depression Treatment Near Me', '/depression-treatment-near-me/'],
                        ['PTSD Treatment Near Me', '/ptsd-treatment-near-me/'],
                        ['Anxiety Treatment Near Me', '/anxiety-treatment-near-me/'],
                        ['OCD Treatment Near Me', '/ocd-treatment-near-me/'],
                        ['ADHD Treatment Near Me', '/adhd-treatment-near-me/'],
                        ['TBI Treatment Near Me', '/tbi-treatment-near-me/'],
                        ['Sleep Disorder Treatment Near Me', '/sleep-disorder-treatment-near-me/'],
                        ['qEEG Brain Mapping Near Me', '/qeeg-brain-mapping-near-me/'],
                        ['TMS Insurance Coverage', '/tms-covered-by-insurance/'],
                        ['TRICARE & PTSD Benefits', '/tricare-insurance/'],
                        ['MeRT Therapy Cost', '/mert-therapy-cost/'],
                        ['Houston TX TMS Clinic', '/tms-clinic-houston-texas/'],
                        ['Gambrills MD TMS Clinic', '/tms-clinic-gambrills-maryland/'],
                        ['Mental Health Clinic Near Me', '/mental-health-clinic-near-me/'],
                        ['Dementia & Memory Care Near Me', '/dementia-cognitive-treatment-near-me/'],
                        ['Parkinson’s Adjunctive Care', '/healthcare-services/parkinsons-treatment/'],
                    ] as [$kLabel, $kHref]): ?>
                    <li><a href="<?= $faEsc($kHref) ?>" class="inline-flex rounded-full bg-sand-50 px-3.5 py-1.5 font-semibold text-brand-900 ring-1 ring-brand-900/10 transition hover:bg-brand-700 hover:text-white"><?= $faEsc($kLabel) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </details>
</div>
<div class="tmslist-badge" style="display:flex;justify-content:center;padding:20px 0 4px"><a href="https://tmslist.com/clinic/novara-healthcare-sugar-land-tx/" title="Novara Healthcare on TMS List" style="display:inline-block;line-height:0"><img src="https://tmslist.com/badge/novara-healthcare-sugar-land-tx.svg?type=verified&amp;layout=pill" width="192" height="40" alt="Novara Healthcare is a verified TMS clinic on TMS List" loading="lazy" style="border:0;max-width:100%;height:auto"></a></div>
<?php include __DIR__ . '/consult-popup.php'; ?>
