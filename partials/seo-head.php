<?php
/**
 * Novara Healthcare — Shared SEO, AEO & GEO head helper.
 * Outputs keyword-targeted meta tags, local GEO tags, author/publisher signals, and llms.txt discovery.
 * Also provides novara_enrich_schema() to add SpeakableSpecification, dateModified, keywords, and WebSite/Clinic links.
 */

if (!function_exists('novara_seo_meta')) {
    function novara_seo_meta(array $opts = []): void {
        $keywords = trim((string) ($opts['keywords'] ?? 'psychiatry Sugar Land TX, medication management Houston TX, depression treatment Gambrills MD, TRICARE PTSD psychiatry, TMS therapy'));
        $geoRegion = (string) ($opts['geo_region'] ?? 'US-TX;US-MD');
        $geoPlace  = (string) ($opts['geo_place'] ?? 'Sugar Land, TX; Gambrills, MD');
        $geoPos    = (string) ($opts['geo_pos'] ?? '29.5526033;-95.5847319');
        $icbm      = str_replace(';', ', ', $geoPos);
        $author    = (string) ($opts['author'] ?? 'Novara Healthcare · Gabriel N. Agbanyim, MD');
        $esc       = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        echo '    <meta name="keywords" content="' . $esc($keywords) . '">' . "\n";
        echo '    <meta name="author" content="' . $esc($author) . '">' . "\n";
        echo '    <meta name="publisher" content="Novara Healthcare">' . "\n";
        echo '    <meta name="geo.region" content="' . $esc($geoRegion) . '">' . "\n";
        echo '    <meta name="geo.placename" content="' . $esc($geoPlace) . '">' . "\n";
        echo '    <meta name="geo.position" content="' . $esc($geoPos) . '">' . "\n";
        echo '    <meta name="ICBM" content="' . $esc($icbm) . '">' . "\n";
        echo '    <link rel="alternate" type="text/plain" title="LLMs.txt — AI & Generative Search Summary" href="https://novarahc.com/llms.txt">' . "\n";
        // Readability: no text under 12px on phones (eyebrow labels and captions use text-[11px]/text-[10px])
        echo '    <style>@media (max-width:767px){.text-\[10px\],.text-\[11px\]{font-size:12px!important}}</style>' . "\n";
    }
}

if (!function_exists('novara_google_tag')) {
    /**
     * Outputs the Google tag (GTM-MNCLPG2V) right after consent.js at the top of <head>.
     */
    function novara_google_tag(): void {
        echo <<<'HTML'
    <meta name="google-site-verification" content="2DqTJbzbOrBtG8GymnSJncu8KWzeS6982Wec0lqJllM" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-MNCLPG2V"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>

HTML;
    }
}

if (!function_exists('novara_video_catalog')) {
    /**
     * Canonical metadata (ISO 8601 uploadDate & duration) for embedded YouTube/Vimeo videos.
     */
    function novara_video_catalog(): array {
        return [
            'gD366Dvx3Pw' => ['uploadDate' => '2026-04-06T13:45:05-07:00', 'duration' => 'PT9M35S'],
            'C3M6DxKeY08' => ['uploadDate' => '2026-04-06T13:48:00-07:00', 'duration' => 'PT5M0S'],
            '98N1WyKce70' => ['uploadDate' => '2026-04-06T13:52:00-07:00', 'duration' => 'PT0M51S'],
            '64Awo-535d4' => ['uploadDate' => '2025-04-16T09:22:21-07:00', 'duration' => 'PT1M43S'],
            'Yb_YOP9KBgc' => ['uploadDate' => '2025-04-16T09:22:14-07:00', 'duration' => 'PT1M53S'],
            'ZWTN7Z8sTno' => ['uploadDate' => '2025-04-15T10:11:45-07:00', 'duration' => 'PT2M36S'],
            '6O77ldZJAck' => ['uploadDate' => '2020-12-14T15:22:23-08:00', 'duration' => 'PT97M46S'],
            '8m-2yLP2WmA' => ['uploadDate' => '2019-11-15T08:24:32-08:00', 'duration' => 'PT17M2S'],
            'Dp0SfCOTKZo' => ['uploadDate' => '2019-11-04T03:13:28-08:00', 'duration' => 'PT4M10S'],
            'DYTPmIbN840' => ['uploadDate' => '2020-03-05T06:46:47-08:00', 'duration' => 'PT5M51S'],
            'WVw8_MSbM_g' => ['uploadDate' => '2015-07-03T11:55:18-07:00', 'duration' => 'PT5M1S'],
            'rj8oVwvnZ6E' => ['uploadDate' => '2019-11-08T13:53:09-08:00', 'duration' => 'PT32M15S'],
            'p8VofvI4Huw' => ['uploadDate' => '2026-04-16T13:45:02-07:00', 'duration' => 'PT2M46S'],
            '1051293606'  => ['uploadDate' => '2025-01-28T15:20:22-05:00', 'duration' => 'PT1M35S', 'contentUrl' => 'https://vimeo.com/1051293606'],
        ];
    }
}

