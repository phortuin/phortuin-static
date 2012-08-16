<?php

class Config {

    /**
     * Stateless class that knows how to parse and return config values
     */
    public function __construct() {
        $this->config = json_decode(file_get_contents(PATH_CONFIG), true);
    }

    /**
     * Store a reference to an instance of Config to be reused
     * @return Config object
     */
    private static function sharedInstance() {
        static $sharedInstance = null;
        if ($sharedInstance == null) {
            $sharedInstance = new Config;
        }
        return $sharedInstance;
    }

    /**
     * Get value from config
     * @param String key
     * @return Mixed
     */
    public static function get($key) {
        $config = Config::sharedInstance();
        if (array_key_exists($key, $config->config)) {
            return $config->config[$key];
        } else {
            return null;
        }
    }

}
