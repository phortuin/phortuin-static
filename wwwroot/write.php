<?php

require_once "lib/bootstrap.php";
require_once "lib/shared.php";

define("SITE_URL", preg_replace("/ap[ip]/", "www", $_SERVER["HTTP_HOST"]));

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
				"label" => $article["article"]->getLabel(),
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
				"label" => $page["article"]->getLabel(),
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
	<script src="https://cdnjs.cloudflare.com/ajax/libs/showdown/1.3.0/showdown.min.js"></script>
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
			document.querySelector('textarea').style.height = (height - 300) + 'px';
			document.querySelector('[data-preview]').style.height = (height - 200) + 'px';
		}
		function markdownify() {
			var converter = new showdown.Converter({ tables: true });
			var ta = document.querySelector('textarea');
			var title = document.querySelector('[name=title]');
			var pr = document.querySelector('[data-preview]');
			ta.addEventListener('keyup', convert);

			function convert() {
				var html = converter.makeHtml('# ' + title.value + '\n\n' + ta.value);
				pr.innerHTML = html;
			}

			convert();
		}
	</script>
	<style>
		* {
			box-sizing: border-box;
		}
		body, select, textarea, input, button {
			font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen,Ubuntu,Cantarell,"Open Sans","Helvetica Neue",sans-serif;
			line-height: 1.4;
			-webkit-text-size-adjust: 100%;
		}
		body, textarea, input {
			font-size: 100%;
		}
		.preview {
			font-family: Bitter, Verdana;
		}
		h1 {
			margin-top: 0;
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
		.flex {
			display: flex;
		}
		.preview {
			margin-left: 2em;
			padding-right: 1em;
			font-size: 1.125em;
			overflow-y: auto;
		}
		.preview img {
			max-width: 100%;
		}
		.preview p {
			margin: 0 0 1em;
		}
		.preview h2, .preview h3 {
			font-weight: bold;
			font-size: 1em;
			margin-bottom: 0;
		}
		.container {
			width: 40em;
			margin-left: auto;
			margin-right: auto;
		}
		form > div:last-child {
			margin-top: 1em;
		}
		input[type=text] {
			font-weight: bold;
			font-size: 1.25em;
			border: 0;
			width: 100%;
			padding-bottom: 0em;
		}
		input[type=text].label {
			font-weight: normal;
			font-size: 1em;
			padding-bottom: 1em;
		}
		* {
			outline: none;
		}
		a {
			color: #08e;
		}
		textarea {
			width: 100%;
			resize: none;
			padding: 0 1em 1em 0;
			border: 0;
			height: 600px;
			font-family: "SF Mono", monospace;
			font-size: 0.9375em;
			line-height: 1.5;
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
		.panel .target {
			position: absolute;
			display: none;
			left: 0;
			margin-top: 2em;
		}
		.panel:target .target {
			display: block;
		}
		.panel:target .tab a {
			background: #08e;
			border-radius: 0.25em;
			color: white;
		}
		.tabgroup {
			display: flex;
			position: relative;
			margin-top: 2em;
		}
		.tab a {
			color: #231f20;
			background: #eee;
			display: block;
			padding: 0.5em 1em;
			text-decoration: none;
			margin-right: 0.5em;
		}
		.tab .link {
			background: none;
			color: #08e;
			text-decoration: underline;
		}
		.articles__list {
			margin: 0;
			padding: 0;
		}
		.articles__list li {
			list-style: none;
			padding-bottom: 0.5em;
		}
		.articles__list li.selected a {
			font-weight: bold;
		}
		.articles__list a {
			color: #231f20;
		}
		.articles__list li.selected:after,
		.articles__list .articles__status {
			background: #f96033;
			color: white;
			font-size: 0.75em;
			margin-left: 0.5em;
			padding: 0.25em 0.5em;
			border-radius: 0.25em;
		}
		.articles__list li.selected:after {
			content: "Editing";
			background: #08e;
		}
		th {
			text-align: left;
		}
	</style>
</head>
<body onload="hideStatus(2000); resizeTextarea(); markdownify();">

	<?php if (isset($_GET["status"])) { ?>
	<div class="status" id="status">
		<?php echo htmlspecialchars(ucfirst($_GET["status"])) . "!"; ?>
	</div>
	<?php } ?>

	<div class="tabgroup container">
		<div class="panel" id="tab-articles">
			<div class="tab">
				<a href="#tab-articles">Articles</a>
			</div>
			<div class="target">
				<ul class="articles__list">
					<li>
						<a href="?#tab-edit">Create new</a>
						<br><br>
					</li>
					<?php foreach($articles as &$article) { ?>
					<li class="<?php if (isset($article["selected"])) { echo "selected "; } ?>">
						<a href="?slug=<?php echo $article["slug"] ?>#tab-edit"><?php echo htmlspecialchars($article["article"]->getTitle()); ?></a>
						<?php if (!$article["article"]->getPublished()) { ?>
						<span class="articles__status">Draft</span>
						<?php } ?>
					</li>
					<?php } ?>
				</ul>
			</div>
		</div>
		<div class="panel" id="tab-pages">
			<div class="tab">
				<a href="#tab-pages">Pages</a>
			</div>
			<div class="target">
				<ul class="articles__list">
					<li>
						<a href="?#tab-edit">Create new</a>
						<br><br>
					</li>
					<?php foreach($pages as &$page) { ?>
					<li class="<?php if (isset($page["selected"])) { echo "selected "; } ?>">
						<a href="?slug=<?php echo $page["slug"] ?>#tab-edit"><?php echo htmlspecialchars($page["article"]->getTitle()); ?></a>
						<?php if (!$page["article"]->getPublished()) { ?>
						<span class="articles__status">Draft</span>
						<?php } ?>
					</li>
					<?php } ?>
				</ul>
			</div>
		</div>
		<div class="panel" id="tab-edit">
			<div class="tab">
				<a href="#tab-edit">Edit</a>
			</div>
			<div class="target">
				<form method="post" class="container" action="/<?php echo BUILD_HASH; ?>">
					<input type="hidden" name="_method" value="POST">
					<input type="hidden" name="date" value="<?php echo $date; ?>">
					<div>
						<input type="text" name="title" placeholder="Title" value="<?php echo $activeItem["title"]; ?>">
					</div>
					<div>
						<input type="text" class="label" name="label" placeholder="Label" value="<?php echo $activeItem["label"]; ?>">
					</div>
					<textarea name="content" placeholder="Content"><?php echo $activeItem["content"]; ?></textarea>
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
			</div>
		</div>
		<div class="panel" id="tab-preview">
	 		<div class="tab">
				<a href="#tab-preview">Preview</a>
	 		</div>
			<div class="target">
				<div class="preview container" data-preview></div>
			</div>
		</div>
		<?php if (isset($slug)) { ?>
		<div class="panel">
			<div class="tab">
				<a class="link" target="_blank" href="http://<?php echo SITE_URL; ?>/<?php if (!$activeItem["published"]) { ?>preview/<?php } ?><?php echo $slug ?>">
					Live preview &rarr;
				</a>
			</div>
		</div>
		<?php } ?>
	</div>

</body>
</html>
