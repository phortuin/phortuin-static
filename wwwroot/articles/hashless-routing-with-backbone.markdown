{
    "date": "Jan 23, 2013"
}

# Backbone routing without hashes

Commonly, a web application built with Backbone has a single page interface. To be able to navigate between views and keep browser history intact, Backbone's Router uses hashes in the application root URL (you've probably seen them before). Also, you can opt to use a setting called pushState where modern browsers allow your application to 'push' a real URL to its history. Older browsers (like IE8 and 9) do not support pushState, so Backbone caters for them by reverting to using hashes.

    http://mywebsite.com/media/38
    http://mywebsite.com/#media/38

When navigating to a URL, Backbone's router deciphers these URLs and matches it with predefined routes, allowing your app to load the right content.

    routes: {
        "media/:id": "media"
    }

## Here comes the trouble
As it happens, you might not be building a single page interface, and instead do full page loads. You still want your router to recognize the URLs though.
## Solution
The solution is simple, but not very elegant. In Backbone's History module, the method `getHash` gets the hash from the URL when pushState is turned off with a very simple regex that looks for the pound symbol `#` in the URL. Overwrite this method to simply ignore this character:

        Backbone.History.prototype.getHash = function(windowOverride) {
            var loc = windowOverride ? windowOverride.location.pathname + windowOverride.location.search : window.location.pathname + window.location.search;
            var match = loc.match(/(.*)$/);
            return match ? match[1] : '';
        };

By doing so, you have rewritten the routing behavior of 

You should still add the `{hashChange: false}` parameter to `Backbone.history.start()` since you always want full page refreshes. `Router.navigate()` will honor this setting and navigate to real URLs which is what you'd want.
---

### tl;dr

If you need to use Backbone routing but can't use hashes or pushState, this is an effective solution.
