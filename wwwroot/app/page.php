<?php

class Page {

    /**
     * Page is a generic page
     * @param String fileName
     */
    public function __construct($fileName = "")
    {
        $this->file = new File($fileName, "template");
    }

    /**
     * Render the page
     * @return String
     */
    public function render()
    {
        $layout = new Template("layout");
        $mustache = new Mustache_Engine(array("partials" => array("template" => file_get_contents($this->file->path()))));
        return $mustache->render($layout->rawContent(), array(
            "published" => true,
            "static_path" => getStaticPath()
        )); // index: true prevents 'preview' bar
    }

}

?>
