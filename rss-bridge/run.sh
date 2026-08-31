#!/usr/bin/env bash
set -euo pipefail

echo "[addon] RSS-Bridge add-on: генерирую конфиг из опций"
php /addon/generate-config.php

# Кэш — в /data, чтобы переживал обновления add-on'а
mkdir -p /data/cache
chown -R www-data:www-data /data/cache || true

# Апстрим-entrypoint: подхватывает кастомные мосты/конфиг из /config
# (в HA это /addon_configs/<slug>) и стартует nginx + php-fpm
exec /app/docker-entrypoint.sh
