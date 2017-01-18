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
     * Gets label from meta content
     * @return String
     */
    public function getLabel()
    {
        list($meta, $content) = $this->getMetaAndContent();
        return array_key_exists("label", $meta) ? $meta["label"] : "";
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
     * Gets the text of the article. Not the raw file content, but the part
     * that the editor actually wrote
     * @return String
     */
    public function getText()
    {
        list($meta, $content) = $this->getMetaAndContent();
        return $content;
    }

    /**
     * Gets image from raw article content (markdown) by parsing a regular
     * expression, matching ![Alt text](file_url.ext)
     * @return String
     */
    public function getImage()
    {
        list($meta, $content) = $this->getMetaAndContent();
        preg_match_all("/\!\[.+\]\((.+)\)/", $content, $matches);
        if (isset($matches[1][0])) {
            return $matches[1][0];
        } else {
            return "http://www.phortuin.nl/assets/images/champ.jpg";
        }
    }

    /**
     * Get article's description by substringing 156 characters from
     * the article's content (preferably by striptagging HTML, since that's the
     * closest to the actual representation of text in the browser we can get)
     *
     * (Consecutive) newlines are replaced with a single space, and the text
     * is cut off at the nearest space character.
     *
     * @param string $html   The article's HTML
     * @param number $length Truncate at this character
     */
    public function getDescription($html = "", $length = 156) {
        if ($html) {
            $content = strip_tags($html);
        } else {
            list($meta, $content) = $this->getMetaAndContent();
        }
        $content = preg_replace("/[\r|\n]+/", " ", trim($content));
        return substr($content, 0, strrpos(substr($content, 0, $length), ' '));
    }

    /**
     * Get article's description, with some'mo characters than the default
     * 156 that is 'safe', since Fb and Tw support pretty much whatever
     * @param string $html   The article's HTML
     * @param number $length Truncate at this character
     *
     */
    public function getTallDescription($html = "", $length = 300) {
        return $this->getDescription($html, $length);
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
        $meta["readable_date"] = strftime("%e %b %Y", strtotime($meta["date"]));
        $meta["toc_date"] = strftime("%e %b", strtotime($meta["date"]));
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
     * Get HTML using Markdown. If content is passed, will just
     * transform and return, otherwise get content from internal function
     *
     * Additional config for markdown to support id's in headers, and to
     * transform {intro}text{intro} into paragraph with special css class.
     *
     * Source: https://michelf.ca/projects/php-markdown/configuration/#markdown
     *
     * @param  String $content
     * @return String
     */
    public function getHTML($content = "")
    {
        if (!$content) {
            list($meta, $content) = $this->getMetaAndContent();
        }

        $parser = new Michelf\MarkdownExtra;

        // Create valid HTML id from header text:
        // - Make header lowercase
        // - Greedily replace all non-alpha/non-numeric text with a hyphen
        // - Remove hyphens from the back/front of the string
        $parser->header_id_func = function ($header) {
            return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($header)), '-');
        };

        $content = preg_replace("/\{intro\}(.+)\{\/intro\}/", "<p class=\"article__intro\">$1</p>", $content);

        $content = preg_replace("/!\[(.+)\]\((.+)\)\r\n(.+)/", "![$1]($2)\n<span class=\"caption\">$3</span>", $content);

        return $parser->transform($content);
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
        $mainHTML = $this->getHtml($content);
        $next = null;
        if (isset($this->next)) {
            $next = array(
                "slug" => $this->next->slug,
                "title" => $this->next->getTitle()
            );
        }
        return array_merge($meta,
            array(
                "main" => $mainHTML,
                "template" => "article",
                "next" => $next,
                "image" => $this->getImage(),
                "description" => $this->getDescription($mainHTML),
                "description_tall" => $this->getTallDescription($mainHTML),
                "static_path" => getStaticPath()
            )
        );
    }

}
