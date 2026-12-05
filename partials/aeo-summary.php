<?php
/**
 * Novara Healthcare — Reusable AEO & GEO "Quick Answer / At a Glance" block.
 * Designed for Featured Snippets, Google AI Overviews, and Generative Search (GEO).
 *
 * Expected $aeo keys:
 *   'bg'       => 'bg-sand-50' | 'bg-white' (optional, default 'bg-sand-50')
 *   'label'    => 'Quick Answer · At a Glance'
 *   'right'    => 'Sugar Land, TX & Gambrills, MD'
 *   'question' => 'Question-style H2 for AEO'
 *   'answer'   => 'Concise 40-65 word direct answer paragraph.'
 *   'facts'    => [ ['Label', 'Value'], ... ] (3-4 structured items)
 *   'cta'      => ['Bold CTA Label', '#consult'] (optional)
 *   'cta2'     => ['Secondary CTA', '/tms-quiz/'] (optional)
 */
$norm = $aeo ?? [];
if (!empty($aeoSummary) && is_array($aeoSummary)) {
    $norm = [
        'bg'       => $aeoSummary['bg'] ?? null,
        'label'    => $aeoSummary['eyebrow'] ?? ($aeoSummary['label'] ?? null),
        'right'    => $aeoSummary['right'] ?? null,
        'question' => $aeoSummary['title'] ?? ($aeoSummary['question'] ?? null),
        'answer'   => $aeoSummary['summary'] ?? ($aeoSummary['answer'] ?? null),
        'facts'    => $aeoSummary['facts'] ?? null,
    ];
    if (!empty($aeoSummary['primaryCta']) && count($aeoSummary['primaryCta']) === 2) {
        [$p0, $p1] = $aeoSummary['primaryCta'];
        $norm['cta'] = (str_starts_with($p0, '#') || str_starts_with($p0, '/')) ? [$p1, $p0] : [$p0, $p1];
    }
    if (!empty($aeoSummary['secondaryCta']) && count($aeoSummary['secondaryCta']) === 2) {
        [$s0, $s1] = $aeoSummary['secondaryCta'];
        $norm['cta2'] = (str_starts_with($s0, '#') || str_starts_with($s0, '/')) ? [$s1, $s0] : [$s0, $s1];
    }
    $norm = array_filter($norm, fn($v) => $v !== null);
}
$a = $norm + [
    'bg'       => 'bg-sand-50',
    'label'    => 'Quick Answer · Clinical Overview',
    'right'    => 'Sugar Land, TX & Gambrills, MD',
    'question' => '',
    'answer'   => '',
    'facts'    => [],
    'cta'      => ['Book Your Free Consultation', '#consult'],
    'cta2'     => null,
];
$esc = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
<!-- ===================== AEO / GEO Quick Answer ===================== -->
<section class="aeo-summary <?= $esc($a['bg']) ?> border-b border-brand-900/5 py-12 lg:py-16" aria-labelledby="aeo-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="rounded-[2rem] bg-white p-7 shadow-soft ring-1 ring-brand-900/10 sm:p-10">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-900/10 pb-4 text-[11px] font-bold uppercase tracking-[0.24em] text-teal-700">
                <p class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-teal-500" aria-hidden="true"></span><?= $esc($a['label']) ?></p>
                <?php if ($a['right'] !== ''): ?><p class="text-slate-500"><?= $esc($a['right']) ?></p><?php endif; ?>
            </div>
            <div class="mt-6 grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <h2 id="aeo-title" class="text-balance font-display text-2xl font-normal leading-snug text-brand-950 sm:text-3xl"><?= $a['question'] ?></h2>
                    <p class="aeo-answer mt-3 text-base leading-relaxed text-slate-700 sm:text-[17px]"><?= $a['answer'] ?></p>
                    <?php if (!empty($a['cta'])): ?>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="<?= $esc($a['cta'][1]) ?>" class="group inline-flex items-center gap-2.5 rounded-full bg-brand-700 py-2 pl-6 pr-2 text-sm font-extrabold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800">
                            <?= $esc($a['cta'][0]) ?>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-400 text-brand-950 transition group-hover:translate-x-0.5">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                            </span>
                        </a>
                        <?php if (!empty($a['cta2'])): ?>
                        <a href="<?= $esc($a['cta2'][1]) ?>" class="inline-flex items-center gap-2 rounded-full bg-sand-50 px-5 py-3 text-sm font-extrabold text-brand-900 ring-1 ring-brand-900/15 transition hover:bg-teal-50 hover:ring-teal-500"><?= $esc($a['cta2'][0]) ?></a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($a['facts'])): ?>
                <dl class="grid gap-3 sm:grid-cols-2 lg:col-span-5">
                    <?php foreach ($a['facts'] as [$k, $v]): ?>
                    <div class="rounded-2xl bg-sand-50 p-4 ring-1 ring-brand-900/5">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-700"><?= $esc($k) ?></dt>
                        <dd class="mt-1 text-sm font-semibold leading-snug text-brand-950"><?= $esc($v) ?></dd>
                    </div>
                    <?php endforeach; ?>
                </dl>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
