# RSS-Bridge — add-on для Home Assistant

Репозиторий Home Assistant add-on'а с [RSS-Bridge](https://github.com/RSS-Bridge/rss-bridge):
сервис превращает сайты без фидов (Telegram-каналы, YouTube, Reddit и ещё сотни
источников) в обычные RSS/Atom.

Образы собираются CI и публикуются в `ghcr.io/oleksiyp/rss-bridge-addon-{arch}`
(aarch64 и amd64), поверх официального multi-arch образа RSS-Bridge с
закреплённым тегом.

## Установка

1. Settings → Add-ons → Add-on Store → ⋮ → **Repositories** → добавить
   `https://github.com/oleksiyp/rss-bridge-addon`
2. В сторе появится **RSS-Bridge** → Install → Start.
3. Веб-интерфейс: `http://<home-assistant>:1937/`

Или из CLI:

```sh
ha store add https://github.com/oleksiyp/rss-bridge-addon
ha store reload
ha apps install <slug>_rss_bridge   # slug смотреть в `ha store addons`
ha apps start <slug>_rss_bridge
```

## Порт

По умолчанию **1937** (год открытия моста Золотые Ворота — заодно не
пересекается с типовым 3000, который занимают Grafana и половина dev-серверов).
Меняется в разделе Network настроек add-on'а.

Сервис держите в LAN: наружу через reverse-proxy не публикуйте — иначе
получится публичный скрейпер, который быстро поймает бан на источниках.

## Опции

| Опция | По умолчанию | Смысл |
|---|---|---|
| `enabled_bridges` | `[Telegram]` | Какие мосты доступны. `*` включает все — не рекомендуется. |
| `timezone` | «» | Пусто = зона Home Assistant (`TZ`). |
| `http_timeout` | 15 | Таймаут запросов к источникам, сек. |
| `telegram_max_pages` | 1 | Сколько страниц канала тянуть (1 стр. ≈ 20 сообщений). |
| `cache_type` | `file` | `file`, `sqlite`, `array`, `null`. Кэш лежит в `/data/cache`. |
| `error_output` | `feed` | Как отдавать ошибки: в фид, HTTP-кодом или молча. |
| `auth_enable` / `auth_username` / `auth_password` | выкл | HTTP basic auth. |
| `auth_token` | «» | Токен в URL (`?token=…`) вместо basic auth. |
| `proxy_url` | «» | HTTP-прокси для запросов к источникам. |
| `admin_email` | «» | Показывается на главной. |
| `show_donations` | `false` | Кнопки «Donate» в интерфейсе. |
| `debug_mode` | `false` | Отладочный режим RSS-Bridge. |

Названия мостов — как в
[списке RSS-Bridge](https://github.com/RSS-Bridge/rss-bridge/tree/master/bridges)
без суффикса `Bridge`, например `Telegram`, `Youtube`, `Reddit`,
`CssSelectorBridge`, `FeedMerge`.

## Использование

Telegram-канал в виде Atom:

```
http://<home-assistant>:1937/?action=display&bridge=Telegram&username=@durov&format=Atom
```

Готовый URL проще собрать в веб-интерфейсе: открыть мост, заполнить поля,
нажать на нужный формат — и скопировать ссылку.

## Тонкая настройка руками

Папка `/addon_configs/<slug>_rss_bridge/` (доступна из add-on'а File editor или
по SSH) — то, что RSS-Bridge считает своим `/config`:

- `config.ini.php` — **перекрывает** сгенерированный из опций конфиг целиком;
- `*Bridge.php` — свои мосты;
- `*Format.php` — свои форматы вывода.

Файлы подхватываются при старте add-on'а.

## Настройка без UI (Supervisor API)

```sh
curl -s -X POST -H "Authorization: Bearer $SUPERVISOR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"options": {"enabled_bridges": ["Telegram", "Youtube"]}}' \
  http://supervisor/addons/<slug>_rss_bridge/options
ha apps restart <slug>_rss_bridge
```

Полезно, когда add-on настраивается скриптом или из SSH-сессии.

## Обновление апстрима

Тег официального образа закреплён в `rss-bridge/build.yaml`. Обновление:
поменять тег, поднять `version` в `rss-bridge/config.yaml`, запушить в `main` —
CI соберёт и опубликует новые образы, Home Assistant предложит обновление.

## Лицензия

Add-on — MIT. Сам RSS-Bridge распространяется по своей лицензии
([Unlicense/MIT](https://github.com/RSS-Bridge/rss-bridge)).
