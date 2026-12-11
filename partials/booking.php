<?php
/**
 * Booking chooser (included before <script src="https://mykohi.com/site-capture.js" data-token="cmxiziaw60002j4buwssfzvfg" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body> on every page).
 * Any "Book…" / "…consultation" link that points at the on-page form (#consult, /#contact, /contact/#consult)
 * opens this dialog instead, so patients pick their clinic and service and go straight to the right booking calendar.
 * Without JavaScript, those links still go to the consultation form.
 */
$bookingLinks = [
    'tx' => ['Texas', 'Sugar Land, TX', [
        'tms'  => ['TMS consultation', 'https://api.leadconnectorhq.com/widget/booking/qgqi9tLPoYGndeEXFRoN?utm_source=website&utm_medium=booking&utm_content=tms'],
        'mert' => ['MeRT consultation', 'https://api.leadconnectorhq.com/widget/booking/qgqi9tLPoYGndeEXFRoN?utm_source=website&utm_medium=booking&utm_content=mert'],
    ]],
    'md' => ['Maryland', 'Gambrills, MD', [
        'tms'  => ['TMS consultation', 'https://api.leadconnectorhq.com/widget/booking/A0eQzWdFpKn7EFnBzXkp?utm_source=website&utm_medium=booking&utm_content=tms'],
        'mert' => ['MeRT consultation', 'https://api.leadconnectorhq.com/widget/booking/A0eQzWdFpKn7EFnBzXkp?utm_source=website&utm_medium=booking&utm_content=mert'],
    ]],
];
?>
<!-- ===================== Booking chooser ===================== -->
<dialog id="book-dialog" class="m-auto w-[min(94vw,46rem)] max-w-none overflow-visible rounded-[2rem] bg-transparent p-0 backdrop:bg-brand-950/80" aria-labelledby="book-title">
    <div class="overflow-hidden rounded-[2rem] bg-white text-brand-950 shadow-[0_40px_90px_-20px_rgba(6,26,53,.5)]">
        <div class="relative bg-brand-950 px-7 py-7 text-white sm:px-9">
            <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-300">Free consultation</p>
            <h2 id="book-title" class="mt-3 font-display text-3xl font-normal sm:text-4xl">Book your <em class="text-teal-300">consultation.</em></h2>
            <p class="mt-2 text-sm text-white/65">Choose your clinic and the treatment you’re interested in. You’ll pick a time on our secure scheduling page.</p>
            <button type="button" id="book-close" class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20" aria-label="Close">✕</button>
        </div>
        <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-7">
            <?php foreach ($bookingLinks as $loc => [$state, $city, $svc]): ?>
            <div class="book-loc rounded-[1.5rem] bg-sand-50 p-5 ring-1 ring-brand-900/5 transition" data-loc="<?= $loc ?>">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="font-display text-2xl"><?= e($state) ?></p>
                        <p class="text-sm text-slate-500"><?= e($city) ?></p>
                    </div>
                    <span class="book-here hidden rounded-full bg-teal-300 px-3 py-1 text-xs font-bold text-brand-950">This clinic</span>
                </div>
                <div class="mt-5 grid gap-2">
                    <?php foreach ($svc as $key => [$label, $url]): ?>
                    <a href="<?= e($url) ?>" target="_blank" rel="noopener" data-svc="<?= $key ?>" class="book-btn group flex items-center justify-between gap-3 rounded-full bg-white py-2 pl-5 pr-2 text-sm font-bold text-brand-900 ring-1 ring-brand-900/10 transition hover:bg-brand-700 hover:text-white hover:ring-brand-700">
                        <?= e($label) ?>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-50 text-brand-700 transition group-hover:bg-white/15 group-hover:text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="flex flex-col items-start justify-between gap-3 border-t border-brand-900/5 bg-sand-50 px-7 py-4 text-sm sm:flex-row sm:items-center sm:px-9">
            <span class="text-slate-500">Not sure which to choose? We’re happy to help.</span>
            <span class="flex flex-wrap gap-x-5 gap-y-1 font-bold">
                <a href="tel:<?= e($site['phone_raw']) ?>" class="text-brand-700 hover:text-brand-900">Call <?= e($site['phone']) ?></a>
                <a href="/contact/#consult" class="book-skip text-brand-700 hover:text-brand-900">Send a message</a>
            </span>
        </div>
    </div>
</dialog>
<script>
    (() => {
        const dlg = document.getElementById('book-dialog');
        if (!dlg || typeof dlg.showModal !== 'function') return;
        const path = location.pathname;
        // Page context: preferred clinic and service
        const ctxLoc = /washington-dc-metro/.test(path) ? 'md' : (/houston-sugar-land/.test(path) ? 'tx' : null);
        const ctxSvc = /tms-therapy|\/lp\/tms/.test(path) ? 'tms'
            : (/magnetic-eresonance|mert|autism|ptsd|anxiety|traumatic-brain|sleep|adhd|ocd|memory|aba-and-mert/.test(path) ? 'mert' : null);
        dlg.querySelectorAll('.book-loc').forEach(card => {
            const here = card.dataset.loc === ctxLoc;
            card.classList.toggle('ring-2', here); card.classList.toggle('ring-teal-400', here);
            card.querySelector('.book-here').classList.toggle('hidden', !here);
            if (here) card.parentNode.prepend(card);
        });
        if (ctxSvc) dlg.querySelectorAll('.book-btn').forEach(b => {
            if (b.dataset.svc === ctxSvc) b.classList.add('!bg-brand-700', '!text-white', '!ring-brand-700');
            else b.parentNode.appendChild(b);
        });
        const open = e => { e.preventDefault(); dlg.showModal(); };
        document.querySelectorAll('a[href]').forEach(a => {
            const h = a.getAttribute('href');
            if (a.closest('#book-dialog')) return;
            if (!/(^#consult$|^\/#contact$|^#contact$|^\/contact\/#consult$)/.test(h)) return;
            if (!/(book|consultation)/i.test(a.textContent)) return;
            a.addEventListener('click', open);
        });
        dlg.querySelector('#book-close').addEventListener('click', () => dlg.close());
        const skip = dlg.querySelector('.book-skip');
        if (document.getElementById('consult')) {
            skip.setAttribute('href', '#consult');
            skip.textContent = 'Fill out the form below';
        }
        skip.addEventListener('click', () => dlg.close());
        dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
    })();
</script>
