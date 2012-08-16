<?php

/**
 * Autoloader, require_once's files as soon as the related class is instantiated
 * @return Boolean
 */
spl_autoload_register(function ($className) {
    $className = camelcaseToUnderscore($className);
    $paths = array(
        PATH_ROOT . DIRECTORY_SEPARATOR . "app" . DIRECTORY_SEPARATOR . $className . ".php"
    );
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return true;
        }
    }
    return false;
});

/**
 * Translates a camel case string into a string with underscores (e.g. firstName -> first_name)
 * @param $string, String, camelCase formatted string
 * @return String underscore formatted
 */
function camelcaseToUnderscore($string) {
    return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $string));
}
