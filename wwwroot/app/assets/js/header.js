var openInBlank = function(e) {
  window.open(this.href);
  if (typeof e.preventDefault === "function") {
    e.preventDefault();
  } else {
    e.returnValue = false; // IE support
  }
};

var externalLinks = function() {
  var i = 0;
  var anchorTags = document.getElementsByTagName("a");
  while (i !== anchorTags.length) {
    if (/https?:\/\//.test(anchorTags[i].getAttribute("href"))) {
      anchorTags[i].addEventListener("click", openInBlank, false);
    }
    i++;
  }
};

window.onload = function() {
    externalLinks();
};
