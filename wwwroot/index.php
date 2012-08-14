<?php

require_once "lib/vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

class Template {

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function content()
    {
        return file_get_contents($this->file());
    } 

    public function exists() 
    {
        return file_exists($this->file());
    }

    public function render($content)
    {
        $mustache = new Mustache_Engine;
        return $mustache->render($this->content(), $content);
    }

    private function file()
    {
        return realpath(dirname(__FILE__)) . DIRECTORY_SEPARATOR . "templates" . DIRECTORY_SEPARATOR . $this->path . ".html";
    }

}

$contentPath = str_replace("/", "_", substr($_SERVER['REQUEST_URI'], 1)); // /projects/all -> templates/projects_all.html
$contentTemplate = new Template($contentPath);

if ($contentTemplate->exists()) {
    header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
} else {
    header($_SERVER["SERVER_PROTOCOL"] . " 404 Not Found");
    $contentTemplate = new Template("404");
}

$content = array("title"=>"YEAP");
echo $contentTemplate->render($content);
