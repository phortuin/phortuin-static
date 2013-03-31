<?php

require_once "lib/bootstrap.php";

$feed = new File("feed", "config");
$feedProperties = array();
$feedProperties["meta"] = json_decode(file_get_contents($feed->path()), true);
$feedProperties["articles"] = array();

$articles = $dropbox->metaData("articles");
foreach($articles["body"]->contents as $file) {
    if (!$file->is_dir) {
        $fileName = basename($file->path);
        $slug = explode(".", $fileName);
        $slug = $slug[0];
        $destinationPath = "tmp/$slug.markdown";
        $file = $dropbox->getFile($file->path, $destinationPath);
        $request = new Request($slug);
        $article = new Article($request->getDocument());
        $feedProperties["articles"][] = $article->getProperties();
        $handle = fopen("public/$slug.html", "w");
        fwrite($handle, $article->render());
        $log[] = "Wrote article: $slug";
    }
}

$pages = $dropbox->metaData();
foreach($pages["body"]->contents as $file) {
    if (!$file->is_dir) {
        $fileName = basename($file->path);
        $slug = explode(".", $fileName);
        $slug = $slug[0];
        $destinationPath = "tmp/$slug.markdown";
        $file = $dropbox->getFile($file->path, $destinationPath);
        $request = new Request($slug);
        $article = new Article($request->getDocument());
        $handle = fopen("public/$slug.html", "w");
        fwrite($handle, $article->render());
        $log[] = "Wrote page: $slug";
    }
}

$rss = new RSS($feedProperties);
$index = new Index($feedProperties);

$handle = fopen("public/rss.xml", "w");
fwrite($handle, $rss->render());
$log[] = "Wrote RSS";

$handle = fopen("public/index.html", "w");
fwrite($handle, $index->render());
$log[] = "Wrote index";

foreach ($log as $logLine) {
    echo "$logLine<br/>";
}
    
