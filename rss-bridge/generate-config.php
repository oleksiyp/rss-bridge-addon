<?php
/**
 * Генерирует /app/config.ini.php из опций add-on'а (/data/options.json).
 *
 * Апстрим-entrypoint после нас копирует файлы из /config в /app, поэтому
 * положенный владельцем /config/config.ini.php перекроет сгенерированный —
 * это осознанный «аварийный выход» для тонкой настройки руками.
 */

const OPTIONS_PATH = '/data/options.json';
const OUTPUT_PATH = '/app/config.ini.php';
const CACHE_PATH = '/data/cache/';

$options = [];
if (is_readable(OPTIONS_PATH)) {
    $decoded = json_decode((string) file_get_contents(OPTIONS_PATH), true);
    if (is_array($decoded)) {
        $options = $decoded;
    } else {
        fwrite(STDERR, "[addon] options.json не разобрался, беру значения по умолчанию\n");
    }
}

function opt(array $options, string $key, $default)
{
    return array_key_exists($key, $options) && $options[$key] !== null ? $options[$key] : $default;
}

function iniString($value): string
{
    return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], (string) $value) . '"';
}

function iniBool($value): string
{
    return $value ? 'true' : 'false';
}

$bridges = opt($options, 'enabled_bridges', ['Telegram']);
if (!is_array($bridges) || $bridges === []) {
    $bridges = ['Telegram'];
}

// Пустой timezone → TZ из Supervisor (он прокидывает зону Home Assistant).
$timezone = trim((string) opt($options, 'timezone', ''));
if ($timezone === '') {
    $timezone = getenv('TZ') ?: 'UTC';
}

$lines = [];
$lines[] = '; <?php exit; ?> DO NOT REMOVE THIS LINE';
$lines[] = '; Сгенерировано add-on\'ом из опций — правки здесь будут затёрты при рестарте.';
$lines[] = '; Ручная настройка: положи свой config.ini.php в /addon_configs/*_rss_bridge/';
$lines[] = '';
$lines[] = '[system]';
foreach ($bridges as $bridge) {
    $bridge = trim((string) $bridge);
    if ($bridge !== '') {
        $lines[] = 'enabled_bridges[] = ' . $bridge;
    }
}
$lines[] = 'timezone = ' . iniString($timezone);
$lines[] = 'enable_debug_mode = ' . iniBool(opt($options, 'debug_mode', false));
$lines[] = '';
$lines[] = '[http]';
$lines[] = 'timeout = ' . (int) opt($options, 'http_timeout', 15);
$lines[] = '';
$lines[] = '[cache]';
$lines[] = 'type = ' . iniString(opt($options, 'cache_type', 'file'));
$lines[] = '';
$lines[] = '[FileCache]';
$lines[] = 'path = ' . iniString(CACHE_PATH);
$lines[] = '';
$lines[] = '[SQLiteCache]';
$lines[] = 'file = ' . iniString(CACHE_PATH . 'cache.sqlite');
$lines[] = '';
$lines[] = '[admin]';
$lines[] = 'email = ' . iniString(opt($options, 'admin_email', ''));
$lines[] = 'donations = ' . iniBool(opt($options, 'show_donations', false));
$lines[] = '';
$lines[] = '[proxy]';
$lines[] = 'url = ' . iniString(opt($options, 'proxy_url', ''));
$lines[] = '';
$lines[] = '[authentication]';
$lines[] = 'enable = ' . iniBool(opt($options, 'auth_enable', false));
$lines[] = 'username = ' . iniString(opt($options, 'auth_username', ''));
$lines[] = 'password = ' . iniString(opt($options, 'auth_password', ''));
$lines[] = 'token = ' . iniString(opt($options, 'auth_token', ''));
$lines[] = '';
$lines[] = '[error]';
$lines[] = 'output = ' . iniString(opt($options, 'error_output', 'feed'));
$lines[] = 'report_limit = 1';
$lines[] = '';
$lines[] = '[TelegramBridge]';
$lines[] = 'max_pages = ' . (int) opt($options, 'telegram_max_pages', 1);
$lines[] = '';

file_put_contents(OUTPUT_PATH, implode("\n", $lines));
@chown(OUTPUT_PATH, 'www-data');

printf(
    "[addon] config.ini.php: мостов %d, timezone %s, кэш %s\n",
    count($bridges),
    $timezone,
    (string) opt($options, 'cache_type', 'file')
);
