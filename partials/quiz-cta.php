<?php
/**
 * "Take the TMS & MeRT quiz" banner. Include it between sections:
 *   $quizCta = ['bg' => 'bg-white', 'title' => '…', 'text' => '…'];  (all optional)
 *   include __DIR__ . '/partials/quiz-cta.php';
 * 'bg' should match the section that follows so the banner sits on one colour.
 */
$qc = ($quizCta ?? []) + [
    'bg'    => 'bg-white',
    'title' => 'Not sure if TMS or MeRT <em class="text-teal-300">is right for you?</em>',
    'text'  => 'Answer 8 quick questions about your symptoms and treatment history to see whether TMS or MeRT may be worth exploring, then book a free consultation if you’d like to talk it through.',
];
?>
<!-- ===================== Quiz CTA ===================== -->
<section class="<?= $qc['bg'] ?> px-3 pt-16 sm:px-5 lg:pt-20" aria-labelledby="quiz-cta-title">
    <div class="reveal relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] bg-brand-950 px-6 py-10 text-white sm:px-12 sm:py-12" data-anim="zoom">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-teal-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative grid items-center gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">
                    <span class="h-2 w-2 rounded-full bg-teal-300" aria-hidden="true"></span>Free 2-minute pre-screening
                </p>
                <h2 id="quiz-cta-title" class="mt-4 text-balance font-display text-3xl font-normal leading-tight sm:text-4xl"><?= $qc['title'] ?></h2>
                <p class="mt-4 max-w-2xl leading-relaxed text-brand-100/80"><?= $qc['text'] ?></p>
            </div>
            <div class="flex flex-col items-start gap-3 lg:col-span-4 lg:items-end">
                <a href="/tms-quiz/" class="group inline-flex items-center gap-3 rounded-full bg-white py-2 pl-6 pr-2 font-bold text-brand-950 shadow-soft transition hover:bg-teal-100">
                    Take the free quiz
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-700 text-white transition group-hover:translate-x-0.5">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                    </span>
                </a>
                <p class="text-sm text-white/55">8 questions · Answers stay private</p>
            </div>
        </div>
    </div>
</section>
