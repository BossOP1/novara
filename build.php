<?php
/**
 * Static build for Netlify.
 *
 * Netlify serves static files only, so this renders index.php to
 * dist/index.html at build time. Run locally with:  php build.php
 */

declare(strict_types=1);

// Fail the build on any PHP notice/warning instead of deploying broken HTML.
set_error_handler(function (int $no, string $msg, string $file, int $line): bool {
    throw new ErrorException($msg, 0, $no, $file, $line);
});

define('STATIC_BUILD', true);

$root = __DIR__;

// Child mode: render one page in a fresh PHP process so pages can't clash
// (each page declares its own helpers and variables).
if (($argv[1] ?? '') === '--render') {
    if (str_starts_with($argv[2], '@blog:')) {
        $slug = substr($argv[2], 6);
        include $root . '/partials/blog.php';
        exit(0);
    }
    chdir(dirname($root . '/' . $argv[2]));
    include $root . '/' . $argv[2];
    exit(0);
}

$dist = $root . '/dist';

/* ---------- Clean output directory ---------- */
function rrmdir(string $dir): void {
    if (!is_dir($dir)) return;
    foreach (new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    ) as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dir);
}
rrmdir($dist);
mkdir($dist, 0755, true);

/* ---------- Render pages ---------- */
$pages = [
    'index.php'                   => 'index.html',
    'about.php'                   => 'about/index.html',
    'contact.php'                 => 'contact/index.html',
    'research.php'                => 'research/index.html',
    'video-resources.php'         => 'video-resources/index.html',
    'faq.php'                     => 'faq/index.html',
    'tms-quiz.php'                => 'tms-quiz/index.html',
    'referral.php'                => 'referral/index.html',
    'blog.php'                    => 'blog/index.html',
    'blog-disability-for-depression.php' => 'blog/can-you-get-disability-for-depression/index.html',
    'blog-what-does-tms-therapy-help-with.php' => 'blog/what-does-tms-therapy-help-with/index.html',
    'reviews.php'                 => 'reviews/index.html',
    'disclaimer.php'              => 'disclaimer/index.html',
    'privacy.php'                 => 'privacy/index.html',
    'terms.php'                   => 'terms/index.html',
    'events-specials.php'         => 'events-specials/index.html',
    'adhd-treatment.php'          => 'healthcare-services/adhd-treatment/index.html',
    'ocd-treatment.php'           => 'healthcare-services/ocd-treatment/index.html',
    'memory-treatment.php'        => 'healthcare-services/memory-cognitive-decline-treatment/index.html',
    'locations-sugar-land.php'    => 'locations/houston-sugar-land-tx/index.html',
    'locations-gambrills.php'     => 'locations/washington-dc-metro/index.html',
    'lodging-attractions.php'     => 'places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/index.html',
    'healthcare-services.php'     => 'healthcare-services/index.html',
    'tms-therapy.php'             => 'healthcare-services/tms-therapy/index.html',
    'mert-therapy.php'            => 'healthcare-services/magnetic-eresonance-therapy/index.html',
    'depression-therapy.php'      => 'healthcare-services/depression-therapy/index.html',
    'ptsd-therapy.php'            => 'healthcare-services/ptsd-treatment-with-mert/index.html',
    'anxiety-treatment.php'       => 'healthcare-services/anxiety-treatment/index.html',
    'tbi-treatment.php'           => 'healthcare-services/traumatic-brain-injury-treatment/index.html',
    'sleep-treatment.php'         => 'healthcare-services/sleep-disorders-treatment/index.html',
    'ppd-treatment.php'           => 'healthcare-services/postpartum-depression-treatment/index.html',
    'autism-therapy.php'          => 'healthcare-services/autism-therapy/index.html',
    'aba-mert.php'                => 'aba-and-mert-for-autism/index.html',
    'mert-plus.php'               => 'healthcare-services/mert-plus-therapies/index.html',
    'parkinsons-treatment.php'    => 'healthcare-services/parkinsons-treatment/index.html',
    'areas/missouri-city-tx-77459.php' => 'areas-served/missouri-city-tx-77459/index.html',
    'areas/missouri-city-tx-77489.php' => 'areas-served/missouri-city-tx-77489/index.html',
    'areas/stafford-tx-77477.php'      => 'areas-served/stafford-tx-77477/index.html',
    'areas/sugar-land-tx-77478.php'    => 'areas-served/sugar-land-tx-77478/index.html',
    'areas/sugar-land-tx-77498.php'    => 'areas-served/sugar-land-tx-77498/index.html',
    'areas/richmond-tx-77406.php'      => 'areas-served/richmond-tx-77406/index.html',
    'areas/richmond-tx-77407.php'      => 'areas-served/richmond-tx-77407/index.html',
    'areas/richmond-tx-77469.php'      => 'areas-served/richmond-tx-77469/index.html',
    'areas/rosenberg-tx-77471.php'     => 'areas-served/rosenberg-tx-77471/index.html',
    'areas/katy-tx-77494.php'          => 'areas-served/katy-tx-77494/index.html',
    'areas/katy-tx-77450.php'          => 'areas-served/katy-tx-77450/index.html',
    'areas/fulshear-tx-77441.php'      => 'areas-served/fulshear-tx-77441/index.html',
    'areas/alief-houston-tx-77083.php' => 'areas-served/alief-houston-tx-77083/index.html',
    'areas/bellaire-tx-77401.php'      => 'areas-served/bellaire-tx-77401/index.html',
    'areas/pearland-tx-77584.php'      => 'areas-served/pearland-tx-77584/index.html',
    'areas/odenton-md-21113.php'       => 'areas-served/odenton-md-21113/index.html',
    'areas/crofton-md-21114.php'       => 'areas-served/crofton-md-21114/index.html',
    'areas/severn-md-21144.php'        => 'areas-served/severn-md-21144/index.html',
    'areas/millersville-md-21108.php'  => 'areas-served/millersville-md-21108/index.html',
    'areas/crownsville-md-21032.php'   => 'areas-served/crownsville-md-21032/index.html',
    'areas/davidsonville-md-21035.php' => 'areas-served/davidsonville-md-21035/index.html',
    'areas/bowie-md-20715.php'         => 'areas-served/bowie-md-20715/index.html',
    'areas/bowie-md-20716.php'         => 'areas-served/bowie-md-20716/index.html',
    'areas/severna-park-md-21146.php'  => 'areas-served/severna-park-md-21146/index.html',
    'areas/annapolis-md-21401.php'     => 'areas-served/annapolis-md-21401/index.html',
    'areas/annapolis-md-21403.php'     => 'areas-served/annapolis-md-21403/index.html',
    'areas/glen-burnie-md-21061.php'   => 'areas-served/glen-burnie-md-21061/index.html',
    'areas/arnold-md-21012.php'        => 'areas-served/arnold-md-21012/index.html',
    'areas/pasadena-md-21122.php'      => 'areas-served/pasadena-md-21122/index.html',
    'areas/columbia-md-21044.php'      => 'areas-served/columbia-md-21044/index.html',
    'kw-tms-near-me.php'          => 'tms-therapy-near-me/index.html',
    'kw-mert-near-me.php'         => 'mert-therapy-near-me/index.html',
    'kw-autism-near-me.php'       => 'autism-treatment-near-me/index.html',
    'kw-depression-near-me.php'   => 'depression-treatment-near-me/index.html',
    'kw-ptsd-near-me.php'         => 'ptsd-treatment-near-me/index.html',
    'kw-anxiety-near-me.php'      => 'anxiety-treatment-near-me/index.html',
    'kw-ocd-near-me.php'          => 'ocd-treatment-near-me/index.html',
    'kw-adhd-near-me.php'         => 'adhd-treatment-near-me/index.html',
    'kw-tbi-near-me.php'          => 'tbi-treatment-near-me/index.html',
    'kw-sleep-near-me.php'        => 'sleep-disorder-treatment-near-me/index.html',
    'kw-qeeg-near-me.php'         => 'qeeg-brain-mapping-near-me/index.html',
    'kw-tms-insurance.php'        => 'tms-covered-by-insurance/index.html',
    'kw-tms-houston.php'          => 'tms-clinic-houston-texas/index.html',
    'kw-mert-cost.php'            => 'mert-therapy-cost/index.html',
    'kw-tms-gambrills.php'        => 'tms-clinic-gambrills-maryland/index.html',
    'kw-mental-health-near-me.php'=> 'mental-health-clinic-near-me/index.html',
    'kw-dementia-near-me.php'     => 'dementia-cognitive-treatment-near-me/index.html',
    'tricare-insurance.php'       => 'tricare-insurance/index.html',
    'condloc/sugar-land-depression.php' => 'locations/houston-sugar-land-tx/tms-depression-treatment/index.html',
    'condloc/sugar-land-autism.php'     => 'locations/houston-sugar-land-tx/autism-mert-therapy/index.html',
    'condloc/sugar-land-ptsd.php'       => 'locations/houston-sugar-land-tx/ptsd-treatment/index.html',
    'condloc/sugar-land-anxiety.php'    => 'locations/houston-sugar-land-tx/anxiety-treatment/index.html',
    'condloc/sugar-land-ocd.php'        => 'locations/houston-sugar-land-tx/ocd-tms-treatment/index.html',
    'condloc/sugar-land-adhd.php'       => 'locations/houston-sugar-land-tx/adhd-mert-treatment/index.html',
    'condloc/sugar-land-tbi.php'        => 'locations/houston-sugar-land-tx/tbi-concussion-treatment/index.html',
    'condloc/sugar-land-sleep.php'      => 'locations/houston-sugar-land-tx/sleep-insomnia-treatment/index.html',
    'condloc/sugar-land-memory.php'     => 'locations/houston-sugar-land-tx/memory-dementia-care/index.html',
    'condloc/sugar-land-parkinsons.php' => 'locations/houston-sugar-land-tx/parkinsons-treatment/index.html',
    'condloc/gambrills-depression.php'  => 'locations/washington-dc-metro/tms-depression-treatment/index.html',
    'condloc/gambrills-autism.php'      => 'locations/washington-dc-metro/autism-mert-therapy/index.html',
    'condloc/gambrills-ptsd.php'        => 'locations/washington-dc-metro/ptsd-treatment/index.html',
    'condloc/gambrills-anxiety.php'     => 'locations/washington-dc-metro/anxiety-treatment/index.html',
    'condloc/gambrills-ocd.php'         => 'locations/washington-dc-metro/ocd-tms-treatment/index.html',
    'condloc/gambrills-adhd.php'        => 'locations/washington-dc-metro/adhd-mert-treatment/index.html',
    'condloc/gambrills-tbi.php'         => 'locations/washington-dc-metro/tbi-concussion-treatment/index.html',
    'condloc/gambrills-sleep.php'       => 'locations/washington-dc-metro/sleep-insomnia-treatment/index.html',
    'condloc/gambrills-memory.php'      => 'locations/washington-dc-metro/memory-dementia-care/index.html',
    'condloc/gambrills-parkinsons.php'  => 'locations/washington-dc-metro/parkinsons-treatment/index.html',
    'lp/tms/index.php'            => 'lp/tms/index.html',
    'lp/tms/thank-you.php'        => 'lp/tms/thank-you/index.html',
    'lp/tms-sugar-land/index.php' => 'lp/tms-sugar-land/index.html',
];
$_allPosts = require $root . '/partials/blog-posts.php';
foreach ($_allPosts as $_bSlug => $_bPost) {
    if (!empty($_bPost['draft'])) continue;
    $_bDest = 'blog/' . $_bSlug . '/index.html';
    if (!in_array($_bDest, $pages, true)) {
        $pages['@blog:' . $_bSlug] = $_bDest;
    }
}

