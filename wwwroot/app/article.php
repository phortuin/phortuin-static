<?php

class Article extends Document {

    /**
     * Article is responsible for retrieving the article including meta data
     * @param Request
     */
    public function __construct(Request $request)
    {
        $this->file = new File($request->route(), "article");
        $this->errorFile = new File("404", "article");
    }

    /**
     * Render the content
     * @return String
     */
    public function render()
    {
        list($template, $content) = $this->parseContent();
        $mustache = new Mustache_Engine;
        return $mustache->render($template->rawContent(), $content);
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
        $mergedContent = $this->getRenderableContent($meta, $content);
        return array($template, $mergedContent);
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
    private function getRenderableContent($meta, $content)
    {
        $content = markdown($content);
        return array_merge($meta, array("content" => $content));
    }

}
