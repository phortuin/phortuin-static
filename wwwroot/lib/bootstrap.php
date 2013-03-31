<?php

define("PATH_ROOT", $_SERVER["DOCUMENT_ROOT"]);
define("PATH_CONFIG", PATH_ROOT . DIRECTORY_SEPARATOR . "config" . DIRECTORY_SEPARATOR . "config.json");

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

/**
 * Autoloader for Dropbox plugin
 */
spl_autoload_register(function($class){
    $class = str_replace("\\", "/", $class);
    if (strpos($class, "Dropbox") !== 0) {
        return;
    }
    require_once("vendor/$class.php");
});

/**
 * Translates a camel case string into a string with underscores (e.g. firstName -> first_name)
 * @param $string, String, camelCase formatted string
 * @return String underscore formatted
 */
function camelcaseToUnderscore($string) {
    return strtolower(preg_replace("/([a-z])([A-Z])/", "$1_$2", $string));
}

/**
 * For printing easily readable stuff during dev/debug
 */
function pre($text) {
    echo "<pre>";
    print_r($text);
    echo "</pre>";
}

require_once "vendor/markdown.php";
require_once "vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

// Dropbox config
// Note: Currently no encryption on development

// Set your consumer key, secret and callback URL
$key    = "8gubci9aj6q86gp";
$secret = "hfzbbdyuq71ed06";

// Check whether to use HTTPS and set the callback URL
$protocol = (!empty($_SERVER["HTTPS"])) ? "https" : "http";
$callback = $protocol . "://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];

// Create the storage object
$storage = new \Dropbox\OAuth\Storage\Session();

// Create the consumer and API objects
$OAuth = new \Dropbox\OAuth\Consumer\Curl($key, $secret, $storage, $callback);
$dropbox = new \Dropbox\API($OAuth);
