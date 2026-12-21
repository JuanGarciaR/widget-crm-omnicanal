<?php
/**
 * Ajustes y salida del widget.
 *
 * Los ajustes viven en una sola opción (crm_omnicanal_chat). La clave es la clave **pública** del widget del canal
 * web del CRM: de todos modos queda visible en el HTML del sitio. No hay valores de ningún cliente en el código:
 * sin URL del CRM y sin clave, el chat no se muestra.
 *
 * El <script> se imprime en wp_footer solo en el sitio público, solo si está prendido, con clave y con una URL https
 * (o http://localhost para pruebas). El dominio del sitio debe estar en los dominios permitidos del widget en el CRM.
 * Si el sitio tiene una Content-Security-Policy, debe permitir la URL del CRM en script-src, connect-src (https y wss)
 * e img-src.
 */

if (!defined('ABSPATH')) {
    exit;
}

const CRMOC_OPTION = 'crm_omnicanal_chat';

/** Ajustes por defecto: apagado, sin CRM ni clave; textos neutros. */
function crmoc_defaults(): array
{
    return [
        'enabled'      => false,
        'api_key'      => '',
        'api_base'     => '',
        'title'        => 'Chat',
        'greeting'     => 'Hola, ¿en qué te puedo ayudar?',
        'subtitle'     => 'Asistente virtual',
        'typing_text'  => 'Escribiendo…',
        'closed_text'  => 'Esta conversación se ha cerrado. Escribe otra vez para abrir una nueva.',
        'brand'        => '#DBE09E',
        'privacy_url'  => '',
    ];
}

/** Textos visibles: atributo data-* del widget y etiqueta del campo en el admin. */
function crmoc_text_fields(): array
{
    return [
        'title'       => ['data-title', 'Título'],
        'greeting'    => ['data-greeting', 'Saludo'],
        'subtitle'    => ['data-subtitle', 'Subtítulo'],
        'typing_text' => ['data-typing-text', 'Texto mientras escribe'],
        'closed_text' => ['data-closed-text', 'Texto de conversación cerrada'],
    ];
}

function crmoc_settings(): array
{
    $saved = get_option(CRMOC_OPTION, []);
    return array_merge(crmoc_defaults(), is_array($saved) ? $saved : []);
}

/** URL base del CRM válida: https, o http solo para localhost. Sin barra final. '' si no sirve. */
function crmoc_valid_base(string $url): string
{
    $url    = untrailingslashit(trim($url));
    $scheme = wp_parse_url($url, PHP_URL_SCHEME);
    $host   = (string) wp_parse_url($url, PHP_URL_HOST);
    if ($host === '' || !in_array($scheme, ['https', 'http'], true)) {
        return '';
    }
    if ($scheme === 'http' && !in_array($host, ['localhost', '127.0.0.1'], true)) {
        return '';
    }
    return esc_url_raw($url, ['https', 'http']);
}

/**
 * URL del logo que se muestra en Ajustes → Chat del CRM, o '' si no hay.
 * Se toma el primero que exista de assets/logo.svg y assets/logo.png. Sin archivo, la página sale sin logo.
 */
function crmoc_logo_url(): string
{
    foreach (['logo.svg', 'logo.png'] as $file) {
        if (is_file(dirname(CRMOC_FILE) . '/assets/' . $file)) {
            return plugins_url('assets/' . $file, CRMOC_FILE);
        }
    }
    return '';
}

