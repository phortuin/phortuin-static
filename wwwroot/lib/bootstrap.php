<?php

define("PATH_ROOT", $_SERVER["DOCUMENT_ROOT"]);
define("PATH_CONFIG", PATH_ROOT . DIRECTORY_SEPARATOR . "config" . DIRECTORY_SEPARATOR . "config.json");

/**
 * Autoloader for app/blah.php classes
 */
spl_autoload_register(function ($className) {
    $className = camelcaseToUnderscore($className);
    $paths = array(
        PATH_ROOT . DIRECTORY_SEPARATOR . "app" . DIRECTORY_SEPARATOR . $className . ".php"
    );
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
        }
    }
    return;
});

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

require_once "vendor/Michelf/Markdown.inc.php";
require_once "vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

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