if (!function_exists('novara_enrich_video_objects')) {
    /**
     * Recursively ensures every VideoObject node includes a valid ISO 8601 uploadDate (and duration).
     */
    function novara_enrich_video_objects(array &$node): void {
        if (($node['@type'] ?? null) === 'VideoObject') {
            $catalog = novara_video_catalog();
            $url = (string) ($node['embedUrl'] ?? $node['contentUrl'] ?? '');
            $meta = [];
            if (preg_match('~(?:youtube\.com/(?:embed/|watch\?v=)|player\.vimeo\.com/video/|vimeo\.com/)([A-Za-z0-9_-]+)~', $url, $m)) {
                $meta = $catalog[$m[1]] ?? [];
            }
            $node['uploadDate'] = $node['uploadDate'] ?? ($meta['uploadDate'] ?? '2025-01-28T15:20:22-05:00');
            if (empty($node['duration']) && !empty($meta['duration'])) {
                $node['duration'] = $meta['duration'];
            }
            if (empty($node['contentUrl']) && !empty($meta['contentUrl'])) {
                $node['contentUrl'] = $meta['contentUrl'];
            }
        }
        foreach ($node as &$child) {
            if (is_array($child)) {
                novara_enrich_video_objects($child);
            }
        }
        unset($child);
    }
}

if (!function_exists('novara_enrich_schema')) {
    /**
     * Enriches any page's JSON-LD schema with consistent AEO/GEO signals:
     * - inLanguage: en-US
     * - dateModified
     * - keywords
     * - speakable (SpeakableSpecification on WebPage/MedicalWebPage/AboutPage/CollectionPage/ContactPage/FAQPage)
     * - reviewedBy (Medical Director Gabriel N. Agbanyim, MD on MedicalWebPage)
     */
    if (!defined('NOVARA_UPDATED')) define('NOVARA_UPDATED', '2026-12-15'); // site-wide content review date: schema dateModified + visible "Updated" lines
    function novara_enrich_schema(array $schema, string $keywords, string $dateModified = NOVARA_UPDATED): array {
        $speakable = [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => ['h1', '.aeo-answer', '.aeo-summary h2', '.aeo-summary p'],
        ];
        $reviewer = [
            '@type'             => 'Physician',
            '@id'               => 'https://novarahc.com/#physician',
            'name'              => 'Gabriel N. Agbanyim, MD',
            'jobTitle'          => 'Medical Director',
            'medicalSpecialty'  => ['Neurologic', 'Psychiatric'],
            'worksFor'          => ['@type' => 'MedicalClinic', '@id' => 'https://novarahc.com/#clinic', 'name' => 'Novara Healthcare'],
        ];

        $pageTypes = ['WebPage', 'MedicalWebPage', 'AboutPage', 'ContactPage', 'CollectionPage', 'FAQPage', 'Blog'];

        novara_enrich_video_objects($schema);

        if (isset($schema['@graph']) && is_array($schema['@graph'])) {
            $hasOrg = false;
            foreach ($schema['@graph'] as &$node) {
                $t = $node['@type'] ?? '';
                if ($t === 'Organization') $hasOrg = true;
                if (in_array($t, $pageTypes, true)) {
                    $node['inLanguage']   = $node['inLanguage'] ?? 'en-US';
                    $node['dateModified'] = $node['dateModified'] ?? $dateModified;
                    $node['keywords']     = $node['keywords'] ?? $keywords;
                    $node['speakable']    = $node['speakable'] ?? $speakable;
                    if ($t === 'MedicalWebPage' && !isset($node['reviewedBy'])) {
                        $node['reviewedBy'] = $reviewer;
                    }
                }
                if ($t === 'MedicalClinic') {
                    if (!isset($node['additionalType'])) {
                        $node['additionalType'] = 'https://schema.org/MedicalBusiness';
                    }
                    if (!isset($node['areaServed'])) {
                        $node['areaServed'] = [
                            ['@type' => 'City', 'name' => 'Sugar Land, TX'],
                            ['@type' => 'City', 'name' => 'Houston, TX'],
                            ['@type' => 'City', 'name' => 'Gambrills, MD'],
                            ['@type' => 'AdministrativeArea', 'name' => 'Washington DC Metro'],
                        ];
                    }
                    if (!isset($node['employee'])) {
                        $node['employee'] = $reviewer;
                    }
                }
            }
            unset($node);
            if (!$hasOrg) {
                $schema['@graph'][] = [
                    '@type' => 'Organization',
                    '@id'   => 'https://novarahc.com/#organization',
                    'name'  => 'Novara Healthcare',
                    'url'   => 'https://novarahc.com/',
                    'logo'  => 'https://novarahc.com/assets/img/novara-logo.png',
                    'telephone' => '+17138184809',
                    'sameAs' => [
                        'https://www.instagram.com/novarahealthcare/',
                        'https://www.facebook.com/novarahealthcare/',
                        'https://www.youtube.com/@novarahealthcare',
                    ],
                ];
            }
        }
        return $schema;
    }
}

