<?php

class Article {

    /**
     * Article is responsible for retrieving the article including meta data
     * @param String filename
     */
    public function __construct($filename)
    {
        $this->file = new File($filename, "article");
        $this->errorFile = new File("404", "page");
    }

    /**
     * Render the article
     * The main layout template is rendered using the article's template as a partial
     * @return String
     */
    public function render()
    {
        $layout = new Template("layout");
        list($template, $article) = $this->parseContent();
        $mustache = new Mustache_Engine(array("partials" => array("template" => $template->rawContent())));
        return $mustache->render($layout->rawContent(), $article);
    }

    /**
     * Parse content
     * @return Array containing template object and renderable content array
     */
    private function parseContent()
    {
        list($meta, $content) = $this->getMetaAndContent();
        $template = new Template($this->templateName($meta));
        $article = $this->getRenderable($meta, $content);
        return array($template, $article);
    }

    /**
     * Get meta info and content from article source
     * @return Array
     */
    private function getMetaAndContent()
    {
        $contentParts = explode("\n\n", $this->rawContent());
        $meta = json_decode(array_shift($contentParts), true);
        $content = implode("\n\n", $contentParts);
        return array($meta, $content);
    }

    /**
     * Get properties (meta info) from article
     * @return Array
     */
    public function getProperties() {
        list($meta, $content) = $this->getMetaAndContent();
        $meta["slug"] = $this->file->getFilename();
        $meta["template"] = $this->templateName($meta);
        return $meta;
    }

    /**
     * Get raw content
     * @return String
     */
    public function rawContent()
    {
        if ($this->file->exists()) {
            return file_get_contents($this->file->path());
        } else {
            return file_get_contents($this->errorFile->path());
        }
    }

    /**
     * Get template name
     * @param Array meta data possible containing info about the template
     * @return String
     */
    private function templateName($meta = array())
    {
        if (array_key_exists("template", $meta)) {
            return $meta["template"];
        } else {
            return Config::get("defaultTemplate");
        }
    }

    /**
     * Get renderable content using Markdown
     * Content will be split up with three dashes '---' to separate the main article and an aside
     * @param Array meta data
     * @param String content the original text content from the content file
     * @return Array
     */
    private function getRenderable($meta, $content)
    {
        list($main, $aside) = explode("---", $content);
        $mainHTML = markdown($main);
        $asideHTML = markdown($aside);
        return array_merge($meta, 
            array(
                "main" => $mainHTML,
                "aside" => $asideHTML
            )
        );
    }

}
