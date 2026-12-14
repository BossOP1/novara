<?php
/**
 * Novara Healthcare — Shared SEO, AEO & GEO head helper.
 * Outputs keyword-targeted meta tags, local GEO tags, author/publisher signals, and llms.txt discovery.
 * Also provides novara_enrich_schema() to add SpeakableSpecification, dateModified, keywords, and WebSite/Clinic links.
 */

if (!function_exists('novara_seo_meta')) {
    function novara_seo_meta(array $opts = []): void {
        $keywords = trim((string) ($opts['keywords'] ?? 'TMS therapy, MeRT therapy, Magnetic eResonance Therapy, qEEG brain mapping, Sugar Land TX, Houston TX, Gambrills MD, Washington DC Metro, Novara Healthcare'));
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
     * Outputs the Google tag (GTM-WVCFP6GM) right after consent.js at the top of <head>.
     */
    function novara_google_tag(): void {
        echo <<<'HTML'
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WVCFP6GM"></script>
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
    if (!defined('NOVARA_UPDATED')) define('NOVARA_UPDATED', '2026-12-05'); // site-wide content review date: schema dateModified + visible "Updated" lines
    function novara_enrich_schema(array $schema, string $keywords, string $dateModified = NOVARA_UPDATED): array {
        $speakable = [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => ['h1', '.aeo-answer', '.aeo-summary h2', '.aeo-summary p'],
        ];
        $reviewer = [
            '@type'             => 'Physician',
            'name'              => 'Gabriel N. Agbanyim, MD',
            'jobTitle'          => 'Medical Director',
            'medicalSpecialty'  => ['Neurologic', 'Psychiatric'],
            'worksFor'          => ['@type' => 'MedicalClinic', '@id' => 'https://novarahc.com/#clinic', 'name' => 'Novara Healthcare'],
        ];

        $pageTypes = ['WebPage', 'MedicalWebPage', 'AboutPage', 'ContactPage', 'CollectionPage', 'FAQPage'];

        novara_enrich_video_objects($schema);

        if (isset($schema['@graph']) && is_array($schema['@graph'])) {
            foreach ($schema['@graph'] as &$node) {
                $t = $node['@type'] ?? '';
                if (in_array($t, $pageTypes, true)) {
                    $node['inLanguage']   = $node['inLanguage'] ?? 'en-US';
                    $node['dateModified'] = $node['dateModified'] ?? $dateModified;
                    $node['keywords']     = $node['keywords'] ?? $keywords;
                    $node['speakable']    = $node['speakable'] ?? $speakable;
                    if ($t === 'MedicalWebPage' && !isset($node['reviewedBy'])) {
                        $node['reviewedBy'] = $reviewer;
                    }
                }
                if ($t === 'MedicalClinic' && !isset($node['areaServed'])) {
                    $node['areaServed'] = [
                        ['@type' => 'City', 'name' => 'Sugar Land, TX'],
                        ['@type' => 'City', 'name' => 'Houston, TX'],
                        ['@type' => 'City', 'name' => 'Gambrills, MD'],
                        ['@type' => 'AdministrativeArea', 'name' => 'Washington DC Metro'],
                    ];
                }
            }
            unset($node);
        }
        return $schema;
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
