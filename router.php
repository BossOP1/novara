<?php
/**
 * Local preview routing for PHP's built-in server.
 *
 *   php -S localhost:8001            (index.php hands unknown URLs to this file)
 *   php -S localhost:8001 router.php (also works)
 *
 * Maps the site's clean URLs (/about/, /healthcare-services/tms-therapy/, …) to their PHP sources,
 * using the same page list as build.php, so header and footer links work without building first.
 * Netlify does not use this file: it serves the static dist/ folder.
 */

$root = __DIR__;
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

// Real files (assets, images, scripts) are served as-is
if ($path !== '/' && is_file($root . $path)) {
    return false;
}

// Serve generated technical SEO/GEO files from dist/ during local preview
if (in_array($path, ['/sitemap.xml', '/robots.txt', '/llms.txt'], true) && is_file($root . '/dist' . $path)) {
    $types = ['/sitemap.xml' => 'application/xml; charset=UTF-8', '/robots.txt' => 'text/plain; charset=UTF-8', '/llms.txt' => 'text/plain; charset=UTF-8'];
    header('Content-Type: ' . $types[$path]);
    readfile($root . '/dist' . $path);
    return true;
}

// Build the route table from build.php's $pages list: 'src.php' => 'dest/index.html'
static $routes = null;
if ($routes === null) {
    $routes = [];
    preg_match_all("#'([^']+\.php)'\s*=>\s*'([^']+\.html)'#", file_get_contents($root . '/build.php'), $m, PREG_SET_ORDER);
    foreach ($m as [, $src, $dest]) {
        $url = '/' . preg_replace('#index\.html$#', '', $dest);
        $routes[$url] = $src;
    }
}

// /about → /about/
if (!str_ends_with($path, '/') && isset($routes[$path . '/'])) {
    header('Location: ' . $path . '/', true, 301);
    return true;
}

if (isset($routes[$path])) {
    $src = $routes[$path];
    // Called from index.php for the homepage itself: let index.php carry on rendering
    if ($src === 'index.php' && defined('NOVARA_FROM_INDEX')) {
        return false;
    }
    chdir(dirname($root . '/' . $src));
    require $root . '/' . $src;
    return true;
}

// Blog posts added in partials/blog-posts.php or as blog-<slug>.php
if (preg_match('#^/blog/([a-z0-9-]+)(/?)$#', $path, $m)) {
    $allBlogPosts = require $root . '/partials/blog-posts.php';
    if (is_file($root . '/blog-' . $m[1] . '.php') || (!empty($allBlogPosts[$m[1]]) && empty($allBlogPosts[$m[1]]['draft']))) {
        if ($m[2] === '') {
            header('Location: ' . $path . '/', true, 301);
            return true;
        }
        chdir($root);
        if (is_file($root . '/blog-' . $m[1] . '.php')) {
            require $root . '/blog-' . $m[1] . '.php';
        } else {
            $slug = $m[1];
            require $root . '/partials/blog.php';
        }
        return true;
    }
}
require $root . '/404.php';
return true;
