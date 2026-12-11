<?php
/**
 * Thank-you page for the Maryland TMS landing page.
 * On Netlify the form is handled by Netlify Forms, which then redirects here.
 * On a PHP server this page receives the POST and emails the enquiry.
 */
require __DIR__ . '/_partials.php';

$sent = true;
if (!$isStatic && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $sent = false;
    $field = fn($k) => trim(strip_tags((string) ($_POST[$k] ?? '')));
    $name  = $field('name');
    $phone = $field('phone');
    $email = filter_var($field('email'), FILTER_VALIDATE_EMAIL);

    if ($field('website') === '' && $name !== '' && $phone !== '' && $email) {
        $body = '';
        foreach (['name','phone','email','for_whom','timeline','consent','utm_source','utm_medium','utm_campaign','utm_term','utm_content','gclid'] as $k) {
            $body .= str_pad($k . ':', 16) . $field($k) . "\n";
        }
        $sent = @mail($lp['email'], 'New TMS landing page enquiry: ' . $name, $body,
            "From: Novara Website <no-reply@novarahc.com>\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8");
    }
}

$schema = [
    '@context' => 'https://schema.org',
    '@type'    => 'WebPage',
    'name'     => 'Thank you | Novara Healthcare Maryland',
    'description' => 'Thanks for contacting Novara Healthcare. Our Maryland team will be in touch.',
    'url'      => $lp['lp_url'] . 'thank-you/',
    'publisher' => ['@type' => 'MedicalClinic', 'name' => $lp['name'] . ' – Gambrills, MD', 'url' => $lp['url']],
];
lp_head($lp, 'Thank you | Novara Healthcare Maryland', 'Thanks for contacting Novara Healthcare. Our Maryland team will be in touch.',
    '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>');
?>
<body class="flex min-h-screen flex-col bg-sand-50 font-sans text-slate-700 antialiased">
<?php lp_header($lp, false); ?>

<main id="main" class="relative flex-1 overflow-hidden">
    <div class="pointer-events-none absolute -left-40 -top-40 h-[32rem] w-[32rem] rounded-full bg-teal-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-32 top-32 h-[28rem] w-[28rem] rounded-full bg-brand-200/50 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:py-24">
        <?php if ($sent): ?>
        <span class="hero-in mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-teal-500 text-white shadow-lg shadow-teal-500/30">
            <svg class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
        </span>
        <h1 class="hero-in mt-8 text-balance font-display text-5xl leading-[1.05] text-brand-950 [animation-delay:.08s] sm:text-6xl">Thank you. <em class="text-brand-600">We’ve got it.</em></h1>
        <p class="hero-in mx-auto mt-6 max-w-xl text-lg leading-relaxed text-slate-600 [animation-delay:.16s]">A member of our Maryland team will call you back during clinic hours (<?= e($lp['hours']) ?>) to answer your questions and talk through next steps.</p>
        <?php else: ?>
        <h1 class="hero-in font-display text-5xl leading-[1.05] text-brand-950">Sorry, something went wrong.</h1>
        <p class="hero-in mx-auto mt-6 max-w-xl text-lg leading-relaxed text-slate-600">We couldn’t send your enquiry. Please email us at <a href="mailto:<?= e($lp['email']) ?>" class="font-bold text-brand-700 underline"><?= e($lp['email']) ?></a> and we’ll be glad to help.</p>
        <?php endif; ?>

        <div class="hero-in mt-12 grid gap-4 text-left [animation-delay:.24s] sm:grid-cols-3">
            <?php foreach ([
                ['01', 'We call you', 'Keep your phone handy. We call during clinic hours, Monday to Friday.'],
                ['02', 'Quick chat', 'We answer your questions about TMS, timing and cost.'],
                ['03', 'Next steps', 'If it makes sense, we book a consultation at the clinic.'],
            ] as [$n, $h, $p]): ?>
            <div class="rounded-3xl bg-white p-6 ring-1 ring-brand-900/5">
                <span class="font-display text-3xl text-teal-500"><?= $n ?></span>
                <p class="mt-2 font-display text-xl text-brand-950"><?= e($h) ?></p>
                <p class="mt-1 text-[15px] leading-relaxed text-slate-500"><?= e($p) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="hero-in mt-12 flex flex-col items-center justify-center gap-3 [animation-delay:.32s] sm:flex-row">
            <a href="https://novarahc.com/healthcare-services/tms-therapy/" class="inline-flex items-center justify-center rounded-full bg-brand-950 px-7 py-4 font-extrabold text-white shadow-lg transition hover:bg-brand-800">Explore FDA-Cleared TMS Therapy &rarr;</a>
            <a href="/tms-quiz/" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-4 font-bold text-brand-900 ring-1 ring-brand-900/15 transition hover:bg-brand-50">Take the 2-Min Quiz</a>
        </div>

        <!-- Quick question / callback time preference form -->
        <section id="consult" class="hero-in mx-auto mt-14 max-w-xl rounded-[2rem] bg-white p-7 text-left shadow-xl ring-1 ring-brand-900/10 [animation-delay:.36s] sm:p-9" aria-labelledby="ty-form-title">
            <h2 id="ty-form-title" class="font-display text-2xl font-extrabold text-brand-950">Want to add a note or preferred callback window?</h2>
            <p class="mt-2 text-sm text-slate-600">Optional: share questions about insurance, scheduling, or preferred hours so our Maryland coordinator is ready when we call.</p>
            <form name="lp-callback-note" method="POST" action="/lp/tms/thank-you/" class="mt-5 grid gap-3">
                <input type="hidden" name="form-name" value="lp-callback-note">
                <div>
                    <label for="ty-time" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Preferred Callback Window</label>
                    <select id="ty-time" name="preferred_time" class="mt-1 w-full rounded-xl border-slate-200 text-sm font-medium text-brand-950">
                        <option value="Morning (9 AM - 12 PM)">Morning (9:00 AM – 12:00 PM)</option>
                        <option value="Afternoon (12 PM - 5 PM)">Afternoon (12:00 PM – 5:00 PM)</option>
                        <option value="First Available">Any clinic hours (Mon–Fri, 9–5)</option>
                    </select>
                </div>
                <div>
                    <label for="ty-msg" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Additional Questions or Insurance Carrier</label>
                    <textarea id="ty-msg" name="notes" rows="3" placeholder="e.g., Aetna coverage question or Gambrills location inquiry..." class="mt-1 w-full rounded-xl border-slate-200 text-sm text-brand-950"></textarea>
                </div>
                <button type="submit" class="mt-2 w-full rounded-xl bg-teal-400 px-6 py-3.5 text-sm font-extrabold text-brand-950 transition hover:bg-teal-300">Send Note to Maryland Care Team</button>
            </form>
        </section>
    </div>
</main>

<?php lp_footer($lp); ?>

<script>
// Conversion event for Google Ads / GTM (fires once per page load)
<?php if ($sent): ?>
(window.dataLayer = window.dataLayer || []).push({ event: 'lp_lead', lead_source: 'tms-lp-sugar-land' });
<?php endif; ?>
</script>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