foreach ($pages as $src => $dest) {
    $cmd  = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --render ' . escapeshellarg($src);
    $proc = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $html = stream_get_contents($pipes[1]);
    $err  = stream_get_contents($pipes[2]);
    fclose($pipes[1]); fclose($pipes[2]);
    if (proc_close($proc) !== 0) {
        fwrite(STDERR, "✗ Failed to render {$src}: " . trim($err ?: $html) . "\n");
        exit(1);
    }

    if (trim($html) === '' || stripos($html, '</html>') === false) {
        fwrite(STDERR, "✗ {$src} rendered incomplete HTML\n");
        exit(1);
    }

    $target = $dist . '/' . $dest;
    if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
    file_put_contents($target, $html);
    printf("✓ %s → dist/%s (%s KB)\n", $src, $dest, number_format(strlen($html) / 1024, 1));
}

/* ---------- Static assets ---------- */
function copy_dir(string $from, string $to): int {
    $count = 0;
    if (!is_dir($to)) mkdir($to, 0755, true);
    foreach (new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    ) as $item) {
        // Never publish source files or internal documents
        if ($item->getFilename() === '.DS_Store' || preg_match('/\.(php|docx?|md|heic)$/i', $item->getFilename())) continue;
        // Full-resolution originals (assets/apollo-tms/) stay local; the site uses the compressed copies in assets/img/apollo/
        if (strpos($item->getPathname(), '/apollo-tms') !== false) continue;
        // Client documents (assets/client-data/) are reference material for the team, never published
        if (strpos($item->getPathname(), '/client-data') !== false) continue;
        $target = $to . '/' . substr($item->getPathname(), strlen($from) + 1);
        if ($item->isDir()) {
            is_dir($target) || mkdir($target, 0755, true);
        } else {
            copy($item->getPathname(), $target);
            $count++;
        }
    }
    return $count;
}

