<?php

define("POST_FOLDER", dirname(__FILE__) . "/articles/");
date_default_timezone_set("Europe/Amsterdam");
setlocale(LC_TIME, "nl_NL");

require_once "lib/bootstrap.php";

$feedConfig = new File("feed", "config");
$feedProperties = array(
    "meta" => json_decode(file_get_contents($feedConfig->path()), true),
    "articles" => array()
);
$validFiles = array("robots.txt", "humans.txt");
$skipFiles = array(".", "..");

$files = scandir(POST_FOLDER);
foreach($files as $file) {
    if (!in_array($file, $skipFiles)) {
        $fileName = basename($file);
        $slug = array_shift(explode(".", $fileName)); // will fail with myfile.blah.txt, but you shouldnt name your files that anyway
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


// foreach ($feedProperties["articles"] as &$article)
// {
//     $article["timestamp"] = strtotime($article["date"]);
// }

$sorter = new array_sorter($feedProperties["articles"], "timestamp", true);
$newArticles = $sorter->sortit();

// add reference from one article to the next
foreach($newArticles as $key => &$article) {
    if (isset($newArticles[$key+1])) {
        $article["next"] = $newArticles[$key+1];
    }
}
//hmmz! this feed is not used for rendering individual articles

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

