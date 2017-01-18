<?php

require_once "lib/bootstrap.php";
require_once "lib/shared.php";

$articles = getSources(ARTICLES_FOLDER);
$pages = getSources(PAGES_FOLDER);
$allArticles = [];
$allPages = [];

foreach($articles as $key => $article) {
	$allArticles[] = array(
		"datetime_iso" => date(DATE_ISO8601, $article["timestamp"]),
		"is_published" => $article["article"]->getPublished() ? true : false,
		"label" => $article["article"]->getLabel() ?: null,
		"slug" => $article["slug"],
		"timestamp" => $article["timestamp"],
		"title" => $article["article"]->getTitle()
		);
}

foreach($pages as $key => $page) {
	$allPages[] = array(
		"datetime_iso" => date(DATE_ISO8601, $page["timestamp"]),
		"is_published" => $page["article"]->getPublished() ? true : false,
		"label" => $page["article"]->getLabel() ?: null,
		"slug" => $page["slug"],
		"timestamp" => $page["timestamp"],
		"title" => $page["article"]->getTitle()
		);
}

header("Access-Control-Allow-Origin: *"); // hum
header("Content-Type: application/json");
echo json_encode(array("articles" => $allArticles, "pages" => $allPages));
