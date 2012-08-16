<?php

class Template extends Document {

    /**
     * Template is responsible for retrieving the template in which content is rendered
     * @param String name
     */
    public function __construct($name)
    {
        $this->name = $name;
        $this->file = new File($name, "template");
        $this->errorFile = new File("404", "template");
    }

}
