<?php
/**
 * Local preview only (never uploaded): copies the .htaccess rules for PHP's
 * built-in server. Run from the repo folder:
 *   php -S localhost:8000 router.php
 * then open http://localhost:8000
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// Hidden files and the dev folder are never served.
if (preg_match('#(^|/)\.|^/dev(/|$)#', $path)) {
    http_response_code(404);
    exit('Not found');
}
if ($path === '/') {
    require __DIR__ . '/index.php';
    return true;
}
// Real files (CSS, fonts, images) are served as they are.
if (is_file(__DIR__ . $path) && $path !== '/index.php') {
    return false;
}
// Anything else goes to the homepage, as on the live site.
header('Location: /', true, 301);
exit;