// /assets → dist/assets (hero video, poster, images referenced by the page)
if (is_dir($root . '/assets')) {
    printf("✓ Copied %d file(s) from /assets\n", copy_dir($root . '/assets', $dist . '/assets'));
}
// /wp-content → dist/wp-content (files kept from the old WordPress site at their original URLs: research PDFs, images)
if (is_dir($root . '/wp-content')) {
    printf("✓ Copied %d file(s) from /wp-content\n", copy_dir($root . '/wp-content', $dist . '/wp-content'));
}
// /lp → dist/lp (landing page images; PHP sources and briefs are skipped)
if (is_dir($root . '/lp')) {
    printf("✓ Copied %d file(s) from /lp\n", copy_dir($root . '/lp', $dist . '/lp'));
}
// /public → site root (favicons, verification files, etc.)
if (is_dir($root . '/public')) {
    printf("✓ Copied %d file(s) from /public\n", copy_dir($root . '/public', $dist));
}

// Fail the build if a local asset any page references is missing
foreach ($pages as $dest) {
    preg_match_all('#(?:src|poster|data-src|href)="/?((?:assets|lp)/[^"\s]+\.(?:jpe?g|png|webp|mp4|svg|css|js|ico))"|[\s"](/(?:assets|lp)/[^"\s,]+\.(?:jpe?g|png|webp|mp4|svg))#', file_get_contents($dist . '/' . $dest), $m);
    foreach (array_unique(array_filter(array_merge($m[1], $m[2]))) as $asset) {
        if (!is_file($dist . '/' . ltrim($asset, '/'))) {
            fwrite(STDERR, "✗ Missing asset referenced by {$dest}: {$asset}\n");
            exit(1);
        }
    }
}

