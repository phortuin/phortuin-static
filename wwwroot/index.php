<?php

define("PATH_ROOT", $_SERVER['DOCUMENT_ROOT']);
define("PATH_CONFIG", PATH_ROOT . DIRECTORY_SEPARATOR . "config" . DIRECTORY_SEPARATOR . "config.json");

require_once "lib/init.php";
require_once "lib/vendor/markdown.php";
require_once "lib/vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

if (array_key_exists("build", $_GET)) {
    $dir = dir("articles") or die ("no folder");
    $files = array();

    while (($entry = $dir->read()) !== false) {
        if ($entry !== "." && $entry !== ".." && !is_dir($entry) && strpos($entry, ".markdown") !== false) {
            $files[] = $entry;
        }
    }
    $dir->close();

    foreach ($files as $file) {
        $file = str_replace(".markdown", "", $file);
        $request = new Request($file);
        $article = new Article($request->route());
        $handle = fopen("public/$file.html", "w");
        fwrite($handle, $article->render());
        echo "Wrote article: $file<br/>";
    }
    echo "Finished.";
} else {
    $request = new Request();
    switch ($request->getType()) {
        case "index":
            $page = new Index();
            break;
        case "rss":
            $page = new RSS();
            break;
        case "article":
            $page = new Article($request->getDocument());
            break;
    }

    if (!$page->file->exists()) {
        header($_SERVER["SERVER_PROTOCOL"] . " 404 Not Found");
    }

    $page->file->setHeader();
    echo $page->render();
}
