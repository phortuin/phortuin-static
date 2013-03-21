<?php

class File {

    /**
     * Responsible for finding a file based on filename and type
     * @param String filename without folder or extension
     * @param String type which will define the folder/extension as set in config file
     */
    public function __construct($filename, $type)
    {
        $this->filename = $filename;
        $this->setType($type);
    }

    /**
     * Check if file exists
     * @return Boolean
     */
    public function exists()
    {
        return file_exists($this->path());
    }

    /**
     * Set type property
     * @param String type (see File#construct)
     */
    public function setType($type)
    {
        $filetypes = Config::get("filetypes");
        $this->type = $filetypes[$type];
    }

    /**
     * Real path on filesystem
     * @return String
     */
    public function path()
    {
        return PATH_ROOT . DIRECTORY_SEPARATOR . $this->type["folder"] . DIRECTORY_SEPARATOR . $this->filename . $this->type["extension"];
    }

    /**
     * Set content type header
     */
    public function setHeader()
    {
        header("Content-type: " . $this->type["contentType"]);
    }

    /**
     * Get file name
     * @return String
     */
    public function getFilename()
    {
        return $this->filename;
    }

}