/* ---------- sitemap.xml, robots.txt & llms.txt ---------- */
$siteOrigin = 'https://novarahc.com/';
$lastmod = date('Y-m-d');
$sitemapUrls = [];
foreach ($pages as $src => $dest) {
    $html = file_get_contents($dist . '/' . $dest);
    // Exclude intentionally noindexed pages (ads landing pages, draft blog templates)
    if (preg_match('/<meta\s+name=["\']robots["\'][^>]*noindex/i', $html)) {
        continue;
    }
    $path = preg_replace('#index\.html$#', '', $dest);
    $loc = $siteOrigin . ltrim($path, '/');
    $priority = '0.7';
    if ($path === '') $priority = '1.0';
    elseif (str_starts_with($path, 'healthcare-services/') || str_starts_with($path, 'locations/') || $path === 'aba-and-mert-for-autism/') $priority = '0.9';
    elseif (in_array($path, ['about/', 'contact/', 'faq/', 'research/', 'reviews/', 'tms-quiz/', 'referral/', 'blog/'], true) || str_starts_with($path, 'blog/') || str_starts_with($path, 'areas-served/')) $priority = '0.8';
    $sitemapUrls[] = ['loc' => $loc, 'priority' => $priority];
}

$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
     . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($sitemapUrls as $u) {
    $xml .= "  <url>\n"
          . "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n"
          . "    <lastmod>{$lastmod}</lastmod>\n"
          . "    <changefreq>weekly</changefreq>\n"
          . "    <priority>{$u['priority']}</priority>\n"
          . "  </url>\n";
}
$xml .= "</urlset>\n";
file_put_contents($dist . '/sitemap.xml', $xml);
printf("✓ sitemap.xml (%d URLs)\n", count($sitemapUrls));

