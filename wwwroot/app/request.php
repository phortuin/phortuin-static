<?php

class Request {

    /**
     * Request contains info about the http request
     * @param $uri String
     */
    public function __construct($uri = null)
    { 
        $this->uri = $uri ?: $this->getURI();
    }

    /**
     * Get content 'route' based on request URI. First slash is removed and
     * concurrent slashes are replaced by underscores.
     * Eg.: /project/x -> project_x
     * @return String
     */
    public function route()
    {
        return str_replace("/", "_", $this->uri);
    }

    /**
     * Get URI from server request variables.
     * If URI is a slash, replace with 'home', otherwise remove leading slash and return the rest
     * @return String
     */
    private function getURI()
    {
        $requestURI = $_SERVER["REQUEST_URI"];
        if ($requestURI === "/") {
            return "home";
        } else {
            return substr($requestURI, 1);
        }
    }

}
