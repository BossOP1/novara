<?php
/** Novara Healthcare: page not found. Rendered by partials/legal.php; router.php sends unknown URLs here with a 404 status. */
http_response_code(404);
$doc = [
    'path'    => '404/',
    'noindex' => true,
    'h1'      => 'Page not found',
    'title'   => 'Page Not Found | Novara Healthcare',
    'desc'    => 'This page could not be found. Visit the Novara Healthcare home page or call (713) 818-4809.',
    'intro'   => 'The page you were looking for has moved or does not exist.',
    'sections' => [
        ['Where to go next',
            'Start from the <a href="/">home page</a>, read about <a href="/healthcare-services/tms-therapy/">TMS therapy</a> or <a href="/healthcare-services/magnetic-eresonance-therapy/">MeRT</a>, or see our <a href="/locations/houston-sugar-land-tx/">Sugar Land, TX</a> and <a href="/locations/washington-dc-metro/">Gambrills, MD</a> clinics.'],
        ['Talk to our team',
            'Call <a href="tel:+17138184809">(713) 818-4809</a> or use the <a href="/contact/">contact page</a>.'],
    ],
];
require __DIR__ . '/partials/legal.php';
