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
    var anchors = document.getElementsByTagName("a");
    while (i !== anchors.length) {
        if (/https?:\/\//.test(anchors[i].getAttribute("href"))) {
            anchors[i].addEventListener("click", openInBlank, false);
        }
        i++;
    }
};

window.onload = function() {
    prettyPrint();
    externalLinks();
};
