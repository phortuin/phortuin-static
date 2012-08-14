<?php

require_once "lib/vendor/markdown.php";
require_once "lib/vendor/Mustache/Autoloader.php";
Mustache_Autoloader::register();

interface FileHaving {

    public function file();

}

class File {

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

}

class Content extends File implements FileHaving  {

    public function render()
    {
        $rawContent = $this->content();
        $contentArray = explode("\n\n", $rawContent);
        $contentMeta = json_decode(array_shift($contentArray), 1);
        $contentText = implode("\n\n", $contentArray);
        return array_merge($contentMeta, array("content" => Markdown($contentText)));
    }

    public function file()
    {
        return realpath(dirname(__FILE__)) . DIRECTORY_SEPARATOR . "content" . DIRECTORY_SEPARATOR . $this->path . ".markdown"; 
    }

}

class Template extends File implements FileHaving  {

    public function render(Content $content)
    {
        $mustache = new Mustache_Engine;
        return $mustache->render($this->content(), $content->render());
    }

    public function file()
    {
        return realpath(dirname(__FILE__)) . DIRECTORY_SEPARATOR . "templates" . DIRECTORY_SEPARATOR . $this->path . ".html";
    }

}

$contentPath = str_replace("/", "_", substr($_SERVER['REQUEST_URI'], 1)); // /projects/all -> templates/projects_all.html
$contentTemplate = new Template($contentPath);
$content = new Content($contentPath);

if ($contentTemplate->exists()) {
    header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
} else {
    header($_SERVER["SERVER_PROTOCOL"] . " 404 Not Found");
    $contentTemplate = new Template("404");
}

echo $contentTemplate->render($content);