/** Limpia lo que llega del formulario de ajustes. */
function crmoc_sanitize($input): array
{
    $input  = is_array($input) ? $input : [];
    $def    = crmoc_defaults();
    $before = crmoc_settings();

    $clean = [
        'enabled'     => !empty($input['enabled']),
        'api_key'     => preg_replace('/[^A-Za-z0-9_\-]/', '', (string) ($input['api_key'] ?? '')),
        'api_base'    => crmoc_valid_base((string) ($input['api_base'] ?? '')),
        'brand'       => sanitize_hex_color((string) ($input['brand'] ?? '')) ?: $def['brand'],
        'privacy_url' => esc_url_raw(trim((string) ($input['privacy_url'] ?? '')), ['https', 'http']),
    ];
    foreach (array_keys(crmoc_text_fields()) as $field) {
        $text          = sanitize_text_field((string) ($input[$field] ?? ''));
        $clean[$field] = $text !== '' ? mb_substr($text, 0, 200) : $def[$field];
    }

    $typed_base = trim((string) ($input['api_base'] ?? ''));
    if ($clean['api_base'] === '' && $typed_base !== '') {
        // Se mantiene la anterior si era válida.
        $clean['api_base'] = crmoc_valid_base((string) $before['api_base']);
        crmoc_settings_error('api_base', 'La URL del CRM debe empezar con https:// (se mantuvo la anterior).');
    }
    // La URL decide qué JavaScript corre en el sitio: cambiarla exige unfiltered_html, que en Multisite solo tienen los
    // superadministradores. Sin usuario (WP-CLI, código del servidor) no se restringe.
    $before_base = crmoc_valid_base((string) $before['api_base']);
    if ($clean['api_base'] !== $before_base && is_user_logged_in() && !current_user_can('unfiltered_html')) {
        $clean['api_base'] = $before_base;
        crmoc_settings_error('api_base_cap', 'Tu usuario no tiene permiso para cambiar la URL del CRM (se mantuvo la anterior). Pídeselo a un superadministrador.');
    }
    if ($clean['enabled'] && ($clean['api_key'] === '' || $clean['api_base'] === '')) {
        $clean['enabled'] = false;
        crmoc_settings_error('enabled', 'Faltan la clave del widget o la URL del CRM: el chat queda apagado.');
    }
    return $clean;
}

function crmoc_settings_error(string $code, string $message): void
{
    if (function_exists('add_settings_error')) {
        add_settings_error(CRMOC_OPTION, $code, $message);
    }
}

/** ¿Se muestra el chat en esta petición? Filtro crmoc_show para excluir páginas (por ejemplo, el checkout). */
function crmoc_should_show(): bool
{
    if (is_admin() || wp_doing_ajax() || is_feed() || is_embed() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return false;
    }
    $s    = crmoc_settings();
    $show = $s['enabled'] && $s['api_key'] !== '' && crmoc_valid_base((string) $s['api_base']) !== '';
    return (bool) apply_filters('crmoc_show', $show);
}

/** La etiqueta <script> del widget, o '' si no corresponde. */
function crmoc_script_tag(): string
{
    if (!crmoc_should_show()) {
        return '';
    }
    $s    = crmoc_settings();
    $base = crmoc_valid_base((string) $s['api_base']);

    $attrs = [
        'src'           => $base . '/widget.js',
        'data-api-key'  => $s['api_key'],
        'data-api-base' => $base,
    ];
    foreach (crmoc_text_fields() as $field => [$attr]) {
        $attrs[$attr] = $s[$field];
    }
    $attrs['data-brand']       = $s['brand'];
    $attrs['data-privacy-url'] = $s['privacy_url'];

    $html = '<script defer';
    foreach ($attrs as $name => $value) {
        $value = in_array($name, ['src', 'data-api-base', 'data-privacy-url'], true) ? esc_url((string) $value) : esc_attr((string) $value);
        $html .= ' ' . $name . '="' . $value . '"';
    }
    return $html . '></script>' . "\n";
}

add_action('wp_footer', static function (): void {
    echo crmoc_script_tag(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado en crmoc_script_tag()
}, 100);

/** Al guardar los ajustes se vacía la caché de página, para que el cambio se vea en todas las páginas. */
function crmoc_flush_page_cache(): void
{
    if (function_exists('wp_cache_clear_cache')) {
        wp_cache_clear_cache(); // WP Super Cache
    }
    if (function_exists('w3tc_flush_all')) {
        w3tc_flush_all(); // W3 Total Cache
    }
    if (function_exists('rocket_clean_domain')) {
        rocket_clean_domain(); // WP Rocket
    }
    do_action('litespeed_purge_all'); // LiteSpeed Cache (no hace nada si no está)
}
add_action('update_option_' . CRMOC_OPTION, 'crmoc_flush_page_cache');
add_action('add_option_' . CRMOC_OPTION, 'crmoc_flush_page_cache');

add_action('init', static function (): void {
    register_setting('crmoc', CRMOC_OPTION, [
        'type'              => 'array',
        'sanitize_callback' => 'crmoc_sanitize',
        'default'           => crmoc_defaults(),
        'show_in_rest'      => false,
    ]);
});
