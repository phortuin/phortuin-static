<?php

class RSS {

    /**
     * RSS is responsible for retrieving and displaying the RSS feed
     * @param $feed, Array with feed parameters
     */
    public function __construct($feed = array()) {
        $this->feed = $feed;
        $this->file = new File("rss", "rss");
    }

    /**
     * Render the rss feed from the rss.xml template and feed.json
     * @return String, HTML formatted
     */
    public function render()
    {
        $mustache = new Mustache_Engine();
        return $mustache->render($this->rawContent(), $this->feed);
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
