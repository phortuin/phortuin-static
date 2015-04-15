<?php

require_once "lib/bootstrap.php";

//md5 hash of the word 'build'
if ($_SERVER["REQUEST_URI"] != "/b0da275520918e23dd615e2a747528f1") {
    header("Location: /");
}

function build($verbose = false) {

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
        "humans.txt",
        "preview",
        ".htaccess",
        "favicon.ico"
    );
    $validPreviews = array(
        ".",
        ".."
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

        if ($articleObj->getPublished()) {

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
            $validFiles[] = "$slug";
            $log[] = "Wrote article: $slug";
            fwrite($handle, $articleObj->render());

        } else {

            $slug = $articleObj->slug;

            @mkdir("public/preview/$slug");
            $handle = fopen("public/preview/$slug/index.html", "w");
            $validPreviews[] = "$slug";
            $log[] = "Wrote preview: $slug";
            fwrite($handle, $articleObj->render());

        }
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

    $handle = opendir("public/preview");
    while(false !== ($file = readdir($handle))) {
        if (array_search($file, $validPreviews) === false) {
            $log[] = "Deleted preview/$file";
            if (is_dir("public/preview/$file")) {
                unlink("public/preview/$file/index.html");
                rmdir("public/preview/$file");
            } else {
                unlink("public/preview/$file");
            }
        }
    }

    if ($verbose) {
        foreach ($log as $logLine) {
            echo "$logLine<br/>";
        }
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
      $filename = slugify($json["name"]);
      $file = POST_FOLDER . "$filename.md";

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
