<?php

define("POST_FOLDER", dirname(__FILE__) . "/../content/");
date_default_timezone_set("Europe/Amsterdam");
setlocale(LC_TIME, "nl_NL");

require_once "lib/bootstrap.php";

$feedConfig = new File("feed", "config");
$feedProperties = array(
    "meta" => json_decode(file_get_contents($feedConfig->path()), true),
    "articles" => array()
);
$validFiles = array(
    "content",
    "assets",
    ".",
    "..",
    "robots.txt",
    "humans.txt"
);
$articles = array();

foreach(scandir(POST_FOLDER) as $file) {
    if (!in_array($file, array(".", ".."))) {
        $fileName = basename($file);
        $slug = array_shift(explode(".", $fileName)); // will fail with myfile.blah.txt, but you shouldnt name your files that anyway
        $file = file_get_contents(POST_FOLDER . $fileName);
        $article = new Article($slug, $file);
        $articles[] = array(
            "slug" => $slug,
            "timestamp" => $article->getTimestamp(),
            "article" => $article
        );
    }
}

$sorter = new array_sorter($articles, "timestamp", true);
$newArticles = $sorter->sortit();

foreach($newArticles as $key => &$article) {

    // set article object to local var
    $articleObj = $article["article"];

    // set article's 'next'
    if (isset($newArticles[$key + 1])) {
        $articleObj->setNext($newArticles[$key + 1]["article"]);
    }

    // store feedproperties
    $feedProperties["articles"][] = $articleObj->getProperties();

    // write files as /slug/index.html
    $slug = $articleObj->slug;
    @mkdir("public/$slug");
    $handle = fopen("public/$slug/index.html", "w");
    fwrite($handle, $articleObj->render());
    $validFiles[] = "$slug";
    $log[] = "Wrote article: $slug";
}

$rss = new RSS($feedProperties);
$index = new Index($feedProperties);

$handle = fopen("public/rss.xml", "w");
fwrite($handle, $rss->render());
$validFiles[] = "rss.xml";
$log[] = "Wrote RSS";

$handle = fopen("public/index.html", "w");
fwrite($handle, $index->render());
$validFiles[] = "index.html";
$log[] = "Wrote index";

// cleanup
$handle = opendir("public");
while(false !== ($file = readdir($handle))) {
    if (array_search($file, $validFiles) === false) {
        $log[] = "Deleted $file";
        if (is_dir("public/$file")) {
            unlink("public/$file/index.html");
            rmdir("public/$file");
        } else {
            unlink("public/$file");
        }
    }
}

foreach ($log as $logLine) {
    echo "$logLine<br/>";
}
