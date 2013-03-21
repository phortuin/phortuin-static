<?php

class RSS extends Document {

    /**
     * RSS is responsible for retrieving and displaying the RSS feed
     * @param String name
     */
    public function __construct($name)
    {
        $this->name = $name;
        $this->file = new File($name, "rss");
    }

}
