<?php

require_once "lib/bootstrap.php";

//md5 hash of the word 'build'
if ($_SERVER["REQUEST_URI"] != "/b0da275520918e23dd615e2a747528f1") {
    header("Location: /");
}

function getSources($folder)
{
    foreach(scandir($folder) as $file) {
        if (!in_array($file, array(".", ".."))) {
            $fileName = basename($file);
            $slug = array_shift(explode(".", $fileName)); // will fail with myfile.blah.txt, but you shouldnt name your files that anyway
            $file = file_get_contents($folder . $fileName);
            $article = new Article($slug, $file);
            $articles[] = array(
                "slug" => $slug,
                "timestamp" => $article->getTimestamp(),
                "article" => $article
            );
        }
    }

    return $articles;
}

function writeFile($articleObj, $preview = false)
{
    $slug = $articleObj->slug;
    $path = "public/" . ($preview ? "preview/" : "") . $slug;
    @mkdir($path);
    $handle = fopen($path . "/index.html", "w");
    fwrite($handle, $articleObj->render());

    return $slug;
}


function build($verbose = false) {

    $feedConfig = new File("feed", "config");
    $feedProperties = array(
        "meta" => json_decode(file_get_contents($feedConfig->path()), true),
        "articles" => array()
    );
    $validFiles = array(
        "assets",
        ".",
        "..",
        "robots.txt",
        "humans.txt",
        "preview",
        ".htaccess",
        "favicon.ico"
    );
    $validPreviews = array(
        ".",
        ".."
    );
    $articles = getSources(ARTICLES_FOLDER);

    $sorter = new array_sorter($articles, "timestamp", true);
    $newArticles = $sorter->sortit();

    foreach($newArticles as $key => &$article) {

        // set article object to local var
        $articleObj = $article["article"];

        if ($articleObj->getPublished()) {

            // set article's 'next'
            if (isset($newArticles[$key + 1])) {
                $articleObj->setNext($newArticles[$key + 1]["article"]);
            }

            // store feedproperties
            $feedProperties["articles"][] = $articleObj->getProperties();

            // write files as /slug/index.html
            $slug = writeFile($articleObj);
            $validFiles[] = $slug;
            $log[] = " A  $slug";


        } else {

            $slug = writeFile($articleObj, true);
            $validPreviews[] = $slug;
            $log[] = "(A) $slug";
        }
    }

    $pages = getSources(PAGES_FOLDER);
    $indexPage = "";

    foreach($pages as $key => &$page) {
        $pageObj = $page["article"];
        if ($pageObj->slug == "index") {
            // ignore index page, its used internally
            $indexPage = $pageObj;
            continue;
        }
        if ($pageObj->getPublished()) {
            $slug = writeFile($pageObj);
            $validFiles[] = $slug;
            $log[] = " P  $slug";
        } else {
            $slug = writeFile($pageObj, true);
            $validPreviews[] = $slug;
            $log[] = "(P) $slug";
        }
    }

    //rss ignores pages, obviously
    $rss = new RSS($feedProperties);
    $index = new Index($feedProperties, $indexPage);
    $four04 = new Page("404");

    $handle = fopen("public/rss.xml", "w");
    fwrite($handle, $rss->render());
    $validFiles[] = "rss.xml";
    $log[] = "    RSS";

    $handle = fopen("public/index.html", "w");
    fwrite($handle, $index->render());
    $validFiles[] = "index.html";
    $log[] = "    index";

    $handle = fopen("public/404.html", "w");
    fwrite($handle, $four04->render());
    $validFiles[] = "404.html";
    $log[] = "    404";

    // cleanup
    $handle = opendir("public");
    while(false !== ($file = readdir($handle))) {
        if (array_search($file, $validFiles) === false) {
            $log[] = " D  $file";
            if (is_dir("public/$file")) {
                unlink("public/$file/index.html");
                rmdir("public/$file");
            } else {
                unlink("public/$file");
            }
        }
    }

    $handle = opendir("public/preview");
    while(false !== ($file = readdir($handle))) {
        if (array_search($file, $validPreviews) === false) {
            $log[] = "(D) $file";
            if (is_dir("public/preview/$file")) {
                unlink("public/preview/$file/index.html");
                rmdir("public/preview/$file");
            } else {
                unlink("public/preview/$file");
            }
        }
    }

    if ($verbose) {
        echo "<pre>";
        foreach ($log as $logLine) {
            echo "$logLine<br/>";
        }
        echo "</pre>";
    }

}

//
//  HERE WE GO
//

$method = $_SERVER["REQUEST_METHOD"];

if ($method == "POST") {

  $json = json_decode($_POST["payload"], true);

  // vewy bad
  if ($json) {

      $published = !isset($_GET["preview"]);
      $page = isset($_GET["page"]);
      $filename = slugify($json["name"]);
      $file = ($page ? PAGES_FOLDER : ARTICLES_FOLDER) . "$filename.md";

      $meta = array(
        "title" => $json["name"],
        "date" => $json["created_at"],
        "last_modified" => $json["updated_at"],
        "published" => $published
      );

      $filecontents = json_encode($meta, JSON_PRETTY_PRINT) . "\n\n" . $json["content"];

      file_put_contents($file, $filecontents);

      build();

      if ($published) {
        header($_SERVER["SERVER_PROTOCOL"] . " 302 Found");
        header("Location: http://phortuin.nl/$filename.html"); // Tells Draftin where file was published
      }

  } else {

      header($_SERVER["SERVER_PROTOCOL"] . " 400 Bad Request");

  }

} elseif ($method == "GET") {
    build(true);
}
