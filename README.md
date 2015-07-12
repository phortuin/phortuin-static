# PHORTUIN-STATIC

## Vhost set up

- Bare and www domain should point to .../public
- App folder, for building etc (PHP files) should point to wwwroot

## Apache config

- Add `SSILegacyExprParser on` to Apache config if version < 2.4 (this can't be in htaccess as a live <2.4 server will 500)