$robotsTxt = "User-agent: *\n"
           . "Allow: /\n\n"
           . "# AI / Answer Engine Crawlers\n"
           . "User-agent: GPTBot\n"
           . "Allow: /\n\n"
           . "User-agent: OAI-SearchBot\n"
           . "Allow: /\n\n"
           . "User-agent: ClaudeBot\n"
           . "Allow: /\n\n"
           . "User-agent: PerplexityBot\n"
           . "Allow: /\n\n"
           . "User-agent: Google-Extended\n"
           . "Allow: /\n\n"
           . "Sitemap: {$siteOrigin}sitemap.xml\n";
file_put_contents($dist . '/robots.txt', $robotsTxt);
echo "✓ robots.txt\n";

$llmsTxt = <<<'LLMS'
# Novara Healthcare — TMS & MeRT Therapy Clinics

> Novara Healthcare is a physician-directed neuromodulation clinic specializing in FDA-cleared Transcranial Magnetic Stimulation (rTMS) and quantitative EEG-guided Magnetic eResonance Therapy (MeRT), with outpatient locations in Sugar Land (Houston Metro), Texas and Gambrills (Washington, D.C. Metro), Maryland.

## Clinical Leadership & Equipment
- **Medical Director**: Gabriel N. Agbanyim, MD (Board-certified psychiatrist)
- **System Used**: neurocare Apollo TMS & qEEG/EKG brain mapping
- **Sugar Land, TX Phone**: (713) 818-4809 · Mon–Fri, 7:00 AM – 6:00 PM
- **Gambrills, MD Phone**: (301) 479-1341 · Mon–Fri, 9:00 AM – 5:00 PM
- **Consultations**: Free initial consultation and no-obligation benefits check

## Clinic Locations
- **Houston / Sugar Land, TX**: 5501 Cabrera Dr Suite 503, Sugar Land, TX 77479 · `(713) 818-4809` (`https://novarahc.com/locations/houston-sugar-land-tx/`)
- **Washington, D.C. Metro / Gambrills, MD**: 2401 Brandermill Suite 330, Gambrills, MD 21054 · `(301) 479-1341` (`https://novarahc.com/locations/washington-dc-metro/`)

## Core Treatments
- **TMS Therapy (FDA-Cleared)**: `https://novarahc.com/healthcare-services/tms-therapy/` — FDA-cleared for adult Major Depressive Disorder (MDD) and Obsessive-Compulsive Disorder (OCD); often eligible for insurance coverage (TX: Aetna, BCBS TX, Cigna, Medicare, TRICARE/TriWest/VACCN; MD: Humana, Aetna, Medicare, TRICARE/TriEast/VACCN, Humana Military).
- **Magnetic eResonance Therapy (MeRT)**: `https://novarahc.com/healthcare-services/magnetic-eresonance-therapy/` — Individualized protocol using resting-state qEEG + EKG targeting; used off-label where clinically appropriate for autism spectrum disorder, PTSD, TBI/concussion, anxiety, ADHD, sleep disorders, and cognitive decline.
- **ABA and MeRT for Autism**: `https://novarahc.com/aba-and-mert-for-autism/`
- **MeRT Plus Therapies**: `https://novarahc.com/healthcare-services/mert-plus-therapies/`

