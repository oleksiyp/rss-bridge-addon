ARG BUILD_FROM=ghcr.io/rss-bridge/rss-bridge:2025-08-05
FROM ${BUILD_FROM}

# Апстрим-образ — nginx + php-fpm, свой entrypoint (копирует кастомные файлы
# из /config в /app и стартует сервисы). Мы добавляем только генератор
# config.ini.php из опций add-on'а: парсер на PHP, чтобы не тянуть jq/bashio.
COPY generate-config.php /addon/generate-config.php
COPY run.sh /addon/run.sh
RUN chmod +x /addon/run.sh

ARG BUILD_ARCH
ARG BUILD_VERSION
ARG BUILD_DESCRIPTION="RSS-Bridge add-on for Home Assistant"
ARG BUILD_NAME="RSS-Bridge"
LABEL \
    io.hass.name="${BUILD_NAME}" \
    io.hass.description="${BUILD_DESCRIPTION}" \
    io.hass.arch="${BUILD_ARCH}" \
    io.hass.type="addon" \
    io.hass.version="${BUILD_VERSION}"

# Сбрасываем ENTRYPOINT апстрима: иначе наш скрипт уехал бы ему в аргументы
# и конфиг из опций не сгенерировался бы. run.sh сам вызывает апстрим-entrypoint.
ENTRYPOINT ["/addon/run.sh"]
CMD []
