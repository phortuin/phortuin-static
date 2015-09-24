<?php

require_once "lib/bootstrap.php";
require_once "lib/shared.php";

$articles = getSources(ARTICLES_FOLDER);
$pages = getSources(PAGES_FOLDER);
$activeItem = array(
  "title" => "",
  "content" => "",
  "published" => false
);

$date = date(DateTime::ISO8601);
$type = "article";

if ($_GET && isset($_GET["slug"])) {
  $slug = htmlspecialchars($_GET["slug"]);
  foreach ($articles as &$article) {
    if ($slug == $article["slug"]) {
      $type = "article";
      $article["selected"] = true;
      $activeItem = array(
        "title" => $article["article"]->getTitle(),
        "content" => $article["article"]->getText(),
        "published" => $article["article"]->getPublished()
      );
      $date = date(DATE_ISO8601, $article["article"]->getTimestamp());
    }
  }
  foreach ($pages as &$page) {
    if ($slug == $page["slug"]) {
      $type = "page";
      $page["selected"] = true;
      $activeItem = array(
        "title" => $page["article"]->getTitle(),
        "content" => $page["article"]->getText(),
        "published" => $page["article"]->getPublished()
      );
      $date = date(DATE_ISO8601, $page["article"]->getTimestamp());
    }
  }
}

?><!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <script>
    function select(slug) {
      window.location.href = '<?php echo "/" . WRITE_HASH; ?>' + (slug ? '?slug=' + slug : '');
    }
    function hideStatus(delay) {
      var el = document.getElementById('status');
      if (el) {
        setTimeout(function() {
          el.style.display = 'none';
        }, delay || 0);
      }
    }
    function resizeTextarea() {
      var height = Math.max(document.documentElement.clientHeight, window.innerHeight || 0);
      document.getElementsByTagName('textarea')[0].style.height = (height - 200) + 'px';
    }
  </script>
  <style>
    * {
      box-sizing: border-box;
    }
    body, textarea, select, input, button {
      font-family: "Input Sans Narrow", Menlo;
      line-height: 1.4;
      -webkit-text-size-adjust: 100%;
    }
    body, textarea, input {
      font-size: 100%;
    }
    .button {
      font-size: 100%;
      background: #231f20;
      border: 0;
      border-radius: 0.25em;
      color: white;
      padding: 0.5em 1em;
      cursor: pointer;
    }
    .button:hover {
      background: #09f;
    }
    header {
      margin-bottom: 2em;
    }
    .container {
      width: 40em;
      margin-left: auto;
      margin-right: auto;
    }
    form div:last-child {
      margin-top: 1em;
    }
    input[type=text] {
      font-style: italic;
      font-size: 1.25em;
      border: 0;
      width: 100%;
      border-bottom: 1px solid #231f20;
      padding-bottom: 0.75em;
    }
    * {
      outline: none;
    }
    textarea {
      width: 100%;
      resize: none;
      padding: 1em 1em 1em 0;
      border: 0;
      height: 600px;
      border-bottom: 1px solid #231f20;
    }
    ::-webkit-input-placeholder {
      color: rgba(0, 0, 0, .3);
    }
    .status {
      position: fixed;
      left: 2em;
      background-color: #ffd90f;
      padding: 0.5em 1em;
    }
    .form-delete .button {
      float: right;
      margin-top: -2.375em;
    }
    .form-delete .button:hover {
      background-color: #f96033;
    }
    @media only screen and (max-width: 768px) {
      html {
        font-size: 75%;
      }

      .container {
        width: 100%;
      }

      .button-save {
        display: block;
        margin-top: 1em;
      }

    }
    </style>
</head>
<body onload="hideStatus(2000); resizeTextarea();">
  <?php if (isset($_GET["status"])) { ?>
  <div class="status" id="status">
    <?php echo htmlspecialchars(ucfirst($_GET["status"])) . "!"; ?>
  </div>
  <?php } ?>
  <header class="container">
    <select onchange="select(this.value);">
      <option>Pick...</option>
      <option disabled></option>
      <option disabled>ARTICLES</option>
      <option disabled></option>
      <?php foreach($articles as &$article) { ?>
      <option <?php if (isset($article["selected"])) { echo "selected "; } ?>value="<?php echo $article["slug"] ?>"><?php echo htmlspecialchars($article["article"]->getTitle()); ?><?php if (!$article["article"]->getPublished()) { echo " *"; } ?></option>
      <?php } ?>
      <option disabled></option>
      <option disabled>PAGES</option>
      <option disabled></option>
      <?php foreach($pages as &$page) { ?>
      <option <?php if (isset($page["selected"])) { echo "selected "; } ?>value="<?php echo $page["slug"] ?>"><?php echo htmlspecialchars($page["article"]->getTitle()); ?><?php if (!$page["article"]->getPublished()) { echo " *"; } ?></option>
      <?php } ?>
    </select>
    <button onclick="select()">Create new!</button>
  </header>

  <form method="post" class="container" action="/<?php echo BUILD_HASH; ?>">
    <input type="hidden" name="_method" value="POST">
    <input type="hidden" name="date" value="<?php echo $date; ?>">
    <div>
      <input type="text" name="title" placeholder="Title" value="<?php echo $activeItem["title"]; ?>">
    </div>
    <div>
      <textarea name="content" placeholder="Content"><?php echo $activeItem["content"]; ?></textarea>
    </div>
    <div>
      <label><input type="radio" name="type[]" value="page" <?php if ($type == "page") { echo " checked"; } ?>> Page</label>&nbsp;&nbsp;
      <label><input type="radio" name="type[]" value="article" <?php if ($type == "article") { echo " checked"; } ?>> Article</label>&nbsp;&nbsp;
      <label><input type="checkbox" name="published" <?php if ($activeItem["published"]) { echo " checked"; } ?>> Published</label>&nbsp;&nbsp;
      <button class="button button-save" type="submit">Save</button>
    </div>
  </form>

  <?php if (isset($slug)) { ?>
  <form class="container form-delete" method="post" action="/<?php echo BUILD_HASH; ?>" onsubmit="return confirm('Delete this <?php echo $type; ?>?');">
    <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="type" value="<?php echo $type; ?>">
    <input type="hidden" name="slug" value="<?php echo $slug; ?>">
    <button class="button" type="submit">Delete</button>
  </form>
  <?php } ?>
</body>
</html>
