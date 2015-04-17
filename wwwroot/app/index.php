<?php

class Index {

    /**
     * Index is responsible for creating an index of articles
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
        $hero = array_shift($this->feed["articles"]);
        return array(
            "hero" => $hero,
            "articles" => $this->feed["articles"],
            "index" => true,
            "latest_update" => strftime("%e %B", strtotime($hero["date"])),
            "description" => "Een bonte verzameling gelegenheidsverhalen",
            "description_tall" => "Een bonte verzameling gelegenheidsverhalen",
            "image" => "http://www.phortuin.nl/assets/images/champ.jpg",
            "title" => "Phortuin.nl"
        );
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
