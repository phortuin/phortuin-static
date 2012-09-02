<?php

define("PATH_ROOT", realpath(dirname(__FILE__)));
define("PATH_CONFIG", PATH_ROOT . DIRECTORY_SEPARATOR . "config" . DIRECTORY_SEPARATOR . "config.json");

require_once "lib/init.php";
require_once "lib/vendor/markdown.php";
require_once "lib/vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

$request = new Request();
$article = new Article($request->route());

if ($article->error()) {
    header($_SERVER["SERVER_PROTOCOL"] . " 404 Not Found");
}

echo $article->render();
