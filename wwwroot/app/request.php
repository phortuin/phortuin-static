<?php

class Request {

    /**
     * Request contains info about the http request
     */
    public function __construct() { }

    /**
     * Get content 'route' based on request URI. First slash is removed and
     * concurrent slashes are replaced by underscores.
     * Eg.: /project/x -> project_x
     * @return String
     */
    public function route() {
        $requestURI = substr($_SERVER["REQUEST_URI"], 1);
        return str_replace("/", "_", $requestURI);
    }

}
