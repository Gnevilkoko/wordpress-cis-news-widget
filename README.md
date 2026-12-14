# CIS News Widget for WordPress

Shortcode with the latest news for your country or city. Updated hourly, cached 30 min, no API key.

```
[cis_news country="kz" limit="8"]
[cis_news region="moskva" limit="5"]
```

**Countries:** `ru`, `kz`, `uz`, `by`, `ua`, `am`, `ge`, `az`, `kg`, `tj`, `md`, …
**Russian regions:** `moskva`, `spb`, `novosibirsk`, `tatarstan`, `ekaterinburg`, `krasnodar`, `samara`, `rostov`, `ufa`, `perm`, … (see the [full list](https://gnevilkoko.github.io/cis-news-today/regions.html)).

## Install

1. Download `cis-news-widget/` and upload it to `wp-content/plugins/`.
2. Activate the plugin.
3. Put the shortcode in a post, page or "Shortcode" block.

## По-русски

Плагин WordPress: шорткод `[cis_news region="moskva"]` выводит свежие новости вашего города или страны.
Нужны фильтры по теме и ключевым словам или новости в реальном времени? Используйте [API Газетки](https://news.scan-dish.tech/?utm_source=github&utm_medium=repo&utm_campaign=wordpress) (783 источника, пробный доступ на 24 часа бесплатно).

License: MIT
