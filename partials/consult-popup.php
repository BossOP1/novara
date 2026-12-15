<?php
/**
 * Novara Healthcare — Sitewide Conversion Popup Modal with 2 bold CTA buttons.
 * Included automatically across all main-site pages via partials/footer-areas.php.
 * Integrates smoothly with #book-dialog (partials/booking.php) and /tricare-insurance/#consult.
 */
?>
<!-- ===================== Sitewide 2-CTA Consultation Popup ===================== -->
<dialog id="nv-promo-popup" class="m-auto w-[min(92vw,34rem)] max-w-none overflow-visible rounded-[2rem] bg-transparent p-0 backdrop:bg-brand-950/75" aria-labelledby="nv-popup-title">
    <div class="relative overflow-hidden rounded-[2rem] bg-white text-brand-950 shadow-[0_36px_90px_-20px_rgba(6,26,53,.55)] ring-1 ring-brand-900/10">
        <div class="relative bg-brand-950 px-6 py-7 text-white sm:px-8">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-teal-300">Free Consultation &amp; Benefits Review</p>
            <h2 id="nv-popup-title" class="mt-2 font-display text-2xl font-normal leading-tight sm:text-3xl">
                Ready for <em class="text-teal-300">next steps</em> in your care?
            </h2>
            <button type="button" id="nv-popup-close" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/25" aria-label="Close popup">&times;</button>
        </div>
        <div class="p-6 sm:p-8">
            <p class="text-[15px] leading-relaxed text-slate-600">
                Speak with our Sugar Land, TX or Gambrills, MD team for psychiatric care, depression &amp; PTSD consultations, or TRICARE benefits checks.
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <a href="#consult" id="nv-popup-cta-book" class="inline-flex items-center justify-center gap-2 rounded-full bg-teal-400 px-5 py-3.5 text-center text-sm font-extrabold text-brand-950 shadow-md transition hover:bg-teal-300">
                    Book Consultation &rarr;
                </a>
                <a href="/tricare-insurance/#consult" id="nv-popup-cta-benefits" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-700 px-5 py-3.5 text-center text-sm font-extrabold text-white shadow-md transition hover:bg-brand-800">
                    Check Your Benefits &rarr;
                </a>
            </div>
            <p class="mt-4 text-center text-xs text-slate-500">Free 15-minute call · TX (281) 249-9445 · MD (301) 381-0293</p>
        </div>
    </div>
</dialog>
<script>
(() => {
    const pop = document.getElementById('nv-promo-popup');
    if (!pop || typeof pop.showModal !== 'function') return;
    if (/^\/(privacy|terms|disclaimer|lp\/tms\/thank-you)\/?/.test(location.pathname)) return;
    const KEY = 'nv_consult_popup_v1';
    const closeBtn = document.getElementById('nv-popup-close');
    const ctaBook = document.getElementById('nv-popup-cta-book');
    const ctaBen = document.getElementById('nv-popup-cta-benefits');

    if (location.pathname.indexOf('/tricare-insurance') === 0 && ctaBen) {
        ctaBen.setAttribute('href', '#consult');
        ctaBen.textContent = 'Check Benefits Form ↓';
    }

    const dismiss = () => {
        try { sessionStorage.setItem(KEY, '1'); } catch (e) {}
        if (pop.open) pop.close();
    };
    const show = () => {
        try { if (sessionStorage.getItem(KEY) === '1') return; } catch (e) {}
        const bookDlg = document.getElementById('book-dialog');
        if (pop.open || (bookDlg && bookDlg.open)) return;
        try {
            sessionStorage.setItem(KEY, '1');
            pop.showModal();
        } catch (e) {}
    };

    closeBtn.addEventListener('click', dismiss);
    pop.addEventListener('click', e => { if (e.target === pop) dismiss(); });
    pop.addEventListener('cancel', dismiss);

    ctaBook.addEventListener('click', e => {
        dismiss();
        const bookDlg = document.getElementById('book-dialog');
        if (bookDlg && typeof bookDlg.showModal === 'function') {
            e.preventDefault();
            bookDlg.showModal();
        } else if (!document.getElementById('consult')) {
            e.preventDefault();
            location.href = '/contact/#consult';
        }
    });
    ctaBen.addEventListener('click', () => dismiss());

    setTimeout(show, 8000);
    document.addEventListener('mouseleave', e => {
        if (e.clientY <= 4) show();
    });
})();
</script>
