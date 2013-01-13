{
  "date": "Aug 17, 2012"
}

# About whatever is here in the title that I write

Hier komt tekst over hoe ik het in elkaar heb gezet en welke technieken ik gebruik, zoals adaptive-images, less, markdown, haml etc.

Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin vitae nulla nulla. [Cras faucibus congue sodales](http://www.phortuin.nl). Nulla ac urna vestibulum lorem accumsan ultricies. Fusce ultrices mattis leo tempor sodales. Nulla semper consectetur porta. Cras purus velit, euismod in ultricies id, hendrerit vitae diam. Fusce volutpat semper est, sit amet ullamcorper mauris fermentum sit amet. Aliquam vehicula rutrum justo in lobortis. Suspendisse pharetra quam eu arcu imperdiet auctor. Etiam euismod, ligula id molestie feugiat, metus urna scelerisque eros, id pharetra purus mauris eu magna. Aenean pharetra dictum mattis.

> Aliquam vehicula rutrum justo in lobortis. [Suspendisse pharetra quam eu arcu](/) imperdiet auctor. Etiam euismod, ligula id molestie feugiat, metus urna scelerisque eros, id pharetra purus mauris eu magna. Aenean pharetra dictum mattis.

Praesent at purus quis magna placerat eleifend a eget odio. Maecenas ipsum nunc, faucibus sit amet laoreet et, varius vitae urna. Praesent imperdiet pulvinar neque, eu dapibus urna ultricies at. Pellentesque nec egestas neque. Sed in ligula elit. Donec blandit dui eget leo accumsan rhoncus. Suspendisse potenti.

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
        externalLinks();
    };


---

### Contact

[@phortuin on Twitter](http://twitter.com/phortuin)
[LinkedIn](http://linkedin.com/in/phortuin)
