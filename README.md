# mtg.slothsoft.net

## Local development

Run `ddev start` and `ddev composer install --no-interaction --no-progress`. DDEV uses PHP 8.5 and creates the local `mtg` database on startup.

To populate the local search with Vintage Masters and Avatar card data, run these imports and wait for each one to finish writing its card XML.

```sh
ddev exec php vendor/bin/farah-asset 'farah://slothsoft@mtg/cron/cards?set=VMA'
ddev exec php vendor/bin/farah-asset 'farah://slothsoft@mtg/cron/cards?set=TLA'
```

Omit `?set=…` for a full import. The local site is at `https://mtg.ddev.site`. `/Tokens` lists the custom token PNGs present in `data/images/set-custom-misc/` under their existing `custom-misc-NNN.png` filenames.
