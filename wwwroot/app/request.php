<?php

class Request {

    /**
     * Request contains info about the http request
     * @param $uri String the URI. If not given, will be taken from the server request and first character ("/") stripped
     */
    public function __construct($uri = null) { 
        $this->uri = $uri ?: substr($_SERVER["REQUEST_URI"], 1);
    }

    /**
     * Get content 'route' based on request URI. First slash is removed and
     * concurrent slashes are replaced by underscores.
     * Eg.: /project/x -> project_x
     * @return String
     */
    public function route() {
        return str_replace("/", "_", $this->uri);
    }

}
