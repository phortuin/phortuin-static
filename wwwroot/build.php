<?php

define("POST_FOLDER", "/Users/Phortuin/Code/AFO/phortuin-static/wwwroot/articles/");
date_default_timezone_set("Europe/Amsterdam");

require_once "lib/bootstrap.php";

$feed = new File("feed", "config");
$feedProperties = array();
$feedProperties["meta"] = json_decode(file_get_contents($feed->path()), true);
$feedProperties["articles"] = array();

$validFiles = array("robots.txt", "humans.txt");


$files = scandir(POST_FOLDER);
foreach($files as $file) {
    if ($file != "." && $file != "..") {
        $fileName = basename($file);
        $slug = explode(".", $fileName);
        $slug = $slug[0];
        $file = file_get_contents(POST_FOLDER . $fileName);
        $request = new Request($slug);
        $article = new Article($request->getDocument(), $file);
        $feedProperties["articles"][] = $article->getProperties();
        $handle = fopen("public/$slug.html", "w");
        fwrite($handle, $article->render());
        $validFiles[] = "$slug.html";
        $log[] = "Wrote article: $slug";
    }
}

// $pages = $dropbox->metaData();
// foreach($pages["body"]->contents as $file) {
//     if (!$file->is_dir) {
//         $fileName = basename($file->path);
//         $slug = explode(".", $fileName);
//         $slug = $slug[0];
//         $file = $dropbox->getFile($file->path);
//         $request = new Request($slug);
//         $article = new Article($request->getDocument(), $file);
//         $handle = fopen("public/$slug.html", "w");
//         fwrite($handle, $article->render());
//         $validFiles[] = "$slug.html";
//         $log[] = "Wrote page: $slug";
//     }
// }

foreach ($feedProperties["articles"] as &$article)
{
    $article["timestamp"] = strtotime($article["date"]);
    $article["isotime"] = date("c", strtotime($article["date"]));
}

$sorter = new array_sorter($feedProperties["articles"], "timestamp", true);
$newArticles = $sorter->sortit();

$feedProperties["articles"] = $newArticles;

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
    if (is_dir("public/$file") === false) {
        if (array_search($file, $validFiles) === false) {
            $log[] = "Deleted $file";
            @unlink("public/$file");
        }
    }
}

foreach ($log as $logLine) {
    echo "$logLine<br/>";
}

