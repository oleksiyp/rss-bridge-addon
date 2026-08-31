# Changelog

## 1.0.0

- Первый релиз: RSS-Bridge `2025-08-05` как add-on Home Assistant (aarch64, amd64).
- Конфиг генерируется из опций add-on'а; `config.ini.php` в `/addon_configs`
  перекрывает его целиком.
- Кэш в `/data/cache` — переживает обновления.
- Порт по умолчанию 1937, watchdog и Web UI из интерфейса HA.
- По умолчанию включён только мост `Telegram`.