if (!function_exists('novara_local_care_strip')) {
    /**
     * Renders a contextual internal-linking strip connecting national condition/treatment guides
     * to Sugar Land/Houston TX, Gambrills/DC Metro MD, Near-Me, and cost/insurance pages.
     */
    function novara_local_care_strip(string $label, string $txHref, string $mdHref, string $nearHref, string $extraLabel = 'MeRT Therapy Cost & Financing', string $extraHref = '/mert-therapy-cost/'): void {
        $esc = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        echo '<aside class="mx-auto my-8 max-w-7xl px-4 sm:px-6" aria-label="Local clinic links for ' . $esc($label) . '">' . "\n"
           . '  <div class="rounded-3xl bg-sand-50 p-6 ring-1 ring-brand-900/10 sm:p-8">' . "\n"
           . '    <div class="flex flex-wrap items-center justify-between gap-2 pb-4">' . "\n"
           . '      <h2 class="font-display text-xl font-normal text-brand-950 sm:text-2xl">' . $esc($label) . ' — Clinics Near You</h2>' . "\n"
           . '      <span class="text-xs font-bold uppercase tracking-[0.2em] text-teal-700">Houston TX &middot; Washington DC Metro</span>' . "\n"
           . '    </div>' . "\n"
           . '    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">' . "\n"
           . '      <a href="' . $esc($txHref) . '" class="rounded-2xl bg-white p-4 ring-1 ring-brand-900/10 transition hover:ring-brand-600">' . "\n"
           . '        <span class="block text-[11px] font-bold uppercase tracking-[0.18em] text-teal-700">Houston / Sugar Land, TX</span>' . "\n"
           . '        <span class="mt-1 block text-sm font-bold text-brand-950">' . $esc($label) . ' in Houston &amp; Sugar Land &rarr;</span>' . "\n"
           . '      </a>' . "\n"
           . '      <a href="' . $esc($mdHref) . '" class="rounded-2xl bg-white p-4 ring-1 ring-brand-900/10 transition hover:ring-brand-600">' . "\n"
           . '        <span class="block text-[11px] font-bold uppercase tracking-[0.18em] text-teal-700">Gambrills, MD / DC Metro</span>' . "\n"
           . '        <span class="mt-1 block text-sm font-bold text-brand-950">' . $esc($label) . ' in Gambrills, MD &rarr;</span>' . "\n"
           . '      </a>' . "\n"
           . '      <a href="' . $esc($nearHref) . '" class="rounded-2xl bg-white p-4 ring-1 ring-brand-900/10 transition hover:ring-brand-600">' . "\n"
           . '        <span class="block text-[11px] font-bold uppercase tracking-[0.18em] text-brand-700">Quick Clinic Locator</span>' . "\n"
           . '        <span class="mt-1 block text-sm font-bold text-brand-950">' . $esc($label) . ' Near Me &rarr;</span>' . "\n"
           . '      </a>' . "\n"
           . '      <a href="' . $esc($extraHref) . '" class="rounded-2xl bg-white p-4 ring-1 ring-brand-900/10 transition hover:ring-brand-600">' . "\n"
           . '        <span class="block text-[11px] font-bold uppercase tracking-[0.18em] text-brand-700">Insurance &amp; Cost</span>' . "\n"
           . '        <span class="mt-1 block text-sm font-bold text-brand-950">' . $esc($extraLabel) . ' &rarr;</span>' . "\n"
           . '      </a>' . "\n"
           . '    </div>' . "\n"
           . '  </div>' . "\n"
           . '</aside>' . "\n";
    }
}

