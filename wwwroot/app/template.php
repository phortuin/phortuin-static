<?php

class Template {

    /**
     * Template is responsible for retrieving the template in which content is rendered
     * @param String name
     */
    public function __construct($name)
    {
        $this->name = $name;
        $this->file = new File($name, "template");
    }

    /**
     * Get raw content
     * @return String
     */
    public function rawContent()
    {
        return file_get_contents($this->file->path());
    }


}
