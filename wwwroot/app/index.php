<?php

class Index {

    /**
     * Page is responsible for retrieving the article including meta data
     * @param String filename
     */
    public function __construct($feed = array())
    {
        $this->feed = $feed;
        $this->file = new File("index", "template");
    }

    /**
     * Render the index
     * @return String
     */
    public function render()
    {
        $layout = new Template("layout");
        $mustache = new Mustache_Engine(array("partials" => array("template" => $this->rawContent())));
        $articles = $this->getArticles();
        return $mustache->render($layout->rawContent(), $articles);
    }

    /**
     * Get articles from feed.json
     * @return Array
     */
    private function getArticles()
    {
        $featured = array_shift($this->feed["articles"]);
        return array("featured" => $featured, "articles" => $this->feed["articles"]);
    }

    /**
     * Get raw content
     * @return String
     */
    private function rawContent()
    {
        return file_get_contents($this->file->path());
    }

}