if (!function_exists('novara_fit_title')) {
    /** Multibyte-safe string length & substring (falls back to iconv when mbstring is disabled). */
    function novara_strlen(string $s): int {
        return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : (int) iconv_strlen($s, 'UTF-8');
    }
    function novara_substr(string $s, int $start, int $len): string {
        return function_exists('mb_substr') ? mb_substr($s, $start, $len, 'UTF-8') : (string) iconv_substr($s, $start, $len, 'UTF-8');
    }
    /** Keep a <title> within $max characters: drop trailing " | " segments first, then cut at a word. */
    function novara_fit_title(string $t, int $max = 60): string {
        $segs = explode(' | ', $t);
        while (count($segs) > 1 && novara_strlen(implode(' | ', $segs)) > $max) array_pop($segs);
        $t = implode(' | ', $segs);
        if (novara_strlen($t) > $max) $t = rtrim(preg_replace('/\s+\S*$/u', '', novara_substr($t, 0, $max + 1)), " ,&|-:");
        return $t;
    }
    /** Keep a meta description within $max characters, ending on a sentence or word boundary. */
    function novara_fit_desc(string $d, int $max = 155): string {
        if (novara_strlen($d) <= $max) return $d;
        $cut = novara_substr($d, 0, $max + 1);
        if (preg_match('/^(.{60,}[.!?])\s/us', $cut, $m) && novara_strlen($m[1]) <= $max) return $m[1];
        return rtrim(preg_replace('/\s+\S*$/u', '', novara_substr($d, 0, $max - 1)), " ,;:&-") . '…';
    }
}

if (!function_exists('novara_render_faq_section')) {
    /**
     * Renders an accessible FAQ accordion matching FAQPage JSON-LD schema.
     * @param array<int,array{0:string,1:string}> $faqs
     */
    function novara_render_faq_section(array $faqs, string $heading = 'Questions, answered.', string $eyebrow = 'Frequently Asked Questions', string $bg = 'bg-sand-50'): void {
        if (!$faqs) return;
        $esc = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        echo '<section class="' . $esc($bg) . ' py-16 lg:py-20" aria-label="' . $esc($eyebrow) . '">' . "\n"
           . '  <div class="mx-auto max-w-4xl px-4 sm:px-6">' . "\n"
           . '    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-teal-700">' . $esc($eyebrow) . '</p>' . "\n"
           . '    <h2 class="mt-3 font-display text-3xl font-normal tracking-[-0.02em] text-brand-950 sm:text-4xl">' . $esc($heading) . '</h2>' . "\n"
           . '    <div class="mt-8 space-y-3">' . "\n";
        foreach ($faqs as $i => [$q, $a]) {
            $openAttr = $i === 0 ? ' open' : '';
            echo '      <details class="group rounded-2xl bg-white ring-1 ring-brand-900/10"' . $openAttr . '>' . "\n"
               . '        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 font-display text-lg text-brand-950">' . $esc($q) . '<span class="shrink-0 text-teal-600 transition group-open:rotate-45">+</span></summary>' . "\n"
               . '        <div class="border-t border-brand-900/5 px-6 pb-5 pt-3 text-[15px] leading-relaxed text-slate-600">' . $esc($a) . '</div>' . "\n"
               . '      </details>' . "\n";
        }
        echo '    </div>' . "\n"
           . '  </div>' . "\n"
           . '</section>' . "\n";
    }
}
