<?php

class Request {

    /**
     * Request contains info about the http request
     * @param $uri String
     */
    public function __construct($uri = null)
    { 
        $this->uri = $uri ?: $this->getURI();
        $this->setRoute();
    }

    /**
     * Get type
     * @return String
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Get document name (more or less equal to the request)
     * @return String
     */
    public function getDocument()
    {
        return $this->document;
    }

    /**
     * Very basic routing based on request URI and config/config.json
     */
    private function setRoute()
    {
        $request = str_replace("/", "_", $this->uri);
        $type = "";
        foreach(Config::get("routes") as $route) {
            if (array_key_exists($request, $route)) {
                $type = $route[$request];
            }
        }
        $this->type = ($type) ? $type : Config::get("defaultType");
        $this->document = $request;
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
            return "index";
        } else {
            return substr($requestURI, 1);
        }
    }

}
