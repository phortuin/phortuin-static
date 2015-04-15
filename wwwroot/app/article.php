<?php

class Article {

    /**
     * Article is responsible for retrieving the article including meta data
     * @param String filename
     */
    public function __construct($slug, $file)
    {
        $this->slug = $slug;
        $this->file = $file;
    }

    /**
     * Gets timestamp (date) from meta content
     * @return Number
     */
    public function getTimestamp()
    {
        list($meta, $content) = $this->getMetaAndContent();
        return strtotime($meta["date"]);
    }

    /**
     * Gets title from meta content
     * @return String
     */
    public function getTitle()
    {
        list($meta, $content) = $this->getMetaAndContent();
        return $meta["title"];
    }

    /**
     * Gets whether article is published based on meta content
     * @return Boolean
     */
    public function getPublished()
    {
        list($meta, $content) = $this->getMetaAndContent();
        return (Boolean) $meta["published"];
    }

    /**
     * Set article's next property to hold an article
     * Used when building a list of articles & rendering a page where the
     * 'next' article should be easily accessed on the page
     * @param Article $article
     */
    public function setNext($article = Article)
    {
        $this->next = $article;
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
        $meta["readable_date"] = strftime("%e %B", strtotime($meta["date"]));
        $meta["isotime"] = date("c", strtotime($meta["date"]));
        $meta["slug"] = $this->slug;
        $content = implode("\n\n", $contentParts);
        return array($meta, $content);
    }

    /**
     * Get properties (meta info) from article
     * @return Array
     */
    public function getProperties() {
        list($meta, $content) = $this->getMetaAndContent();
        $meta["slug"] = $this->slug;
        $meta["template"] = $this->templateName($meta);
        $meta["rsscontent"] = $content;
        return $meta;
    }

    /**
     * Get raw content
     * @return String
     */
    public function rawContent()
    {
        return $this->file;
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
        $mainHTML = Michelf\Markdown::defaultTransform($content);
        $next = null;
        if ($this->next) {
            $next = array(
                "slug" => $this->next->slug,
                "title" => $this->next->getTitle()
            );
        }
        return array_merge($meta,
            array(
                "main" => $mainHTML,
                "template" => "article",
                "next" => $next
            )
        );
    }

}
