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
    /** Keep a <title> within $max characters: drop trailing " | " segments first, then cut at a word. */
    function novara_fit_title(string $t, int $max = 60): string {
        $segs = explode(' | ', $t);
        while (count($segs) > 1 && mb_strlen(implode(' | ', $segs)) > $max) array_pop($segs);
        $t = implode(' | ', $segs);
        if (mb_strlen($t) > $max) $t = rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($t, 0, $max + 1)), " ,&|-:");
        return $t;
    }
    /** Keep a meta description within $max characters, ending on a sentence or word boundary. */
    function novara_fit_desc(string $d, int $max = 155): string {
        if (mb_strlen($d) <= $max) return $d;
        $cut = mb_substr($d, 0, $max + 1);
        if (preg_match('/^(.{60,}[.!?])\s/us', $cut, $m) && mb_strlen($m[1]) <= $max) return $m[1];
        return rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($d, 0, $max - 1)), " ,;:&-") . '…';
    }
}
