Translations completed using AI may not be accurate. Please create a pull request to correct mistakes or contact us at digitalhumanities@csuohio.edu.

## Spanish and French locales

Omeka loads `<locale>.mo` for the site's configured locale, and core's Spanish and French locales are `es` and `fr`. After recompiling `es_ES.mo` or `fr_FR.mo`, copy them so sites using those locales get the same translations; there are no separate `es.po` or `fr.po` files.

```bash
cd languages
cp es_ES.mo es.mo
cp fr_FR.mo fr.mo
```
