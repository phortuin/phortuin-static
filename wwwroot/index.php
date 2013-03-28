<?php

define("PATH_ROOT", $_SERVER['DOCUMENT_ROOT']);
define("PATH_CONFIG", PATH_ROOT . DIRECTORY_SEPARATOR . "config" . DIRECTORY_SEPARATOR . "config.json");

require_once "lib/init.php";
require_once "lib/vendor/markdown.php";
require_once "lib/vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

/**
 * For printing easily readable stuff during dev/debug
 */
function pre($text) {
    echo "<pre>";
    print_r($text);
    echo "</pre>";
}

if (array_key_exists("build", $_GET)) {
    $dir = dir("articles") or die ("no folder");
    $files = array();

    while (($entry = $dir->read()) !== false) {
        if ($entry !== "." && $entry !== ".." && !is_dir($entry) && strpos($entry, ".markdown") !== false) {
            $files[] = $entry;
        }
    }
    $dir->close();

    $feed = new File("feed", "config");
    $feedProperties = array();
    $feedProperties["meta"] = json_decode(file_get_contents($feed->path()), true);
    $feedProperties["articles"] = array();

    foreach ($files as $file) {
        $file = str_replace(".markdown", "", $file);
        $request = new Request($file);
        $article = new Article($request->getDocument());
        $feedProperties["articles"][] = $article->getProperties();
        // $handle = fopen("public/$file.html", "w");
        // fwrite($handle, $article->render());
        // echo "Wrote article: $file<br/>";
    }
    
    // build RSS based on feedproperties
    // build index based on feedproperties

    $rss = new RSS($feedProperties);

    $handle = fopen("public/rss.xml", "w");
    fwrite($handle, $rss->render());

    pre($feedProperties);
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
