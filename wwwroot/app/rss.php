<?php

class RSS {

    /**
     * RSS is responsible for retrieving and displaying the RSS feed
     * @param String name
     */
    public function __construct() {
        $this->file = new File("rss", "rss");
    }

    /**
     * Render the rss feed from the rss.xml template and feed.json
     * @return String, HTML formatted
     */
    public function render()
    {
        $mustache = new Mustache_Engine();
        $feed = $this->getFeed();
        return $mustache->render($this->rawContent(), $feed);
    }

    /**
     * Get feed; a json file in config folder
     * @return Array
     */
    private function getFeed()
    {
        $feed = new File("feed", "config");
        return json_decode(file_get_contents($feed->path()));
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