## Conditions Addressed
- [Depression](https://novarahc.com/healthcare-services/depression-therapy/)
- [Postpartum Depression (PPD)](https://novarahc.com/healthcare-services/postpartum-depression-treatment/)
- [PTSD & Veteran Care](https://novarahc.com/healthcare-services/ptsd-treatment-with-mert/)
- [Autism Spectrum Disorder (ASD)](https://novarahc.com/healthcare-services/autism-therapy/)
- [Anxiety Disorders](https://novarahc.com/healthcare-services/anxiety-treatment/)
- [OCD](https://novarahc.com/healthcare-services/ocd-treatment/)
- [ADHD](https://novarahc.com/healthcare-services/adhd-treatment/)
- [Traumatic Brain Injury & Concussion](https://novarahc.com/healthcare-services/traumatic-brain-injury-treatment/)
- [Sleep Disorders & Insomnia](https://novarahc.com/healthcare-services/sleep-disorders-treatment/)
- [Memory & Cognitive Decline](https://novarahc.com/healthcare-services/memory-cognitive-decline-treatment/)
- [Parkinson’s Disease Adjunctive Care](https://novarahc.com/healthcare-services/parkinsons-treatment/)

## Key Patient Resources
- [MeRT Therapy Cost & Financing](https://novarahc.com/mert-therapy-cost/)
- [Is TMS Covered by Insurance?](https://novarahc.com/tms-covered-by-insurance/)
- [TRICARE Insurance & PTSD Care](https://novarahc.com/tricare-insurance/)
- [Research Library](https://novarahc.com/research/): Peer-reviewed clinical studies with direct PubMed & journal citations
- [FAQ](https://novarahc.com/faq/): Sessions, safety, side effects, sleep tips, insurance, CareCredit & HSA
- [Patient Reviews & Stories](https://novarahc.com/reviews/)
- [Video Resources](https://novarahc.com/video-resources/)
- [TMS & MeRT Candidacy Quiz](https://novarahc.com/tms-quiz/)
- [Provider Referral Form](https://novarahc.com/referral/)
- [Sugar Land Travel & Lodging Guide](https://novarahc.com/places-to-stay-and-things-to-see-and-do-in-sugar-land-texas/)
- [Blog & Clinical Guides](https://novarahc.com/blog/): Patient education guides
  - [Can You Get Disability for Depression? Eligibility and Benefits](https://novarahc.com/blog/can-you-get-disability-for-depression/)
  - [What Does TMS Therapy Help With? Conditions, Symptoms, and Benefits](https://novarahc.com/blog/what-does-tms-therapy-help-with/)
- [Book a Free Consultation](https://novarahc.com/contact/)
LLMS;
require $root . '/partials/areas-data.php';
$llmsTxt .= "\n\n## Nearby Communities Served (from 77479 TX & 21054 MD)\n";
foreach ($areasServed as $aSlug => $aInfo) {
    $hubLabel = $areaHubs[$aInfo['hub']]['short'];
    $llmsTxt .= "- [{$aInfo['city']}, {$aInfo['state']} {$aInfo['zip']}](https://novarahc.com/areas-served/{$aSlug}/): {$aInfo['distance']} from {$hubLabel}\n";
}
require $root . '/partials/keyword-pages-data.php';
$llmsTxt .= "\n\n## High-Intent Service & Local Guides\n";
foreach ($kwPages as $kSlug => $kInfo) {
    $llmsTxt .= "- [{$kInfo['title']}](https://novarahc.com/{$kSlug}/)\n";
}
require $root . '/partials/condloc-data.php';
$llmsTxt .= "\n\n## Condition x Clinic Location Pages\n";
foreach ($condLocPages as $clInfo) {
    $hName = $areaHubs[$clInfo['hub']]['short'];
    $llmsTxt .= "- [{$clInfo['cond']['short']} in {$hName}](https://novarahc.com/{$clInfo['path']})\n";
}
$llmsTxt .= "\n\n## Full Clinical Blog Library\n";
foreach ($_allPosts as $_bSlug => $_bPost) {
    if (!empty($_bPost['draft'])) continue;
    $llmsTxt .= "- [{$_bPost['title']} ({$_bPost['date']})](https://novarahc.com/blog/{$_bSlug}/)\n";
}
file_put_contents($dist . '/llms.txt', $llmsTxt);
echo "✓ llms.txt\n";

echo "Build complete → dist/\n";
