<?php
/**
 * Novara Healthcare — Reusable CRO Consultation Form Section (#consult).
 * Included on every page that does not already embed a LeadConnector / native form,
 * ensuring 100% of pages have a visible conversion form, bold CTAs, and trust signals.
 *
 * Optional $consultCfg:
 *   'bg'      => outer wrapper bg class (default 'bg-white')
 *   'eyebrow' => small label (default 'Free Consultation · No Obligation')
 *   'title'   => display H2 HTML (default 'Ready to take the <em class="text-teal-300">next step?</em>')
 *   'text'    => supporting paragraph
 */
$cc = ($consultCfg ?? []) + [
    'bg'      => 'bg-white',
    'eyebrow' => 'Free Consultation · No Obligation',
    'title'   => 'Ready to take the <em class="text-teal-300">next step?</em>',
    'text'    => 'Request a free, confidential 15-minute consultation with our New Patient Coordinator in Sugar Land, TX or Gambrills, MD. We verify your insurance benefits before you start.',
];
$esc = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
<!-- ===================== Consultation Form (CRO) ===================== -->
<section id="consult" class="scroll-mt-24 <?= $esc($cc['bg']) ?> px-3 pb-3 pt-4 sm:px-5 sm:pb-5" aria-labelledby="consult-title">
    <div class="relative isolate mx-auto max-w-[96rem] overflow-hidden rounded-[2.5rem] bg-brand-950 px-4 py-16 text-white sm:px-6 lg:py-24">
        <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 right-0 -z-10 h-80 w-80 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></div>

        <div class="mx-auto grid max-w-7xl items-start gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">
                    <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-300 opacity-60"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-teal-300"></span></span>
                    <?= $esc($cc['eyebrow']) ?>
                </p>
                <h2 id="consult-title" class="mt-5 text-balance font-display text-4xl font-normal leading-[1.05] tracking-[-0.02em] sm:text-5xl"><?= $cc['title'] ?></h2>
                <p class="mt-5 max-w-lg text-lg leading-relaxed text-brand-100/80"><?= $esc($cc['text']) ?></p>

                <!-- CRO Trust Signals -->
                <ul class="mt-7 space-y-3 text-sm font-semibold text-white/90">
                    <?php foreach ([
                        'Free 15-minute phone or in-clinic consultation',
                        'Insurance &amp; CareCredit benefits verified upfront',
                        'No physician referral required to get started',
                        'Same-day or next-business-day coordinator callback',
                    ] as $trust): ?>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-teal-400 text-brand-950">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>
                        <span><?= $trust ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Bold Quick Actions -->
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="tel:<?= $esc($site['phone_raw']) ?>" class="inline-flex items-center justify-center gap-2.5 rounded-full bg-teal-400 px-6 py-3.5 text-sm font-extrabold text-brand-950 shadow-lg transition hover:bg-teal-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        Call <?= $esc($site['phone']) ?>
                    </a>
                    <a href="/tms-quiz/" class="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 px-6 py-3.5 text-sm font-extrabold text-white ring-1 ring-white/30 backdrop-blur transition hover:bg-white/20">
                        Take 2-Min Screening Quiz
                    </a>
                </div>

                <dl class="mt-9 divide-y divide-white/10 border-y border-white/10 text-sm">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-3.5"><dt class="text-white/55">Sugar Land, TX</dt><dd class="font-semibold">5501 Cabrera Dr Suite 503 · <a href="tel:+12812499445" class="text-teal-300 hover:underline">(281) 249-9445</a></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-3.5"><dt class="text-white/55">Gambrills, MD</dt><dd class="font-semibold">2401 Brandermill Blvd Suite 330 · <a href="tel:+13013810293" class="text-teal-300 hover:underline">(301) 381-0293</a></dd></div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2 py-3.5"><dt class="text-white/55">Hours</dt><dd class="font-semibold">Mon–Fri, 9:00am–5:00pm (TX from 7am)</dd></div>
                </dl>
                <p class="mt-5 text-xs text-white/50">In crisis? Call or text <a href="tel:988" class="font-bold text-white/80 underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline, 24/7). MeRT &amp; TMS are not emergency treatments.</p>
            </div>

            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-[2rem] bg-white text-slate-700 shadow-soft ring-1 ring-brand-900/10">
                    <div class="bg-brand-700 px-6 py-5 text-white sm:px-8">
                        <p class="font-display text-2xl font-medium">Request Your Free Consultation</p>
                        <p class="mt-1 text-sm text-white/80">Takes 30 seconds · Confidential · Sugar Land, TX &amp; Gambrills, MD</p>
                    </div>
                    <div class="relative min-h-[560px] p-3 sm:p-4">
                        <p class="absolute inset-x-0 top-24 flex items-center justify-center gap-2 text-sm font-semibold text-slate-400" aria-hidden="true">
                            <span class="h-4 w-4 animate-spin rounded-full border-2 border-slate-200 border-t-teal-500"></span> Loading form…
                        </p>
                        <iframe
                            src="https://api.leadconnectorhq.com/widget/form/y1YRU5i5TlWvJkSP3laM"
                            style="position:relative;z-index:1;background:#fff;width:100%;height:100%;min-height:847px;border:none;border-radius:8px"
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
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-brand-900/5 bg-sand-50 px-6 py-4 text-sm sm:px-8">
                        <span class="flex items-center gap-1.5 font-semibold text-slate-600">
                            <svg class="h-4 w-4 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            Private &amp; HIPAA-conscious
                        </span>
                        <span class="font-bold text-brand-800">Callback within 1 clinic business day</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
