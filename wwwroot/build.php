<?php

require_once "lib/bootstrap.php";
require_once "lib/shared.php";

/**
 * Writes an HTML file to the file system
 * @param  Article instance $articleObj  The article instance that is being
 *                                       rendered
 * @param  {boolean} $preview            If true, writes to a different folder
 * @return {string} $slug                For convenience, mostly
 */
function writeFile($articleObj, $preview = false)
{
    $slug = $articleObj->slug;
    $path = "public/" . ($preview ? "preview/" : "") . $slug;
    @mkdir($path);
    $handle = fopen($path . "/index.html", "w");
    fwrite($handle, $articleObj->render());

    return $slug;
}

/**
 * Gets the next article in a given array.
 * Will only return an article if it is published (getPublished() is true)
 *
 * Note: this function is recursive; if the next article is not published
 *       it increases the index and tries to return that article, ad infinitum
 *
 * Also, the $index parameter relates to the current article (the one that
 *   is being iterated over somewhere). This function should be read as
 *   "get next article in this list where the current article has index <x>"
 *
 * @param  {array}  $articles Array
 * @param  {number} $index    Array index of the current article
 * @return Article instance
 */
function getNextArticle($articles, $index)
{
    $nextIndex = $index + 1;
    if (isset($articles[$nextIndex])) {
        $nextArticle = $articles[$nextIndex]["article"];
        if ($nextArticle->getPublished()) {
            return $nextArticle;
        } else {
            return getNextArticle($articles, $nextIndex);
        }
    }
}

/**
 * Build!
 * @param  {boolean} $verbose If true, will output some info in plain HTML
 */
function build($verbose = false)
{

    $feedConfig = new File("feed", "config");
    $feedProperties = array(
        "meta" => json_decode(file_get_contents($feedConfig->path()), true),
        "articles" => array()
    );
    $validFiles = array(
        "css",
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

            // set next article
            $articleObj->setNext(getNextArticle($newArticles, $key));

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
        if (php_sapi_name() == "cli") {
            foreach ($log as $logLine) {
                echo "$logLine\n";
            }
        } else {
            echo "<pre>";
            foreach ($log as $logLine) {
                echo "$logLine<br/>";
            }
            echo "</pre>";
        }
    }

}

/**
 * Process post/put data; creates or overwrites file & triggers a build
 *
 * @param  {array} $meta File meta data
 * @param  {string} $content File content
 * @param  {string} $referer Used to set the right header after process is complete
 */
function processPayload($meta, $content, $referer)
{

    $slug = slugify($meta["title"]);
    $type = $meta["type"];
    unset($meta["type"]); // Don't want this in file contents
    $path = ($type == "page" ? PAGES_FOLDER : ARTICLES_FOLDER) . $slug . ".md";
    $body = json_encode($meta, JSON_PRETTY_PRINT) . "\n\n" . $content;

    file_put_contents($path, $body);

    build();

    if ($meta["published"] && $referer == "draftin") {
        header($_SERVER["SERVER_PROTOCOL"] . " 302 Found");
        header("Location: http://phortuin.nl/$slug.html"); // Tells Draftin where file was published
    } else {
        ok("$type saved", $slug);
    }

}

/**
 * Gets default payload, using global post data
 * Assumes post came from local /write form
 * @return {array}
 */
function getMeta()
{
    return array(
        "type" => $_POST["type"][0],
        "title" => $_POST["title"],
        "label" => $_POST["label"],
        "date" => $_POST["date"],
        "last_modified" => date(DateTime::ISO8601),
        "published" => isset($_POST["published"]) ?: false
    );
}

/**
 * Create a 400 bad request and show JSON formatted error
 * @param  {string} $message Error description for humans
 */
function badRequest($message)
{
    header($_SERVER["SERVER_PROTOCOL"] . " 400 Bad Request");
    header("Content-Type: application/json");
    echo json_encode(array("status" => "error", "message" => $message), JSON_PRETTY_PRINT);
}

/**
 * Create a 200 OK response and redirects to write page
 * @param  {string} $status Status message
 * @param  {string|false} $slug When false, won't redirect with slug parameter. Else adds &slug=$slug to querystring
 */
function ok($status, $slug = false)
{
    header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
    $location = "?status=$status" . ($slug ? "&slug=$slug" : "") . "#tab-edit";
    header("Location: /" . WRITE_HASH . $location);
}

//
//  HERE WE GO
//

$method = $_SERVER["REQUEST_METHOD"];
if ($method == "POST" && isset($_POST["_method"])) { // Pseudo verbs!
    $method = $_POST["_method"];
}

if ($method == "POST") {

    if (isset($_POST["payload"])) {

        // coming from Draftin
        $payload = json_decode($_POST["payload"], true);
        if ($payload) {
            processPayload(array(
                "type" => isset($_GET["page"]) ? "page" : "article",
                "title" => $payload["name"],
                "date" => $payload["created_at"],
                "last_modified" => $payload["updated_at"],
                "published" => !isset($_GET["preview"])
            ), $payload["content"], "draftin");
        } else {
            badRequest("Payload could not be found");
        }

    } else {

        // coming from local 'cms'
        $meta = getMeta();
        if ($meta["title"] && $_POST["content"]) {
            processPayload($meta, $_POST["content"], "local");
        } else {
            badRequest("Title and/or content missing");
        }

    }

} elseif ($method == "DELETE") {

    if (isset($_POST["slug"])) {

        $path = ($_POST["type"] == "page" ? PAGES_FOLDER : ARTICLES_FOLDER) . $_POST["slug"] . ".md";
        $slug = $_POST["slug"];
        $type = $_POST["type"];

        if (file_exists($path)) {
            unlink($path);
            build();
            ok("$type deleted");
        } else {
            badRequest("$type `$slug` could not be deleted");
        }

    }

} elseif ($method == "GET" || php_sapi_name() == "cli") {

    build(true);

}
