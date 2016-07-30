<?php

class Index {

    /**
     * Index is responsible for creating an index of articles
     * - Renders list of articles with $feed
     * - Renders content of a passed 'article', usually
     *   coming from a page with the slug 'index'
     * @param Array $feed
     * @param Article instance $article
     */
    public function __construct($feed = array(), Article $article)
    {
        $this->feed = $feed;
        $this->file = new File("index", "template");
        $this->article = $article;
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
            "published" => true,
            "css_version" => substr(hash_file("md5", PATH_ROOT . "/public/css/index.css"), 0, 4),
            "latest_update" => strftime("%e %B", strtotime($hero["date"])),
            "description" => "Een bonte verzameling gelegenheidsverhalen",
            "description_tall" => "Een bonte verzameling gelegenheidsverhalen",
            "image" => "http://www.phortuin.nl/assets/images/champ.jpg",
            "title" => "Phortuin.nl",
            "content" => $this->article->getHTML(),
            "static_path" => getStaticPath()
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
