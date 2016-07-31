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

## S3/Cloudfront

`static.phortuin.nl` is a CNAME record (configured on TransIP DNS management) pointing to a Cloudfront instance (CDN). This instance uses files from the S3 instance `static.phortuin.nl.s3-eu-west-1.amazonaws.com`. Files there are cached, but can be busted with query strings. 

When updating:

- Increase number after `css` link rel in `layout.html`
- Move Gzipped CSS file from `public/css` folder to S3 bucket
- Make sure meta info is OK:

```
Content-type: text/css
Cache-control: max-age=86400
Content-encoding: gzip
```

- Make sure the Gzipped file is named `styles.css`, not `...css.gz`

No static assets (images, css, etc) need to be on Neostrada server with the exception of `robots.txt` and possibly `humans.txt`, since people may type that in directly.

## Precompiler & watcher

Uses NPM and Node.js 5. Run:

```
$ npm start
```

This will build once and watch assets, JavaScript and Less files.
