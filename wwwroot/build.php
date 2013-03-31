<?php

/**
* Handles multidimentional array sorting by a key (not recursive)
*
* @author Oliwier Ptak <aleczapka at gmx dot net>
*/
class array_sorter
{
    var $skey = false;
    var $sarray = false;
    var $sasc = true;

    /**
    * Constructor
    *
    * @access public
    * @param mixed $array array to sort
    * @param string $key array key to sort by
    * @param boolean $asc sort order (ascending or descending)
    */
    function array_sorter(&$array, $key, $asc=true)
    {
        $this->sarray = $array;
        $this->skey = $key;
        $this->sasc = $asc;
    }

    /**
    * Sort method
    *
    * @access public
    * @param boolean $remap if true reindex the array to rewrite indexes
    */
    function sortit($remap=true)
    {
        $array = &$this->sarray;
        uksort($array, array($this, "_as_cmp"));
        if ($remap)
        {
            $tmp = array();
            while (list($id, $data) = each($array))
                $tmp[] = $data;
            return $tmp;
        }
        return $array;
    }

    /**
    * Custom sort function
    *
    * @access private
    * @param mixed $a an array entry
    * @param mixed $b an array entry
    */
    function _as_cmp($a, $b)
    {
        //since uksort will pass here only indexes get real values from our array
        if (!is_array($a) && !is_array($b))
        {
            $a = $this->sarray[$a][$this->skey];
            $b = $this->sarray[$b][$this->skey];
        }

        //if string - use string comparision
        if (!ctype_digit($a) && !ctype_digit($b))
        {
            if ($this->sasc)
                return strcasecmp($a, $b);
            else 
                return strcasecmp($b, $a);
        }
        else
        {
            if (intval($a) == intval($b)) 
                return 0;

            if ($this->sasc)
                return (intval($a) > intval($b)) ? -1 : 1;
            else
                return (intval($a) > intval($b)) ? 1 : -1;
        }
    }

}

require_once "lib/bootstrap.php";

$feed = new File("feed", "config");
$feedProperties = array();
$feedProperties["meta"] = json_decode(file_get_contents($feed->path()), true);
$feedProperties["articles"] = array();

$validFiles = array("robots.txt", "humans.txt");

$articles = $dropbox->metaData("articles");
foreach($articles["body"]->contents as $file) {
    if (!$file->is_dir) {
        $fileName = basename($file->path);
        $slug = explode(".", $fileName);
        $slug = $slug[0];
        $file = $dropbox->getFile($file->path);
        $request = new Request($slug);
        $article = new Article($request->getDocument(), $file);
        $feedProperties["articles"][] = $article->getProperties();
        $handle = fopen("public/$slug.html", "w");
        fwrite($handle, $article->render());
        $validFiles[] = "$slug.html";
        $log[] = "Wrote article: $slug";
    }
}

$pages = $dropbox->metaData();
foreach($pages["body"]->contents as $file) {
    if (!$file->is_dir) {
        $fileName = basename($file->path);
        $slug = explode(".", $fileName);
        $slug = $slug[0];
        $file = $dropbox->getFile($file->path);
        $request = new Request($slug);
        $article = new Article($request->getDocument(), $file);
        $handle = fopen("public/$slug.html", "w");
        fwrite($handle, $article->render());
        $validFiles[] = "$slug.html";
        $log[] = "Wrote page: $slug";
    }
}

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
    
