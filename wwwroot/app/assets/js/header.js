// @codekit-prepend "libs/html5shiv.js"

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

window.onload = function() {
    externalLinks();
    
    // confusing?
    // if (window.location.pathname !== "/") {
    //     setTimeout(function() {
    //         window.scrollTo(0, 102);
    //     }, 0);
    // }
};
