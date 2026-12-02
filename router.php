<?php
// Start the site with:  php -S localhost:8000 router.php
// The built-in PHP server ignores .htaccess, so this blocks direct downloads of
// the database, the password file and the code in includes/.
$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if (preg_match('#^/(database|includes|deleted)(/|$)#i', $path)
    || preg_match('#/\.#', $path)
    || preg_match('#\.(db|sqlite|sqlite3|sql|sqbpro|json)$#i', $path)
    || preg_match('#/(Dockerfile|router\.php|make-password\.php)$#i', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

return false;   // everything else is served normally