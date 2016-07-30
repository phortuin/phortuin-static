<?php

date_default_timezone_set("Europe/Amsterdam");
setlocale(LC_TIME, "nl_NL");

define("PATH_ROOT", $_SERVER["DOCUMENT_ROOT"] ?: $_SERVER["PWD"]);
define("PATH_CONFIG", PATH_ROOT . DIRECTORY_SEPARATOR . "config" . DIRECTORY_SEPARATOR . "config.json");
define("POST_FOLDER", dirname(__FILE__) . "/../../content/");
define("ARTICLES_FOLDER", POST_FOLDER . "articles/");
define("PAGES_FOLDER", POST_FOLDER . "pages/");
define("WRITE_HASH", "efb2a684e4afb7d55e6147fbe5a332ee");
define("BUILD_HASH", "b0da275520918e23dd615e2a747528f1");

/**
 * Autoloader for app/blah.php classes
 */
spl_autoload_register(function ($className) {
    $className = camelcaseToUnderscore($className);
    $paths = array(
        PATH_ROOT . DIRECTORY_SEPARATOR . "app" . DIRECTORY_SEPARATOR . $className . ".php"
    );
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
        }
    }
    return;
});

require_once "vendor/Michelf/MarkdownExtra.inc.php";
require_once "vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();
