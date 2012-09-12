/*global prettyPrint */

var openInBlank = function(e) {
    var target = e ? e.target : window.event.srcElement; // IE support
    window.open(target); // e is mouseclickevent, target is the hyperlink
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

var prettyPrintWrapper = function() {
    if (typeof prettyPrint === "function") {
        var preTags = document.getElementsByTagName("pre");
        var i = 0;
        while (i !== preTags.length) {
            preTags[i].className += " prettyprint linenums";
            i++;
        }
        prettyPrint();
    }
};

window.onload = function() {
    prettyPrintWrapper();
    externalLinks();
};
