{
    "date": "Jan 23, 2013",
    "title": "Dynamic event binding in a Backbone View"
}

When reusing a common view in Backbone, you probably want to pass parameters
for various uses. In this example, I say you have several navigation areas on
your website. You use a common navigation view and pass a CSS selector to know
where the clickable bits are.

Typically, event bindings in a Backbone View work like the example below. The `events` hash is
automatically interpreted in the view's constructor by the [delegateEvents →](http://backbonejs.org/#View-delegateEvents) function. 

    App.NavigationView = Backbone.View.extend({
        initialize: function(options) {
            // ...
        },
        events: {
            "click nav a": "handleClick"
        },
        handleClick: function(event) {
            // Do stuff
        }
    });

In our case, the selector `nav a` is passed in the options object to the view's `initialize` function.

    var navigationView = new App.NavigationView({
        navSelector: "nav a"
    });

What if you want to use this parameter in the `events` hash? You can't, because it existed way before initializing. Besides that, the hash notation prevents using a string expression. Behold:

    events: {
        "click " + something.navSelector + : "bacon"
    }

I don't even know what that is.

So, skip the auto-executing events hash. We create a fresh `events` object during initialization and define its properties using
array notation. Then, we rebind event listeners using `delegateEvents`.

    App.NavigationView = Backbone.View.extend({
        initialize: function(options) {
            var events = {};
            events["click " + options.navSelector] = "handleClick";
            this.delegateEvents(events);
        }
    });

All done!

---

### ASIDE

If you have a mix of dynamic and predefined events, you can simply use the existing `this.events`
literal. Or, if you want to extend the existing `events` hash, use Underscore's `_.clone` and `_.defaults` methods.  
[See docs →](http://underscorejs.org/#defaults)

Alternatively, you can pass the entire `events` hash as a parameter when creating the view, but this would suggest knowledge of the desired type of event and the view's internal event handling functions.
