# PHORTUIN-STATIC

## Vhost set up

- Bare and www domain should point to .../public
- App folder, for building etc (PHP files) should point to wwwroot

## Apache config

- Add `SSILegacyExprParser on` to Apache config if version < 2.4 (this can't be in htaccess as a live <2.4 server will 500)

## Fonts

Provided by webtype. Declarations in `webtype.less` come from the webtype manual that says: include this URL as a `link rel` in your header. Instead of having a blocking (CSS) call to cloud.webtype.com, I copied that CSS in this project and removed all non-WOFF declarations (as of 2015, WOFF is supported by all relevant browsers; IE8 I could care less about). This is important, as Chrome somehow downloaded 72kb font files whereas each WOFF is only 32kb.

So:

- Copy `@font-face` declarations from webtype CSS into `webtype.less`
- Remove all non-WOFF sources.
