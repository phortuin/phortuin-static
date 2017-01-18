<?php

/**
 * Gets all items ('articles') in a folder as an array of annotated Article instances
 * Ignores files starting with a dot:
 *
 * .
 * ..
 * .DS_Store
 *
 * @param  {string} $folder File folder
 * @return {array}
 */
function getSources($folder)
{
    foreach(scandir($folder) as $file) {
        if (substr($file, 0, 1) !== ".") {
            $fileName = basename($file);
            $fileParts = explode(".", $fileName);
            $slug = array_shift($fileParts); // will fail with myfile.blah.txt, but you shouldnt name your files that anyway
            $fileContents = file_get_contents($folder . $fileName);
            $article = new Article($slug, $fileContents);
            $articles[] = array(
                "slug" => $slug,
                "timestamp" => $article->getTimestamp(),
                "article" => $article
            );
        }
    }

    return $articles;
}

/**
 * Get the path for static files. This is only useful for dev purposes, where the
 * static path (as used in templates with {{ static_path }}) is simply the site root,
 * but on production it directs to an S3 bucket
 * @return string
 */
function getStaticPath() {
    return strpos($_SERVER["HTTP_HOST"], "phortuin.nl") === false ? "" : "http://static.phortuin.nl";
}

/**
 * Slugifies text.
 * Source: http://stackoverflow.com/questions/2955251/php-function-to-make-slug-url-string
 */
function slugify($text)
{
  // replace non letter or digits by -
  $text = preg_replace('~[^\\pL\d]+~u', '-', $text);

  // trim
  $text = trim($text, '-');

  // transliterate
  $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

  // lowercase
  $text = strtolower($text);

  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);

  if (empty($text))
  {
    return 'n-a';
  }

  return $text;
}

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


/**
 * Translates a camel case string into a string with underscores (e.g. firstName -> first_name)
 * @param $string, String, camelCase formatted string
 * @return String underscore formatted
 */
function camelcaseToUnderscore($string) {
    return strtolower(preg_replace("/([a-z])([A-Z])/", "$1_$2", $string));
}

/**
 * For printing easily readable stuff during dev/debug
 */
function pre($text) {
    echo "<pre>";
    print_r($text);
    echo "</pre>";
}
