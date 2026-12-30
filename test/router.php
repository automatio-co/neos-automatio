<?php

// The rewrite rules of Neos for the web server of PHP.
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (strpos($path, '/_Resources/') === 0 && is_file($_SERVER['DOCUMENT_ROOT'] . $path)) {
    return false;
}
putenv('FLOW_REWRITEURLS=1');
$_SERVER['FLOW_REWRITEURLS'] = '1';
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $_SERVER['DOCUMENT_ROOT'] . '/index.php';
require $_SERVER['DOCUMENT_ROOT'] . '/index.php';
