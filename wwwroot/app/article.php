<?php

class Article extends Document {

    /**
     * Article is responsible for retrieving the article including meta data
     * @param String filename
     */
    public function __construct($filename)
    {
        $this->file = new File($filename, "article");
        $this->errorFile = new File("404", "article");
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
        $mustache = new Mustache_Engine(array("partials" => array("content" => $template->rawContent())));
        return $mustache->render($layout->rawContent(), $article);
    }

    /**
     * Very basic error checking
     * @return Boolean
     */
    public function error()
    {
        return !$this->exists();
    }

    /**
     * Parse content
     * @return Array containing template object and renderable content array
     */
    private function parseContent()
    {
        $contentParts = explode("\n\n", $this->rawContent());
        $meta = json_decode(array_shift($contentParts), true);
        $content = implode("\n\n", $contentParts);
        $template = new Template($this->templateName($meta));
        $article = $this->getRenderable($meta, $content);
        return array($template, $article);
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
            return Config::get("default_template");
        }
    }

    /**
     * Get renderable content using Markdown
     * @param Array meta data
     * @param String content the original text content from the content file
     * @return Array
     */
    private function getRenderable($meta, $content)
    {
        $contentHTML = markdown($content);
        return array_merge($meta, array("content" => $contentHTML));
    }

}
